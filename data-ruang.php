<?php
require 'config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $lok = trim($_POST['lokasi'] ?? '');
    $kap = (int) ($_POST['kapasitas'] ?? 0);
    $aktif = (int) ($_POST['aktif'] ?? 1);

    if ($nama && $lok && $kap > 0) {
        if ($id) {
            $st = $pdo->prepare(
                "UPDATE ruang
                 SET nama_ruang = ?, lokasi = ?, kapasitas = ?, status_aktif = ?
                 WHERE id_ruang = ?"
            );
            $st->execute([$nama, $lok, $kap, $aktif, $id]);
        } else {
            $st = $pdo->prepare(
                "INSERT INTO ruang(nama_ruang,lokasi,kapasitas,status_aktif)
                 VALUES(?,?,?,?)"
            );
            $st->execute([$nama, $lok, $kap, $aktif]);
        }
        flash('Data ruang berhasil disimpan.');
    } else {
        flash('Lengkapi data ruang dengan benar.', 'danger');
    }

    go('data-ruang.php');
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    try {
        $st = $pdo->prepare("DELETE FROM ruang WHERE id_ruang = ?");
        $st->execute([$id]);
        flash('Ruang dihapus.');
    } catch (PDOException $e) {
        flash(
            'Ruang sudah digunakan pada reservasi. Ubah status menjadi Tidak aktif.',
            'danger'
        );
    }

    go('data-ruang.php');
}

$rows = $pdo
    ->query("SELECT * FROM ruang ORDER BY id_ruang DESC")
    ->fetchAll();

page_head('Data Ruang');
nav('ruang');
show_flash();
?>
<div class="d-flex justify-content-between">
    <div>
        <h1 class="page-title">Data Ruang</h1>
        <div class="subtitle">Kelola ruang belajar yang dapat dipesan mahasiswa.</div>
    </div>
</div>

<div class="panel p-3 mt-3">
    <h6>Tambah Ruang</h6>
    <form method="post" class="row g-2">
        <div class="col-md-3">
            <input class="form-control" name="nama" placeholder="Nama ruang" required>
        </div>
        <div class="col-md-2">
            <input
                class="form-control"
                type="number"
                name="kapasitas"
                min="1"
                placeholder="Kapasitas"
                required
            >
        </div>
        <div class="col-md-3">
            <input class="form-control" name="lokasi" placeholder="Lokasi" required>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="aktif">
                <option value="1">Aktif</option>
                <option value="0">Tidak aktif</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-roomly w-100">Tambah</button>
        </div>
    </form>
</div>

<div class="panel table-responsive mt-3">
    <table class="table">
        <thead>
            <tr>
                <th>Nama ruang</th>
                <th>Kapasitas</th>
                <th>Lokasi</th>
                <th>Status aktif</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['nama_ruang']) ?></td>
                    <td><?= e($r['kapasitas']) ?> orang</td>
                    <td><?= e($r['lokasi']) ?></td>
                    <td><?= $r['status_aktif'] ? 'Aktif' : 'Tidak aktif' ?></td>
                    <td>
                        <details>
                            <summary>Edit</summary>
                            <form method="post" class="d-flex flex-wrap gap-1 mt-2">
                                <input type="hidden" name="id" value="<?= $r['id_ruang'] ?>">
                                <input
                                    class="form-control"
                                    name="nama"
                                    value="<?= e($r['nama_ruang']) ?>"
                                    required
                                >
                                <input
                                    class="form-control"
                                    type="number"
                                    name="kapasitas"
                                    value="<?= $r['kapasitas'] ?>"
                                    min="1"
                                    required
                                >
                                <input
                                    class="form-control"
                                    name="lokasi"
                                    value="<?= e($r['lokasi']) ?>"
                                    required
                                >
                                <select class="form-select" name="aktif">
                                    <option value="1" <?= $r['status_aktif'] ? 'selected' : '' ?>>
                                        Aktif
                                    </option>
                                    <option value="0" <?= !$r['status_aktif'] ? 'selected' : '' ?>>
                                        Tidak aktif
                                    </option>
                                </select>
                                <button class="btn btn-sm btn-roomly">Simpan</button>
                            </form>
                        </details>
                        <a
                            class="btn btn-sm btn-outline-danger mt-1"
                            onclick="return confirm('Hapus ruang?')"
                            href="?hapus=<?= $r['id_ruang'] ?>"
                        >
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr>
                    <td colspan="5">Belum ada ruang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php end_page(); ?>
