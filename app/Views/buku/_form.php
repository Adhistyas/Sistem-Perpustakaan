<?php
    // $buku       => array data (null jika tambah baru)
    // $old        => input lama saat validasi gagal (opsional)
    // $validation => instance validator CI4 (opsional)
    $buku       = $buku ?? [];
    $old        = $old ?? [];
    $validation = $validation ?? null;

    $val = static function (string $field) use ($buku, $old) {
        if (isset($old[$field])) {
            return $old[$field];
        }
        return $buku[$field] ?? '';
    };

    $error = static function (string $field) use ($validation) {
        return $validation ? $validation->getError($field) : '';
    };
?>

<div class="row g-3">
    <div class="col-md-6">
        <label for="isbn" class="form-label">ISBN</label>
        <input
            type="text"
            name="isbn"
            id="isbn"
            class="form-control pustaka-input-mono <?= $error('isbn') ? 'is-invalid' : '' ?>"
            value="<?= esc($val('isbn')) ?>"
            placeholder="cth. 9786020633183"
        >
        <?php if ($error('isbn')): ?>
            <div class="invalid-feedback"><?= esc($error('isbn')) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <label for="tahun" class="form-label">Tahun Terbit</label>
        <input
            type="number"
            name="tahun"
            id="tahun"
            class="form-control <?= $error('tahun') ? 'is-invalid' : '' ?>"
            value="<?= esc($val('tahun')) ?>"
            placeholder="cth. 2023"
        >
        <?php if ($error('tahun')): ?>
            <div class="invalid-feedback"><?= esc($error('tahun')) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <label for="judul" class="form-label">Judul Buku</label>
        <input
            type="text"
            name="judul"
            id="judul"
            class="form-control <?= $error('judul') ? 'is-invalid' : '' ?>"
            value="<?= esc($val('judul')) ?>"
            placeholder="Judul lengkap buku"
        >
        <?php if ($error('judul')): ?>
            <div class="invalid-feedback"><?= esc($error('judul')) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <label for="penulis" class="form-label">Penulis</label>
        <input
            type="text"
            name="penulis"
            id="penulis"
            class="form-control <?= $error('penulis') ? 'is-invalid' : '' ?>"
            value="<?= esc($val('penulis')) ?>"
            placeholder="Nama penulis"
        >
        <?php if ($error('penulis')): ?>
            <div class="invalid-feedback"><?= esc($error('penulis')) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <label for="stok" class="form-label">Stok</label>
        <input
            type="number"
            name="stok"
            id="stok"
            min="0"
            class="form-control <?= $error('stok') ? 'is-invalid' : '' ?>"
            value="<?= esc($val('stok')) ?>"
            placeholder="0"
        >
        <?php if ($error('stok')): ?>
            <div class="invalid-feedback"><?= esc($error('stok')) ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="pustaka-form-actions">
    <a href="<?= base_url('/buku') ?>" class="btn btn-outline-ink">Batal</a>
    <button type="submit" class="btn btn-brass"><?= $labelTombol ?? 'Simpan' ?></button>
</div>
