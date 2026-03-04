<?php
// 1. Database සම්බන්ධතාවය ලබා ගැනීම
include 'db_config.php';
session_start();

// 2. ආරක්ෂාව තහවුරු කිරීම (ඇඩ්මින් කෙනෙක් නම් පමණක් ඉඩ දෙන්න)
if (!isset($_SESSION['admin_logged_in'])) {
    die("Unauthorized access!");
}

// 3. බ්‍රවුසරයට පවසන්න මේක CSV ෆයිල් එකක් බව
$filename = "Beacon_Campus_Students_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 4. Output stream එක විවෘත කරන්න
$output = fopen('php://output', 'w');

// 5. Excel එකේ ඉහළම තීරුවල නම් (Column Headers)
fputcsv($output, array('ID', 'Full Name', 'Birthday', 'Mobile Number', 'Course', 'Email Address'));

// 6. Database එකෙන් ශිෂ්‍ය විස්තර ලබාගැනීම
$query = "SELECT id, full_name, birthday, mobile, course, email FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// 7. දත්ත පේළියෙන් පේළිය ෆයිල් එකට ඇතුළත් කිරීම
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, $row);
    }
}

// 8. වැඩේ අවසන් කර ෆයිල් එක වසා දැමීම
fclose($output);
exit();
?>