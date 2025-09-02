<?php
require '../vendor/autoload.php'; // Make sure to include the Composer autoload file

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include('authentication.php');

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$query = "SELECT ti.kd, ti.noizin, ti.nomaster, tk.nip, tk.nama, ti.jam_keluar, ti.jam_kembali, ti.acc, ti.ktgr, ti.keterangan, ti.oleh, ti.tgl_acc, tk.nomaster, tk.bagian, tk.status, tk.seksi 
FROM tblizinkeluar ti 
JOIN tbmstrkaryawan tk ON ti.nomaster = tk.nomaster 
WHERE DATE(ti.jam_keluar) = '$date' AND ti.acc = 1
ORDER BY ti.noizin";

$result = mysqli_query($con, $query);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = array(
        $row['noizin'],
        $row['nip'],
        $row['nama'],
        $row['bagian'],
        $row['status'],
        $row['seksi'],
        $row['jam_keluar'],
        $row['jam_kembali'],
        $row['ktgr'],
        $row['keterangan'],
        $row['acc'],
        $row['tgl_acc'],
        $row['oleh']
    );
}

mysqli_close($con);

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set the headers
$headers = ['No.Izin', 'NIP', 'Nama', 'Bagian', 'Status', 'Seksi', 'Jam Keluar', 'Jam Kembali', 'Kategori', 'Keterangan', 'ACC', 'Tanggal Diterima', 'Oleh'];
$sheet->fromArray($headers, NULL, 'A1');

// Populate the data
$sheet->fromArray($data, NULL, 'A2');

// Style the header row
$headerStyle = [
    'font' => [
        'bold' => true,
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ],
];
$sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

// Apply borders to all cells
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A1:M' . (count($data) + 1))->applyFromArray($styleArray);

// Set column widths
$columnWidths = [
    'A' => 15, // No.Izin
    'B' => 15, // NIP
    'C' => 30, // Nama
    'D' => 20, // Bagian
    'E' => 15, // Status
    'F' => 20, // Seksi
    'G' => 20, // Jam Keluar
    'H' => 20, // Jam Kembali
    'I' => 20, // Kategori
    'J' => 30, // Keterangan
    'K' => 10, // ACC
    'L' => 20, // Tanggal Diterima
    'M' => 30  // Oleh
];

foreach ($columnWidths as $column => $width) {
    $sheet->getColumnDimension($column)->setWidth($width);
}

// Write the file to the output
$writer = new Xlsx($spreadsheet);
$filename = "Rekapitulasi Surat Izin ($date).xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
?>
