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
                                                <label for="nip-dropdown-tambah" class="col-form-label">NIP:</label>
                                                <select name="nip-dropdown-tambah"
                                                    class="form-select nip-dropdown-tambah"
                                                    data-nama-id="nip-dropdown-tambah" data-placeholder="Pilih"
                                                    required>
                                                    <?php
                                                    $nip_query = "SELECT * FROM tbmstrkaryawan";
                                                    $nip_query_run = mysqli_query($con, $nip_query);

                                                    while ($nip_row = mysqli_fetch_assoc($nip_query_run)) {
                                                        ?>
                                                        <option value="<?= $nip_row['nomaster']; ?>">
                                                            <?= $nip_row['nip']; ?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nama-dropdown-tambah" class="col-form-label">Nama:</label>
                                                <select name="nama-dropdown-tambah"
                                                    class="form-select nama-dropdown-tambah"
                                                    data-nama-id="nama-dropdown-tambah" data-placeholder="Pilih"
                                                    required>
                                                    <?php
                                                    $nama_query = "SELECT * FROM tbmstrkaryawan ORDER BY bagian, seksi, nama";
                                                    $nama_query_run = mysqli_query($con, $nama_query);

                                                    while ($nama_row = mysqli_fetch_assoc($nama_query_run)) {
                                                        ?>
                                                        <option value="<?= $nama_row['nomaster']; ?>"
                                                            data-bagian="<?= $nama_row['bagian']; ?>">
                                                            <?= $nama_row['nama'] . " / " . $nama_row['bagian'] . " / " . $nama_row['seksi']; ?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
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
                                                <label for="oleh-dropdown-tambah" class="col-form-label">Oleh:</label>
                                                <select name="oleh-dropdown-tambah"
                                                    class="form-select oleh-dropdown-tambah"
                                                    data-oleh-id="oleh-dropdown-tambah" data-placeholder="Pilih"
                                                    required>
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
                        <div class="col text-end">
                            <a href="eksporlaporan.php?date=<?= isset($_GET['date']) ? $_GET['date'] : date('Y-m-d') ?>"
                                class="btn btn-primary">
                                <i class="fas fa-download"></i> Ekspor
                            </a>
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
                                <th>Edit</th>
                                <th>Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

                            $query = "SELECT ti.kd, ti.noizin, ti.nomaster, tk.nip, ti.jam_keluar, ti.jam_kembali, ti.acc, ti.ktgr, ti.keterangan, ti.oleh, tk.nomaster, tk.nama, tk.bagian, tk.status, tk.seksi
                                        FROM tblizinkeluar ti 
                                        JOIN tbmstrkaryawan tk ON ti.nomaster = tk.nomaster WHERE DATE(ti.jam_keluar) = '$date'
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
                                                <a class="btn btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#acceptModalSDM-<?= $kd; ?>" title="Menunggu ACC SDM">
                                                    <i class="fas fa-clock" aria-hidden="true"></i>
                                                </a>
                                                <div class="modal fade" id="acceptModalSDM-<?= $kd; ?>" tabindex="-1"
                                                    aria-labelledby="acceptModalSDMLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="acceptModalSDMLabel">SDM Konfirmasi Izin
                                                                    (No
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
                                                                    <input type="hidden" name="acc" value="1">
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
                                            } else if ($approvalStatus == 1) {
                                                ?>
                                                    <a class="btn btn-success" title="Menunggu ACC Pimpinan">
                                                        <i class="fas fa-clock" aria-hidden="true"></i>
                                                    </a>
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
                                        <td>
                                            <?php if ($row['acc'] == 0): ?>
                                                <a class="btn btn-primary text-light" data-bs-toggle="modal"
                                                    data-bs-target="#editDataModal-<?= $row['kd']; ?>" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <div class="modal fade" id="editDataModal-<?= $row['kd']; ?>" tabindex="-1"
                                                    aria-labelledby="editDataModalLabel-<?= $row['kd']; ?>" aria-hidden="true"
                                                    data-bs-backdrop="static">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editDataModalLabel-<?= $row['kd']; ?>">
                                                                    Ubah Data (No Izin: <?= $row['noizin']; ?>)</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="code-surat.php" method="post">
                                                                    <input type="hidden" name="kd" value="<?= $row['kd']; ?>">
                                                                    <div class="row g-3">
                                                                        <div class="col-md-6">
                                                                            <label for="nip-dropdown-edit"
                                                                                class="col-form-label">NIP:</label>
                                                                            <select name="nip-dropdown-edit"
                                                                                class="form-select nip-dropdown-edit"
                                                                                data-nama-id="nip-dropdown-edit"
                                                                                data-placeholder="Pilih" required>
                                                                                <?php
                                                                                $nip_query = "SELECT * FROM tbmstrkaryawan";
                                                                                $nip_query_run = mysqli_query($con, $nip_query);

                                                                                while ($nip_row = mysqli_fetch_assoc($nip_query_run)) {
                                                                                    $selected = ($row['nomaster'] == $nip_row['nomaster']) ? "selected" : "";
                                                                                    ?>
                                                                                    <option value="<?= $nip_row['nomaster']; ?>"
                                                                                        <?= $selected; ?>><?= $nip_row['nip']; ?>
                                                                                    </option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="nama-dropdown-edit"
                                                                                class="col-form-label">Nama:</label>
                                                                            <select name="nama-dropdown-edit"
                                                                                class="form-select nama-dropdown-edit"
                                                                                data-nama-id="nama-dropdown-edit"
                                                                                data-placeholder="Pilih" required>
                                                                                <?php
                                                                                $nama_query = "SELECT * FROM tbmstrkaryawan ORDER BY bagian, seksi, nama";
                                                                                $nama_query_run = mysqli_query($con, $nama_query);

                                                                                while ($nama_row = mysqli_fetch_assoc($nama_query_run)) {
                                                                                    $selected = ($row['nomaster'] == $nama_row['nomaster']) ? "selected" : "";
                                                                                    ?>
                                                                                    <option value="<?= $nama_row['nomaster']; ?>"
                                                                                        data-bagian="<?= $nama_row['bagian']; ?>"
                                                                                        data-oleh="<?= $row['oleh']; ?>">
                                                                                        <?= $nama_row['nama'] . " / " . $nama_row['bagian'] . " / " . $nama_row['seksi']; ?>
                                                                                    </option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-6">
                                                                            <label for="jam_keluar_edit" class="col-form-label">Jam
                                                                                Keluar:</label>
                                                                            <input type="datetime-local" id="jam_keluar_edit"
                                                                                name="jam_keluar_edit"
                                                                                value="<?= date('Y-m-d\TH:i', strtotime($row['jam_keluar'])); ?>"
                                                                                class="form-control">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="jam_kembali_edit" class="col-form-label">Jam
                                                                                Kembali:</label>
                                                                            <input type="datetime-local" id="jam_kembali_edit"
                                                                                name="jam_kembali_edit"
                                                                                value="<?= date('Y-m-d\TH:i', strtotime($row['jam_kembali'])); ?>"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-12">
                                                                            <label for="selisih_waktu"
                                                                                class="col-form-label">Selisih Waktu:</label>
                                                                            <input type="text" id="selisih_waktu"
                                                                                name="selisih_waktu" class="form-control" required
                                                                                disabled readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-12">
                                                                            <label for="ktgr"
                                                                                class="col-form-label">Kategori:</label>
                                                                            <select class="form-select" id="ktgr" name="ktgr"
                                                                                class="form-control">
                                                                                <option value="" disabled selected>Pilih Kategori
                                                                                </option>
                                                                                <option value="Dinas keluar"
                                                                                    <?= ($row['ktgr'] == 'Dinas keluar') ? 'selected' : ''; ?>>Dinas keluar</option>
                                                                                <option value="Keperluan kantor"
                                                                                    <?= ($row['ktgr'] == 'Keperluan kantor') ? 'selected' : ''; ?>>Keperluan kantor</option>
                                                                                <option value="Keperluan pribadi"
                                                                                    <?= ($row['ktgr'] == 'Keperluan pribadi') ? 'selected' : ''; ?>>Keperluan pribadi</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-12">
                                                                            <label for="keterangan"
                                                                                class="col-form-label">Keterangan:</label>
                                                                            <input type="text" id="keterangan" name="keterangan"
                                                                                value="<?= $row['keterangan']; ?>"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-12">
                                                                            <input type="hidden" name="acc" value="0">
                                                                            <label for="oleh-dropdown-edit"
                                                                                class="col-form-label">Oleh:</label>
                                                                            <select name="oleh-dropdown-edit"
                                                                                class="form-select oleh-dropdown-edit"
                                                                                data-oleh-id="oleh-dropdown-edit"
                                                                                data-placeholder="Pilih" required>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="text-end pt-2">
                                                                        <button type="submit" name="update"
                                                                            class="btn btn-primary">Simpan</button>
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Tutup</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?php elseif ($row['acc'] == 1 || $row['acc'] == 2): ?>
                                                <button type="button" class="btn btn-secondary text-light"
                                                    title="Tidak dapat diedit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form method="POST" action="code-surat.php">
                                                <input type="hidden" name="delete_id" value="<?= $row['kd']; ?>">
                                                <?php if ($row['acc'] == 0): ?>
                                                    <button type="button" class="btn btn-danger text-light" data-bs-toggle="modal"
                                                        data-bs-target="#deleteDataModal-<?= $row['kd']; ?>" title="Hapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>

                                                    <div class="modal fade" id="deleteDataModal-<?= $row['kd']; ?>" tabindex="-1"
                                                        aria-labelledby="deleteDataModalLabel-<?= $row['kd']; ?>"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="deleteDataModalLabel-<?= $row['kd']; ?>">
                                                                        Konfirmasi Penghapusan (No Izin: <?= $row['noizin']; ?>)
                                                                    </h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Apakah kamu yakin ingin menghapusnya?</p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Tutup</button>
                                                                    <button type="submit" name="delete"
                                                                        class="btn btn-danger">Hapus</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php elseif ($row['acc'] == 1 || $row['acc'] == 2): ?>
                                                    <button type="button" class="btn btn-secondary text-light"
                                                        title="Tidak dapat dihapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </td>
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

    $('.nip-dropdown-tambah, .nama-dropdown-tambah, .oleh-dropdown-tambah').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#insertDataModal')
    });

    let bagianTambah = $('.nama-dropdown-tambah').find(':selected').data('bagian');
    updateOlehTambahDropdown(bagianTambah);

    let nipDropdown = $('.nip-dropdown-tambah');
    let namaDropdown = $('.nama-dropdown-tambah');
    namaDropdown.val(nipDropdown.val()).trigger('change.select2');

    $('.nip-dropdown-tambah, .nama-dropdown-tambah').on('change', function () {
        let changedDropdown = $(this);
        let targetDropdown = changedDropdown.hasClass('nip-dropdown-tambah') ? $('.nama-dropdown-tambah') : $('.nip-dropdown-tambah');
        targetDropdown.val(changedDropdown.val()).trigger('change.select2');

        let bagian = $(this).find(':selected').data('bagian');
        updateOlehTambahDropdown(bagian);
    });

    function updateOlehTambahDropdown(bagian) {
        $.ajax({
            url: 'code-surat-auto.php',
            type: 'POST',
            data: { oleh_auto: bagian },
            success: function (data) {
                let options = JSON.parse(data);
                $('.oleh-dropdown-tambah').empty();
                $.each(options, function (index, value) {
                    $('.oleh-dropdown-tambah').append('<option value="' + value + '">' + value + '</option>');
                });
                $('.oleh-dropdown-edit').trigger('change.select2');
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: ", status, error);
            }
        });
    }

    $('[id^="editDataModal-"]').each(function () {
        let modalId = $(this).attr('id');
        $(`#${modalId} .nip-dropdown-edit, #${modalId} .nama-dropdown-edit, #${modalId} .oleh-dropdown-edit`).select2({
            theme: 'bootstrap-5',
            dropdownParent: $(this)
        });

        let nipDropdown = $(`#${modalId} .nip-dropdown-edit`);
        let namaDropdown = $(`#${modalId} .nama-dropdown-edit`);
        namaDropdown.val(nipDropdown.val()).trigger('change.select2');

        $(`#${modalId} .nip-dropdown-edit, #${modalId} .nama-dropdown-edit`).on('change', function () {
            let changedDropdown = $(this);
            let targetDropdown = changedDropdown.hasClass('nip-dropdown-edit') ? $(`#${modalId} .nama-dropdown-edit`) : $(`#${modalId} .nip-dropdown-edit`);
            targetDropdown.val(changedDropdown.val()).trigger('change.select2');

            let bagian = $(this).find(':selected').data('bagian');
            let oleh = $(this).find(':selected').data('oleh');
            updateOlehEditDropdown(bagian, oleh);
        });
    });

    let bagianEdit = $('.nama-dropdown-edit').find(':selected').data('bagian');
    let olehEdit = $('.nama-dropdown-edit').find(':selected').data('oleh');
    updateOlehEditDropdown(bagianEdit, olehEdit);

    function updateOlehEditDropdown(bagian, oleh) {
        $.ajax({
            url: 'code-surat-auto.php',
            type: 'POST',
            data: { oleh_auto: bagian },
            success: function (data) {
                let options = JSON.parse(data);
                $('.oleh-dropdown-edit').empty();
                $.each(options, function (index, value) {
                    let isSelected = (value === oleh) ? 'selected' : '';
                    $('.oleh-dropdown-edit').append('<option value="' + value + '" ' + isSelected + '>' + value + '</option>');
                });
                $('.oleh-dropdown-edit').trigger('change.select2');
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: ", status, error);
            }
        });
    }

    $(document).ready(function () {
        $('#tblizinkeluar').DataTable({
            "order": [],
            columnDefs: [
                { "defaultContent": "-", "targets": "_all" }
            ],
        });
    });
</script>