<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logged_in') === true) {
            return null;
        }

        try {
            $db = db_connect();
            $hasAdmin = $db->table('users')->countAllResults() > 0;
            return redirect()->to($hasAdmin ? site_url('login') : site_url('setup'));
        } catch (\Throwable $e) {
            return redirect()->to(site_url('login'))->with('error', 'Database belum dapat diakses. Periksa konfigurasi database.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
