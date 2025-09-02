<?php
session_start();
include ('../admin/config/dbcon.php');
if (isset($_POST['login_btn'])) {
    $nip = mysqli_real_escape_string($con, $_POST['nip']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $login_query = "SELECT * FROM tbmstrkaryawan WHERE nip = '$nip' AND password = '$password' LIMIT 1";
    $login_query_run = mysqli_query($con, $login_query);

    if (mysqli_num_rows($login_query_run) > 0) {
        $data = mysqli_fetch_assoc($login_query_run);
        $nomaster = $data['nomaster'];
        $nip = $data['nip'];
        $nama = $data['nama'];
        $bagian = $data['bagian'];
        $status = $data['status'];
        $seksi = $data['seksi'];

        $_SESSION['auth'] = true;
        $_SESSION['auth_user'] = [
            'nomaster' => $nomaster,
            'nip' => $nip,
            'nama' => $nama,
            'bagian' => $bagian,
            'status' => $status,
            'seksi' => $seksi,
        ];

        $query = "SELECT * FROM tbmstradmin WHERE nip = '$nip'";
        $result = mysqli_query($con, $query);
        $isAdmin = mysqli_num_rows($result) > 0;

        if ($status === 'PIMPINAN') {
            $_SESSION['message'] = "Selamat datang, Pimpinan!";
            $_SESSION['auth_role'] = 'PIMPINAN';
            header("Location: ../pimpinan/index.php");
            exit(0);
        } elseif ($status === 'PELAKSANA' && $isAdmin) {
            $_SESSION['message'] = "Selamat datang, Admin!";
            $_SESSION['auth_role'] = 'ADMIN';
            header("Location: ../admin/index.php");
            exit(0);
        } elseif ($status === 'PELAKSANA') {
            $_SESSION['message'] = "Selamat datang, Pelaksana!";
            $_SESSION['auth_role'] = 'PELAKSANA';
            header("Location: ../pelaksana/index.php");
            exit(0);
        } else {
            $_SESSION['message'] = "Level user tidak dikenali!";
            header("Location: ../error_page.php");
            exit(0);
        }
    } else {
        $_SESSION['message'] = "Salah NIP atau password";
        header("location: index.php");
        exit(0);
    }
} else {
    $_SESSION['message'] = "Anda tidak bisa mengakses!";
    header("location: index.php");
    exit(0);
}