<?php
include ('authentication.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$recentDaysData = [];
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $sql = "SELECT COUNT(*) as total FROM tblizinkeluar WHERE DATE(jam_keluar) = '$date'";
    $result = $con->query($sql);
    if (!$result) {
        die("Query failed: " . $con->error);
    }
    $row = $result->fetch_assoc();
    $recentDaysData[] = ['date' => $date, 'total' => $row['total']];
}

$recentMonthsData = [];
for ($i = 0; $i < 12; $i++) {
    $month = date('Y-m', strtotime("first day of -$i month"));
    $sql = "SELECT COUNT(*) as total FROM tblizinkeluar WHERE DATE_FORMAT(jam_keluar, '%Y-%m') = '$month'";
    $result = $con->query($sql);
    if (!$result) {
        die("Query failed: " . $con->error);
    }
    $row = $result->fetch_assoc();
    $recentMonthsData[] = ['month' => $month, 'total' => $row['total']];
}

$con->close();

echo json_encode(['recentDays' => $recentDaysData, 'recentMonths' => $recentMonthsData]);
?>