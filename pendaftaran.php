<?php
require 'config.php';

if (user()) {
    go('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $kelas = trim($_POST['kelas'] ?? '');

    if (
        !$nama
        || !preg_match('/^[0-9]{4,20}$/', $nim)
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($pass) < 8
        || !preg_match('/[A-Za-z]/', $pass)
        || !preg_match('/[0-9]/', $pass)
        || $pass !== $confirm
    ) {
        $error = 'Periksa kembali data. NIM harus angka, password minimal 8 karakter berisi huruf dan angka, serta konfirmasi harus sama.';
    } else {
        try {
            $st = $pdo->prepare(
                "INSERT INTO pengguna(nim,nama,kelas,email,password_hash,role)
                 VALUES(?,?,?,?,?,'pengguna')"
            );
            $st->execute([
                $nim,
                $nama,
                $kelas ?: null,
                $email,
                password_hash($pass, PASSWORD_DEFAULT),
            ]);
            flash('Pendaftaran berhasil. Silakan masuk.');
            go('login.php');
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'NIM atau email sudah terdaftar.'
                : 'Pendaftaran gagal disimpan.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | Roomly</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f1f5ef;
            --btn: #667f5e;
        }

        body {
            background: var(--bg);
            font-family: Inter, Arial, sans-serif;
            color: #26352a;
        }

        .topbar {
            padding: 26px 52px;
        }

        .brand {
            font: bold 1.6rem Georgia;
            color: #263a2b;
            text-decoration: none;
        }

        .page {
            min-height: 80vh;
            display: grid;
            grid-template-columns: 1fr minmax(0, 412px);
            align-items: center;
            gap: 48px;
            max-width: 960px;
            margin: auto;
            padding: 24px;
        }

        .tagline {
            font: 2.1rem Georgia;
            max-width: 350px;
        }

        .card-daftar {
            background: #fff;
            border: 1px solid #e0e5df;
            border-radius: 8px;
            padding: 30px;
        }

        .card-daftar h1 {
            font: 1.7rem Georgia;
        }

        .card-daftar label {
            font-size: .8rem;
            font-weight: 600;
        }

        .card-daftar a {
            color: #526b4c;
        }

        .btn-main {
            background: var(--btn);
            color: white;
            width: 100%;
        }

        .btn-main:hover {
            background: #526b4c;
            color: white;
        }

        @media (max-width: 820px) {
            .page {
                grid-template-columns: 1fr;
                max-width: 460px;
            }

            .tagline {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="login.php">Roomly</a>
    </header>
    <main class="page">
        <h2 class="tagline">Ruang untuk belajar, ruang untuk berkembang.</h2>
        <section class="card-daftar">
            <h1>Daftar</h1>
            <p class="small text-secondary">
                Daftarkan dirimu untuk mulai reservasi ruang belajar di kampus.
            </p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-2">
                    <label>Nama lengkap</label>
                    <input name="nama" class="form-control" required value="<?= e($_POST['nama'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label>NIM</label>
                    <input name="nim" class="form-control" required pattern="[0-9]{4,20}" value="<?= e($_POST['nim'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label>Kelas (opsional)</label>
                    <input name="kelas" class="form-control" value="<?= e($_POST['kelas'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label>Email</label>
                    <input name="email" type="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label>Kata sandi</label>
                    <input name="password" type="password" class="form-control" required minlength="8">
                </div>
                <div class="mb-3">
                    <label>Konfirmasi kata sandi</label>
                    <input name="confirm" type="password" class="form-control" required>
                </div>
                <button class="btn btn-main">Daftar</button>
            </form>

            <p class="text-center small mt-3">
                Sudah punya akun? <a href="login.php">Masuk</a>
            </p>
        </section>
    </main>
</body>
</html>
