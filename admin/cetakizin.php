<?php
require ('../fpdf/fpdf.php');
include ('config/dbcon.php');
require ('../phpqrcode/qrlib.php');

class PDF extends FPDF
{

    // Page header
    function Header()
    {
        $this->Ln(3);
        $this->Image('assets/img/PT-PG-Rajawali-I.png', 10, 6, 60);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, '', 0, 1, 'C');
        $this->SetFont('Times', 'B', 14);
        $this->Cell(0, 10, 'SURAT IZIN MENINGGALKAN TEMPAT KERJA', 0, 1, 'C');
        $this->SetX(50);
        $this->SetLineWidth(0.7);
        $this->Line(92, $this->GetY() - 3, 205, $this->GetY() - 3);
        $this->Ln(10);
    }

    function IsiSurat($data, $qrCodeBase64, $namaKaryawan, $namaKasie)
    {
        $this->SetFont('Times', '', 12);
        $this->SetX(35);
        foreach ($data as $key => $value) {
            $this->SetX(35);
            $this->Cell(50, 7, $key, 0);
            $this->Cell(0, 7, ': ' . $value, 0, 1);
        }

        $this->Ln(10);
        $this->Cell(0, 10, 'Krebet, ' . date('d/m/Y'), 0, 1, 'C');
        $this->Ln(5);
        $this->SetX(25);

        $titles = ['Karyawan', 'Kasie', 'Security (Keluar)', 'Security (Kembali)'];
        foreach ($titles as $title) {
            $this->Cell(45, 10, $title, 0, 0, 'C');
            $this->SetX($this->GetX() + 10); // Extra space
        }
        $this->Ln(30);
        $this->SetX(25);
        for ($i = 0; $i < 4; $i++) {
            $this->Cell(45, 10, '________________', 0, 0, 'C');
            $this->SetX($this->GetX() + 10); // Extra space
        }

        $this->Ln(10);
        $qrCodeSize = 20; // QR Code size

        $positions = [
            ['x' => 37.5, 'y' => 177, 'name' => $namaKaryawan],  // Example Y position
            ['x' => 92.5, 'y' => 177, 'name' => $namaKasie],    // Example Y position
        ];

        foreach ($positions as $pos) {
            $this->SetXY($pos['x'], $pos['y']);
            $qrCodeY = $pos['y'] - 29;  // Adjust this value as needed
            $this->Image('data:image/png;base64,' . $qrCodeBase64, $pos['x'], $qrCodeY, $qrCodeSize, $qrCodeSize, 'PNG');
            $this->SetY($qrCodeY + $qrCodeSize);
            $this->SetX($pos['x']);
            $this->Cell($qrCodeSize, 8, $pos['name'], 0, 1, 'C');
        }
    }
}

// Fungsi untuk menghitung total jam
function calculateTotalHours($startTime, $endTime)
{
    $start = new DateTime($startTime);
    $end = new DateTime($endTime);
    $interval = $start->diff($end);
    return "{$interval->h} Jam {$interval->i} Menit";
}

function getBaseUrl()
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $dir = dirname($_SERVER['PHP_SELF']);
    return rtrim("$protocol://$host$dir", '/');
}

// Retrieve data from database
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $query = "SELECT 
                izin.kd, izin.noizin, izin.nomaster, izin.jam_keluar, 
                izin.jam_kembali, izin.ktgr, izin.keterangan, izin.acc, izin.oleh, 
                karyawan.nip, karyawan.nama, karyawan.bagian, karyawan.status, karyawan.seksi
              FROM tblizinkeluar izin
              JOIN tbmstrkaryawan karyawan ON izin.nomaster = karyawan.nomaster
              WHERE izin.kd = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ($row['acc'] == 0) {
            http_response_code(403);
            die("Access denied!");
        }

        $totalJam = calculateTotalHours($row['jam_keluar'], $row['jam_kembali']);
        $data = [
            'No. Izin' => $row['noizin'],
            'Nama' => $row['nama'],
            'NIK' => $row['nip'],
            'Status' => $row['status'],
            'Bagian / Seksi' => $row['bagian'] . ' / ' . $row['seksi'],
            'Kategori' => $row['ktgr'],
            'Keperluan' => $row['keterangan'],
            'Jam Keluar' => $row['jam_keluar'],
            'Jam Kembali' => $row['jam_kembali'],
            'Total Jam' => $totalJam
        ];
        
        function abbreviateName($name)
        {
            if (strlen($name) > 24) {
                $parts = explode(' ', $name);
                if (count($parts) > 1) {
                    $lastWord = array_pop($parts);
                    $abbreviatedLastWord = substr($lastWord, 0, 1) . '.';
                    $name = implode(' ', $parts) . ' ' . $abbreviatedLastWord;
                }
            }
            return $name;
        }

        $namaKaryawan = abbreviateName($row['nama']);
        $namaKasie = abbreviateName($row['oleh']);

        $pdfUrl = getBaseUrl() . '/acc-page.php?token=' . $token;
        ob_start();
        QRcode::png($pdfUrl, null, 'L', 5, 2);
        $imageString = base64_encode(ob_get_contents());
        ob_end_clean();

        $pdf = new PDF();
        $pdf->SetTitle('Surat Izin Meninggalkan Tempat Kerja');
        $pdf->AliasNbPages();
        $pdf->AddPage('L');
        $pdf->IsiSurat($data, $imageString, $namaKaryawan, $namaKasie);

        $pdf->Output('I', 'Surat Izin Meninggalkan Tempat Kerja.pdf');
    } else {
        echo "No record found!";
    }
    $stmt->close();
} else {
    echo "No ID provided!";
}
?>