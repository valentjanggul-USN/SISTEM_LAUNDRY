<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><div class="eyebrow">PENGELOLAAN DATA</div><h1><?= esc($config['title']) ?></h1><p><?= esc($config['description']) ?></p></div><span class="count-pill"><?= count($records) ?> data ditampilkan</span></div>
<div class="master-layout">
    <section class="panel master-form-panel"><div class="panel-heading"><div><h2><?= $editRecord ? 'Ubah Data' : 'Tambah Data Baru' ?></h2><p><?= $editRecord ? 'Perbarui informasi pada formulir berikut.' : 'Isi informasi untuk menambahkan data ke database.' ?></p></div><span class="form-step-icon"><?= $editRecord ? '✎' : '+' ?></span></div>
        <?php $action = $editRecord ? site_url('master/' . $resource . '/update/' . rawurlencode($editRecord[$config['pk']])) : site_url('master/' . $resource . '/store'); ?>
        <form action="<?= $action ?>" method="post" class="form-stack"><?= csrf_field() ?>
            <?php foreach ($config['fields'] as $field): $fieldName = $field['name']; $value = old($fieldName, $editRecord[$fieldName] ?? ''); ?>
            <label class="form-label"><?= esc($field['label']) ?><?php if (!empty($field['required'])): ?><span class="required-mark">*</span><?php endif; ?>
                <input type="<?= esc($field['type']) ?>" name="<?= esc($fieldName) ?>" value="<?= esc((string) $value) ?>" <?= !empty($field['maxlength']) ? 'maxlength="' . (int)$field['maxlength'] . '"' : '' ?> <?= isset($field['min']) ? 'min="' . (int)$field['min'] . '"' : '' ?> <?= $fieldName === $config['pk'] && $editRecord ? 'readonly class="input-readonly"' : '' ?> required>
            </label>
            <?php endforeach; ?>
            <div class="form-actions"><?php if ($editRecord): ?><a href="<?= site_url('master/' . $resource) ?>" class="btn btn-light">Batal</a><?php endif; ?><button class="btn btn-primary" type="submit"><?= $editRecord ? 'Simpan Perubahan' : '＋ Tambahkan Data' ?></button></div>
        </form>
    </section>
    <section class="panel master-table-panel"><div class="panel-heading"><div><h2>Daftar <?= esc(strtolower($config['title'])) ?></h2><p>Data tersimpan di database laundry.</p></div></div>
        <form class="search-row" method="get" action="<?= site_url('master/' . $resource) ?>"><div class="search-input"><span>⌕</span><input type="search" name="q" value="<?= esc($search) ?>" placeholder="Cari data..."></div><button class="btn btn-outline btn-sm">Cari</button><?php if ($search !== ''): ?><a href="<?= site_url('master/' . $resource) ?>" class="clear-link">Reset</a><?php endif; ?></form>
        <?php if (empty($records)): ?><div class="empty-state compact"><div class="empty-icon">⌕</div><strong>Data belum ditemukan</strong><p>Tambahkan data baru menggunakan formulir di sebelah kiri.</p></div><?php else: ?>
        <div class="table-wrap"><table class="data-table"><thead><tr><?php foreach ($config['fields'] as $field): ?><th><?= esc($field['label']) ?></th><?php endforeach; ?><th class="actions-head">Aksi</th></tr></thead><tbody><?php foreach ($records as $record): ?><tr><?php foreach ($config['fields'] as $field): ?><td><?php if ($field['name'] === 'harga_per_kg'): ?><span class="amount-cell"><?= format_rupiah($record[$field['name']]) ?></span><?php elseif ($field['name'] === $config['pk']): ?><span class="table-id"><?= esc($record[$field['name']]) ?></span><?php else: ?><?= esc($record[$field['name']]) ?><?php endif; ?></td><?php endforeach; ?><td><div class="table-actions"><?php if (!empty($record['_locked'])): ?><span class="locked-label" title="Layanan sudah digunakan transaksi">Digunakan</span><?php else: ?><a class="action-link" href="<?= site_url('master/' . $resource . '/edit/' . rawurlencode($record[$config['pk']])) ?>">Edit</a><form method="post" action="<?= site_url('master/' . $resource . '/delete/' . rawurlencode($record[$config['pk']])) ?>" onsubmit="return confirm('Hapus data ini? Data yang masih digunakan transaksi tidak dapat dihapus.');"><?= csrf_field() ?><button class="action-link danger-link" type="submit">Hapus</button></form><?php endif; ?></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
