<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        // Instansiasi model agar bisa digunakan di semua method
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Kelola Data Semua Produk & Stok',
            'produk' => $this->produkModel->findAll(), // Mengambil semua data
        ];

        return view('produk/index', $data);
    }

    
    public function create()
    {
        $data = [
            'title' => 'Form Tambah Produk'
        ];
    
        return view('produk/create', $data);
    }
    
    public function save()
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga'       => $this->request->getVar('harga'),
            'stok'        => $this->request->getVar('stok'),
        ];

        // Validasi server-side (lihat $validationRules di ProdukModel).
        // Mencegah harga/stok negatif, field kosong, dan kode_produk ganda
        // walaupun request dikirim langsung tanpa lewat form di browser.
        if (! $this->produkModel->save($data)) {
            session()->setFlashdata('error', implode(' ', $this->produkModel->errors()));
            session()->setFlashdata('old', $data);

            return redirect()->to('/produk/create')->withInput();
        }

        // Tampilkan pesan berhasil
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');

        // Kembali ke halaman daftar produk
        return redirect()->to('/produk');
    }


    public function edit($id)
    {
        $produk = $this->produkModel->find($id);

        if (! $produk) {
            session()->setFlashdata('error', 'Produk tidak ditemukan.');

            return redirect()->to('/produk');
        }

        $data = [
            'title'  => 'Form Ubah Data Produk',
            'produk' => $produk,
        ];

        return view('produk/edit', $data);
    }

    public function update($id)
    {
        if (! $this->produkModel->find($id)) {
            session()->setFlashdata('error', 'Produk tidak ditemukan.');

            return redirect()->to('/produk');
        }

        $data = [
            'id_produk'   => $id,
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga'       => $this->request->getVar('harga'),
            'stok'        => $this->request->getVar('stok'),
        ];

        if (! $this->produkModel->save($data)) {
            session()->setFlashdata('error', implode(' ', $this->produkModel->errors()));

            return redirect()->to('/produk/edit/' . $id)->withInput();
        }

        session()->setFlashdata('pesan', 'Data berhasil diubah.');

        return redirect()->to('/produk');
    }

    public function delete($id)
    {
        if (! $this->produkModel->find($id)) {
            session()->setFlashdata('error', 'Produk tidak ditemukan.');

            return redirect()->to('/produk');
        }

        $this->produkModel->delete($id);

        session()->setFlashdata('pesan', 'Data berhasil dihapus.');

        return redirect()->to('/produk');
    }
}