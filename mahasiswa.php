<?php
// mahasiswa.php -> Daftar Mahasiswa dengan link ke tambah.php, edit.php, dan hapus.php
session_start();

// Pesan sukses/gagal dari edit.php (disimpan di $_SESSION['flash'])
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.dataTables.min.css">
  </head>
  <body>

    <div class="container-fluid">
        <div>
            <div class="col-md-12 bg-primary py-4"></div>
        </div>

        <div class="row">
            <div class="col-md-2 min-vh-100 border">
                <div class="d-flex align-items-start mt-4">
                    <div class="nav flex-column nav-pills me-3">
                        <a class="nav-link" href="index.php">Home</a>
                        <a class="nav-link active" href="mahasiswa.php">Mahasiswa</a>
                        <a class="nav-link" href="dosen.php">Dosen</a>
                        <a class="nav-link" href="matakuliah.php">Mata Kuliah</a>
                        <a class="nav-link" href="jadwal.php">Jadwal</a>
                        <a class="nav-link disabled" href="#">Krs/Khs</a>
                    </div>
                </div>
            </div>


            <div class="col-md-10 min-vh-100 border">
                <?php if ($flash): ?>
                    <div class="alert alert-<?= htmlspecialchars($flash[0]) ?> alert-dismissible fade show mt-4 mb-0" role="alert">
                        <?= htmlspecialchars($flash[1]) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card mt-4">
                    <div class="card-header">
                        <a href="tambah.php" class="btn btn-primary">[+] Mahasiswa</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="display">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Kota</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                require_once "koneksi.php";
                                $sql = "SELECT * FROM MAHASISWA";
                                $res = $conn->query($sql);
                                while ($row = $res->fetch_assoc()) {

                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nim']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['kota']) ?></td>
                                    <td>
                                        <a href="edit.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-success">EDIT</a>
                                        <a href="hapus.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus data ini?');">DELETE</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/3.1.6/js/dataTables.min.js"></script>

    <script>
        new DataTable('#example', {
            columnDefs: [{ orderable: false, targets: -1 }] // kolom Aksi tidak bisa diurutkan
        });
    </script>

</body>
</html>