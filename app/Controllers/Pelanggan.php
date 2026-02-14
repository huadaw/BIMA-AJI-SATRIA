<?php

namespace App\Controllers;

use App\Models\PelangganModel;

/**
 * Pelanggan Controller
 * 
 * Controller untuk menangani CRUD Data Pelanggan
 */
class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    /**
     * Tampilkan list data pelanggan
     * GET /pelanggan
     */
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Data Pelanggan',
            'pelanggan' => $this->pelangganModel->findAll(),
        ];

        return view('pelanggan/index', $data);
    }

    /**
     * Tampilkan form tambah pelanggan
     * GET /pelanggan/create
     */
    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Tambah Pelanggan',
        ];

        return view('pelanggan/create', $data);
    }

    /**
     * Proses insert pelanggan
     * POST /pelanggan/store
     */
    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // Validasi input
        if (!$this->validate($this->pelangganModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Insert ke database
        $data = [
            'nama'    => $this->request->getPost('nama'),
            'alamat'  => $this->request->getPost('alamat'),
            'no_ktp'  => $this->request->getPost('no_ktp'),
            'no_hp'   => $this->request->getPost('no_hp'),
        ];

        if ($this->pelangganModel->insert($data)) {
            return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data pelanggan!');
        }
    }

    /**
     * Tampilkan form edit pelanggan
     * GET /pelanggan/edit/:id
     */
    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $pelanggan = $this->pelangganModel->find($id);

        if (!$pelanggan) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan!');
        }

        $data = [
            'title' => 'Edit Pelanggan',
            'pelanggan' => $pelanggan,
        ];

        return view('pelanggan/edit', $data);
    }

    /**
     * Proses update pelanggan
     * POST /pelanggan/update/:id
     */
    public function update($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $pelanggan = $this->pelangganModel->find($id);

        if (!$pelanggan) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan!');
        }

        // Validasi input
        if (!$this->validate($this->pelangganModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update database
        $data = [
            'nama'    => $this->request->getPost('nama'),
            'alamat'  => $this->request->getPost('alamat'),
            'no_ktp'  => $this->request->getPost('no_ktp'),
            'no_hp'   => $this->request->getPost('no_hp'),
        ];

        if ($this->pelangganModel->update($id, $data)) {
            return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diubah!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengubah data pelanggan!');
        }
    }

    /**
     * Hapus pelanggan
     * POST /pelanggan/delete/:id
     */
    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $pelanggan = $this->pelangganModel->find($id);

        if (!$pelanggan) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan!');
        }

        try {
            if ($this->pelangganModel->delete($id)) {
                return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
            } else {
                return redirect()->back()->with('error', 'Gagal menghapus data pelanggan!');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Cek kode error FK Constraint (1451)
            if ($e->getCode() == 1451) {
                return redirect()->back()->with('error', 'Data pelanggan tidak bisa dihapus karena masih memiliki riwayat transaksi! Silakan hapus transaksi terkait terlebih dahulu.');
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan database saat menghapus data!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Search pelanggan by KTP atau Nama
     * GET /pelanggan/search?q=...
     * Return JSON
     */
    public function search()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'Unauthorized'], 401);
        }

        $keyword = $this->request->getGet('q');
        
        if (empty($keyword)) {
            return $this->response->setJSON([]);
        }

        $pelanggan = $this->pelangganModel->search($keyword);
        return $this->response->setJSON($pelanggan);
    }
}
