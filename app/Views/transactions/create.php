<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><div class="eyebrow">PENCATATAN BARU</div><h1>Transaksi Laundry</h1><p>Lengkapi informasi pelanggan, layanan, berat, parfum, dan rincian pakaian.</p></div><a class="btn btn-light" href="<?= site_url('transaksi') ?>">← Kembali</a></div>
<form action="<?= site_url('transaksi/simpan') ?>" method="post" id="transactionForm" class="transaction-form"><?= csrf_field() ?>
    <div class="transaction-main-column">
        <section class="panel"><div class="section-heading"><span class="section-number">01</span><div><h2>Informasi Transaksi</h2><p>Tanggal transaksi dan data pelanggan.</p></div></div><div class="form-grid two-col">
            <label class="form-label">Tanggal Transaksi<span class="required-mark">*</span><input type="date" name="tanggal" value="<?= esc(old('tanggal', date('Y-m-d'))) ?>" required></label>
            <label class="form-label">Pelanggan<span class="required-mark">*</span><select name="id_pelanggan" required><option value="">Pilih pelanggan</option><?php foreach ($customers as $customer): ?><option value="<?= esc($customer['id_pelanggan']) ?>" <?= old('id_pelanggan') === $customer['id_pelanggan'] ? 'selected' : '' ?>><?= esc($customer['nama_pelanggan']) ?> · <?= esc($customer['id_pelanggan']) ?></option><?php endforeach; ?></select><small class="field-hint">Belum ada pelanggan? <a href="<?= site_url('master/pelanggan') ?>">Tambah data pelanggan</a>.</small></label>
        </div></section>
        <section class="panel"><div class="section-heading"><span class="section-number">02</span><div><h2>Layanan dan Parfum</h2><p>Pilih layanan serta satu parfum untuk seluruh pakaian.</p></div></div><div class="form-grid two-col">
            <label class="form-label">Jenis Layanan<span class="required-mark">*</span><select name="id_layanan" id="serviceSelect" required><option value="">Pilih layanan</option><?php foreach ($services as $service): ?><option value="<?= esc($service['id_layanan']) ?>" data-price="<?= (int)$service['harga_per_kg'] ?>" <?= old('id_layanan') === $service['id_layanan'] ? 'selected' : '' ?>><?= esc($service['nama_layanan']) ?> — <?= format_rupiah($service['harga_per_kg']) ?>/kg</option><?php endforeach; ?></select></label>
            <label class="form-label">Pilihan Parfum<span class="required-mark">*</span><select name="id_parfum" required><option value="">Pilih parfum</option><?php foreach ($perfumes as $perfume): ?><option value="<?= esc($perfume['id_parfum']) ?>" <?= old('id_parfum') === $perfume['id_parfum'] ? 'selected' : '' ?>><?= esc($perfume['nama_parfum']) ?></option><?php endforeach; ?></select></label>
            <label class="form-label">Berat Laundry (kg)<span class="required-mark">*</span><input type="number" name="berat" id="weightInput" min="0.01" max="999.99" step="0.01" value="<?= esc(old('berat')) ?>" placeholder="Contoh: 2.50" required><small class="field-hint">Gunakan dua angka desimal bila diperlukan, misalnya 2,50 kg.</small></label>
        </div></section>
        <section class="panel"><div class="section-heading"><span class="section-number">03</span><div><h2>Rincian Pakaian</h2><p>Masukkan jenis dan jumlah pakaian yang diterima.</p></div></div>
            <div class="item-table-head"><span>Jenis Barang</span><span>Jumlah (pcs)</span><span></span></div>
            <div id="itemRows" class="item-rows">
                <?php $oldGoods = old('barang_id') ?? ['']; $oldQty = old('qty') ?? ['']; foreach ($oldGoods as $idx => $oldGood): ?>
                <div class="item-row"><select name="barang_id[]"><option value="">Pilih barang</option><?php foreach ($items as $item): ?><option value="<?= esc($item['id_barang']) ?>" <?= $oldGood === $item['id_barang'] ? 'selected' : '' ?>><?= esc($item['nama_barang']) ?></option><?php endforeach; ?></select><input type="number" name="qty[]" min="1" step="1" value="<?= esc((string)($oldQty[$idx] ?? '')) ?>" placeholder="0"><button type="button" class="remove-row" title="Hapus baris">×</button></div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline btn-sm add-row" id="addItemRow">＋ Tambah Jenis Barang</button>
        </section>
    </div>
    <aside class="transaction-side-column"><section class="panel total-panel"><div class="total-panel-head"><span class="total-symbol">Rp</span><div><h2>Ringkasan Biaya</h2><p>Perhitungan otomatis</p></div></div><div class="total-line"><span>Harga per kg</span><strong id="pricePreview">Rp 0</strong></div><div class="total-line"><span>Berat laundry</span><strong id="weightPreview">0,00 kg</strong></div><div class="total-divider"></div><div class="total-final"><span>Estimasi Total</span><strong id="totalPreview">Rp 0</strong></div><small class="total-note">Total dihitung dari berat laundry × harga per kilogram pada layanan yang dipilih.</small><button type="submit" class="btn btn-primary btn-block save-transaction">Simpan Transaksi <span>→</span></button></section><div class="info-card"><span class="info-icon">i</span><div><strong>Periksa sebelum menyimpan</strong><p>Pastikan pelanggan, parfum, berat, dan jumlah pakaian telah sesuai. Nomor nota dibuat otomatis oleh sistem.</p></div></div></aside>
</form>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?><script>
window.laundryGoods = <?= json_encode(array_map(fn($i)=>['id'=>$i['id_barang'],'name'=>$i['nama_barang']], $items), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
</script><script src="<?= base_url('assets/js/transaction.js') ?>"></script><?= $this->endSection() ?>
