<div class="pustaka-page-head">
    <div>
        <p class="pustaka-eyebrow">Katalog baru</p>
        <h1>Tambah Buku</h1>
    </div>
</div>

<div class="pustaka-card">
    <form action="<?= base_url('/buku/simpan') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <?php $labelTombol = 'Simpan Buku'; ?>
        <?= $this->include('buku/_form') ?>
    </form>
</div>
