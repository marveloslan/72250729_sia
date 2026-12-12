<?php
require_once 'koneksi.php';

// layout_atas.php -> Bagian atas halaman (head, bar biru, sidebar). Tampilan sama dengan mahasiswa.php
require_once __DIR__ . '/fungsi.php';
$halaman = $halaman ?? '';
$judul   = $judul ?? 'Sistem Akademik';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?></title>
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
                    <?php include __DIR__ . '/sidebar.php'; ?>
                </div>
            </div>

            <div class="col-md-10 min-vh-100 border">
                <?php flash_tampil(); ?>