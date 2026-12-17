<?php
require 'config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'Diajukan';

    if (in_array($status, ['Diajukan', 'Disetujui', 'Selesai', 'Batal'], true)) {
        $st = $pdo->prepare(
            "UPDATE reservasi SET status = ? WHERE id_reservasi = ?"
        );
        $st->execute([$status, $id]);
        flash('Status reservasi diperbarui.');
    }

    go('data-reservasi.php');
}

if (isset($_GET['hapus'])) {
    $st = $pdo->prepare(
        "DELETE FROM reservasi WHERE id_reservasi = ? AND status = 'Batal'"
    );
    $st->execute([(int) $_GET['hapus']]);
    flash('Reservasi batal dihapus.');
    go('data-reservasi.php');
}

$rows = $pdo
    ->query(
        "SELECT r.*, ru.nama_ruang, p.nama AS peminjam
         FROM reservasi r
         JOIN ruang ru ON ru.id_ruang = r.id_ruang
         JOIN pengguna p ON p.id_pengguna = r.id_pengguna
         ORDER BY r.tanggal DESC, r.jam_mulai"
    )
    ->fetchAll();

page_head('Data Reservasi');
nav('reservasi');
show_flash();
?>
<h1 class="page-title">Data Reservasi</h1>
<div class="subtitle">Lihat dan kelola seluruh pengajuan reservasi.</div>

<div class="panel table-responsive mt-3">
    <table class="table">
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Ruang</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['peminjam']) ?></td>
                    <td><?= e($r['nama_ruang']) ?></td>
                    <td><?= e($r['tanggal']) ?></td>
                    <td>
                        <?= e(substr($r['jam_mulai'], 0, 5)) ?>–
                        <?= e(substr($r['jam_selesai'], 0, 5)) ?>
                    </td>
                    <td><?= e($r['keperluan']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <input type="hidden" name="id" value="<?= $r['id_reservasi'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <?php foreach (['Diajukan', 'Disetujui', 'Selesai', 'Batal'] as $s): ?>
                                    <option <?= $r['status'] === $s ? 'selected' : '' ?>>
                                        <?= $s ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-roomly">Simpan</button>
                        </form>

                        <?php if ($r['status'] === 'Batal'): ?>
                            <a
                                class="small text-danger"
                                href="?hapus=<?= $r['id_reservasi'] ?>"
                                onclick="return confirm('Hapus reservasi batal?')"
                            >
                                Hapus
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr>
                    <td colspan="7">Belum ada reservasi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php end_page(); ?>
