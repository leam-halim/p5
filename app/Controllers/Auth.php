<?php

namespace App\Controllers;

use App\Models\AuthModel;

class Auth extends BaseController
{
    public function index()
    {
        // Menampilkan halaman login
        return view('v_login');
    }

    public function login()
    {
        $model = new AuthModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $cek = $model->cek_login($username, $password);

        if ($cek) {
            // PERBAIKAN DI SINI: Ubah 'log' menjadi 'logged_in'
            session()->set('logged_in', true); 
            session()->set('username', $cek['username']);
            session()->set('role', $cek['role']);
            // session()->set('nama', $cek['nama_user']);

            // Langsung lempar ke dashboard admin
            return redirect()->to(base_url('admin'));
        } else {
            // Jika salah, balik ke login dan kasih pesan
            session()->setFlashdata('pesan', 'Username atau Password Salah!');
            return redirect()->to(base_url('auth'));
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth'))
        ->with('success', 'Anda berhasil logout!');
    }
}
