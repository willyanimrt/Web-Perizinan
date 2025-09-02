<?php
include ('authentication.php');
include ('includes/header.php');
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Data</h4>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
        <li class="breadcrumb-item active">Karyawan</li>
    </ol>
    <div class="row">
        <div class="col-md-12">
            <?php include ('message.php'); ?>
            <div class="card">
                <div class="card-header">
                    <h4>Karyawan
                        <a href="view-karyawan.php" class="btn btn-warning float-end">Kembali</a>
                    </h4>
                </div>
                <div class="card-body table-responsive">
                    <div class="col-md-4">
                        <form action="code-karyawan.php" method="post">
                            <div class="input-group mb-3">
                                <input type="text" name="insertTotal" class="form-control"
                                    placeholder="Jumlah karyawan yang ingin ditambahkan">
                                <button type="submit" class="btn btn-success">Tambah</button>
                            </div>
                        </form>
                    </div>
                    <form action="code-karyawan.php" method="post">
                        <table id="tbmstrkaryawan_edit" class="table table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Bagian</th>
                                    <th>Seksi</th>
                                    <th>Status</th>
                                    <th>Centang</th>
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
                                            <td>
                                                <input type="hidden" name="nomaster[]" value="<?= $row['nomaster']; ?>">
                                                <input type="number" name="nip[]" value="<?= $row['nip']; ?>"
                                                    class="form-control">
                                            </td>
                                            <td>
                                                <input type="text" name="nama[]" value="<?= $row['nama']; ?>"
                                                    class="form-control">
                                            </td>
                                            <td>
                                                <input type="text" name="bagian[]" value="<?= $row['bagian']; ?>"
                                                    class="form-control">
                                            </td>
                                            <td>
                                                <input type="text" name="seksi[]" value="<?= $row['seksi']; ?>"
                                                    class="form-control">
                                            </td>
                                            <td>
                                                <input type="text" name="status[]" value="<?= $row['status']; ?>"
                                                    class="form-control">
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="checkbox<?= $row['nomaster']; ?>" name="checkboxes[]"
                                                        value="<?= $row['nomaster']; ?>">
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                        <div class="text-end pt-2">
                            <button type="submit" name="update" class="btn btn-primary me-2">Simpan</button>
                            <button type="submit" name="delete" class="btn btn-danger">Hapus</button>
                        </div>
                    </form>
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
        $.fn.dataTable.ext.order['dom-text'] = function (settings, col) {
            return this.api().column(col, { order: 'index' })
                .nodes()
                .map(function (td, i) {
                    let el = $(td).find('input');
                    return el.length ? $(el).val() : '';
                });
        };

        $.fn.dataTable.ext.order['dom-text-numeric'] = function (settings, col) {
            return this.api().column(col, { order: 'index' })
                .nodes()
                .map(function (td, i) {
                    let el = $(td).find('input');
                    return el.length ? parseFloat($(el).val()) || 0 : 0;
                });
        };

        $.fn.dataTable.ext.order['dom-select'] = function (settings, col) {
            return this.api().column(col, { order: 'index' })
                .nodes()
                .map(function (td, i) {
                    let el = $(td).find('select');
                    return el.length ? $(el).val() : '';
                });
        };

        $('#tbmstrkaryawan_edit').DataTable({
            "order": [],
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all"
            }],
            columns: [
                { orderDataType: 'dom-text-numeric', type: 'numeric' },
                { orderDataType: 'dom-text', type: 'string' },
                { orderDataType: 'dom-text', type: 'string' },
                { orderDataType: 'dom-text', type: 'string' },
                { orderDataType: 'dom-text', type: 'string' },
                null
            ]
        });
    });
</script>