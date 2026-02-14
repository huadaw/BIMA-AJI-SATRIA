<?php

namespace App\Controllers;

use App\Models\MobilModel;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;

/**
 * Dashboard Controller
 * 
 * Controller untuk menampilkan halaman dashboard dengan statistik
 */
class Dashboard extends BaseController
{
    protected $mobilModel;
    protected $pelangganModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->mobilModel     = new MobilModel();
        $this->pelangganModel = new PelangganModel();
        $this->transaksiModel = new TransaksiModel();
    }

    /**
     * Tampilkan dashboard dengan statistik
     */
    public function index()
    {
        // Cek login ditangani oleh AuthFilter Global

        $data = [
            'title' => 'Dashboard',
            'statistik_mobil'     => $this->mobilModel->getStatistik(),
            'statistik_transaksi' => $this->transaksiModel->getStatistik(),
            'total_pelanggan'     => $this->pelangganModel->getTotalPelanggan(),
            'transaksi_aktif'     => $this->transaksiModel->getAktif(),
        ];

        return view('dashboard/index', $data);
    }
}
