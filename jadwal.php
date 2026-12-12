<?php
// jadwal.php -> Daftar Jadwal (READ) dengan tombol Tambah, Edit, dan Hapus
require_once 'koneksi.php';
$halaman   = 'jadwal';
$judul     = 'Jadwal';
$datatable = true;
require 'layout_atas.php';
?>
                <div class="card mt-4">
                    <div class="card-header">
                        <a href="tambah_jadwal.php" class="btn btn-primary">[+] Jadwal</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="display">
                            <thead>
                                <tr>
                                    <th>ID Jadwal</th>
                                    <th>Matakuliah</th>
                                    <th>Dosen</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Ruang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT j.*, m.nama_mk, d.namaDosen FROM JADWAL j LEFT JOIN MATAKULIAH m ON m.kode_mk = j.kode_mk LEFT JOIN DOSEN d ON d.nik = j.nik ORDER BY j.jadwalID");
                                while ($row = $res->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?= e($row['jadwalID']) ?></td>
                                    <td><?= e($row['kode_mk'] . ' - ' . $row['nama_mk']) ?></td>
                                    <td><?= e($row['namaDosen']) ?></td>
                                    <td><?= e($row['hari']) ?></td>
                                    <td><?= e(substr($row['waktu'], 0, 5) . ' - ' . substr($row['waktu'], 0, 5)) ?></td>
                                    <td><?= e($row['ruang']) ?></td>
                                    <td>
                                        <a href="edit_jadwal.php?jadwalID=<?= urlencode($row['jadwalID']) ?>" class="btn btn-success">EDIT</a>
                                        <form method="post" action="hapus_jadwal.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            <input type="hidden" name="jadwalID" value="<?= e($row['jadwalID']) ?>">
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