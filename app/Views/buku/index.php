<div class="pustaka-page-head">
    <div>
        <p class="pustaka-eyebrow">Koleksi</p>
        <h1>Daftar Buku</h1>
    </div>

    <form action="<?= base_url('/buku') ?>" method="get" class="pustaka-search">
        <input
            type="text"
            name="q"
            value="<?= esc($keyword ?? '') ?>"
            placeholder="Cari judul, penulis, atau ISBN…"
            class="form-control"
        >
        <button type="submit" class="btn btn-outline-ink">Cari</button>
    </form>
</div>

<?php if (empty($daftarBuku)): ?>

    <div class="pustaka-empty">
        <p class="pustaka-empty-title">Belum ada catatan.</p>
        <p class="pustaka-empty-desc">
            <?= $keyword
                ? 'Tidak ada buku yang cocok dengan pencarian "' . esc($keyword) . '".'
                : 'Rak masih kosong. Tambahkan buku pertama ke dalam katalog.' ?>
        </p>
        <a href="<?= base_url('/buku/tambah') ?>" class="btn btn-brass">+ Tambah Buku</a>
    </div>

<?php else: ?>

    <div class="pustaka-catalog">
        <table class="pustaka-table">
            <thead>
                <tr>
                    <th class="col-status" aria-hidden="true"></th>
                    <th>Judul &amp; Penulis</th>
                    <th>ISBN</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarBuku as $buku): ?>
                    <?php
                        if ($buku['stok'] <= 0) {
                            $status = 'habis';
                        } elseif ($buku['stok'] <= 3) {
                            $status = 'rendah';
                        } else {
                            $status = 'tersedia';
                        }
                    ?>
                    <tr>
                        <td class="col-status">
                            <span class="status-tab status-<?= $status ?>" title="Status stok: <?= $status ?>"></span>
                        </td>
                        <td>
                            <div class="pustaka-judul"><?= esc($buku['judul']) ?></div>
                            <div class="pustaka-penulis"><?= esc($buku['penulis']) ?></div>
                        </td>
                        <td><span class="pustaka-isbn"><?= esc($buku['isbn']) ?></span></td>
                        <td><?= esc($buku['tahun']) ?></td>
                        <td>
                            <span class="stok-badge stok-<?= $status ?>"><?= (int) $buku['stok'] ?></span>
                        </td>
                        <td class="col-aksi">
                            <a href="<?= base_url('/buku/edit/' . $buku['id']) ?>" class="btn btn-sm btn-outline-ink">Edit</a>
                            <a
                                href="<?= base_url('/buku/hapus/' . $buku['id']) ?>"
                                class="btn btn-sm btn-outline-hapus"
                                onclick="return confirm('Hapus buku \'<?= esc($buku['judul'], 'js') ?>\' dari katalog?');"
                            >Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>
