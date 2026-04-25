<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthModel extends Model
{
    // Fungsi ini untuk mencocokkan inputan user dengan data di TablePlus tadi
    public function cek_login($username, $password)
    {
        return $this->db->table('pengguna')
            ->where([
                'username' => $username,
                'password' => $password, // Mencocokkan teks biasa sesuai isi DB kamu
            ])
            ->get()->getRowArray();
    }
}
