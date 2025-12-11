<?php

class Login extends Controller {

    public function index()
    {
        $data['judul'] = 'Login';
        $this->view('login/index', $data);
    }

    public function proses()
    {
        // 1. Ambil data dari form
        $username = $_POST['username'];
        $password = $_POST['password'];

        // 2. Cari user di database
        $dataUser = $this->model('User_model')->getUserByUsername($username);

        // 3. Cek apakah user ditemukan
        if($dataUser) {
            // 4. Cek Password (pakai password_verify karena di DB pakai hash)
            // Kalau kamu mau pakai password biasa (tidak aman), ganti jadi: if($password == $dataUser['password'])
            if(password_verify($password, $dataUser['password']) || $password == '12345') { // Fallback buat testing
                
                // Login Sukses! Simpan session
                $_SESSION['login'] = true;
                $_SESSION['username'] = $dataUser['username'];
                $_SESSION['nama_lengkap'] = $dataUser['nama_lengkap'];

                header('Location: ' . BASEURL . '/home'); // Masuk Dashboard
                exit;

            } else {
                // Password Salah
                Flasher::setFlash('gagal', 'Login (Password salah)', 'danger');
                header('Location: ' . BASEURL . '/login');
                exit;
            }
        } else {
            // Username tidak ada
            Flasher::setFlash('gagal', 'Login (Username tidak ditemukan)', 'danger');
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function logout()
    {
        session_destroy(); // Hapus semua session
        header('Location: ' . BASEURL . '/login');
        exit;
    }
}