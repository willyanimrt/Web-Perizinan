<?php
include ('authentication.php');

try {
    if (isset($_POST['insertTotal'])) {
        $insertTotal = $_POST['insertTotal'];

        if (is_numeric($insertTotal) && $insertTotal > 0) {
            $sql = "INSERT INTO tbmstrkaryawan (nip, nama, bagian, status, seksi, password) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $sql);

            mysqli_stmt_bind_param($stmt, "sssssis", $nip, $nama, $bagian, $status, $seksi, $password);

            for ($i = 0; $i < $insertTotal; $i++) {
                $nip = "Change this! " . mt_rand(1000, 9999);
                $nama = "";
                $bagian = "";
                $status = "";
                $seksi = "";
                $password = "12345678";

                mysqli_stmt_execute($stmt);
            }

            mysqli_stmt_close($stmt);
            header('Location: karyawan-edit.php');
            exit(0);
        } else {
            $_SESSION['message'] = "Invalid input. Please enter a valid number for the employee to insert.";
            header('Location: karyawan-edit.php');
            exit(0);
        }
    }

    if (isset($_POST['delete'])) {
        $arrayNomaster = $_POST['checkboxes'];

        foreach ($arrayNomaster as $nomaster) {
            $deleteQuery = "DELETE FROM tbmstrkaryawan WHERE nomaster = '$nomaster  '";
            $deleteResult = mysqli_query($con, $deleteQuery);

            if ($deleteResult) {
                $_SESSION['message'] = "Employee has been deleted successfully.";
            } else {
                $_SESSION['message'] = "Error deleting Employee. Please try again.";
            }
        }
        header('Location: karyawan-edit.php');
        exit(0);
    }

    if (isset($_POST['update'])) {
        $arrayNomaster = $_POST['nomaster'];
        $arrayNip = $_POST['nip'];
        $arrayNama = $_POST['nama'];
        $arrayBagian = $_POST['bagian'];
        $arrayStatus = $_POST['status'];
        $arraySeksi = $_POST['seksi'];


        $updateQuery = "UPDATE tbmstrkaryawan SET nip = ?, nama = ?, bagian = ?, status = ?, seksi = ? WHERE nomaster = ?";
        $stmt = mysqli_prepare($con, $updateQuery);

        mysqli_stmt_bind_param($stmt, "ssssss", $nip, $nama, $bagian, $status, $seksi, $nomaster);

        foreach ($arrayNomaster as $index => $nomaster) {
            $nip = $arrayNip[$index];
            $nama = $arrayNama[$index];
            $bagian = $arrayBagian[$index];
            $status = $arrayStatus[$index];
            $seksi = $arraySeksi[$index];

            $updateResult = mysqli_stmt_execute($stmt);

            if ($updateResult) {
                $_SESSION['message'] = "Employee has been updated successfully.";
            } else {
                $_SESSION['message'] = "Error updating employee. Please try again.";
            }
        }

        mysqli_stmt_close($stmt);

        header('Location: karyawan-edit.php');
        exit(0);
    }
} catch (mysqli_sql_exception $e) {
    $_SESSION['message'] = "Error: " . $e;
    header('Location: karyawan-edit.php');
}
?>