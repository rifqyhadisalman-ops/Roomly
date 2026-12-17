<?php
require 'config.php';
require_login();

// Dashboard khusus admin: tampilkan ringkasan pengelolaan RoomLy.
if (user()['role'] === 'admin') {
    $totalRuang = (int) $pdo->query("SELECT COUNT(*) FROM ruang")->fetchColumn();
    $totalPengguna = (int) $pdo->query("SELECT COUNT(*) FROM pengguna WHERE role = 'pengguna'")->fetchColumn();
    $totalReservasi = (int) $pdo->query("SELECT COUNT(*) FROM reservasi")->fetchColumn();
    $menunggu = (int) $pdo->query("SELECT COUNT(*) FROM reservasi WHERE status = 'Diajukan'")->fetchColumn();

    $terbaru = $pdo->query(
        "SELECT r.id_reservasi, r.tanggal, r.jam_mulai, r.jam_selesai,
                r.status, ru.nama_ruang, p.nama AS peminjam
         FROM reservasi r
         JOIN ruang ru ON ru.id_ruang = r.id_ruang
         JOIN pengguna p ON p.id_pengguna = r.id_pengguna
         ORDER BY r.id_reservasi DESC
         LIMIT 5"
    )->fetchAll();

    page_head('Dashboard Admin');
    nav('dashboard');
    show_flash();
    ?>
    <h1 class="page-title">Dashboard Admin</h1>
    <div class="subtitle">Selamat datang, <?= e(user()['nama']) ?>. Kelola data dan reservasi RoomLy dari halaman ini.</div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="panel stat h-100">Total Ruang<b><?= $totalRuang ?></b></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="panel stat h-100">Total Pengguna<b><?= $totalPengguna ?></b></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="panel stat h-100">Total Reservasi<b><?= $totalReservasi ?></b></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="panel stat h-100">Menunggu Persetujuan<b><?= $menunggu ?></b></div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="btn btn-roomly" href="data-ruang.php">Kelola Data Ruang</a>
        <a class="btn btn-roomly" href="data-pengguna.php">Kelola Pengguna</a>
        <a class="btn btn-roomly" href="data-reservasi.php">Kelola Reservasi</a>
        <a class="btn btn-light-w" href="laporan.php">Lihat Laporan</a>
    </div>

    <div class="panel table-responsive">
        <div class="p-3 fw-semibold">Reservasi Terbaru</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Ruang</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($terbaru as $r): ?>
                    <tr>
                        <td><?= e($r['peminjam']) ?></td>
                        <td><?= e($r['nama_ruang']) ?></td>
                        <td><?= e($r['tanggal']) ?></td>
                        <td><?= e(substr($r['jam_mulai'], 0, 5)) ?>–<?= e(substr($r['jam_selesai'], 0, 5)) ?></td>
                        <td>
                            <span class="admin-status <?= $r['status'] === 'Batal' ? 'cancelled' : ($r['status'] === 'Disetujui' || $r['status'] === 'Selesai' ? 'approved' : 'pending') ?>">
                                <?= e($r['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$terbaru): ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada reservasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    end_page();
    exit;
}

// Dashboard pengguna/mahasiswa tetap seperti tampilan sebelumnya.
$rooms = $pdo
    ->query("SELECT * FROM ruang WHERE status_aktif = 1 ORDER BY nama_ruang")
    ->fetchAll();

page_head('Dashboard');
nav('dashboard');
show_flash();
?>
<h1 class="page-title">Hai, <?= e(user()['nama']) ?></h1>
<div class="subtitle">Temukan ruang belajar sesuai tanggal dan kebutuhanmu.</div>

<form class="row g-3 mb-4" method="get" style="max-width:760px">
    <div class="col-12">
        <input
            name="q"
            value="<?= e($_GET['q'] ?? '') ?>"
            class="form-control border-0"
            placeholder="Cari Ruangan"
        >
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal</label>
        <input
            name="tanggal"
            type="date"
            value="<?= e($_GET['tanggal'] ?? '') ?>"
            class="form-control border-0"
        >
    </div>
    <div class="col-md-6">
        <label class="form-label">Status Ketersediaan</label>
        <select name="status" class="form-select border-0">
            <option value="">Semua</option>
            <option value="Tersedia" <?= ($_GET['status'] ?? '') === 'Tersedia' ? 'selected' : '' ?>>
                Tersedia
            </option>
            <option value="Sedang dipakai" <?= ($_GET['status'] ?? '') === 'Sedang dipakai' ? 'selected' : '' ?>>
                Sedang dipakai
            </option>
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-roomly">Cari Ruang</button>
        <a class="btn btn-light-w" href="index.php">Reset</a>
    </div>
</form>

<div class="row g-3">
    <?php
    $count = 0;
    foreach ($rooms as $r):
        if (!empty($_GET['q']) && stripos($r['nama_ruang'], $_GET['q']) === false) {
            continue;
        }

        $date = $_GET['tanggal'] ?? date('Y-m-d');
        $st = $pdo->prepare(
            "SELECT COUNT(*)
             FROM reservasi
             WHERE id_ruang = ?
               AND tanggal = ?
               AND status IN('Diajukan', 'Disetujui')"
        );
        $st->execute([$r['id_ruang'], $date]);
        $inUse = (bool) $st->fetchColumn();
        $availability = $inUse ? 'Sedang dipakai' : 'Tersedia';

        if (!empty($_GET['status']) && $_GET['status'] !== $availability) {
            continue;
        }

        $count++;
    ?>
        <div class="col-lg-4 col-md-6">
            <div class="room-card">
                <h6><?= e($r['nama_ruang']) ?></h6>
                <span class="badge-s <?= $inUse ? 'off' : '' ?>">
                    <?= e($availability) ?>
                </span>
                <div class="meta mt-3">Kapasitas: <?= e($r['kapasitas']) ?> orang</div>
                <div class="meta">Lokasi: <?= e($r['lokasi']) ?></div>
                <a
                    class="btn btn-roomly btn-sm mt-3"
                    href="validasi.php?ruang=<?= $r['id_ruang'] ?>&tanggal=<?= e($date) ?>"
                >
                    Reservasi
                </a>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (!$count): ?>
        <p class="text-muted">Ruangan tidak ditemukan.</p>
    <?php endif; ?>
</div>
<?php end_page(); ?>
