<?php
session_start();
if (!isset($_SESSION['dataSiswa'])) {
    $_SESSION['dataSiswa'] = [];
}
$error = "";
if (isset($_POST['tambah_data'])) {
    $nama = trim($_POST['nama'] ?? "");
    $matematika = $_POST['matematika'] ?? "";
    $bahasa = $_POST['bahasa'] ?? "";
    $ipa = $_POST['ipa'] ?? "";
    if ($nama === "") {
        $error = "Nama siswa harus diisi.";
    } elseif (
        !is_numeric($matematika) ||
        !is_numeric($bahasa) ||
        !is_numeric($ipa) ||
        $matematika < 0 || $matematika > 100 ||
        $bahasa < 0 || $bahasa > 100 ||
        $ipa < 0 || $ipa > 100
    ) {
        $error = "Nilai harus berupa angka antara 0 sampai 100.";
    } else {
        $_SESSION['dataSiswa'][] = [
            "nama" => $nama,
            "matematika" => (float) $matematika,
            "bahasa" => (float) $bahasa,
            "ipa" => (float) $ipa
        ];
        header("Location: index.php");
        exit;
    }
}
$semuaRataRata = [];
foreach ($_SESSION['dataSiswa'] as $siswa) {
    $total = $siswa['matematika'] + $siswa['bahasa'] + $siswa['ipa'];
    $rataRata = $total / 3;
    $semuaRataRata[] = $rataRata;
}
$nilaiTertinggi = count($semuaRataRata) > 0 ? max($semuaRataRata) : 0;
$nilaiTerendah = count($semuaRataRata) > 0 ? min($semuaRataRata) : 0;
$jumlahSiswa = count($_SESSION['dataSiswa']);
$nilaiTertinggiSiswa = null;
$nilaiTerendahSiswa = null;
foreach ($_SESSION['dataSiswa'] as $siswa) {
    $total = $siswa['matematika'] + $siswa['bahasa'] + $siswa['ipa'];
    $rataRata = $total / 3;
    if (
        $nilaiTertinggiSiswa === null ||
        $rataRata > $nilaiTertinggiSiswa['rataRata']
    ) {
        $nilaiTertinggiSiswa = [
            "nama" => $siswa['nama'],
            "rataRata" => $rataRata
        ];
    }
    if (
        $nilaiTerendahSiswa === null ||
        $rataRata < $nilaiTerendahSiswa['rataRata']
    ) {
        $nilaiTerendahSiswa = [
            "nama" => $siswa['nama'],
            "rataRata" => $rataRata
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengolahan Nilai Ujian</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <!-- Header Sekolah -->
        <header class="school-header">
            <img src="assets/logo.png" alt="Logo Sekolah" class="school-logo">
            <h1>Aplikasi Pengolahan Nilai Ujian</h1>
            <h1>SMK Negeri 1 Tengaran</h1>
            <p>JL. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang</p>
        </header>
        <hr class="thick-line">
        <hr class="header-line">
        <!-- Form Tambah Data Siswa -->
        <section class="form-section">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama">Nama Siswa</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama siswa" required>
                </div>
                <div class="form-group">
                    <label for="matematika">Nilai Matematika</label>
                    <input type="number" id="matematika" name="matematika" min="0" max="100" placeholder="Masukkan nilai Matematika" required>
                </div>
                <div class="form-group">
                    <label for="bahasa">Nilai Bahasa</label>
                    <input type="number" id="bahasa" name="bahasa" min="0" max="100" placeholder="Masukkan nilai Bahasa" required>
                </div>
                <div class="form-group">
                    <label for="ipa">Nilai IPA</label>
                    <input type="number" id="ipa" name="ipa" min="0" max="100" placeholder="Masukkan nilai IPA" required>
                </div>
                <button type="submit" name="tambah_data" class="btn-submit">Tambah Data</button>
            </form>
            <?php if ($error !== ""): ?>
                <p class="error-message"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
        </section>
        <!-- Tabel Daftar Nilai Siswa -->
        <section class="table-section">
            <h2>Daftar Nilai Siswa</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Matematika</th>
                            <th>Bahasa</th>
                            <th>IPA</th>
                            <th>Rata-rata</th>
                            <th>Keterangan</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['dataSiswa'] as $index => $siswa): ?>
                            <?php
                            $total = $siswa['matematika'] + $siswa['bahasa'] + $siswa['ipa'];
                            $rataRata = $total / 3;
                            $keterangan = ($rataRata >= 70) ? "Lulus" : "Tidak Lulus";
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="student-name"><?= htmlspecialchars($siswa['nama']) ?></td>
                                <td><?= $siswa['matematika'] ?></td>
                                <td><?= $siswa['bahasa'] ?></td>
                                <td><?= $siswa['ipa'] ?></td>
                                <td><?= number_format($rataRata, 2, ',', '.') ?></td>
                                <td class="<?= ($keterangan == 'Lulus') ? 'status-pass' : 'status-fail' ?>"><?= $keterangan ?></td>
                                <td><a href="detail.php?index=<?= $index ?>" class="detail-link">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <!-- Rekapitulasi Nilai Tertinggi dan Terendah -->
        <section class="summary-section">
            <h2>Rekapitulasi Nilai Siswa</h2>
            <div class="summary-container">
                <!-- Nilai Tertinggi -->
                <div class="summary-card highest">
                    <div class="summary-icon">↑</div>
                    <div class="summary-content">
                        <h3>Nilai Tertinggi</h3>
                        <?php if ($nilaiTertinggiSiswa !== null): ?>
                            <p class="summary-name"><?= htmlspecialchars($nilaiTertinggiSiswa['nama']) ?></p>
                            <p class="summary-score"><?= number_format($nilaiTertinggiSiswa['rataRata'], 2, ',', '.') ?></p>
                        <?php else: ?>
                            <p class="empty-summary">Belum ada data siswa</p>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Nilai Terendah -->
                <div class="summary-card lowest">
                    <div class="summary-icon">↓</div>
                    <div class="summary-content">
                        <h3>Nilai Terendah</h3>
                        <?php if ($nilaiTerendahSiswa !== null): ?>
                            <p class="summary-name"><?= htmlspecialchars($nilaiTerendahSiswa['nama']) ?></p>
                            <p class="summary-score"><?= number_format($nilaiTerendahSiswa['rataRata'], 2, ',', '.') ?></p>
                        <?php else: ?>
                            <p class="empty-summary">Belum ada data siswa</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>