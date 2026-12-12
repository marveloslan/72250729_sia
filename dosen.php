<?php
// dosen.php -> Daftar Dosen (READ) dengan tombol Tambah, Edit, dan Hapus
require_once 'koneksi.php';
$halaman   = 'dosen';
$judul     = 'Dosen';
$datatable = true;
require 'layout_atas.php';
?>
                <div class="card mt-4">
                    <div class="card-header">
                        <a href="tambah_dosen.php" class="btn btn-primary">[+] Dosen</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="display">
                            <thead>
                                <tr>
                                    <th>NIK</th>
                                    <th>Nama Dosen</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT * FROM DOSEN ORDER BY nik");
                                while ($row = $res->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?= e($row['nik']) ?></td>
                                    <td><?= e($row['namaDosen']) ?></td>
                                    <td>
                                        <a href="edit_dosen.php?nik=<?= urlencode($row['nik']) ?>" class="btn btn-success">EDIT</a>
                                        <form method="post" action="hapus_dosen.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            <input type="hidden" name="nik" value="<?= e($row['nik']) ?>">
                                            <button type="submit" class="btn btn-danger">DELETE</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
<?php require 'layout_bawah.php'; ?>