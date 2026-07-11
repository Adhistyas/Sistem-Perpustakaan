<div class="pustaka-page-head">
    <div>
        <p class="pustaka-eyebrow">Perbarui catatan</p>
        <h1>Edit Buku</h1>
    </div>
</div>

<div class="pustaka-card">
    <form action="<?= base_url('/buku/update/' . $buku['id']) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <?php $labelTombol = 'Simpan Perubahan'; ?>
        <?= $this->include('buku/_form') ?>
    </form>
</div>
