<?php
include ('authentication.php');

if (isset($_POST['oleh_auto'])) {
    $bagian = $_POST['oleh_auto'];
    $query = "SELECT nama FROM tbmstrkaryawan WHERE status = 'PIMPINAN' AND bagian = '$bagian'";
    $result = mysqli_query($con, $query);

    $options = array();
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $options[] = $row['nama'];
        }
    } else {
        $options[] = 'Pimpinan tidak tersedia';
    }

    echo json_encode($options);
    exit();
} else {
    echo json_encode(array('Invalid request'));
    exit();
}
?>