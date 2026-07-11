<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Perpustakaan') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@500;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<header class="pustaka-topbar">
    <div class="container">
        <div class="pustaka-topbar-inner">
            <a href="<?= base_url('/buku') ?>" class="pustaka-brand">
                <!-- <span class="pustaka-brand-mark">P</span> -->
                <span class="pustaka-brand-text">
                    <span class="pustaka-brand-title">Sudut Baca</span>
                    <span class="pustaka-brand-sub">Manajemen Buku Perpustakaan</span>
                </span>
            </a>

            <div class="pustaka-topbar-actions">
                <?php if (session()->get('loggedIn')): ?>
                    <span class="pustaka-user-chip">Halo, Bpk. Andi Asvin M. Suradi, S.Kom., M.T.</span>
                    <a href="<?= base_url('/buku/tambah') ?>" class="btn btn-brutal-primary">+ Tambah Buku</a>
                    <a href="<?= base_url('/logout') ?>" class="btn btn-brutal-ghost">Keluar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<main class="container pustaka-main">

    <?php if (session()->getFlashdata('sukses')): ?>
        <div class="alert alert-sukses" role="alert">
            <strong>Berhasil.</strong> <?= esc(session()->getFlashdata('sukses')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('gagal')): ?>
        <div class="alert alert-gagal" role="alert">
            <strong>Gagal.</strong> <?= esc(session()->getFlashdata('gagal')) ?>
        </div>
    <?php endif; ?>
