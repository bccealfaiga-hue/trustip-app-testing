<?php

class Keranjang extends Controller {

    public function index ()
    {
        $data['judul'] = 'Keranjang';
        $data['keranjang'] = $this->model('Keranjang_model')->getAllKeranjang();

        $this->view('templates/header', $data);
        $this->view('keranjang/index', $data);
        $this->view('templates/footer');
    }

    // --- TAMBAHKAN FUNGSI INI AGAR BISA TAMBAH BARANG ---
    public function tambah($id_barang)
    {
        // Panggil model tambahKeKeranjang
        if( $this->model('Keranjang_model')->tambahKeKeranjang($id_barang) > 0 ) {
            // Jika berhasil
            // Flasher::setFlash('berhasil', 'ditambahkan ke keranjang', 'success');
            header('Location: ' . BASEURL . '/keranjang'); // Atau /home
            exit;
        } else {
            // Jika gagal (atau barang sudah ada)
            // Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/keranjang');
            exit;
        }
    }

    // Fungsi Hapus yang dipanggil tombol Hapus di View
    public function hapus($id)
    {
        if( $this->model('Keranjang_model')->hapusKeranjang($id) > 0 ) {
            header('Location: ' . BASEURL . '/keranjang');
            exit;
        }
    }
}