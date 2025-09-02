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

            $nomaster = $_POST['nip-dropdown-tambah'];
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

    if (isset($_POST['delete'])) {
        $delete_id = $_POST['delete_id'];

        $sqlDelete = "DELETE FROM tblizinkeluar WHERE kd = ?";
        $stmtDelete = mysqli_prepare($con, $sqlDelete);

        if ($stmtDelete) {
            mysqli_stmt_bind_param($stmtDelete, "s", $delete_id);
            mysqli_stmt_execute($stmtDelete);

            if (mysqli_stmt_affected_rows($stmtDelete) > 0) {
                $_SESSION['message'] = "Record deleted successfully.";
            } else {
                $_SESSION['message'] = "Failed to delete record.";
            }

            mysqli_stmt_close($stmtDelete);
        } else {
            $_SESSION['message'] = "Error preparing the delete statement: " . mysqli_error($con);
        }

        mysqli_close($con);
        header('Location: view-surat.php');
        exit();
    }

    if (isset($_POST['update'])) {
        $kd = $_POST['kd'];
        $nomaster = $_POST['nip-dropdown-edit'];
        $jam_keluar = $_POST['jam_keluar_edit'];
        $jam_kembali = $_POST['jam_kembali_edit'];
        $kategori = $_POST['ktgr'];
        $keterangan = $_POST['keterangan'];
        $acc = $_POST['acc'];
        $oleh = $_POST['oleh-dropdown-edit'];

        $updateQuery = "UPDATE tblizinkeluar SET nomaster = ?, jam_keluar = ?, jam_kembali = ?, ktgr = ?, keterangan = ?, acc = ?, oleh = ? WHERE kd = ?";
        $stmt = mysqli_prepare($con, $updateQuery);

        if (!$stmt) {
            $_SESSION['message'] = "Error preparing update statement: " . mysqli_error($con);
            header('Location: view-surat.php');
            exit();
        }

        mysqli_stmt_bind_param($stmt, "isssssss", $nomaster, $jam_keluar, $jam_kembali, $kategori, $keterangan, $acc, $oleh, $kd);

        $updateResult = mysqli_stmt_execute($stmt);

        if ($updateResult) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $_SESSION['message'] = "Record with has been updated successfully.";
            } else {
                $_SESSION['message'] = "No changes made to record.";
            }
        } else {
            $_SESSION['message'] = "Error updating record with kd. Please try again.";
        }

        mysqli_close($con);
        header('Location: view-surat.php');
        exit();
    }

    if (isset($_POST['update_acc'])) {
        $kd = $_POST['kd'];
        $acc = $_POST['acc'];
        $oleh = $_POST['oleh'];
        $tgl_acc = date('Y-m-d H:i:s');

        $updateQuery = "UPDATE tblizinkeluar SET acc = ?, tgl_acc = ?, oleh = ? WHERE kd = ?";
        $stmt = mysqli_prepare($con, $updateQuery);

        if (!$stmt) {
            $_SESSION['message'] = "Error preparing update statement: " . mysqli_error($con);
            header('Location: view-surat.php');
            exit();
        }

        mysqli_stmt_bind_param($stmt, "isss", $acc, $tgl_acc, $oleh, $kd);
        $updateResult = mysqli_stmt_execute($stmt);

        if ($updateResult) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $_SESSION['message'] = "Record with token = $kd has been accepted.";
            } else {
                $_SESSION['message'] = "No changes made to record with token = $kd.";
            }
        } else {
            $_SESSION['message'] = "Error updating record with kd = $kd. Please try again.";
        }

        // Close the statement and connection
        mysqli_stmt_close($stmt);
        mysqli_close($con);

        // Redirect to the view page
        header('Location: view-surat.php');
        exit();
    } else {
        // Handle the case where the required parameters are not set
        $_SESSION['message'] = "Invalid request.";
        header('Location: view-surat.php');
        exit();
    }

} catch (mysqli_sql_exception $e) {
    $_SESSION['message'] = "Error: " . $e;
    header('Location: view-surat.php');
}
?>