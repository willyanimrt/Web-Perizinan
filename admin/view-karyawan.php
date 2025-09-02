<?php
include ('authentication.php');
include ('includes/header.php');
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Data</h4>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">Dashboard</li>
        <li class="breadcrumb-item active">Karyawan</li>
    </ol>
    <?php include ('message.php'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Karyawan
                        <a href="karyawan-edit.php" class="btn btn-success float-end">Edit</a>
                    </h4>
                </div>
                <div class="card-body table-responsive">
                    <table id="tbmstrkaryawan" class="table table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Bagian</th>
                                <th>Seksi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM tbmstrkaryawan ORDER BY nomaster DESC";
                            $query_run = mysqli_query($con, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                                while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['nip']; ?></td>
                                        <td><?= $row['nama']; ?></td>
                                        <td><?= $row['bagian']; ?></td>
                                        <td><?= $row['seksi']; ?></td>
                                        <td><?= $row['status']; ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include ('includes/footer.php');
include ('includes/scripts.php');
?>

<script>
    $(document).ready(function () {
        $('#tbmstrkaryawan').DataTable({
            "order": [],
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all"
            }]
        });
    });
</script>