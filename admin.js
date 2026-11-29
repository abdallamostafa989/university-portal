let state = Store.load();
let admin = null;

(function restoreAdmin() {
  try {
    const s = JSON.parse(localStorage.getItem(ADMIN_SESSION_KEY) || "null");
    if (s && s.adminId) {
      const a = Store.findAdmin(state, s.adminId);
      if (a) admin = a;
    }
  } catch (e) {}
})();

function doAdminLogin(e) {
  e.preventDefault();
  const id = document.getElementById("adminId").value;
  const pass = document.getElementById("adminPass").value;
  const err = document.getElementById("adminError");
  const a = Store.findAdmin(state, id);
  if (!a || a.password !== pass) {
    err.textContent = "Wrong admin ID or password.";
    err.classList.remove("hidden");
    return false;
  }
  err.classList.add("hidden");
  admin = a;
  localStorage.setItem(ADMIN_SESSION_KEY, JSON.stringify({ adminId: a.id }));
  Store.log(state, a.name, "signed in to the admin portal");
  Store.save(state);
  toast("Signed in as " + a.name);
  showAdminDash();
  return false;
}

function doAdminLogout() {
  admin = null;
  localStorage.removeItem(ADMIN_SESSION_KEY);
  document.getElementById("adminDash").classList.add("hidden");
  document.getElementById("adminLogin").classList.remove("hidden");
}

function showAdminDash() {
  document.getElementById("adminLogin").classList.add("hidden");
  document.getElementById("adminDash").classList.remove("hidden");
  document.getElementById("adminLine").textContent = admin.name + " · " + admin.role;
  renderAdmin();
}

function switchTab(name) {
  document.querySelectorAll(".tab").forEach(t => t.classList.toggle("active", t.dataset.tab === name));
  ["payments", "sheets", "materials", "students", "activity"].forEach(n => {
    document.getElementById("tab-" + n).classList.toggle("hidden", n !== name);
  });
}

function pendingPayments() { return state.students.filter(s => s.fees.status === "pending"); }
function pendingSheets() {
  const out = [];
  state.students.forEach(s => {
    Object.entries(s.materials).forEach(([cid, m]) => {
      if (m.choice === "sheet" && m.sheetStatus === "pending") out.push({ student: s, courseId: cid });
    });
  });
  return out;
}

function renderAdmin() {
  state = Store.load();
  const pp = pendingPayments();
  const ps = pendingSheets();
  document.getElementById("badgePayments").textContent = pp.length || "";
  document.getElementById("badgeSheets").textContent = ps.length || "";

  const paid = state.students.filter(s => s.fees.status === "confirmed").length;
  const regd = state.students.filter(s => s.courses.registered).length;
  document.getElementById("statRow").innerHTML =
    '<div class="stat-card"><span class="stat-num">' + state.students.length + '</span><span class="stat-label">Students</span></div>' +
    '<div class="stat-card"><span class="stat-num">' + paid + '</span><span class="stat-label">Fees confirmed</span></div>' +
    '<div class="stat-card"><span class="stat-num">' + regd + '</span><span class="stat-label">Registered</span></div>' +
    '<div class="stat-card"><span class="stat-num">' + (pp.length + ps.length) + '</span><span class="stat-label">Waiting on you</span></div>';

  renderPayments(pp);
  renderSheets(ps);
  renderMaterials();
  renderStudents();
  renderActivity();
}

function renderPayments(pp) {
  const el = document.getElementById("tab-payments");
  const history = state.students.filter(s => s.fees.status === "confirmed");
  el.innerHTML =
    "<h3>Fee payments</h3>" +
    (pp.length
      ? '<table class="table"><thead><tr><th>Student</th><th>ID</th><th>Amount</th><th>Method</th><th>Reference</th><th>Sent</th><th></th></tr></thead><tbody>' +
        pp.map(s =>
          "<tr><td>" + esc(s.name) + "</td><td><code>" + s.id + "</code></td><td>" + egp(s.fees.amount) + "</td><td>" + esc(s.fees.method) +
          "</td><td><code>" + esc(s.fees.ref) + "</code></td><td>" + fmtTime(s.fees.paidAt) + "</td>" +
          '<td><button class="btn btn-primary btn-sm" onclick="confirmPayment(\'' + s.id + "')\">Confirm</button></td></tr>"
        ).join("") + "</tbody></table>"
      : '<p class="muted">No payments waiting. When a student pays, it shows up here for confirmation.</p>') +
    (history.length
      ? '<h4 class="subhead">Confirmed</h4><table class="table dim"><tbody>' +
        history.map(s =>
          "<tr><td>" + esc(s.name) + "</td><td><code>" + s.id + "</code></td><td>" + egp(s.fees.amount) + "</td><td>" + esc(s.fees.method) +
          "</td><td>" + fmtTime(s.fees.confirmedAt) + "</td><td>" + esc(s.fees.confirmedBy || "") + "</td></tr>"
        ).join("") + "</tbody></table>"
      : "");
}

function confirmPayment(studentId) {
  const s = Store.findStudent(state, studentId);
  if (!s || s.fees.status !== "pending") return;
  s.fees.status = "confirmed";
  s.fees.confirmedAt = Date.now();
  s.fees.confirmedBy = admin.name;
  Store.log(state, admin.name, "confirmed " + s.name + "'s payment (" + egp(s.fees.amount) + ")");
  Store.save(state);
  toast("Payment confirmed — " + s.name.split(" ")[0] + " can register now");
  renderAdmin();
}

