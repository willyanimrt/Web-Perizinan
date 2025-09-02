<?php
require_once 'config/dbcon.php';

function getParam($key, $default = null) {
    return isset($_GET[$key])? htmlspecialchars($_GET[$key]) : $default;
}

function fetchSuratData($con, $token) {
    $stmt = $con->prepare("SELECT * FROM tblizinkeluar WHERE kd =?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

$token = getParam('token');
if (!$token) {
    http_response_code(400);
    die("Token ID is required!");
}

$suratData = fetchSuratData($con, $token);
if (!$suratData) {
    http_response_code(404);
    die("Token record not found!");
}

if ($suratData['acc'] == 0) {
    http_response_code(403);
    die("Access denied!");
}

$memoInfo = [
    "Nomor Surat" => $suratData['noizin'],
    "Tanggal Diterima" => (new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE, 'Asia/Jakarta', IntlDateFormatter::GREGORIAN))->format(strtotime($suratData['tgl_acc'])),
    "Pemeriksa" => $suratData['oleh'],
    "Penandatangan" => $suratData['oleh'],
    "Perihal" => $suratData['ktgr']
];

$logoPath = "assets/img/PT-PG-Rajawali-I.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perizinan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       .logo {
            max-width: 300px;
            height: auto;
            margin-bottom: 10px;
        }

        @media (max-width: 575.98px) {
           .logo {
                max-width: 200px;
            }
        }

       .card-body {
            padding: 2rem;
        }

       .card {
            margin: 2rem 0;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-3 mt-sm-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="text-center mb-2">
                            <img src="<?php echo $logoPath?>" alt="Rajawali Logo" class="img-fluid logo">
                        </div>

                        <p class="text-success text-center mb-4">Tanda tangan berhasil teridentifikasi!</p>

                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white text-center py-3">
                                Informasi Perizinan
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <?php foreach ($memoInfo as $key => $value):?>
                                                <tr>
                                                    <th class="text-start py-3 px-4"><?= $key?></th>
                                                    <td class="text-start py-3 px-4"><?= $value?></td>
                                                </tr>
                                            <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>