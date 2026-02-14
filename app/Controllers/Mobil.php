<?php

namespace App\Controllers;

use App\Models\MobilModel;

/**
 * Mobil Controller
 * 
 * Controller untuk menangani CRUD Data Mobil
 * Menggunakan Query Builder CI4 dan Validation
 */
class Mobil extends BaseController
{
    protected $mobilModel;

    public function __construct()
    {
        $this->mobilModel = new MobilModel();
    }

    /**
     * Tampilkan list data mobil
     * GET /mobil
     */
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Data Mobil',
            'mobil' => $this->mobilModel->findAll(),
        ];

        return view('mobil/index', $data);
    }

    /**
     * Tampilkan form tambah mobil
     * GET /mobil/create
     */
    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Tambah Mobil',
        ];

        return view('mobil/create', $data);
    }

    /**
     * Proses insert mobil
     * POST /mobil/store
     */
    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // Validasi input
        if (!$this->validate($this->mobilModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Insert ke database
        $data = [
            'kode_mobil'  => $this->request->getPost('kode_mobil'),
            'merk'        => $this->request->getPost('merk'),
            'tipe'        => $this->request->getPost('tipe'),
            'tahun'       => $this->request->getPost('tahun'),
            'plat_nomor'  => strtoupper($this->request->getPost('plat_nomor')),
            'harga_sewa'  => $this->request->getPost('harga_sewa'),
            'status'      => 'Tersedia',
        ];

        if ($this->mobilModel->insert($data)) {
            return redirect()->to('/mobil')->with('success', 'Data mobil berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data mobil!');
        }
    }

    /**
     * Tampilkan form edit mobil
     * GET /mobil/edit/:id
     */
    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $mobil = $this->mobilModel->find($id);

        if (!$mobil) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan!');
        }

        $data = [
            'title' => 'Edit Mobil',
            'mobil' => $mobil,
        ];

        return view('mobil/edit', $data);
    }

    /**
     * Proses update mobil
     * POST /mobil/update/:id
     */
    public function update($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $mobil = $this->mobilModel->find($id);

        if (!$mobil) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan!');
        }

        // Validasi input
        if (!$this->validate($this->mobilModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update database
        $data = [
            'kode_mobil'  => $this->request->getPost('kode_mobil'),
            'merk'        => $this->request->getPost('merk'),
            'tipe'        => $this->request->getPost('tipe'),
            'tahun'       => $this->request->getPost('tahun'),
            'plat_nomor'  => strtoupper($this->request->getPost('plat_nomor')),
            'harga_sewa'  => $this->request->getPost('harga_sewa'),
        ];

        if ($this->mobilModel->update($id, $data)) {
            return redirect()->to('/mobil')->with('success', 'Data mobil berhasil diubah!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengubah data mobil!');
        }
    }

    /**
     * Hapus mobil
     * POST /mobil/delete/:id
     */
    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $mobil = $this->mobilModel->find($id);

        if (!$mobil) {
            return redirect()->to('/mobil')->with('error', 'Data mobil tidak ditemukan!');
        }

        if ($this->mobilModel->delete($id)) {
            return redirect()->to('/mobil')->with('success', 'Data mobil berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus data mobil!');
        }
    }

    /**
     * Get mobil tersedia (untuk kombo box rental)
     * Return JSON
     */
    public function getTersedia()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'Unauthorized'], 401);
        }

        $mobil = $this->mobilModel->getTersedia();
        return $this->response->setJSON($mobil);
    }
}
