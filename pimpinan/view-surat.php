<?php
include ('authentication.php');
include ('includes/header.php');
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Data</h4>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">Dashboard</li>
        <li class="breadcrumb-item active">Surat</li>
    </ol>
    <?php include ('message.php'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Surat
                        <a class="btn btn-success float-end" data-bs-toggle="modal" data-bs-target="#insertDataModal"
                            title="Tambah">
                            <i class="fas fa-plus-circle"></i> Tambah
                        </a>
                    </h4>
                    <div class="modal fade" id="insertDataModal" tabindex="-1" aria-labelledby="insertDataModalLabel"
                        aria-hidden="true" data-bs-backdrop="static">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="insertDataModalLabel">Tambah Data</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="code-surat.php" method="post">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <input type="hidden" name="nomaster"
                                                    value="<?= $_SESSION['auth_user']['nomaster'] ?>">
                                                <label for="nip-dropdown-tambah" class="col-form-label">NIP:</label>
                                                <input type="text" id="nip-dropdown-tambah" name="nip-dropdown-tambah"
                                                    class="form-control" value="<?= $_SESSION['auth_user']['nip'] ?>"
                                                    readonly disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nama-dropdown-tambah" class="col-form-label">Nama:</label>
                                                <input type="textarea" id="nama-dropdown-tambah"
                                                    name="nama-dropdown-tambah" class="form-control"
                                                    value="<?= $_SESSION['auth_user']['nama'] ?>" readonly disabled>
                                            </div>
                                        </div>
                                        <div class=" row g-3">
                                            <div class="col-md-6">
                                                <label for="jam_keluar_tambah" class="col-form-label">Jam
                                                    Keluar:</label>
                                                <input type="datetime-local" id="jam_keluar_tambah"
                                                    name="jam_keluar_tambah" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="jam_kembali_tambah" class="col-form-label">Jam
                                                    Kembali:</label>
                                                <input type="datetime-local" id="jam_kembali_tambah"
                                                    name="jam_kembali_tambah" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label for="selisih_waktu" class="col-form-label">Selisih
                                                    Waktu:</label>
                                                <input type="text" id="selisih_waktu" name="selisih_waktu"
                                                    class="form-control" required disabled readonly>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label for="ktgr" class="col-form-label">Kategori:</label>
                                                <select id="ktgr" name="ktgr" class="form-control" required>
                                                    <option value="" disabled selected>Pilih Kategori</option>
                                                    <option value="Dinas keluar">Dinas keluar</option>
                                                    <option value="Keperluan dinas">Keperluan kantor</option>
                                                    <option value="Keperluan pribadi">Keperluan pribadi</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label for="keterangan" class="col-form-label">Keterangan:</label>
                                                <input type="text" id="keterangan" name="keterangan"
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <input type="hidden" name="acc" value="0">
                                                <label for="oleh-dropdown-tambah"
                                                    class="col-form-label">Category</label>
                                                <select class="form-select oleh-dropdown-tambah"
                                                    name="oleh-dropdown-tambah" required>
                                                    <?php
                                                    $bagianNow = $_SESSION['auth_user']['bagian'];
                                                    $query = "SELECT nama FROM tbmstrkaryawan WHERE status ='PIMPINAN' AND bagian = '$bagianNow'";
                                                    $query_run = mysqli_query($con, $query);
                                                    if ($query_run) {
                                                        while ($row = $query_run->fetch_assoc()) {
                                                            echo '<option value="' . $row['nama'] . '">' . $row['nama'] . '</option>';
                                                        }
                                                    } else {
                                                        echo '<option value="">Tidak ditemukan pimpinan</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="text-end pt-2">
                                            <button type="submit" name="insert" class="btn btn-primary">Simpan</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <div class="row mb-3">
                        <div class="col-auto">
                            <input type="date" id="date_filter" name="date_filter" class="form-control"
                                style="width: 200px;" required
                                value="<?php echo isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); ?>">
                        </div>
                    </div>
                    <table id="tblizinkeluar" class="table table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No Izin</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Bagian</th>
                                <th>Status</th>
                                <th>Seksi</th>
                                <th>Jam Keluar</th>
                                <th>Jam Kembali</th>
                                <th>Kategori</th>
                                <th>Keterangan</th>
                                <th>ACC</th>
                                <th>Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
                            $bagianNow = $_SESSION['auth_user']['bagian'];

                            $query = "SELECT ti.kd, ti.noizin, ti.nomaster, tk.nip, ti.jam_keluar, ti.jam_kembali, ti.acc, ti.ktgr, ti.keterangan, ti.oleh, tk.nomaster, tk.nama, tk.bagian, tk.status, tk.seksi
                                        FROM tblizinkeluar ti 
                                        JOIN tbmstrkaryawan tk ON ti.nomaster = tk.nomaster 
                                        WHERE DATE(ti.jam_keluar) = '$date' AND tk.bagian = '$bagianNow'
                                        ORDER BY ti.noizin DESC";

                            $query_run = mysqli_query($con, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                                while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['noizin']; ?></td>
                                        <td><?= $row['nip'] ? $row['nip'] : ''; ?></td>
                                        <td><?= $row['nama'] ? $row['nama'] : ''; ?></td>
                                        <td><?= $row['bagian'] ? $row['bagian'] : ''; ?></td>
                                        <td><?= $row['status'] ? $row['status'] : ''; ?></td>
                                        <td><?= $row['seksi'] ? $row['seksi'] : ''; ?></td>
                                        <td><?= $row['jam_keluar']; ?></td>
                                        <td><?= $row['jam_kembali']; ?></td>
                                        <td><?= $row['ktgr']; ?></td>
                                        <td><?= $row['keterangan']; ?></td>
                                        <td>
                                            <?php
                                            $approvalStatus = $row['acc'];
                                            $kd = $row['kd'];

                                            if ($approvalStatus == 0) {
                                                ?>
                                                <a class="btn btn-warning" title="Menunggu ACC SDM">
                                                    <i class="fas fa-clock" aria-hidden="true"></i>
                                                </a>
                                                <?php
                                            } else if ($approvalStatus == 1) {
                                                ?>
                                                    <a class="btn btn-success" data-bs-toggle="modal"
                                                        data-bs-target="#acceptModalPimpinan-<?= $kd; ?>" title="Menunggu ACC Pimpinan">
                                                        <i class="fas fa-clock" aria-hidden="true"></i>
                                                    </a>
                                                    <div class="modal fade" id="acceptModalPimpinan-<?= $kd; ?>" tabindex="-1"
                                                        aria-labelledby="acceptModalPimpinanLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="acceptModalPimpinanLabel">Pimpinan
                                                                        Konfirmasi Izin (No
                                                                        Izin: <?= $row['noizin']; ?>) </h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    Apakah Anda ingin menerima izin ini?
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form action="code-surat.php" method="POST" style="display:inline;">
                                                                        <input type="hidden" name="kd" value="<?= $kd; ?>">
                                                                        <input type="hidden" name="acc" value="2">
                                                                        <input type="hidden" name="oleh"
                                                                            value="<?= $_SESSION['auth_user']['nama']; ?>">
                                                                        <button type="submit" name="update_acc"
                                                                            class="btn btn-primary">Ya,
                                                                            Terima</button>
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Tidak</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php
                                            } else {
                                                ?>
                                                    <a href="cetakizin.php?token=<?= $kd; ?>" target="_blank" class="btn btn-primary"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <td><?= $row['oleh']; ?></td>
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
    const now = new Date();
    const nowString = now.getFullYear() + '-' +
        (`0${now.getMonth() + 1}`).slice(-2) + '-' +
        (`0${now.getDate()}`).slice(-2) + 'T' +
        (`0${now.getHours()}`).slice(-2) + ':' +
        (`0${now.getMinutes()}`).slice(-2);

    document.getElementById('jam_keluar_tambah').value = nowString;
    document.getElementById('jam_kembali_tambah').value = nowString;

    $("#date_filter").change(function () {
        let selectedDate = $(this).val();
        window.location.href = "?date=" + selectedDate;
    });

    function calculateSelisihWaktu() {
        const modal = $(this).closest('.modal');
        const jamKeluar = modal.find('[id^="jam_keluar"]').val();
        const jamKembali = modal.find('[id^="jam_kembali"]').val();
        const selisihWaktuInput = modal.find('[id^="selisih_waktu"]');

        const keluarDate = new Date(jamKeluar);
        const kembaliDate = new Date(jamKembali);
        const selisihMilidetik = kembaliDate - keluarDate;

        if (isNaN(keluarDate.getTime()) || isNaN(kembaliDate.getTime())) {
            selisihWaktuInput.val('Waktu tidak valid');
            return;
        }

        if (selisihMilidetik < 0) {
            selisihWaktuInput.val('Jam kembali tidak boleh sebelum jam keluar');
            modal.find('[id^="jam_kembali"]').val('');
        } else if (selisihMilidetik === 0) {
            selisihWaktuInput.val('Jam keluar tidak boleh sama dengan jam kembali');
            modal.find('[id^="jam_kembali"]').val('');
        } else if (selisihMilidetik > 3 * 60 * 60 * 1000) {
            selisihWaktuInput.val('Selisih waktu tidak boleh lebih dari 3 jam');
            modal.find('[id^="jam_kembali"]').val('');
        } else {
            const selisihMenit = Math.floor(selisihMilidetik / 60000);
            const selisihJam = Math.floor(selisihMenit / 60);
            const sisaMenit = selisihMenit % 60;

            selisihWaktuInput.val(`${selisihJam} jam ${sisaMenit} menit`);
        }
    }

    $('[id^="jam_keluar"], [id^="jam_kembali"]').on('input', calculateSelisihWaktu);

    $('.modal').on('shown.bs.modal', function () {
        calculateSelisihWaktu();
        $('[id^="jam_keluar"], [id^="jam_kembali"]').trigger('input');
    });

    $('.oleh-dropdown-tambah').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#insertDataModal')
    });

    $(document).ready(function () {
        $('#tblizinkeluar').DataTable({
            "order": [],
            columnDefs: [
                { "defaultContent": "-", "targets": "_all" }
            ],
        });
    });
</script>