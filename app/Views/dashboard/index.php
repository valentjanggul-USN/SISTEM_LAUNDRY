<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><div class="eyebrow">RINGKASAN OPERASIONAL</div><h1>Dashboard</h1><p>Pantau aktivitas laundry dan ringkasan transaksi dari satu halaman.</p></div><a class="btn btn-primary" href="<?= site_url('transaksi/tambah') ?>"><span>＋</span> Transaksi Baru</a></div>
<div class="stats-grid">
    <div class="stat-card stat-green"><div class="stat-top"><span>Total Pendapatan</span><span class="stat-icon">Rp</span></div><strong><?= format_rupiah($summary['total_pendapatan']) ?></strong><small>Akumulasi seluruh transaksi</small><div class="stat-accent"></div></div>
    <div class="stat-card"><div class="stat-top"><span>Total Transaksi</span><span class="stat-icon icon-soft-green">▤</span></div><strong><?= number_format((int) $summary['total_transaksi'], 0, ',', '.') ?></strong><small><?= number_format((int) $summary['transaksi_bulan_ini'], 0, ',', '.') ?> transaksi bulan ini</small></div>
    <div class="stat-card"><div class="stat-top"><span>Jumlah Pelanggan</span><span class="stat-icon icon-soft-orange">♙</span></div><strong><?= number_format((int) $summary['total_pelanggan'], 0, ',', '.') ?></strong><small>Pelanggan terdaftar</small></div>
    <div class="stat-card"><div class="stat-top"><span>Jenis Barang</span><span class="stat-icon icon-soft-blue">♧</span></div><strong><?= number_format((int) $summary['total_barang'], 0, ',', '.') ?></strong><small>Jenis pakaian terdaftar</small></div>
</div>
<div class="dashboard-grid">
    <section class="panel panel-large"><div class="panel-heading"><div><h2>Transaksi Terbaru</h2><p>Daftar transaksi yang terakhir dicatat.</p></div><a href="<?= site_url('transaksi') ?>" class="text-link">Lihat semua →</a></div>
        <?php if (empty($recent)): ?><div class="empty-state"><div class="empty-icon">▤</div><strong>Belum ada transaksi</strong><p>Transaksi yang dibuat akan tampil di sini.</p><a class="btn btn-primary btn-sm" href="<?= site_url('transaksi/tambah') ?>">Buat transaksi pertama</a></div>
        <?php else: ?><div class="table-wrap"><table class="data-table"><thead><tr><th>No. Nota</th><th>Pelanggan</th><th>Tanggal</th><th>Berat</th><th>Total</th><th></th></tr></thead><tbody><?php foreach ($recent as $row): ?><tr><td><a class="table-id" href="<?= site_url('transaksi/' . rawurlencode($row['no_nota'])) ?>"><?= esc($row['no_nota']) ?></a></td><td><strong><?= esc($row['nama_pelanggan']) ?></strong><small class="cell-sub"><?= esc($row['nama_layanan']) ?></small></td><td><?= format_tanggal($row['tanggal']) ?></td><td><?= number_format((float) $row['berat'], 2, ',', '.') ?> kg</td><td class="amount-cell"><?= format_rupiah($row['total']) ?></td><td><a class="action-link" href="<?= site_url('transaksi/' . rawurlencode($row['no_nota'])) ?>">Detail</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
    </section>
    <section class="panel top-items-panel"><div class="panel-heading"><div><h2>Barang Terbanyak</h2><p>Total jumlah pakaian pada transaksi.</p></div></div>
        <?php if (empty($topItems)): ?><div class="empty-small">Belum ada rincian barang.</div><?php else: $maxQty=max(array_map(fn($x)=>(int)$x['jumlah'],$topItems)); foreach ($topItems as $item): ?><div class="item-progress"><div class="progress-label"><span><?= esc($item['nama_barang']) ?></span><strong><?= (int) $item['jumlah'] ?> pcs</strong></div><div class="progress-track"><div class="progress-fill" style="width:<?= $maxQty > 0 ? ((int)$item['jumlah']/$maxQty*100) : 0 ?>%"></div></div></div><?php endforeach; endif; ?>
    </section>
</div>
<div class="quick-actions"><div><span class="quick-icon">＋</span><div><strong>Catat laundry baru</strong><small>Masukkan pelanggan, layanan, parfum, berat, dan rincian pakaian.</small></div></div><a class="btn btn-outline" href="<?= site_url('transaksi/tambah') ?>">Mulai transaksi →</a></div>
<?= $this->endSection() ?>
