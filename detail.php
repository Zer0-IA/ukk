<?php
// Memulai session.
session_start();

// Memeriksa ID siswa.
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Mencari data siswa.
$id = (int)$_GET['id'];
$siswa = null;

foreach ($_SESSION['siswa'] ?? [] as $s) {
    if ($s['id'] == $id) {
        $siswa = $s;
        break;
    }
}

// Kembali jika data tidak ditemukan.
if (!$siswa) {
    header('Location: index.php');
    exit;
}

// Menghitung total dan rata-rata.
$total = $siswa['matematika'] + $siswa['bahasa'] + $siswa['ipa'];
$rata = $total / 3;

// Menentukan kelulusan.
$status = $rata >= 70 ? 'Lulus' : 'Tidak Lulus';

// Mengamankan output.
function aman($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nilai Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-detail">

    <!-- Judul detail -->
    <h3>Detail Nilai Siswa</h3>

    <!-- Identitas siswa -->
    <p>Nama Siswa: <b><?= aman($siswa['nama']) ?></b></p>

    <!-- Tabel detail nilai -->
    <div class="table-container">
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
                    <td><?= aman($siswa['nama']) ?></td>
                    <td><?= $siswa['matematika'] ?></td>
                    <td><?= $siswa['bahasa'] ?></td>
                    <td><?= $siswa['ipa'] ?></td>
                    <td><?= $total ?></td>
                    <td><?= number_format($rata,2) ?></td>
                    <td class="<?= $status == 'Lulus' ? 'lulus' : 'tidak-lulus' ?>">
                        <?= $status ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Tombol kembali -->
    <a href="index.php" class="kembali">Kembali</a>

</body>
</html>