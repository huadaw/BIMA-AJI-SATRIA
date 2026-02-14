<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\MobilModel;
use App\Models\PelangganModel;

/**
 * Transaksi Controller
 * 
 * Controller untuk menangani Transaksi Sewa dan Pengembalian Mobil
 * Menggunakan transaksi database (commit/rollback) untuk konsistensi data
 * Perhitungan otomatis lama sewa dan denda
 */
class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $mobilModel;
    protected $pelangganModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->mobilModel     = new MobilModel();
        $this->pelangganModel = new PelangganModel();
    }

    /**
     * Tampilkan list transaksi aktif
     * GET /transaksi
     */
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Transaksi Sewa',
            'transaksi' => $this->transaksiModel->getTransaksiDetail(),
        ];

        return view('transaksi/index', $data);
    }

    /**
     * Tampilkan form sewa mobil
     * GET /transaksi/sewa
     */
    public function sewa()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Form Sewa Mobil',
            'mobil_tersedia' => $this->mobilModel->findAll(), // DEBUG: Tampilkan semua mobil dulu
            'pelanggan' => $this->pelangganModel->findAll(),
        ];

        return view('transaksi/sewa', $data);
    }

    /**
     * Proses sewa mobil
     * POST /transaksi/proses_sewa
     * 
     * Menggunakan transaksi database untuk memastikan:
     * 1. Data transaksi terinsert
     * 2. Status mobil berubah menjadi "Disewa" (via trigger)
     * 3. Dengan commit atau rollback atomik
     */
    public function proses_sewa()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // Validasi input
        if (!$this->validate([
            'id_pelanggan' => 'required|integer',
            'id_mobil' => 'required|integer',
            'tanggal_sewa' => 'required', // Validation format santai dulu, nanti diformat manual
            'tanggal_kembali' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_pelanggan = $this->request->getPost('id_pelanggan');
        $id_mobil = $this->request->getPost('id_mobil');
        // Format input datetime-local (T) ke format MySQL (spasi)
        $tanggal_sewa = str_replace('T', ' ', $this->request->getPost('tanggal_sewa'));
        $tanggal_kembali = str_replace('T', ' ', $this->request->getPost('tanggal_kembali'));
        
        // Tambah detik :00 jika perlu (format Y-m-d H:i)
        if (strlen($tanggal_sewa) == 16) $tanggal_sewa .= ':00';
        if (strlen($tanggal_kembali) == 16) $tanggal_kembali .= ':00';

        // Validasi pelanggan ada
        $pelanggan = $this->pelangganModel->find($id_pelanggan);
        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Pelanggan tidak ditemukan!');
        }

        // Validasi mobil ada dan tersedia
        $mobil = $this->mobilModel->find($id_mobil);
        if (!$mobil) {
            return redirect()->back()->with('error', 'Mobil tidak ditemukan!');
        }

        if ($mobil['status'] !== 'Tersedia') {
            return redirect()->back()->with('error', 'Mobil tidak tersedia untuk disewa!');
        }

        // Validasi tanggal kembali > tanggal sewa
        if (strtotime($tanggal_kembali) <= strtotime($tanggal_sewa)) {
            return redirect()->back()->with('error', 'Tanggal kembali harus setelah tanggal sewa!');
        }

        $db = \Config\Database::connect();

        try {
            // Start transaction
            $db->transStart();

            // Hitung lama sewa
            $lama_sewa = $this->transaksiModel->hitungLamaSewa(
                substr($tanggal_sewa, 0, 10),
                substr($tanggal_kembali, 0, 10)
            );

            // Hitung total sewa
            $total_sewa = $lama_sewa * $mobil['harga_sewa'];

            // Insert transaksi
            $data_transaksi = [
                'id_pelanggan'               => $id_pelanggan,
                'id_mobil'                   => $id_mobil,
                'tanggal_sewa'               => $tanggal_sewa,
                'tanggal_kembali_dijadwalkan' => $tanggal_kembali,
                'lama_sewa_dijadwalkan'      => $lama_sewa,
                'harga_sewa_per_hari'        => $mobil['harga_sewa'],
                'total_sewa'                 => $total_sewa,
                'status'                     => 'Proses',
            ];

            $this->transaksiModel->insert($data_transaksi);

            // Complete transaction
            $db->transComplete();

            // Cek status transaksi
            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal membuat transaksi sewa!');
            }

            return redirect()->to('/transaksi')
                            ->with('success', 'Transaksi sewa berhasil dibuat! Status mobil otomatis berubah menjadi "Disewa".');

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Transaksi sewa error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat transaksi!');
        }
    }

    /**
     * Tampilkan form pengembalian mobil
     * GET /transaksi/kembali/:id_transaksi
     */
    public function kembali($id_transaksi)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $transaksi = $this->transaksiModel->getDetailById($id_transaksi);

        if (!$transaksi) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan!');
        }

        if ($transaksi['status'] !== 'Proses') {
            return redirect()->to('/transaksi')->with('error', 'Hanya transaksi dengan status "Proses" yang bisa dikembalikan!');
        }

        $data = [
            'title' => 'Pengembalian Mobil',
            'transaksi' => $transaksi,
        ];

        return view('transaksi/kembali', $data);
    }

    /**
     * Proses pengembalian mobil
     * POST /transaksi/proses_kembali/:id_transaksi
     * 
     * Menggunakan transaksi database untuk memastikan:
     * 1. Hitung lama sewa real
     * 2. Hitung denda keterlambatan
     * 3. Update total pembayaran
     * 4. Update status transaksi menjadi "Dikembalikan"
     * 5. Status mobil berubah menjadi "Tersedia" (via trigger)
     */
    public function proses_kembali($id_transaksi)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // Validasi input
        if (!$this->validate([
            'tanggal_kembali_real' => 'required', // Validation format santai dulu
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $transaksi = $this->transaksiModel->find($id_transaksi);

        if (!$transaksi) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan!');
        }

        if ($transaksi['status'] !== 'Proses') {
            return redirect()->to('/transaksi')->with('error', 'Transaksi sudah diproses sebelumnya!');
        }

        if ($transaksi['status'] !== 'Proses') {
            return redirect()->to('/transaksi')->with('error', 'Transaksi sudah diproses sebelumnya!');
        }

        // Format input datetime-local (T) ke format MySQL (spasi)
        $tanggal_kembali_real = str_replace('T', ' ', $this->request->getPost('tanggal_kembali_real'));
        if (strlen($tanggal_kembali_real) == 16) $tanggal_kembali_real .= ':00';
        $db = \Config\Database::connect();

        try {
            // Start transaction
            $db->transStart();

            // Hitung lama sewa real
            $lama_sewa_real = $this->transaksiModel->hitungLamaSewa(
                substr((string)$transaksi['tanggal_sewa'], 0, 10),
                substr($tanggal_kembali_real, 0, 10)
            );

            // Hitung denda menggunakan helper function
            $denda = hitungDenda(
                (string)$transaksi['tanggal_kembali_dijadwalkan'],
                $tanggal_kembali_real
            );

            // Hitung total pembayaran
            $total_pembayaran = $transaksi['total_sewa'] + $denda;

            // Update transaksi
            $data_update = [
                'tanggal_kembali_real' => $tanggal_kembali_real,
                'lama_sewa_real' => $lama_sewa_real,
                'denda' => $denda,
                'total_pembayaran' => $total_pembayaran,
                'status' => 'Dikembalikan',
            ];

            $this->transaksiModel->update($id_transaksi, $data_update);

            // Complete transaction
            $db->transComplete();

            // Cek status transaksi
            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal memproses pengembalian!');
            }

            // Format pesan detail
            $pesan = "Pengembalian mobil berhasil diproses!\n";
            if ($denda > 0) {
                $pesan .= "Denda keterlambatan: " . formatRupiah($denda) . "\n";
            }
            $pesan .= "Total pembayaran: " . formatRupiah($total_pembayaran);

            return redirect()->to('/transaksi')
                            ->with('success', $pesan);

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Proses kembali error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pengembalian!');
        }
    }

    /**
     * Lihat detail transaksi
     * GET /transaksi/detail/:id
     */
    public function detail($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $transaksi = $this->transaksiModel->getDetailById($id);

        if (!$transaksi) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan!');
        }

        $data = [
            'title' => 'Detail Transaksi',
            'transaksi' => $transaksi,
        ];

        return view('transaksi/detail', $data);
    }

    /**
     * Hapus transaksi (Hanya untuk keperluan reset/admin)
     * POST /transaksi/hapus/:id
     */
    public function hapus($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/transaksi')->with('error', 'Data transaksi tidak ditemukan.');
        }

        // Jika status masih 'Proses' (Mobil sedang disewa), kembalikan status mobil jadi 'Tersedia'
        if ($transaksi['status'] === 'Proses') {
            $mobilModel = new \App\Models\MobilModel(); // Assuming MobilModel is in App\Models
            $mobilModel->update($transaksi['id_mobil'], ['status' => 'Tersedia']);
        }

        // Hapus data transaksi
        $this->transaksiModel->delete($id);

        return redirect()->to('/transaksi')->with('success', 'Data transaksi berhasil dihapus.');
    }

    /**
     * Get data transaksi for AJAX
     * GET /transaksi/get_data/:id
     * Return JSON
     */
    public function get_data($id)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'Unauthorized'], 401);
        }

        $transaksi = $this->transaksiModel->getDetailById($id);

        if (!$transaksi) {
            return $this->response->setJSON(['error' => 'Transaksi not found'], 404);
        }

        return $this->response->setJSON($transaksi);
    }
}
