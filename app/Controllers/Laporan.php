<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

/**
 * Laporan Controller
 * 
 * Controller untuk menampilkan laporan transaksi sewa rentang tanggal
 */
class Laporan extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    /**
     * Tampilkan halaman laporan
     * GET /laporan
     */
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // Default: tampilkan laporan bulan ini
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        if ($bulan == 'all' && $tahun == 'all') {
            // 1. Semua Data (All Time)
            $laporan = $this->transaksiModel->getTransaksiDetail(); // Ambil semua
            $dari = 'Awal';
            $sampai = 'Akhir';
        } elseif ($bulan == 'all') {
            // 2. Semua Bulan di Tahun Tertentu (Annual)
            $dari = "$tahun-01-01";
            $sampai = "$tahun-12-31";
            $laporan = $this->transaksiModel->getLaporanByRange($dari, $sampai);
        } elseif ($tahun == 'all') {
            // 3. Bulan Tertentu di Semua Tahun (Jarang, anggap semua)
            $laporan = $this->transaksiModel->getTransaksiDetail();
            $dari = 'Awal';
            $sampai = 'Akhir';
        } else {
            // 4. Spesifik Bulan & Tahun
            $dari = "$tahun-$bulan-01";
            $sampai = date('Y-m-t', mktime(0, 0, 0, $bulan, 1, $tahun));
            
            // Get data laporan
            $laporan = $this->transaksiModel->getLaporanByRange($dari, $sampai);
        }

        // Hitung total
        $total_sewa = 0;
        $total_denda = 0;
        $total_pembayaran = 0;

        foreach ($laporan as $item) {
            $total_sewa += $item['total_sewa'];
            $total_denda += $item['denda'];
            $total_pembayaran += $item['total_pembayaran'];
        }

        $data = [
            'title' => 'Laporan Transaksi',
            'laporan' => $laporan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'dari' => $dari,
            'sampai' => $sampai,
            'total_sewa' => $total_sewa,
            'total_denda' => $total_denda,
            'total_pembayaran' => $total_pembayaran,
        ];

        return view('laporan/index', $data);
    }

    /**
     * Export laporan ke PDF
     * GET /laporan/pdf?bulan=...&tahun=...
     * 
     * Memerlukan library Dompdf
     */
    public function pdf()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // Ambil filter
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        if ($bulan == 'all' && $tahun == 'all') {
            // 1. All Time
            $laporan = $this->transaksiModel->getTransaksiDetail();
            $dari = 'Awal';
            $sampai = 'Akhir';
            $periodeLabel = 'Semua Periode';
            $filenameString = 'Semua_Periode';
        } elseif ($bulan == 'all') {
            // 2. Annual
            $dari = "$tahun-01-01";
            $sampai = "$tahun-12-31";
            $laporan = $this->transaksiModel->getLaporanByRange($dari, $sampai);
            $periodeLabel = "Tahun $tahun";
            $filenameString = "Tahun_$tahun";
        } elseif ($tahun == 'all') {
             // 3. Fallback
            $laporan = $this->transaksiModel->getTransaksiDetail();
            $dari = 'Awal';
            $sampai = 'Akhir';
            $periodeLabel = 'Semua Periode';
            $filenameString = 'Semua_Periode';
        } else {
            // 4. Specific
            $dari = "$tahun-$bulan-01";
            $sampai = date('Y-m-t', mktime(0, 0, 0, $bulan, 1, $tahun));
            $laporan = $this->transaksiModel->getLaporanByRange($dari, $sampai);
            $periodeLabel = date('F Y', strtotime($dari));
            $filenameString = $bulan . '-' . $tahun;
        }

        // Hitung total
        $total_sewa = 0;
        $total_denda = 0;
        $total_pembayaran = 0;

        foreach ($laporan as $item) {
            $total_sewa += $item['total_sewa'];
            $total_denda += $item['denda'];
            $total_pembayaran += $item['total_pembayaran'];
        }

        $data = [
            'laporan' => $laporan,
            'dari' => $dari,
            'sampai' => $sampai,
            'periodeLabel' => $periodeLabel, // Variable baru untuk View PDF
            'total_sewa' => $total_sewa,
            'total_denda' => $total_denda,
            'total_pembayaran' => $total_pembayaran,
        ];

        // Generate PDF
        $dompdf = new \Dompdf\Dompdf();
        $html = view('laporan/pdf_view', $data);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        // Stream PDF (Download)
        $filename = 'Laporan_Rental_' . $filenameString . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
    }
}
