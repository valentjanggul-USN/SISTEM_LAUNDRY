<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $summary = $db->query("SELECT COUNT(*) AS total_transaksi, COALESCE(SUM(t.berat),0) AS total_berat, COALESCE(SUM(t.berat * l.harga_per_kg),0) AS total_pendapatan FROM transaksi t JOIN layanan l ON l.id_layanan = t.id_layanan")->getRowArray();

        $summary['total_pelanggan'] = $db->table('pelanggan')->countAllResults();
        $summary['total_barang'] = $db->table('barang')->countAllResults();
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $summary['transaksi_bulan_ini'] = $db->table('transaksi')->where('tanggal >=', $monthStart)->where('tanggal <=', $monthEnd)->countAllResults();

        $recent = $db->query("SELECT t.no_nota, t.tanggal, p.nama_pelanggan, t.berat, l.nama_layanan, l.harga_per_kg, (t.berat * l.harga_per_kg) AS total, pf.nama_parfum FROM transaksi t JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan JOIN layanan l ON l.id_layanan = t.id_layanan JOIN parfum pf ON pf.id_parfum = t.id_parfum ORDER BY t.tanggal DESC, t.no_nota DESC LIMIT 6")->getResultArray();

        $topItems = $db->query("SELECT b.nama_barang, SUM(d.qty) AS jumlah FROM detail_transaksi d JOIN barang b ON b.id_barang = d.id_barang GROUP BY b.id_barang, b.nama_barang ORDER BY jumlah DESC LIMIT 5")->getResultArray();

        return view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'summary'   => $summary,
            'recent'    => $recent,
            'topItems'  => $topItems,
        ]);
    }
}
