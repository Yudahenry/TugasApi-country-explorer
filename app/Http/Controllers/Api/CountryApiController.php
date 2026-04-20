<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CountryApiController extends Controller
{
    // Ambil semua negara
    public function index()
    {
        $response = Http::get('https://restcountries.com/v3.1/all');

        if ($response->successful()) {
            return response()->json([
                'status' => 'success',
                'data' => $response->json()
            ]);
        }

        return response()->json([
            'status' => 'error'
        ], 500);
    }

    // Search negara
    public function search(Request $request)
    {
        $name = $request->query('name');

        $response = Http::get("https://restcountries.com/v3.1/name/$name");

        if ($response->successful()) {
            return response()->json([
                'status' => 'success',
                'data' => $response->json()
            ]);
        }

        return response()->json([
            'status' => 'not found'
        ], 404);
    }
}