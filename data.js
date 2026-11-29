const STORE_KEY = "csu_portal_state_v1";
const SESSION_KEY = "csu_portal_session_v1";
const ADMIN_SESSION_KEY = "csu_portal_admin_session_v1";

const SEMESTER_FEE = 4500;

const COURSES = [
  {
    id: "LOG201",
    name: "Logic Design",
    short: "Logic",
    credits: 3,
    doctor: "Dr. Hany El-Sayed",
    schedule: "Sun & Tue · 10:00 - 11:30",
    hall: "Hall B2",
    icon: "⌁",
    blurb: "Boolean algebra, combinational and sequential circuits, and the math under every chip you will ever use."
  },
  {
    id: "WEB202",
    name: "Web Development",
    short: "Web",
    credits: 3,
    doctor: "Dr. Rana Fawzy",
    schedule: "Mon & Wed · 12:00 - 13:30",
    hall: "Lab 4",
    icon: "⟨/⟩",
    blurb: "HTML, CSS and JavaScript done properly: semantic markup, responsive layout, and shipping real sites."
  },
  {
    id: "SWE203",
    name: "Software Engineering",
    short: "Software",
    credits: 3,
    doctor: "Dr. Mona Abdelaziz",
    schedule: "Sun & Wed · 08:30 - 10:00",
    hall: "Hall C1",
    icon: "▣",
    blurb: "Requirements, design patterns, testing and teamwork — how software gets built without falling apart."
  },
  {
    id: "DB204",
    name: "Database Systems",
    short: "Database",
    credits: 3,
    doctor: "Dr. Tamer Nabil",
    schedule: "Tue & Thu · 10:00 - 11:30",
    hall: "Lab 2",
    icon: "◫",
    blurb: "ER modeling, SQL, normalization and transactions. Data is the product; learn to treat it that way."
  },
  {
    id: "NET205",
    name: "Computer Networks",
    short: "Network",
    credits: 3,
    doctor: "Dr. Khaled Mourad",
    schedule: "Mon & Thu · 12:00 - 13:30",
    hall: "Lab 6",
    icon: "✦",
    blurb: "From the OSI model to TCP/IP, routing and sockets — how machines actually talk to each other."
  }
];

const SHEET_TOPICS = {
  LOG201: ["Number systems & binary arithmetic", "Boolean algebra theorems", "K-maps & simplification", "Flip-flops & latches", "Counters & registers"],
  WEB202: ["Semantic HTML5 elements", "Flexbox & Grid layouts", "DOM traversal & events", "Fetch API & JSON", "Responsive design patterns"],
  SWE203: ["SDLC models compared", "UML use-case & class diagrams", "SOLID principles", "Unit vs integration testing", "Agile & Scrum ceremonies"],
  DB204: ["ER diagrams step by step", "SQL joins cheat sheet", "Normalization 1NF→3NF", "Transactions & ACID", "Indexing basics"],
  NET205: ["OSI vs TCP/IP layers", "IP addressing & subnetting", "TCP handshake & flow control", "Routing protocols overview", "Common ports & protocols"]
};

const STUDENT_SEED = [
  { id: "2024030001", name: "Abdalla Mostafa Gouda",        username: "abdalla.mostafa",  email: "abdalla.mostafa2024@gmail.com",  password: "Abdalla@2024" },
  { id: "2024030002", name: "Omar Khaled Ibrahim",          username: "omar.khaled",      email: "omar.khaled2024@gmail.com",     password: "Omar@2024" },
  { id: "2024030003", name: "Youssef Ahmed Hassan",         username: "youssef.ahmed",    email: "youssef.ahmed2024@gmail.com",   password: "Youssef@2024" },
  { id: "2024030004", name: "Mariam Adel Fathy",            username: "mariam.adel",      email: "mariam.adel2024@gmail.com",     password: "Mariam@2024" },
  { id: "2024030005", name: "Sara Mahmoud Ali",             username: "sara.mahmoud",     email: "sara.mahmoud2024@gmail.com",    password: "Sara@2024" },
  { id: "2024030006", name: "Karim Tarek Saeed",            username: "karim.tarek",      email: "karim.tarek2024@gmail.com",     password: "Karim@2024" },
  { id: "2024030007", name: "Nour El-Din Mohamed",          username: "nour.eldin",       email: "nour.eldin2024@gmail.com",      password: "Nour@2024" },
  { id: "2024030008", name: "Habiba Samy Ragab",            username: "habiba.samy",      email: "habiba.samy2024@gmail.com",     password: "Habiba@2024" },
  { id: "2024030009", name: "Ziad Waleed Farouk",           username: "ziad.waleed",      email: "ziad.waleed2024@gmail.com",     password: "Ziad@2024" },
  { id: "2024030010", name: "Malak Hany Shawky",            username: "malak.hany",       email: "malak.hany2024@gmail.com",      password: "Malak@2024" }
];

