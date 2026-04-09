<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DoaController extends Controller
{
    public function index()
    {
        $response = Http::withoutVerifying()->get('https://equran.id/api/doa');
        $result = $response->json();

        $doa = $result['data'] ?? [];

        return view('index', compact('doa'));
    }

    public function detail($id)
    {
        $response = Http::withoutVerifying()->get("https://equran.id/api/doa/{$id}");
        $result = $response->json();

        $detail = $result['data'] ?? null;

        return view('detail', compact('detail'));
    }
}