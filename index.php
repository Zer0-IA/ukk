<?php
// Memulai session.
session_start();

// Membuat data awal siswa (kosong).
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}

// Memproses form tambah siswa.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $m = $_POST['matematika'] ?? '';
    $b = $_POST['bahasa'] ?? '';
    $i = $_POST['ipa'] ?? '';

    // Memvalidasi data.
    if ($nama != '' && $m !== '' && $b !== '' && $i !== '' &&
        is_numeric($m) && is_numeric($b) && is_numeric($i) &&
        $m >= 0 && $m <= 100 && $b >= 0 && $b <= 100 &&
        $i >= 0 && $i <= 100) {

        // Membuat ID baru.
        $id = empty($_SESSION['siswa']) ? 1 :
              max(array_column($_SESSION['siswa'], 'id')) + 1;

        // Menyimpan data siswa.
        $_SESSION['siswa'][] = [
            'id'=>$id, 'nama'=>$nama,
            'matematika'=>(int)$m, 'bahasa'=>(int)$b, 'ipa'=>(int)$i
        ];
        $_SESSION['pesan'] = 'Data berhasil ditambahkan!';
    } else {
        $_SESSION['pesan'] = 'Data tidak valid! Periksa kembali input.';
    }

    // Kembali ke halaman utama.
    header('Location: index.php');
    exit;
}

// Mengambil data siswa.
$data = $_SESSION['siswa'];

// Menghitung rata-rata seluruh siswa.
$rata = array_map(fn($s) =>
    ($s['matematika'] + $s['bahasa'] + $s['ipa']) / 3, $data);

// Menghitung nilai tertinggi dan terendah.
$tertinggi = count($rata) ? max($rata) : 0;
$terendah = count($rata) ? min($rata) : 0;

// Fungsi keamanan output.
function aman($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengolahan Nilai Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header aplikasi -->
    <div class="header">
        <img src="img/logo.png" alt="Logo Sekolah" class="logo">
        <h3>Aplikasi Pengolahan Nilai Ujian</h3>
        <p>SMK Negeri 1 Tengaran</p>
        <p>Jl. Darun Najah, Tengaran</p>
    </div>
    <div class="garis">
    <div class="garis-tebal"></div>
    <div class="garis-tipis"></div>
    </div>

    <!-- Form input siswa -->
    <div class="form-container">
        <form method="POST">
            <label>Nama Siswa</label>
            <input type="text" name="nama" required>

            <label>Nilai Matematika</label>
            <input type="number" name="matematika" min="0" max="100" required>

            <label>Nilai Bahasa</label>
            <input type="number" name="bahasa" min="0" max="100" required>

            <label>Nilai IPA</label>
            <input type="number" name="ipa" min="0" max="100" required>

            <button type="submit">Tambah Data</button>
        </form>

        <!-- Pesan proses data -->
        <?php if (isset($_SESSION['pesan'])): ?>
            <p class="pesan"><?= aman($_SESSION['pesan']) ?></p>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>
    </div>

    <!-- Statistik nilai -->
    <div class="statistik">
        <p>Nilai Tertinggi: <b><?= number_format($tertinggi,2) ?></b></p>
        <p>Nilai Terendah: <b><?= number_format($terendah,2) ?></b></p>
    </div>

    <!-- Tabel daftar siswa -->
    <h3>Daftar Nilai Siswa</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Nama</th><th>Matematika</th>
                    <th>Bahasa</th><th>IPA</th><th>Rata-rata</th>
                    <th>Keterangan</th><th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $no => $s): ?>
                    <?php
                    $total = $s['matematika'] + $s['bahasa'] + $s['ipa'];
                    $nilai = $total / 3;
                    $status = $nilai >= 70 ? 'Lulus' : 'Tidak Lulus';
                    ?>
                    <tr>
                        <td><?= $no+1 ?></td>
                        <td><?= aman($s['nama']) ?></td>
                        <td><?= $s['matematika'] ?></td>
                        <td><?= $s['bahasa'] ?></td>
                        <td><?= $s['ipa'] ?></td>
                        <td><?= number_format($nilai,2) ?></td>
                        <td class="<?= $status == 'Lulus' ? 'lulus' : 'tidak-lulus' ?>">
                            <?= $status ?>
                        </td>
                        <td><a href="detail.php?id=<?= $s['id'] ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($data)): ?>
                    <tr><td colspan="8">Belum ada data siswa.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>