<?php
require 'config.php';
require_login();

if (isset($_POST['batal'])) {
    $id = (int) $_POST['batal'];
    $st = $pdo->prepare(
        "UPDATE reservasi
         SET status = 'Batal'
         WHERE id_reservasi = ?
           AND id_pengguna = ?
           AND status = 'Diajukan'"
    );
    $st->execute([$id, user()['id']]);
    flash('Reservasi diperbarui.');
    go('status.php');
}

$sql = "SELECT r.*, ru.nama_ruang
        FROM reservasi r
        JOIN ruang ru ON ru.id_ruang = r.id_ruang
        WHERE r.id_pengguna = ?
        ORDER BY r.tanggal DESC, r.jam_mulai DESC";
$st = $pdo->prepare($sql);
$st->execute([user()['id']]);
$rows = $st->fetchAll();

page_head('Status Reservasi');
nav('status');
show_flash();
?>
<h1 class="page-title">Status Reservasi</h1>
<div class="subtitle">Pantau pengajuan reservasi ruangmu.</div>
<div class="panel table-responsive mt-3">
    <table class="table">
        <thead>
            <tr>
                <th>Ruang</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['nama_ruang']) ?></td>
                    <td><?= e($r['tanggal']) ?></td>
                    <td>
                        <?= e(substr($r['jam_mulai'], 0, 5)) ?>–
                        <?= e(substr($r['jam_selesai'], 0, 5)) ?>
                    </td>
                    <td><?= e($r['keperluan']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td>
                        <?php if ($r['status'] === 'Diajukan'): ?>
                            <form method="post" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                <button
                                    class="btn btn-sm btn-outline-danger"
                                    name="batal"
                                    value="<?= $r['id_reservasi'] ?>"
                                >
                                    Batalkan
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada reservasi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php end_page(); ?>
