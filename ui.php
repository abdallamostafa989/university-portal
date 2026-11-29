<?php

function page_head($title, $bodyClass = '') {
    echo '<!DOCTYPE html><html lang="en"><head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . h($title) . ' — Computer Science University</title>';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head><body' . ($bodyClass ? ' class="' . h($bodyClass) . '"' : '') . '>';
}

function page_foot() {
    echo '<script src="main.js"></script>';
    echo '</body></html>';
}

function brand_mark($admin = false, $big = false) {
    $cls = 'brand-mark' . ($admin ? ' admin-mark' : '') . ($big ? ' big' : '');
    echo '<div class="' . $cls . '">' . ($admin ? 'A' : 'CS') . '</div>';
}

function student_nav($student, $active = '') {
    echo '<nav class="nav"><div class="brand">';
    brand_mark();
    echo '<div class="brand-text"><span class="brand-name">Student Portal</span>';
    echo '<span class="brand-sub">' . h($student['name']) . ' · ' . h($student['id']) . '</span></div></div>';
    echo '<div class="nav-links">';
    nav_link('dashboard.php', 'Home', $active);
    nav_link('fees.php', 'Fees', $active);
    nav_link('courses.php', 'Courses', $active);
    nav_link('books.php', 'Books & Sheets', $active);
    echo '<a class="btn btn-ghost btn-sm" href="logout.php">Log out</a>';
    echo '</div></nav>';
}

function admin_nav($admin, $active = '') {
    echo '<nav class="nav"><div class="brand">';
    brand_mark(true);
    echo '<div class="brand-text"><span class="brand-name">CSU Admin</span>';
    echo '<span class="brand-sub">' . h($admin['name']) . ' · ' . h($admin['role']) . '</span></div></div>';
    echo '<div class="nav-links">';
    nav_link('admin_dashboard.php', 'Overview', $active);
    nav_link('admin_payments.php', 'Payments', $active);
    nav_link('admin_sheets.php', 'Sheets', $active);
    nav_link('admin_books.php', 'Books', $active);
    nav_link('admin_students.php', 'Students', $active);
    echo '<a class="btn btn-ghost btn-sm" href="admin_logout.php">Log out</a>';
    echo '</div></nav>';
}

function nav_link($href, $label, $active) {
    $cls = 'nav-link' . ($active === $href ? ' active' : '');
    echo '<a class="' . $cls . '" href="' . $href . '">' . h($label) . '</a>';
}

function render_flash() {
    $f = take_flash();
    if ($f) {
        echo '<div class="flash ' . h($f['kind']) . '" id="flash">' . h($f['msg']) . '</div>';
    }
}
