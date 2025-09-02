<?php
include ('authentication.php');
try {
    if (isset($_POST['insert'])) {
        $currentYear = date("y");
        $currentDate = date("md");

        $sqlMax = "SELECT MAX(RIGHT(noizin, 4)) AS max_count FROM tblizinkeluar WHERE LEFT(noizin, 2) = ?";
        $stmtMax = mysqli_prepare($con, $sqlMax);

        if ($stmtMax) {
            mysqli_stmt_bind_param($stmtMax, "s", $currentYear);
            mysqli_stmt_execute($stmtMax);
            mysqli_stmt_bind_result($stmtMax, $maxCount);
            mysqli_stmt_fetch($stmtMax);
            mysqli_stmt_close($stmtMax);

            $kd = bin2hex(random_bytes(16));

            $startingCount = ($maxCount === null) ? 1 : $maxCount + 1;
            $countFormatted = str_pad($startingCount, 4, '0', STR_PAD_LEFT);
            $noizin = $currentYear . $currentDate . $countFormatted;

            $nomaster = $_POST['nomaster'];
            $jam_keluar = $_POST['jam_keluar_tambah'];
            $jam_kembali = $_POST['jam_kembali_tambah'];
            $ktgr = $_POST['ktgr'];
            $keterangan = $_POST['keterangan'];
            $acc = $_POST['acc'];
            $oleh = $_POST['oleh-dropdown-tambah'];

            $sqlInsert = "INSERT INTO tblizinkeluar (kd, noizin, nomaster, jam_keluar, jam_kembali, ktgr, keterangan, acc, oleh) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtInsert = mysqli_prepare($con, $sqlInsert);

            if ($stmtInsert) {
                mysqli_stmt_bind_param($stmtInsert, "sssssssss", $kd, $noizin, $nomaster, $jam_keluar, $jam_kembali, $ktgr, $keterangan, $acc, $oleh);

                if (mysqli_stmt_execute($stmtInsert)) {
                    $_SESSION['message'] = "Record inserted successfully.";
                } else {
                    $_SESSION['message'] = "Failed to insert record: " . $stmtInsert->error;
                }
                mysqli_stmt_close($stmtInsert);
            } else {
                $_SESSION['message'] = "Failed to prepare insert query: " . mysqli_error($con);
            }
        } else {
            $_SESSION['message'] = "Failed to prepare max count query: " . mysqli_error($con);
        }

        mysqli_close($con);
        header('Location: view-surat.php');
        exit();
    }
} catch (mysqli_sql_exception $e) {
    $_SESSION['message'] = "Error: " . $e;
    header('Location: view-surat.php');
}
?>