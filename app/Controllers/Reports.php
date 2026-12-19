<?php

namespace App\Controllers;

use DateTime;

class Reports extends BaseController
{
    public function index()
    {
        $from = (string) $this->request->getGet('from');
        $to = (string) $this->request->getGet('to');
        if ($from === '') $from = date('Y-m-01');
        if ($to === '') $to = date('Y-m-d');

        $validFrom = $this->validDate($from);
        $validTo = $this->validDate($to);
        if (! $validFrom || ! $validTo || $from > $to) {
            return redirect()->to(site_url('laporan'))->with('error', 'Rentang tanggal laporan tidak valid.');
        }

        $db = db_connect();
        $summary = $db->query("SELECT COUNT(*) AS total_transaksi, COALESCE(SUM(t.berat),0) AS total_berat, COALESCE(SUM(t.berat * l.harga_per_kg),0) AS total_pendapatan FROM transaksi t JOIN layanan l ON l.id_layanan=t.id_layanan WHERE t.tanggal BETWEEN ? AND ?", [$from, $to])->getRowArray();
        $records = $db->query("SELECT t.no_nota, t.tanggal, p.nama_pelanggan, l.nama_layanan, t.berat, l.harga_per_kg, pf.nama_parfum, (t.berat * l.harga_per_kg) AS total FROM transaksi t JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan JOIN layanan l ON l.id_layanan=t.id_layanan JOIN parfum pf ON pf.id_parfum=t.id_parfum WHERE t.tanggal BETWEEN ? AND ? ORDER BY t.tanggal DESC, t.no_nota DESC", [$from, $to])->getResultArray();

        return view('reports/index', [
            'pageTitle' => 'Laporan', 'from' => $from, 'to' => $to,
            'summary' => $summary, 'records' => $records,
        ]);
    }

    private function validDate(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
