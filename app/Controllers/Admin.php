<?php
namespace App\Controllers;
class Admin extends BaseController
{
    public function __construct()
    {
        // Panggil fungsi dari helper untuk mengecek otoritas
        if (!cek_admin_akses()) {
            // Tindakan Preventif: Hentikan proses dan tampilkan pesan error,
            // atau bisa juga menggunakan return redirect()->to('/login');
            echo "<h1>Access Denied!</h1>";
            echo "<p>Anda tidak memiliki otoritas untuk mengakses halaman ini.</p>";
            exit; 
        }
    }

    public function laporan_keuangan()
    {
        // Jika lolos dari construct, halaman ini baru bisa diakses
        return view('admin/v_laporan_keuangan');
    }
    public function index()
    {
        $data = [
            'title' => 'Dashboard | Sistem Informasi Akademik'
        ];
        return view('admin/v_dashboard', $data);
    }

    
}