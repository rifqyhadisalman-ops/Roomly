<?php
require 'config.php';
require_admin();

$from = $_GET['mulai'] ?? date('Y-m-01');
$to = $_GET['selesai'] ?? date('Y-m-d');

$st = $pdo->prepare(
    "SELECT ru.nama_ruang, COUNT(r.id_reservasi) jumlah
     FROM ruang ru
     LEFT JOIN reservasi r
       ON r.id_ruang = ru.id_ruang
      AND r.tanggal BETWEEN ? AND ?
      AND r.status <> 'Batal'
     GROUP BY ru.id_ruang
     ORDER BY ru.nama_ruang"
);
$st->execute([$from, $to]);
$rooms = $st->fetchAll();
$total = array_sum(array_column($rooms, 'jumlah'));

$st = $pdo->prepare(
    "SELECT status, COUNT(*) jumlah
     FROM reservasi
     WHERE tanggal BETWEEN ? AND ?
     GROUP BY status
     ORDER BY status"
);
$st->execute([$from, $to]);
$statuses = $st->fetchAll();

$st = $pdo->prepare(
    "SELECT p.nama, p.kelas, COUNT(r.id_reservasi) jumlah
     FROM pengguna p
     LEFT JOIN reservasi r
       ON r.id_pengguna = p.id_pengguna
      AND r.tanggal BETWEEN ? AND ?
      AND r.status <> 'Batal'
     WHERE p.role = 'pengguna'
     GROUP BY p.id_pengguna
     ORDER BY jumlah DESC, p.nama"
);
$st->execute([$from, $to]);
$users = $st->fetchAll();

page_head('Laporan');
nav('laporan');
?>
<h1 class="page-title">Laporan</h1>
<div class="subtitle">Rekap penggunaan ruang berdasarkan periode.</div>

<form class="d-flex gap-2 my-3 flex-wrap">
    <input
        type="date"
        name="mulai"
        class="form-control"
        style="max-width:190px"
        value="<?= e($from) ?>"
    >
    <input
        type="date"
        name="selesai"
        class="form-control"
        style="max-width:190px"
        value="<?= e($to) ?>"
    >
    <button class="btn btn-roomly">Tampilkan Rekap</button>
</form>

<div class="panel p-3 mb-3">
    <h6>Total reservasi ruang: <b><?= $total ?></b></h6>
    <h6 class="mt-3">Rekap jumlah reservasi per ruang</h6>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama ruang</th>
                    <th>Jumlah reservasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $r): ?>
                    <tr>
                        <td><?= e($r['nama_ruang']) ?></td>
                        <td><?= e($r['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="panel p-3 mb-3">
    <h6>Daftar reservasi berdasarkan status/periode</h6>
    <table class="table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($statuses as $r): ?>
                <tr>
                    <td><?= e($r['status']) ?></td>
                    <td><?= e($r['jumlah']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="panel p-3">
    <h6>Rekap penggunaan ruang oleh pengguna/kelas</h6>
    <table class="table">
        <thead>
            <tr>
                <th>Pengguna</th>
                <th>Kelas</th>
                <th>Jumlah reservasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $r): ?>
                <tr>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['kelas']) ?></td>
                    <td><?= e($r['jumlah']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php end_page(); ?>
