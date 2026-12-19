<?php

namespace App\Controllers;

class MasterData extends BaseController
{
    private function resources(): array
    {
        return [
            'pelanggan' => [
                'title' => 'Data Pelanggan', 'description' => 'Kelola identitas pelanggan laundry.', 'table' => 'pelanggan', 'pk' => 'id_pelanggan',
                'fields' => [
                    ['name' => 'id_pelanggan', 'label' => 'ID Pelanggan', 'type' => 'text', 'required' => true, 'maxlength' => 10],
                    ['name' => 'nama_pelanggan', 'label' => 'Nama Pelanggan', 'type' => 'text', 'required' => true, 'maxlength' => 100],
                    ['name' => 'no_telp', 'label' => 'Nomor Telepon', 'type' => 'text', 'required' => true, 'maxlength' => 20],
                ],
                'columns' => ['id_pelanggan', 'nama_pelanggan', 'no_telp'],
            ],
            'barang' => [
                'title' => 'Data Barang', 'description' => 'Daftar jenis pakaian atau barang yang dicatat dalam transaksi.', 'table' => 'barang', 'pk' => 'id_barang',
                'fields' => [
                    ['name' => 'id_barang', 'label' => 'ID Barang', 'type' => 'text', 'required' => true, 'maxlength' => 10],
                    ['name' => 'nama_barang', 'label' => 'Nama Barang', 'type' => 'text', 'required' => true, 'maxlength' => 100],
                ],
                'columns' => ['id_barang', 'nama_barang'],
            ],
            'layanan' => [
                'title' => 'Data Layanan', 'description' => 'Atur nama layanan dan harga per kilogram.', 'table' => 'layanan', 'pk' => 'id_layanan',
                'fields' => [
                    ['name' => 'id_layanan', 'label' => 'ID Layanan', 'type' => 'text', 'required' => true, 'maxlength' => 10],
                    ['name' => 'nama_layanan', 'label' => 'Nama Layanan', 'type' => 'text', 'required' => true, 'maxlength' => 100],
                    ['name' => 'harga_per_kg', 'label' => 'Harga per Kg (Rp)', 'type' => 'number', 'required' => true, 'min' => 0],
                ],
                'columns' => ['id_layanan', 'nama_layanan', 'harga_per_kg'],
            ],
            'parfum' => [
                'title' => 'Data Parfum', 'description' => 'Kelola pilihan parfum yang digunakan pada transaksi.', 'table' => 'parfum', 'pk' => 'id_parfum',
                'fields' => [
                    ['name' => 'id_parfum', 'label' => 'ID Parfum', 'type' => 'text', 'required' => true, 'maxlength' => 10],
                    ['name' => 'nama_parfum', 'label' => 'Nama Parfum', 'type' => 'text', 'required' => true, 'maxlength' => 50],
                ],
                'columns' => ['id_parfum', 'nama_parfum'],
            ],
        ];
    }

    private function configFor(string $resource): ?array
    {
        return $this->resources()[$resource] ?? null;
    }

    private function serviceIsUsed(string $id): bool
    {
        return db_connect()->table('transaksi')->where('id_layanan', $id)->countAllResults() > 0;
    }

    public function index(string $resource)
    {
        $config = $this->configFor($resource);
        if (! $config) {
            return redirect()->to(site_url('dashboard'))->with('error', 'Halaman master data tidak ditemukan.');
        }

        $db = db_connect();
        $builder = $db->table($config['table'])->select(implode(',', $config['columns']))->orderBy($config['pk'], 'ASC');
        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $builder->groupStart();
            foreach ($config['columns'] as $index => $column) {
                if ($index === 0) {
                    $builder->like($column, $q);
                } else {
                    $builder->orLike($column, $q);
                }
            }
            $builder->groupEnd();
        }

        $records = $builder->get(250)->getResultArray();
        if ($resource === 'layanan') {
            foreach ($records as &$record) {
                $record['_locked'] = $this->serviceIsUsed($record[$config['pk']]);
            }
            unset($record);
        }

