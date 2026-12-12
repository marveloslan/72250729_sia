<?php
// edit_dosen.php -> Form ubah Dosen (UPDATE)
require_once 'koneksi.php';
require_once 'fungsi.php';

$halaman = 'dosen';
$judul   = 'Edit Dosen';
$error   = '';

// Kunci data yang diubah (dari link ?nik=... atau input tersembunyi saat submit)
$target = $_GET['nik'] ?? $_POST['nik_lama'] ?? '';
if ($target === '') {
    header("Location: dosen.php");
    exit;
}

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM DOSEN WHERE nik = ?");
$stmt->bind_param("s", $target);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    flash_set('danger', 'Data dosen tidak ditemukan.');
    header("Location: dosen.php");
    exit;
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['namaDosen' => ''];
    foreach ($data as $f => $v) {
        $data[$f] = trim($_POST[$f] ?? '');
    }

    if (in_array('', $data, true)) {
        $error = 'Semua kolom wajib diisi.';
    } else {
        $stmt = $conn->prepare("UPDATE DOSEN SET namaDosen = ? WHERE nik = ?");
        $params = array_merge(array_values($data), [$target]);
        $stmt->bind_param("ss", ...$params);

        if (eksekusi($stmt, $galat)) {
            $stmt->close();
            flash_set('success', 'Data dosen berhasil diperbarui.');
            header("Location: dosen.php");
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
                        <h5 class="mb-0">Edit Dosen</h5>
                        <a href="dosen.php" class="btn btn-secondary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="post" class="col-md-6 px-0">
                            <input type="hidden" name="nik_lama" value="<?= e($target) ?>">

                            <div class="mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" class="form-control" value="<?= e($row['nik']) ?>" readonly>
                                <div class="form-text">NIK adalah kunci data dan tidak dapat diubah.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Dosen</label>
                                <input type="text" name="namaDosen" class="form-control" value="<?= e($row['namaDosen']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                            <a href="dosen.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
<?php require 'layout_bawah.php'; ?>