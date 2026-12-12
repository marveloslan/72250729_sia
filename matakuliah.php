<?php
// matakuliah.php -> Daftar Matakuliah (READ) dengan tombol Tambah, Edit, dan Hapus
require_once 'koneksi.php';
$halaman   = 'matakuliah';
$judul     = 'Matakuliah';
$datatable = true;
require 'layout_atas.php';
?>
                <div class="card mt-4">
                    <div class="card-header">
                        <a href="tambah_matakuliah.php" class="btn btn-primary">[+] Matakuliah</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="display">
                            <thead>
                                <tr>
                                    <th>Kode MK</th>
                                    <th>Nama Matakuliah</th>
                                    <th>SKS</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT * FROM MATAKULIAH ORDER BY kode_mk");
                                while ($row = $res->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?= e($row['kode_mk']) ?></td>
                                    <td><?= e($row['nama_mk']) ?></td>
                                    <td><?= e($row['sks']) ?></td>
                                    <td>
                                        <a href="edit_matakuliah.php?kode_mk=<?= urlencode($row['kode_mk']) ?>" class="btn btn-success">EDIT</a>
                                        <form method="post" action="hapus_matakuliah.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            <input type="hidden" name="kode_mk" value="<?= e($row['kode_mk']) ?>">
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