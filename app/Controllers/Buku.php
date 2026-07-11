<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected BukuModel $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    /**
     * Aturan validasi dipakai bersama oleh store() & update()
     */
    private function aturanValidasi(?int $id = null): array
    {
        $isbnRule = $id
            ? "required|min_length[10]|max_length[20]|is_unique[buku.isbn,id,{$id}]"
            : 'required|min_length[10]|max_length[20]|is_unique[buku.isbn]';

        $tahunSekarang = (int) date('Y');

        return [
            'isbn'    => [
                'rules'  => $isbnRule,
                'errors' => [
                    'required'   => 'ISBN wajib diisi.',
                    'min_length' => 'ISBN minimal 10 karakter.',
                    'max_length' => 'ISBN maksimal 20 karakter.',
                    'is_unique'  => 'ISBN ini sudah terdaftar.',
                ],
            ],
            'judul'   => [
                'rules'  => 'required|min_length[2]|max_length[255]',
                'errors' => [
                    'required'   => 'Judul buku wajib diisi.',
                    'min_length' => 'Judul terlalu pendek.',
                ],
            ],
            'penulis' => [
                'rules'  => 'required|min_length[2]|max_length[255]',
                'errors' => [
                    'required'   => 'Nama penulis wajib diisi.',
                    'min_length' => 'Nama penulis terlalu pendek.',
                ],
            ],
            'tahun'   => [
                'rules'  => "required|numeric|greater_than[1000]|less_than_equal_to[{$tahunSekarang}]",
                'errors' => [
                    'required'          => 'Tahun terbit wajib diisi.',
                    'numeric'           => 'Tahun harus berupa angka.',
                    'greater_than'      => 'Tahun tidak valid.',
                    'less_than_equal_to'=> "Tahun tidak boleh lebih dari {$tahunSekarang}.",
                ],
            ],
            'stok'    => [
                'rules'  => 'required|numeric|greater_than_equal_to[0]',
                'errors' => [
                    'required'             => 'Stok wajib diisi.',
                    'numeric'              => 'Stok harus berupa angka.',
                    'greater_than_equal_to'=> 'Stok tidak boleh negatif.',
                ],
            ],
        ];
    }

    /**
     * GET /buku
     * Menampilkan seluruh data buku, mendukung pencarian sederhana lewat ?q=
     */
    public function index()
    {
        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $data['daftarBuku'] = $this->bukuModel
                ->groupStart()
                    ->like('judul', $keyword)
                    ->orLike('penulis', $keyword)
                    ->orLike('isbn', $keyword)
                ->groupEnd()
                ->orderBy('judul', 'ASC')
                ->findAll();
        } else {
            $data['daftarBuku'] = $this->bukuModel->orderBy('judul', 'ASC')->findAll();
        }

        $data['keyword'] = $keyword;
        $data['title']   = 'Daftar Buku';

        return view('templates/header', $data)
            . view('buku/index', $data)
            . view('templates/footer');
    }

    /**
     * GET /buku/tambah
     */
    public function create()
    {
        $data['title'] = 'Tambah Buku';
        $data['buku']  = null; // form kosong

        return view('templates/header', $data)
            . view('buku/create', $data)
            . view('templates/footer');
    }

    /**
     * POST /buku/simpan
     */
    public function store()
    {
        if (! $this->validate($this->aturanValidasi())) {
            $data['title']      = 'Tambah Buku';
            $data['buku']       = null;
            $data['validation'] = $this->validator;
            // kembalikan input lama supaya tidak perlu ketik ulang
            $data['old']        = $this->request->getPost();

            return view('templates/header', $data)
                . view('buku/create', $data)
                . view('templates/footer');
        }

        $this->bukuModel->save([
            'isbn'    => $this->request->getPost('isbn'),
            'judul'   => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'tahun'   => $this->request->getPost('tahun'),
            'stok'    => $this->request->getPost('stok'),
        ]);

        return redirect()->to('/buku')->with('sukses', 'Buku baru berhasil ditambahkan.');
    }

    /**
     * GET /buku/edit/{id}
     */
    public function edit($id = null)
    {
        $buku = $this->bukuModel->find($id);

        if (! $buku) {
            return redirect()->to('/buku')->with('gagal', 'Data buku tidak ditemukan.');
        }

        $data['title'] = 'Edit Buku';
        $data['buku']  = $buku;

        return view('templates/header', $data)
            . view('buku/edit', $data)
            . view('templates/footer');
    }

    /**
     * POST /buku/update/{id}
     */
    public function update($id = null)
    {
        $buku = $this->bukuModel->find($id);

        if (! $buku) {
            return redirect()->to('/buku')->with('gagal', 'Data buku tidak ditemukan.');
        }

        if (! $this->validate($this->aturanValidasi((int) $id))) {
            $data['title']      = 'Edit Buku';
            $data['buku']       = array_merge($buku, $this->request->getPost());
            $data['validation'] = $this->validator;

            return view('templates/header', $data)
                . view('buku/edit', $data)
                . view('templates/footer');
        }

        $this->bukuModel->update($id, [
            'isbn'    => $this->request->getPost('isbn'),
            'judul'   => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'tahun'   => $this->request->getPost('tahun'),
            'stok'    => $this->request->getPost('stok'),
        ]);

        return redirect()->to('/buku')->with('sukses', 'Perubahan data buku berhasil disimpan.');
    }

    /**
     * GET /buku/hapus/{id}
     */
    public function delete($id = null)
    {
        $buku = $this->bukuModel->find($id);

        if (! $buku) {
            return redirect()->to('/buku')->with('gagal', 'Data buku tidak ditemukan.');
        }

        $this->bukuModel->delete($id);

        return redirect()->to('/buku')->with('sukses', "Buku \"{$buku['judul']}\" berhasil dihapus.");
    }
}
