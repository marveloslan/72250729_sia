<?php
// edit.php -> Form ubah Mahasiswa (UPDATE)
require_once 'koneksi.php';
require_once 'fungsi.php';

$halaman = 'mahasiswa';
$judul   = 'Edit Mahasiswa';
$error   = '';

// Kunci data yang diubah (dari link ?nim=... atau input tersembunyi saat submit)
$target = $_GET['nim'] ?? $_POST['nim_lama'] ?? '';
if ($target === '') {
    header("Location: mahasiswa.php");
    exit;
}

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM MAHASISWA WHERE nim = ?");
$stmt->bind_param("s", $target);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    flash_set('danger', 'Data mahasiswa tidak ditemukan.');
    header("Location: mahasiswa.php");
    exit;
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['nama' => '', 'kota' => ''];
    foreach ($data as $f => $v) {
        $data[$f] = trim($_POST[$f] ?? '');
    }

    if (in_array('', $data, true)) {
        $error = 'Semua kolom wajib diisi.';
    } else {
        $stmt = $conn->prepare("UPDATE MAHASISWA SET nama = ?, kota = ? WHERE nim = ?");
        $params = array_merge(array_values($data), [$target]);
        $stmt->bind_param("sss", ...$params);

        if (eksekusi($stmt, $galat)) {
            $stmt->close();
            flash_set('success', 'Data mahasiswa berhasil diperbarui.');
            header("Location: mahasiswa.php");
            exit;
        }
        $error = pesan_galat($galat);
        $stmt->close();
    }
    $row = array_merge($row, $data); // tampilkan kembali isian terakhir
}
require 'layout_atas.php';
?>
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Mahasiswa</h5>
                        <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="post" class="col-md-6 px-0">
                            <input type="hidden" name="nim_lama" value="<?= e($target) ?>">

                            <div class="mb-3">
                                <label class="form-label">NIM</label>
                                <input type="text" class="form-control" value="<?= e($row['nim']) ?>" readonly>
                                <div class="form-text">NIM adalah kunci data dan tidak dapat diubah.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama" class="form-control" value="<?= e($row['nama']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kota</label>
                                <input type="text" name="kota" class="form-control" value="<?= e($row['kota']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                            <a href="mahasiswa.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
<?php require 'layout_bawah.php'; ?>