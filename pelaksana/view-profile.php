<?php
include ('authentication.php');
include ('includes/header.php');
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Data</h4>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">Dashboard</li>
        <li class="breadcrumb-item active">Profil</li>
    </ol>
    <?php include ('message.php'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Profil</h4>
                </div>
                <div class="card-body">
                    <?php
                    $nip = $_SESSION['auth_user']['nip'];
                    $query = "SELECT * FROM tbmstrkaryawan WHERE nip = $nip LIMIT 1";
                    $query_run = mysqli_query($con, $query);

                    if (mysqli_num_rows($query_run) > 0) {
                        while ($row = mysqli_fetch_assoc($query_run)) {
                            ?>
                            <div class="profile">
                                <div class="mb-3">
                                    <label class="form-label"><strong>NIP:</strong></label>
                                    <p class="form-control-static"><?= $row['nip']; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><strong>Nama:</strong></label>
                                    <p class="form-control-static"><?= $row['nama']; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><strong>Bagian:</strong></label>
                                    <p class="form-control-static"><?= $row['bagian']; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><strong>Seksi:</strong></label>
                                    <p class="form-control-static"><?= $row['seksi']; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><strong>Status:</strong></label>
                                    <p class="form-control-static"><?= $row['status']; ?></p>
                                </div>
                                <hr>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<div class='alert alert-warning'>Tidak ada data yang ditemukan.</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include ('includes/footer.php');
include ('includes/scripts.php');
?>
