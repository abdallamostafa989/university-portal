# Computer Science University — Student Services Portal

A university portal where a student moves through the semester in three locked steps:

1. **Pay fees** — simulated payment, confirmed by an admin from the finance office.
2. **Register courses** — unlocks once the payment is confirmed; five core CS courses.
3. **Books & Sheets** — unlocks after registration; per course, reserve the printed book or request the digital sheet. Sheet downloads need an admin's approval.

The admin portal handles payment confirmations, sheet approvals, book and sheet availability, and the student database.

## Live demo

https://abdallamostafa989.github.io/university-portal/

The live demo is the front-end version (`index.html`, `admin.html`, `styles.css`, `data.js`, `app.js`, `admin.js`). It keeps its data in the browser, so it runs anywhere without a server.

## Full version (PHP + MySQL)

The same portal with a real backend: `db.php`, `auth.php`, `ui.php`, the student pages (`index.php`, `login.php`, `dashboard.php`, `fees.php`, `courses.php`, `books.php`, `sheet.php`), the admin pages (`admin_*.php`), plus `style.css`, `main.js` and the database file `csu_portal.sql`.

To run it locally:

1. Install XAMPP (or any Apache + PHP + MySQL stack).
2. Import `csu_portal.sql` in phpMyAdmin — it creates the `csu_portal` database, every table, and the seed data.
3. Copy the PHP files into `htdocs/csu-portal/`.
4. Open http://localhost/csu-portal/.

Database settings live in `db.php` (defaults: host `localhost`, user `root`, empty password — the XAMPP defaults).

## Demo accounts

### Students

| ID | Name | Username | Email | Password |
|---|---|---|---|---|
| 2024030001 | Abdalla Mostafa Gouda | abdalla.mostafa | abdalla.mostafa2024@gmail.com | Abdalla@2024 |
| 2024030002 | Omar Khaled Ibrahim | omar.khaled | omar.khaled2024@gmail.com | Omar@2024 |
| 2024030003 | Youssef Ahmed Hassan | youssef.ahmed | youssef.ahmed2024@gmail.com | Youssef@2024 |
| 2024030004 | Mariam Adel Fathy | mariam.adel | mariam.adel2024@gmail.com | Mariam@2024 |
| 2024030005 | Sara Mahmoud Ali | sara.mahmoud | sara.mahmoud2024@gmail.com | Sara@2024 |
| 2024030006 | Karim Tarek Saeed | karim.tarek | karim.tarek2024@gmail.com | Karim@2024 |
| 2024030007 | Nour El-Din Mohamed | nour.eldin | nour.eldin2024@gmail.com | Nour@2024 |
| 2024030008 | Habiba Samy Ragab | habiba.samy | habiba.samy2024@gmail.com | Habiba@2024 |
| 2024030009 | Ziad Waleed Farouk | ziad.waleed | ziad.waleed2024@gmail.com | Ziad@2024 |
| 2024030010 | Malak Hany Shawky | malak.hany | malak.hany2024@gmail.com | Malak@2024 |

### Admins

| ID | Name | Username | Email | Password | Role |
|---|---|---|---|---|---|
| 0300 | Eng. Aya Samir | admin.0300 | aya.samir.admin@csu.edu.eg | Admin@0300 | Finance Officer |
| 0301 | Eng. Mostafa Nader | admin.0301 | mostafa.nader.admin@csu.edu.eg | Admin@0301 | Library & Materials |
| 0302 | Dr. Heba Lotfy | admin.0302 | heba.lotfy.admin@csu.edu.eg | Admin@0302 | Student Affairs |

All accounts and payments are demo data — no real money is processed.
