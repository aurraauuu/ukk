<?php
session_start();
$dataSiswa = $_SESSION["dataSiswa"] ?? [];
$index = isset($_GET["index"]) ? (int) $_GET["index"] : -1;
if (!isset($dataSiswa[$index])) {
    header("Location: index.php");
    exit;
}
$siswa = $dataSiswa[$index];
$matematika = (float) $siswa["matematika"];
$bahasa = (float) $siswa["bahasa"];
$ipa = (float) $siswa["ipa"];
$total = $matematika + $bahasa + $ipa;
$rataRata = $total / 3;
$keterangan = $rataRata >= 70 ? "Lulus" : "Tidak Lulus";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nilai Siswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container detail-page">
        <h1>Detail Nilai Siswa</h1>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Matematika</th>
                        <th>Bahasa</th>
                        <th>IPA</th>
                        <th>Total</th>
                        <th>Rata-rata</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= htmlspecialchars($siswa["nama"]) ?></td>
                        <td><?= $matematika ?></td>
                        <td><?= $bahasa ?></td>
                        <td><?= $ipa ?></td>
                        <td><?= $total ?></td>
                        <td><?= number_format($rataRata, 2, ",", ".") ?></td>
                        <td class="<?= ($keterangan == 'Lulus') ? 'status-pass' : 'status-fail' ?>"><?= $keterangan ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="back-link">
            <a href="index.php">Kembali ke Daftar Nilai</a>
        </p>
    </main>
</body>
</html>