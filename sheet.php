<?php
require_once __DIR__ . '/auth.php';

$student = require_student();

$courseId = $_GET['course'] ?? '';
$course = q_one('SELECT * FROM courses WHERE id = ?', 's', [$courseId]);
$material = q_one(
    'SELECT * FROM materials WHERE student_id = ? AND course_id = ?',
    'ss', [$student['id'], $courseId]
);

if (!$course || !$material || $material['choice'] !== 'sheet' || $material['sheet_status'] !== 'approved') {
    http_response_code(403);
    echo 'This sheet has not been approved for download.';
    exit;
}

$topics = [
    'LOG201' => ['Number systems & binary arithmetic', 'Boolean algebra theorems', 'K-maps & simplification', 'Flip-flops & latches', 'Counters & registers'],
    'WEB202' => ['Semantic HTML5 elements', 'Flexbox & Grid layouts', 'DOM traversal & events', 'Fetch API & JSON', 'Responsive design patterns'],
    'SWE203' => ['SDLC models compared', 'UML use-case & class diagrams', 'SOLID principles', 'Unit vs integration testing', 'Agile & Scrum ceremonies'],
    'DB204'  => ['ER diagrams step by step', 'SQL joins cheat sheet', 'Normalization 1NF to 3NF', 'Transactions & ACID', 'Indexing basics'],
    'NET205' => ['OSI vs TCP/IP layers', 'IP addressing & subnetting', 'TCP handshake & flow control', 'Routing protocols overview', 'Common ports & protocols'],
];

$list = $topics[$course['id']] ?? [];

$lines = [];
$lines[] = '===================================================';
$lines[] = '  COMPUTER SCIENCE UNIVERSITY';
$lines[] = '  Faculty of Computing & Information';
$lines[] = '===================================================';
$lines[] = '';
$lines[] = '  COURSE SHEET — ' . $course['id'] . ' ' . $course['name'];
$lines[] = '  Instructor: ' . $course['doctor'];
$lines[] = '  Schedule:   ' . $course['schedule'] . ' (' . $course['hall'] . ')';
$lines[] = '';
$lines[] = '  Issued to:  ' . $student['name'] . ' (' . $student['id'] . ')';
$lines[] = '  Issued on:  ' . date('j F Y');
$lines[] = '';
$lines[] = '---------------------------------------------------';
$lines[] = "  THIS WEEK'S TOPICS";
$lines[] = '---------------------------------------------------';
foreach ($list as $i => $t) {
    $lines[] = '  ' . ($i + 1) . '. ' . $t;
}
$lines[] = '';
$lines[] = '  Approved for download through the CSU student portal.';
$lines[] = '  This sheet is study material, not an official transcript.';
$lines[] = '';

log_activity($student['name'], 'downloaded the sheet for ' . $course['id']);

$filename = $course['id'] . '-sheet.txt';
header('Content-Type: text/plain; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
echo implode("\n", $lines);
