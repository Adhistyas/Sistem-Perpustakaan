<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@500;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="login-body">

<main class="login-wrap">

    <div class="login-grid">

        <section class="login-card">
            <p class="login-eyebrow">Sistem Manajemen Perpustakan</p>
            <h1 class="login-title">Masuk</h1>
            <p class="login-desc">Login untuk mengelola koleksi buku.</p>

            <?php if (session()->getFlashdata('sukses')): ?>
                <div class="alert alert-sukses" role="alert">
                    <?= esc(session()->getFlashdata('sukses')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('gagal')): ?>
                <div class="alert alert-gagal" role="alert">
                    <?= esc(session()->getFlashdata('gagal')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/login/proses') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <label for="username" class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    placeholder="username"
                    autocomplete="username"
                    required
                >

                <label for="password" class="form-label" style="margin-top:16px;">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit" class="btn btn-brutal-primary login-submit">Masuk →</button>
            </form>
        </section>

        <aside class="login-note">
            <p class="login-note-tag">Catatan</p>
            <p class="login-note-text">
                Halaman ini memakai autentikasi sederhana khusus untuk keperluan
                penilaian tugas kuliah. Gunakan kredensial berikut untuk masuk:
            </p>
            <div class="login-note-cred">
                <div class="login-note-row">
                    <span>Username</span>
                    <code>pemrograman</code>
                </div>
                <div class="login-note-row">
                    <span>Password</span>
                    <code>unsia</code>
                </div>
            </div>
            <p class="login-note-text">
                Kredensial ini didefinisikan langsung di <code>app/Controllers/Auth.php</code>
                dan sengaja tidak disimpan di database.
            </p>
        </aside>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
