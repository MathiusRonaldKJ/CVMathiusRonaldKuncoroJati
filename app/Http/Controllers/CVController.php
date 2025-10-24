<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CVController extends Controller
{
    public function index()
    {
        $personalInfo = [
            'name' => 'Mathius Ronald Kuncoro Jati',
            'title' => 'Mahasiswa Universitas Teknologi Yogyakarta',
            'email' => 'mathiusjati19@gmail.com',
            'phone' => '081227682833',
            'address' => 'Jl. Persandian, Purwoharjo, Samigaluh, Kulon Progo, DIY',
            'photo' => 'images/mathius-profile.jpg' // Path ke foto
        ];

        return view('cv.index', compact('personalInfo'));
    }

    public function show()
    {
        return $this->index();
    }
}