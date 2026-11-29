<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function mahasiswa()
    {
        $mahasiswa = ['Andi COD', 'Yolla Build Tank', 'Gondrong '];

        return view('pages.Mahasiswa', compact('mahasiswa'));
    }
}