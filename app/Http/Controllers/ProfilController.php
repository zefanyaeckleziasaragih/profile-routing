<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    // Basic routing - menampilkan profil
    public function index()
    {
        return "Halaman Profil";
    }
    
    // Routing dengan parameter
    public function show($nama)
    {
        return "Profil: " . $nama;
    }
    
    // Routing ke view dengan data
    public function detail()
    {
        $data = [
            'nama' => 'John Doe',
            'nim' => '11S12345',
            'jurusan' => 'Informatika',
            'email' => 'john@example.com'
        ];
        
        return view('profil.detail', $data);
    }
    
    // Routing dengan multiple parameters
    public function mahasiswa($nim, $nama)
    {
        return "NIM: " . $nim . " - Nama: " . $nama;
    }
    
    // Routing dengan optional parameter
    public function angkatan($tahun = '2024')
    {
        return "Angkatan: " . $tahun;
    }
}