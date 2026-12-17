<?php
require 'config.php';
require_admin();

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    try {
        $st = $pdo->prepare(
            "DELETE FROM pengguna WHERE id_pengguna = ? AND role = 'pengguna'"
        );
        $st->execute([$id]);
        flash('Pengguna dihapus.');
    } catch (PDOException $e) {
        flash(
            'Pengguna memiliki riwayat reservasi sehingga tidak dapat dihapus.',
            'danger'
        );
    }

    go('data-pengguna.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $email = trim($_POST['email'] ?? '');
    

    try {
        if ($id) {
            if ($pw) {
                $st = $pdo->prepare(
                    "UPDATE pengguna
                     SET nama = ?, nim = ?, kelas = ?, email = ?, password_hash = ?
                     WHERE id_pengguna = ? AND role = 'pengguna'"
                );
                $st->execute([
                    $nama,
                    $nim,
                    $kelas ?: null,
                    $email,
                    
                    $id,
                ]);
            } else {
                $st = $pdo->prepare(
                    "UPDATE pengguna
                     SET nama = ?, nim = ?, kelas = ?, email = ?
                     WHERE id_pengguna = ? AND role = 'pengguna'"
                );
                $st->execute([$nama, $nim, $kelas ?: null, $email, $id]);
            }
        } else {
            $st = $pdo->prepare(
                "INSERT INTO pengguna(nama,nim,kelas,email,password_hash,role)
                 VALUES(?,?,?,?,?,'pengguna')"
            );
            $st->execute([
                $nama,
                $nim,
                $kelas ?: null,
                $email,
                password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
            ]);
        }

        flash('Data pengguna tersimpan.');
    } catch (PDOException $e) {
        flash(
            'Gagal menyimpan. Pastikan NIM/email unik.',
            'danger'
        );
    }

    go('data-pengguna.php');
}

$rows = $pdo
    ->query("SELECT * FROM pengguna ORDER BY id_pengguna DESC")
    ->fetchAll();

page_head('Data Pengguna');
nav('pengguna');
show_flash();
?>
<h1 class="page-title">Data Pengguna</h1>
<div class="subtitle">Kelola data mahasiswa/peminjam.</div>

<div class="panel p-3 mt-3">
    <h6>Tambah Pengguna</h6>
    <form method="post" class="row g-2">
        <div class="col-md-3">
            <input class="form-control" name="nama" placeholder="Nama" required>
        </div>
        <div class="col-md-2">
            <input class="form-control" name="nim" placeholder="NIM" required>
        </div>
        <div class="col-md-2">
            <input class="form-control" name="kelas" placeholder="Kelas">
        </div>
        <div class="col-md-2">
            <input
                class="form-control"
                type="email"
                name="email"
                placeholder="Email"
                required
            >
        </div>
        <div class="col-md-2">
            <input
                class="form-control"
                type="password"
                name="password"
                placeholder="Password"
                disabled
            >
        </div>
        <div class="col-md-1">
            <button class="btn btn-roomly">Tambah</button>
        </div>
    </form>
</div>

<div class="panel table-responsive mt-3">
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Kelas</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['nim']) ?></td>
                    <td><?= e($r['kelas']) ?></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= e($r['role']) ?></td>
                    <td>
                        <?php if ($r['role'] === 'pengguna'): ?>
                            <details>
                                <summary>Edit</summary>
                                <form method="post" class="d-grid gap-1 mt-2">
                                    <input type="hidden" name="id" value="<?= $r['id_pengguna'] ?>">
                                    <input
                                        class="form-control form-control-sm"
                                        name="nama"
                                        value="<?= e($r['nama']) ?>"
                                        required
                                    >
                                    <input
                                        class="form-control form-control-sm"
                                        name="nim"
                                        value="<?= e($r['nim']) ?>"
                                        required
                                    >
                                    <input
                                        class="form-control form-control-sm"
                                        name="kelas"
                                        value="<?= e($r['kelas']) ?>"
                                    >
                                    <input
                                        class="form-control form-control-sm"
                                        type="email"
                                        name="email"
                                        value="<?= e($r['email']) ?>"
                                        required
                                    >
                                    <input
                                        class="form-control form-control-sm"
                                        type="password"
                                        name="password"
                                        placeholder="Password baru (opsional)"
                                    >
                                    <button class="btn btn-sm btn-roomly">Simpan</button>
                                </form>
                            </details>
                            <a
                                class="btn btn-sm btn-outline-danger mt-1"
                                href="?hapus=<?= $r['id_pengguna'] ?>"
                                onclick="return confirm('Hapus pengguna?')"
                            >
                                Hapus
                            </a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php end_page(); ?>
