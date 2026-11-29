let state = Store.load();
let me = null;

(function restoreSession() {
  try {
    const s = JSON.parse(localStorage.getItem(SESSION_KEY) || "null");
    if (s && s.studentId) {
      const st = Store.findStudent(state, s.studentId);
      if (st) me = st;
    }
  } catch (e) {}
})();

function showLanding() {
  document.getElementById("landing").classList.remove("hidden");
  document.getElementById("login").classList.add("hidden");
  document.getElementById("dash").classList.add("hidden");
}
function showLogin() {
  document.getElementById("landing").classList.add("hidden");
  document.getElementById("login").classList.remove("hidden");
  document.getElementById("dash").classList.add("hidden");
  setTimeout(() => document.getElementById("loginId").focus(), 60);
}
function showDash() {
  document.getElementById("landing").classList.add("hidden");
  document.getElementById("login").classList.add("hidden");
  document.getElementById("dash").classList.remove("hidden");
  renderDash();
}

function doLogin(e) {
  e.preventDefault();
  const id = document.getElementById("loginId").value;
  const pass = document.getElementById("loginPass").value;
  const err = document.getElementById("loginError");
  const st = Store.findStudent(state, id);
  if (!st || st.password !== pass) {
    err.textContent = "Wrong ID or password. Check the demo account hint below.";
    err.classList.remove("hidden");
    return false;
  }
  err.classList.add("hidden");
  me = st;
  localStorage.setItem(SESSION_KEY, JSON.stringify({ studentId: st.id }));
  Store.log(state, st.name, "signed in");
  Store.save(state);
  toast("Welcome back, " + st.name.split(" ")[0]);
  showDash();
  return false;
}

function doLogout() {
  me = null;
  localStorage.removeItem(SESSION_KEY);
  showLanding();
}

function resetDemo() {
  if (!confirm("Reset all demo data? Every student goes back to unpaid and unregistered.")) return;
  state = Store.reset();
  me = null;
  localStorage.removeItem(SESSION_KEY);
  toast("Demo data reset");
  showLanding();
}

function stepState() {
  const fees = me.fees.status;
  const coursesDone = me.courses.registered;
  return {
    feesUnlocked: true,
    coursesUnlocked: fees === "confirmed",
    booksUnlocked: fees === "confirmed" && coursesDone
  };
}

function progressPct() {
  let done = 0;
  if (me.fees.status === "confirmed") done++;
  if (me.courses.registered) done++;
  const mat = Object.values(me.materials);
  if (mat.length && mat.every(m => m.choice)) done++;
  return Math.round((done / 3) * 100);
}

function renderDash() {
  document.getElementById("navStudentLine").textContent = me.name;
  document.getElementById("welcomeLine").textContent = "Welcome, " + me.name.split(" ")[0] + " 👋";
  document.getElementById("idLine").textContent = "ID " + me.id + " · " + me.email;

  const pct = progressPct();
  document.getElementById("progressPct").textContent = pct + "%";
  document.getElementById("progressFill").style.width = pct + "%";

  const u = stepState();
  paintStepper(u);
  renderFees(u);
  renderCourses(u);
  renderBooks(u);
}

function paintStepper(u) {
  const s1 = document.getElementById("stepDot1");
  const s2 = document.getElementById("stepDot2");
  const s3 = document.getElementById("stepDot3");
  s1.className = "step " + (me.fees.status === "confirmed" ? "done" : "active");
  s2.className = "step " + (me.courses.registered ? "done" : u.coursesUnlocked ? "active" : "locked");
  const allChosen = me.courses.registered && me.courses.list.length &&
    me.courses.list.every(cid => me.materials[cid] && me.materials[cid].choice);
  s3.className = "step " + (allChosen ? "done" : u.booksUnlocked ? "active" : "locked");
}