function renderSheets(ps) {
  const el = document.getElementById("tab-sheets");
  const decided = [];
  state.students.forEach(s => {
    Object.entries(s.materials).forEach(([cid, m]) => {
      if (m.choice === "sheet" && (m.sheetStatus === "approved" || m.sheetStatus === "denied"))
        decided.push({ student: s, courseId: cid, m });
    });
  });
  el.innerHTML =
    "<h3>Sheet download requests</h3>" +
    (ps.length
      ? '<table class="table"><thead><tr><th>Student</th><th>ID</th><th>Course</th><th></th></tr></thead><tbody>' +
        ps.map(r =>
          "<tr><td>" + esc(r.student.name) + "</td><td><code>" + r.student.id + "</code></td><td>" + r.courseId + " · " + courseById(r.courseId).name + "</td>" +
          '<td class="nowrap"><button class="btn btn-primary btn-sm" onclick="decideSheet(\'' + r.student.id + "','" + r.courseId + "','approved')\">Approve</button> " +
          '<button class="btn btn-danger btn-sm" onclick="decideSheet(\'' + r.student.id + "','" + r.courseId + "','denied')\">Deny</button></td></tr>"
        ).join("") + "</tbody></table>"
      : '<p class="muted">No sheet requests waiting.</p>') +
    (decided.length
      ? '<h4 class="subhead">Decided</h4><table class="table dim"><tbody>' +
        decided.map(r =>
          "<tr><td>" + esc(r.student.name) + "</td><td>" + r.courseId + "</td><td>" +
          (r.m.sheetStatus === "approved" ? '<span class="chip ok mini">Approved</span>' : '<span class="chip bad mini">Denied</span>') +
          "</td><td>" + esc(r.m.sheetDecidedBy || "") + "</td></tr>"
        ).join("") + "</tbody></table>"
      : "");
}

function decideSheet(studentId, courseId, decision) {
  const s = Store.findStudent(state, studentId);
  const m = s && s.materials[courseId];
  if (!m) return;
  m.sheetStatus = decision;
  m.sheetDecidedBy = admin.name;
  Store.log(state, admin.name, (decision === "approved" ? "approved" : "denied") + " the " + courseId + " sheet for " + s.name);
  Store.save(state);
  toast(decision === "approved" ? "Sheet approved" : "Sheet denied");
  renderAdmin();
}

function renderMaterials() {
  const el = document.getElementById("tab-materials");
  el.innerHTML =
    "<h3>Books &amp; sheets availability</h3>" +
    '<p class="muted">Turn a material off and students instantly see it as unavailable on their side.</p>' +
    '<table class="table"><thead><tr><th>Course</th><th>Printed book</th><th>Digital sheet</th></tr></thead><tbody>' +
    COURSES.map(c => {
      const a = state.availability[c.id];
      return "<tr><td><strong>" + c.id + "</strong> · " + c.name + "</td>" +
        '<td><button class="toggle ' + (a.book ? "on" : "") + '" onclick="toggleAvail(\'' + c.id + "','book')\"><span></span></button> " + (a.book ? "Available" : "Unavailable") + "</td>" +
        '<td><button class="toggle ' + (a.sheet ? "on" : "") + '" onclick="toggleAvail(\'' + c.id + "','sheet')\"><span></span></button> " + (a.sheet ? "Available" : "Off") + "</td></tr>";
    }).join("") + "</tbody></table>";
}

function toggleAvail(courseId, kind) {
  state.availability[courseId][kind] = !state.availability[courseId][kind];
  Store.log(state, admin.name, "turned " + (state.availability[courseId][kind] ? "on" : "off") + " " + kind + " for " + courseId);
  Store.save(state);
  renderAdmin();
}

function renderStudents() {
  const el = document.getElementById("tab-students");
  el.innerHTML =
    "<h3>Student database</h3>" +
    '<table class="table"><thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Fees</th><th>Courses</th><th>Materials</th></tr></thead><tbody>' +
    state.students.map(s => {
      const feesChip = s.fees.status === "confirmed" ? '<span class="chip ok mini">Paid</span>'
        : s.fees.status === "pending" ? '<span class="chip warn mini">Pending</span>'
        : '<span class="chip lock mini">Unpaid</span>';
      const mat = Object.values(s.materials).filter(m => m.choice).length;
      return "<tr><td><code>" + s.id + "</code></td><td>" + esc(s.name) + "</td><td>" + esc(s.username) + "</td><td>" + esc(s.email) + "</td><td>" +
        feesChip + "</td><td>" + (s.courses.registered ? s.courses.list.length + " courses" : "—") + "</td><td>" + (mat ? mat + " chosen" : "—") + "</td></tr>";
    }).join("") + "</tbody></table>";
}

function renderActivity() {
  const el = document.getElementById("tab-activity");
  el.innerHTML =
    "<h3>Recent activity</h3>" +
    (state.activity.length
      ? '<ul class="activity">' + state.activity.slice(0, 40).map(a =>
          "<li><span class=\"muted tiny\">" + fmtTime(a.ts) + "</span> <strong>" + esc(a.actor) + "</strong> " + esc(a.text) + "</li>"
        ).join("") + "</ul>"
      : '<p class="muted">Nothing yet.</p>');
}

if (admin) showAdminDash();
