<?php

namespace App\Controllers;

use DateTime;

class Transactions extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $builder = $db->table('transaksi t')
            ->select('t.no_nota, t.tanggal, t.berat, p.nama_pelanggan, l.nama_layanan, l.harga_per_kg, pf.nama_parfum, (t.berat * l.harga_per_kg) AS total')
            ->join('pelanggan p', 'p.id_pelanggan = t.id_pelanggan')
            ->join('layanan l', 'l.id_layanan = t.id_layanan')
            ->join('parfum pf', 'pf.id_parfum = t.id_parfum')
            ->orderBy('t.tanggal', 'DESC')->orderBy('t.no_nota', 'DESC');

        $q = trim((string) $this->request->getGet('q'));
        $from = (string) $this->request->getGet('from');
        $to = (string) $this->request->getGet('to');
        if ($q !== '') {
            $builder->groupStart()->like('t.no_nota', $q)->orLike('p.nama_pelanggan', $q)->groupEnd();
        }
        if ($this->validDate($from)) $builder->where('t.tanggal >=', $from);
        if ($this->validDate($to)) $builder->where('t.tanggal <=', $to);

        return view('transactions/index', [
            'pageTitle' => 'Riwayat Transaksi', 'records' => $builder->get(300)->getResultArray(),
            'search' => $q, 'from' => $from, 'to' => $to,
        ]);
    }

    public function create()
    {
        $db = db_connect();
        return view('transactions/create', [
            'pageTitle' => 'Transaksi Baru',
            'customers' => $db->table('pelanggan')->orderBy('nama_pelanggan')->get()->getResultArray(),
            'services' => $db->table('layanan')->orderBy('nama_layanan')->get()->getResultArray(),
            'perfumes' => $db->table('parfum')->orderBy('nama_parfum')->get()->getResultArray(),
            'items' => $db->table('barang')->orderBy('nama_barang')->get()->getResultArray(),
        ]);
    }

    private function validDate(string $date): bool
    {
        if ($date === '') return false;
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    private function generateInvoiceNumber(string $date): string
    {
        $prefix = 'INV-' . date('ymd', strtotime($date)) . '-';
        $db = db_connect();
        $last = $db->table('transaksi')->select('no_nota')->like('no_nota', $prefix, 'after')->orderBy('no_nota', 'DESC')->get(1)->getRowArray();
        $number = 1;
        if ($last && preg_match('/-(\d{3})$/', $last['no_nota'], $matches)) {
            $number = ((int) $matches[1]) + 1;
        }
        return $prefix . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
    }

    public function store()
    {
        $db = db_connect();
        $date = trim((string) $this->request->getPost('tanggal'));
        $customerId = trim((string) $this->request->getPost('id_pelanggan'));
        $serviceId = trim((string) $this->request->getPost('id_layanan'));
        $perfumeId = trim((string) $this->request->getPost('id_parfum'));
        $weightRaw = str_replace(',', '.', trim((string) $this->request->getPost('berat')));
        $goods = $this->request->getPost('barang_id');
        $qtys = $this->request->getPost('qty');

        if (! $this->validDate($date)) return redirect()->back()->withInput()->with('error', 'Tanggal transaksi tidak valid.');
        if (! is_numeric($weightRaw) || (float) $weightRaw <= 0 || (float) $weightRaw > 999.99) {
            return redirect()->back()->withInput()->with('error', 'Berat harus lebih dari 0 dan maksimal 999,99 kg.');
        }
        $weight = number_format((float) $weightRaw, 2, '.', '');
        if (! $db->table('pelanggan')->where('id_pelanggan', $customerId)->countAllResults()) return redirect()->back()->withInput()->with('error', 'Pelanggan tidak ditemukan.');
        $service = $db->table('layanan')->where('id_layanan', $serviceId)->get()->getRowArray();
        if (! $service) return redirect()->back()->withInput()->with('error', 'Layanan tidak ditemukan.');
        if (! $db->table('parfum')->where('id_parfum', $perfumeId)->countAllResults()) return redirect()->back()->withInput()->with('error', 'Parfum tidak ditemukan.');

        if (! is_array($goods) || ! is_array($qtys) || count($goods) !== count($qtys)) {
            return redirect()->back()->withInput()->with('error', 'Tambahkan minimal satu jenis barang pada transaksi.');
        }

        $items = [];
        foreach ($goods as $index => $goodId) {
            $goodId = trim((string) $goodId);
            $qtyRaw = trim((string) ($qtys[$index] ?? ''));
            if ($goodId === '' && $qtyRaw === '') continue;
            if ($goodId === '' || ! ctype_digit($qtyRaw) || (int) $qtyRaw < 1) {
                return redirect()->back()->withInput()->with('error', 'Setiap rincian barang harus memiliki jenis barang dan jumlah minimal 1.');
            }
            $items[$goodId] = ($items[$goodId] ?? 0) + (int) $qtyRaw;
        }
        if (count($items) < 1) return redirect()->back()->withInput()->with('error', 'Tambahkan minimal satu jenis barang.');
        $validGoods = $db->table('barang')->whereIn('id_barang', array_keys($items))->countAllResults();
        if ($validGoods !== count($items)) return redirect()->back()->withInput()->with('error', 'Ada jenis barang yang tidak tersedia. Periksa kembali rincian.');

        $invoice = $this->generateInvoiceNumber($date);
        $db->transBegin();
        try {
            $db->table('transaksi')->insert([
                'no_nota' => $invoice,
                'tanggal' => $date,
                'id_pelanggan' => $customerId,
                'id_layanan' => $serviceId,
                'berat' => $weight,
                'id_parfum' => $perfumeId,
            ]);
            foreach ($items as $goodId => $qty) {
                $db->table('detail_transaksi')->insert([
                    'no_nota' => $invoice,
                    'id_barang' => $goodId,
                    'qty' => $qty,
                ]);
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Transaksi gagal disimpan. Periksa kembali data dan koneksi database.');
        }

        $total = (float) $weight * (int) $service['harga_per_kg'];
        return redirect()->to(site_url('transaksi/' . rawurlencode($invoice)))->with('success', 'Transaksi berhasil disimpan. Total: ' . format_rupiah($total));
    }

    private function transactionData(string $invoice): ?array
    {
        $db = db_connect();
        $header = $db->query("SELECT t.*, p.nama_pelanggan, p.no_telp, l.nama_layanan, l.harga_per_kg, pf.nama_parfum, (t.berat * l.harga_per_kg) AS total FROM transaksi t JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan JOIN layanan l ON l.id_layanan=t.id_layanan JOIN parfum pf ON pf.id_parfum=t.id_parfum WHERE t.no_nota = ?", [$invoice])->getRowArray();
        if (! $header) return null;
        $details = $db->query('SELECT d.qty, b.id_barang, b.nama_barang FROM detail_transaksi d JOIN barang b ON b.id_barang=d.id_barang WHERE d.no_nota = ? ORDER BY b.nama_barang', [$invoice])->getResultArray();
        return ['header' => $header, 'details' => $details];
    }

    public function show(string $invoice)
    {
        $data = $this->transactionData(rawurldecode($invoice));
        if (! $data) return redirect()->to(site_url('transaksi'))->with('error', 'Transaksi tidak ditemukan.');
        return view('transactions/show', ['pageTitle' => 'Detail Transaksi', 'data' => $data]);
    }

    public function receipt(string $invoice)
    {
        $data = $this->transactionData(rawurldecode($invoice));
        if (! $data) return redirect()->to(site_url('transaksi'))->with('error', 'Transaksi tidak ditemukan.');
        return view('transactions/receipt', ['data' => $data]);
    }
}