function renderFees(u) {
  const body = document.getElementById("feesBody");
  const chip = document.getElementById("feesChip");
  const f = me.fees;

  if (f.status === "confirmed") {
    chip.textContent = "Paid ✓";
    chip.className = "chip ok";
    body.innerHTML =
      '<div class="notice ok-box">' +
      "<strong>Fees confirmed.</strong> " + egp(f.amount) + " · " + esc(f.method) +
      ' · Ref <code>' + esc(f.ref) + "</code><br>" +
      '<span class="muted">Confirmed by ' + esc(f.confirmedBy || "finance") + " on " + fmtTime(f.confirmedAt) + ".</span></div>";
    return;
  }

  if (f.status === "pending") {
    chip.textContent = "Waiting for confirmation";
    chip.className = "chip warn";
    body.innerHTML =
      '<div class="notice warn-box">' +
      "<strong>Payment sent.</strong> " + egp(f.amount) + " · " + esc(f.method) +
      ' · Ref <code>' + esc(f.ref) + "</code><br>" +
      '<span class="muted">The finance office is reviewing it. Course registration unlocks as soon as an admin confirms.</span></div>';
    return;
  }

  chip.textContent = "Due now";
  chip.className = "chip due";
  body.innerHTML =
    '<div class="fee-grid">' +
      '<div class="fee-summary">' +
        '<div class="fee-row"><span>Fall semester tuition</span><span>' + egp(SEMESTER_FEE) + "</span></div>" +
        '<div class="fee-row muted"><span>Lab &amp; services</span><span>Included</span></div>' +
        '<div class="fee-row total"><span>Total due</span><span>' + egp(SEMESTER_FEE) + "</span></div>" +
        '<p class="tiny muted">Simulation only — no real payment is processed and no real card is charged.</p>' +
      "</div>" +
      '<form class="fee-form" onsubmit="return payFees(event)">' +
        "<label>Payment method" +
          '<select id="payMethod">' +
            "<option>Visa (demo)</option><option>Mastercard (demo)</option><option>Fawry (demo)</option><option>Wallet (demo)</option>" +
          "</select>" +
        "</label>" +
        "<label>Name on card<input id=\"payName\" type=\"text\" placeholder=\"Abdalla Mostafa Gouda\" required></label>" +
        "<label>Card number<input id=\"payCard\" inputmode=\"numeric\" maxlength=\"19\" placeholder=\"4242 4242 4242 4242\" required></label>" +
        '<div class="fee-2col">' +
          "<label>Expiry<input id=\"payExp\" maxlength=\"5\" placeholder=\"12/28\" required></label>" +
          "<label>CVC<input id=\"payCvc\" inputmode=\"numeric\" maxlength=\"4\" placeholder=\"123\" required></label>" +
        "</div>" +
        '<button class="btn btn-primary btn-block" type="submit">Pay ' + egp(SEMESTER_FEE) + " (demo)</button>" +
      "</form>" +
    "</div>";
}

function payFees(e) {
  e.preventDefault();
  const card = document.getElementById("payCard").value.replace(/\s+/g, "");
  if (!/^\d{12,19}$/.test(card)) { toast("Card number looks wrong — any 12-19 digits work in the demo", "warn"); return false; }
  me.fees = {
    status: "pending",
    amount: SEMESTER_FEE,
    method: document.getElementById("payMethod").value,
    ref: makeRef("PAY", me.id),
    paidAt: Date.now(),
    confirmedAt: null,
    confirmedBy: null
  };
  Store.log(state, me.name, "sent a fee payment (" + egp(SEMESTER_FEE) + ")");
  Store.save(state);
  toast("Payment sent for review");
  renderDash();
  return false;
}

function renderCourses(u) {
  const body = document.getElementById("coursesBody");
  const chip = document.getElementById("coursesChip");

  if (!u.coursesUnlocked) {
    chip.textContent = "Locked";
    chip.className = "chip lock";
    body.innerHTML = '<div class="notice lock-box">🔒 Finish Step 1 first — registration opens once your fees are confirmed.</div>';
    return;
  }

  if (me.courses.registered) {
    chip.textContent = me.courses.list.length + " courses";
    chip.className = "chip ok";
    body.innerHTML =
      '<div class="course-grid">' +
      me.courses.list.map(cid => {
        const c = courseById(cid);
        return '<div class="course-card done">' +
          '<div class="course-top"><span class="course-ico">' + c.icon + "</span><span class=\"course-code\">" + c.id + "</span></div>" +
          "<h4>" + c.name + "</h4>" +
          '<p class="muted tiny">' + c.doctor + " · " + c.schedule + " · " + c.hall + "</p>" +
          '<span class="chip ok mini">Registered ✓</span>' +
        "</div>";
      }).join("") +
      "</div>";
    return;
  }

  chip.textContent = "Open";
  chip.className = "chip due";
  body.innerHTML =
    '<p class="muted">Pick the courses you want this semester, then confirm. This unlocks your books and sheets.</p>' +
    '<form onsubmit="return registerCourses(event)"><div class="course-grid">' +
    COURSES.map(c =>
      '<label class="course-card pick">' +
        '<input type="checkbox" name="course" value="' + c.id + '" checked>' +
        '<div class="course-top"><span class="course-ico">' + c.icon + '</span><span class="course-code">' + c.id + " · " + c.credits + " cr</span></div>" +
        "<h4>" + c.name + "</h4>" +
        '<p class="muted tiny">' + c.blurb + "</p>" +
        '<p class="muted tiny">' + c.doctor + " · " + c.schedule + "</p>" +
      "</label>"
    ).join("") +
    '</div><button class="btn btn-primary" type="submit">Confirm registration</button></form>';
}

