<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomName = trim($_POST['nama_ruang'] ?? '');
    $date = $_POST['tanggal'] ?? '';
    $start = $_POST['mulai'] ?? '';
    $end = $_POST['selesai'] ?? '';
    $need = trim($_POST['keperluan'] ?? '');

    if (!$roomName || !$date || !$start || !$end || !$need) {
        flash('Lengkapi semua data reservasi.', 'danger');
        go('validasi.php');
    }

    if ($end <= $start) {
        flash('Pastikan jam selesai lebih besar dari jam mulai.', 'danger');
        go('validasi.php');
    }

    $st = $pdo->prepare(
        "SELECT id_ruang
         FROM ruang
         WHERE nama_ruang = ? AND status_aktif = 1
         LIMIT 1"
    );
    $st->execute([$roomName]);
    $rid = (int) $st->fetchColumn();

    if (!$rid) {
        flash('Nama ruangan tidak ditemukan atau tidak aktif.', 'danger');
        go('validasi.php');
    }

    $st = $pdo->prepare(
        "SELECT COUNT(*)
         FROM reservasi
         WHERE id_ruang = ?
           AND tanggal = ?
           AND status IN('Diajukan', 'Disetujui')
           AND jam_mulai < ?
           AND jam_selesai > ?"
    );
    $st->execute([$rid, $date, $end, $start]);

    if ($st->fetchColumn()) {
        flash('Jadwal ruang bentrok dengan reservasi lain.', 'danger');
        go('validasi.php');
    }

    $st = $pdo->prepare(
        "INSERT INTO reservasi(
             id_ruang,
             id_pengguna,
             tanggal,
             jam_mulai,
             jam_selesai,
             keperluan,
             status
         )
         VALUES(?,?,?,?,?,?,'Diajukan')"
    );
    $st->execute([$rid, user()['id'], $date, $start, $end, $need]);
    flash('Pengajuan reservasi berhasil dikirim.');
    go('status.php');
}

$rooms = $pdo
    ->query("SELECT id_ruang, nama_ruang FROM ruang WHERE status_aktif = 1 ORDER BY nama_ruang")
    ->fetchAll();
$selectedRoom = '';

if (!empty($_GET['ruang'])) {
    foreach ($rooms as $room) {
        if ((int) $_GET['ruang'] === (int) $room['id_ruang']) {
            $selectedRoom = $room['nama_ruang'];
            break;
        }
    }
}

page_head('Reservasi');
nav('dashboard');
?>
<h1 class="page-title">Reservasi Ruang</h1>
<div class="panel p-4" style="max-width:650px">
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Pilih ruang</label>
            <input
                class="form-control"
                type="text"
                name="nama_ruang"
                value="<?= e($selectedRoom) ?>"
                placeholder="Tulis nama ruangan"
                required
            >
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input
                class="form-control"
                type="date"
                name="tanggal"
                min="<?= date('Y-m-d') ?>"
                value="<?= e($_GET['tanggal'] ?? '') ?>"
                required
            >
        </div>
        <div class="row">
            <div class="col mb-3">
                <label class="form-label">Jam mulai</label>
                <input class="form-control" type="time" name="mulai" required>
            </div>
            <div class="col mb-3">
                <label class="form-label">Jam selesai</label>
                <input class="form-control" type="time" name="selesai" required>
            </div>
        </div>
        <?php show_flash(); ?>
        <div class="mb-3">
            <label class="form-label">Keperluan</label>
            <textarea class="form-control" name="keperluan" maxlength="200" required></textarea>
        </div>
        <button class="btn btn-roomly">Ajukan Reservasi</button>
    </form>
</div>
<?php end_page(); ?>
