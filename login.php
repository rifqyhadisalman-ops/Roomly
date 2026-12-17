<?php
require 'config.php';

if (user()) {
    go('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $pdo->prepare("SELECT * FROM pengguna WHERE email = ? LIMIT 1");
    $st->execute([$email]);
    $u = $st->fetch();

    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $u['id_pengguna'],
            'nama' => $u['nama'],
            'email' => $u['email'],
            'role' => $u['role'],
        ];
        go('index.php');
    } else {
        $error = 'Email atau kata sandi tidak sesuai.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Roomly</title>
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

        .card-login {
            background: #fff;
            border: 1px solid #e0e5df;
            border-radius: 8px;
            padding: 30px;
        }

        .card-login h1 {
            font: 1.7rem Georgia;
        }

        .card-login label {
            font-size: .8rem;
            font-weight: 600;
        }

        .card-login a {
            color: #526b4c;
        }

        .form-control {
            font-size: .85rem;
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
        <section class="card-login">
            <h1>Masuk</h1>
            <?php show_flash(); ?>
            <p class="small text-secondary">Masuk dengan email anda dan kata sandi.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label>Email</label>
                    <input
                        class="form-control"
                        type="email"
                        name="email"
                        required
                        autocomplete="username"
                    >
                </div>
                <div class="mb-3">
                    <label>Kata sandi</label>
                    <input
                        class="form-control"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >
                </div>
                <button class="btn btn-main">Masuk</button>
            </form>

            <p class="text-center small mt-3">
                Belum punya akun? <a href="pendaftaran.php">Daftar</a>
            </p>
        </section>
    </main>
</body>
</html>