function registerCourses(e) {
  e.preventDefault();
  const picked = Array.from(document.querySelectorAll('input[name="course"]:checked')).map(i => i.value);
  if (!picked.length) { toast("Pick at least one course", "warn"); return false; }
  me.courses = { registered: true, list: picked, registeredAt: Date.now() };
  picked.forEach(cid => { if (!me.materials[cid]) me.materials[cid] = { choice: null, bookStatus: "none", sheetStatus: "none", sheetDecidedBy: null }; });
  Store.log(state, me.name, "registered " + picked.length + " course(s)");
  Store.save(state);
  toast("Registered — books & sheets unlocked");
  renderDash();
  return false;
}

function renderBooks(u) {
  const body = document.getElementById("booksBody");
  const chip = document.getElementById("booksChip");

  if (!u.booksUnlocked) {
    chip.textContent = "Locked";
    chip.className = "chip lock";
    body.innerHTML = '<div class="notice lock-box">🔒 Register your courses in Step 2 and your materials show up here.</div>';
    return;
  }

  const total = me.courses.list.length;
  const chosen = me.courses.list.filter(cid => me.materials[cid] && me.materials[cid].choice).length;
  chip.textContent = chosen + " / " + total + " chosen";
  chip.className = "chip " + (chosen === total ? "ok" : "due");

  body.innerHTML =
    '<p class="muted">For every course choose a printed <strong>book</strong> (library pickup) or a downloadable <strong>sheet</strong> (admin approves the download).</p>' +
    '<div class="book-grid">' +
    me.courses.list.map(cid => {
      const c = courseById(cid);
      const m = me.materials[cid];
      const avail = state.availability[cid] || { book: true, sheet: true };
      let status = "";
      if (m.choice === "book") {
        status = '<span class="chip ok mini">Book reserved ✓ pickup at the library</span>';
      } else if (m.choice === "sheet") {
        if (m.sheetStatus === "pending") status = '<span class="chip warn mini">Sheet requested — waiting for admin</span>';
        else if (m.sheetStatus === "approved") status = '<span class="chip ok mini">Sheet approved</span>';
        else if (m.sheetStatus === "denied") status = '<span class="chip bad mini">Sheet request denied — ask the library</span>';
      }
      const actions =
        (m.choice === "sheet" && m.sheetStatus === "approved")
          ? '<button class="btn btn-primary btn-sm" onclick="getSheet(\'' + cid + "')\">Download sheet</button>"
          : (m.choice
              ? '<button class="linklike" onclick="changeMind(\'' + cid + "')\">change choice</button>"
              : '<button class="btn btn-sm ' + (avail.book ? "btn-primary" : "btn-ghost off") + '" ' + (avail.book ? "" : "disabled") + ' onclick="chooseBook(\'' + cid + "')\">" + (avail.book ? "Reserve book" : "Book unavailable") + "</button>" +
                '<button class="btn btn-sm ' + (avail.sheet ? "btn-ghost" : "btn-ghost off") + '" ' + (avail.sheet ? "" : "disabled") + ' onclick="chooseSheet(\'' + cid + "')\">" + (avail.sheet ? "Request sheet" : "Sheets off") + "</button>");
      return '<div class="book-card">' +
        '<div class="course-top"><span class="course-ico">' + c.icon + '</span><span class="course-code">' + c.id + "</span></div>" +
        "<h4>" + c.name + "</h4>" +
        '<div class="book-status">' + status + "</div>" +
        '<div class="book-actions">' + actions + "</div>" +
      "</div>";
    }).join("") +
    "</div>";
}

function chooseBook(cid) {
  const m = me.materials[cid];
  m.choice = "book"; m.bookStatus = "reserved";
  m.sheetStatus = "none"; m.sheetDecidedBy = null;
  Store.log(state, me.name, "reserved the printed book for " + cid);
  Store.save(state);
  toast("Book reserved for " + courseById(cid).short);
  renderDash();
}

function chooseSheet(cid) {
  const m = me.materials[cid];
  m.choice = "sheet"; m.bookStatus = "none";
  if (m.sheetStatus !== "approved") m.sheetStatus = "pending";
  Store.log(state, me.name, "requested the sheet for " + cid);
  Store.save(state);
  toast("Sheet requested — an admin will approve it");
  renderDash();
}

function changeMind(cid) {
  const m = me.materials[cid];
  m.choice = null; m.bookStatus = "none"; m.sheetStatus = "none"; m.sheetDecidedBy = null;
  Store.save(state);
  renderDash();
}

function getSheet(cid) {
  downloadSheet(cid, me);
  Store.log(state, me.name, "downloaded the sheet for " + cid);
  Store.save(state);
  toast("Sheet downloaded");
}

if (me) showDash(); else showLanding();
