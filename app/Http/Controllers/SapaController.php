<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Ghani Hibatul Wafi';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