const ADMIN_SEED = [
  { id: "0300", name: "Eng. Aya Samir",    username: "admin.0300", email: "aya.samir.admin@csu.edu.eg",    password: "Admin@0300", role: "Finance Officer" },
  { id: "0301", name: "Eng. Mostafa Nader", username: "admin.0301", email: "mostafa.nader.admin@csu.edu.eg", password: "Admin@0301", role: "Library & Materials" },
  { id: "0302", name: "Dr. Heba Lotfy",    username: "admin.0302", email: "heba.lotfy.admin@csu.edu.eg",    password: "Admin@0302", role: "Student Affairs" }
];

function seedState() {
  return {
    version: 1,
    admins: ADMIN_SEED.map(a => ({ ...a })),
    students: STUDENT_SEED.map(s => ({
      ...s,
      fees: { status: "unpaid", amount: SEMESTER_FEE, method: null, ref: null, paidAt: null, confirmedAt: null, confirmedBy: null },
      courses: { registered: false, list: [], registeredAt: null },
      materials: {}
    })),
    availability: COURSES.reduce((acc, c) => { acc[c.id] = { book: true, sheet: true }; return acc; }, {}),
    activity: []
  };
}

const Store = {
  load() {
    try {
      const raw = localStorage.getItem(STORE_KEY);
      if (raw) {
        const s = JSON.parse(raw);
        if (s && s.version === 1) {
          if (!s.admins) { s.admins = ADMIN_SEED.map(a => ({ ...a })); Store.save(s); }
          return s;
        }
      }
    } catch (e) {  }
    const s = seedState();
    Store.save(s);
    return s;
  },
  save(state) { localStorage.setItem(STORE_KEY, JSON.stringify(state)); },
  reset() { localStorage.removeItem(STORE_KEY); return Store.load(); },
  log(state, actor, text) {
    state.activity.unshift({ ts: Date.now(), actor, text });
    if (state.activity.length > 200) state.activity.length = 200;
  },
  findStudent(state, idOrUsername) {
    const q = (idOrUsername || "").trim().toLowerCase();
    return state.students.find(s => s.id === q || s.username.toLowerCase() === q) || null;
  },
  findAdmin(state, idOrUsername) {
    const q = (idOrUsername || "").trim().toLowerCase();
    return state.admins.find(a => a.id === q || a.username.toLowerCase() === q) || null;
  }
};

function egp(n) { return n.toLocaleString("en-EG") + " EGP"; }
function fmtTime(ts) {
  const d = new Date(ts);
  return d.toLocaleDateString("en-GB", { day: "numeric", month: "short" }) + " · " +
         d.toLocaleTimeString("en-GB", { hour: "2-digit", minute: "2-digit" });
}
function esc(s) {
  return String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
}
function toast(msg, kind) {
  const t = document.getElementById("toast");
  if (!t) return;
  t.textContent = msg;
  t.className = "toast show " + (kind || "");
  clearTimeout(t._h);
  t._h = setTimeout(() => { t.className = "toast hidden"; }, 3200);
}
function makeRef(prefix, id) {
  return prefix + "-" + id + "-" + Math.random().toString(36).slice(2, 7).toUpperCase();
}
function courseById(id) { return COURSES.find(c => c.id === id); }

function buildSheetText(course, student) {
  const topics = SHEET_TOPICS[course.id] || [];
  const lines = [];
  lines.push("===================================================");
  lines.push("  COMPUTER SCIENCE UNIVERSITY");
  lines.push("  Faculty of Computing & Information");
  lines.push("===================================================");
  lines.push("");
  lines.push("  COURSE SHEET — " + course.id + " " + course.name);
  lines.push("  Instructor: " + course.doctor);
  lines.push("  Schedule:   " + course.schedule + " (" + course.hall + ")");
  lines.push("");
  lines.push("  Issued to:  " + student.name + " (" + student.id + ")");
  lines.push("  Issued on:  " + new Date().toLocaleDateString("en-GB", { day: "numeric", month: "long", year: "numeric" }));
  lines.push("");
  lines.push("---------------------------------------------------");
  lines.push("  THIS WEEK'S TOPICS");
  lines.push("---------------------------------------------------");
  topics.forEach((t, i) => lines.push("  " + (i + 1) + ". " + t));
  lines.push("");
  lines.push("---------------------------------------------------");
  lines.push("  ABOUT THE COURSE");
  lines.push("---------------------------------------------------");
  lines.push("  " + course.blurb);
  lines.push("");
  lines.push("  Approved for download through the CSU student portal.");
  lines.push("  This sheet is study material, not an official transcript.");
  lines.push("");
  return lines.join("\n");
}

function downloadSheet(courseId, student) {
  const course = courseById(courseId);
  if (!course) return;
  const blob = new Blob([buildSheetText(course, student)], { type: "text/plain;charset=utf-8" });
  const a = document.createElement("a");
  a.href = URL.createObjectURL(blob);
  a.download = course.id + "-" + course.short + "-sheet.txt";
  document.body.appendChild(a);
  a.click();
  setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 400);
}