        return view('master/index', [
            'pageTitle' => $config['title'],
            'resource'  => $resource,
            'config'    => $config,
            'records'   => $records,
            'search'    => $q,
            'editRecord'=> null,
        ]);
    }

    public function edit(string $resource, string $id)
    {
        $config = $this->configFor($resource);
        if (! $config) {
            return redirect()->to(site_url('dashboard'));
        }
        $record = db_connect()->table($config['table'])->where($config['pk'], rawurldecode($id))->get()->getRowArray();
        if (! $record) {
            return redirect()->to(site_url('master/' . $resource))->with('error', 'Data yang dipilih tidak ditemukan.');
        }
        if ($resource === 'layanan' && $this->serviceIsUsed($record[$config['pk']])) {
            return redirect()->to(site_url('master/' . $resource))->with('error', 'Layanan ini sudah dipakai pada transaksi. Untuk menjaga nilai transaksi lama, tambahkan layanan baru dengan ID berbeda jika harga berubah.');
        }
        $records = db_connect()->table($config['table'])->orderBy($config['pk'], 'ASC')->get(250)->getResultArray();
        return view('master/index', [
            'pageTitle' => $config['title'], 'resource' => $resource, 'config' => $config,
            'records' => $records, 'search' => '', 'editRecord' => $record,
        ]);
    }

    private function collectInput(array $config, bool $isUpdate = false): array|string
    {
        $data = [];
        foreach ($config['fields'] as $field) {
            if ($isUpdate && $field['name'] === $config['pk']) {
                continue;
            }
            $name = $field['name'];
            $value = trim((string) $this->request->getPost($name));
            if ($value === '') {
                return $field['label'] . ' wajib diisi.';
            }
            if ($field['type'] === 'number') {
                if (! ctype_digit($value)) {
                    return $field['label'] . ' harus berupa angka bulat.';
                }
                if ($name === 'harga_per_kg' && (int) $value < 1) {
                    return $field['label'] . ' harus lebih dari 0.';
                }
                $data[$name] = (int) $value;
            } else {
                $max = (int) ($field['maxlength'] ?? 255);
                if (mb_strlen($value) > $max) {
                    return $field['label'] . ' maksimal ' . $max . ' karakter.';
                }
                $data[$name] = $value;
            }
        }
        return $data;
    }

    public function store(string $resource)
    {
        $config = $this->configFor($resource);
        if (! $config) return redirect()->to(site_url('dashboard'));
        $data = $this->collectInput($config);
        if (is_string($data)) return redirect()->back()->withInput()->with('error', $data);
        try {
            db_connect()->table($config['table'])->insert($data);
            return redirect()->to(site_url('master/' . $resource))->with('success', 'Data berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Data gagal ditambahkan. Periksa ID agar tidak duplikat dan pastikan data valid.');
        }
    }

    public function update(string $resource, string $id)
    {
        $config = $this->configFor($resource);
        if (! $config) return redirect()->to(site_url('dashboard'));
        if ($resource === 'layanan' && $this->serviceIsUsed(rawurldecode($id))) {
            return redirect()->to(site_url('master/' . $resource))->with('error', 'Layanan ini sudah dipakai pada transaksi. Tambahkan layanan baru dengan ID berbeda untuk menerapkan harga baru.');
        }
        $data = $this->collectInput($config, true);
        if (is_string($data)) return redirect()->back()->withInput()->with('error', $data);
        try {
            db_connect()->table($config['table'])->where($config['pk'], rawurldecode($id))->update($data);
            return redirect()->to(site_url('master/' . $resource))->with('success', 'Data berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Data gagal diperbarui. Periksa kembali nilai yang dimasukkan.');
        }
    }

    public function delete(string $resource, string $id)
    {
        $config = $this->configFor($resource);
        if (! $config) return redirect()->to(site_url('dashboard'));
        try {
            db_connect()->table($config['table'])->where($config['pk'], rawurldecode($id))->delete();
            return redirect()->to(site_url('master/' . $resource))->with('success', 'Data berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('master/' . $resource))->with('error', 'Data tidak dapat dihapus karena masih digunakan oleh transaksi atau detail transaksi.');
        }
    }
}
