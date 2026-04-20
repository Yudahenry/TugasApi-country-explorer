<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CountryViewController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $baseUrl = env('COUNTRY_API_URL');
        $apiKey = env('COUNTRY_API_KEY');

        if ($search) {
            $response = Http::get("$baseUrl/name/$search", [
                'apikey' => $apiKey
            ]);
        } else {
            $response = Http::get("$baseUrl/all", [
                'apikey' => $apiKey
            ]);
        }

        if (!$response->successful()) {
            $countries = [];
        } else {
            $countries = $response->json();
        }

        return view('countries', compact('countries'));
    }

    public function detail($name)
    {
        $name = urldecode($name);

        $baseUrl = env('COUNTRY_API_URL');
        $apiKey = env('COUNTRY_API_KEY');

        $response = Http::get("$baseUrl/name/$name", [
            'apikey' => $apiKey
        ]);

        if (!$response->successful()) {
            return "Data tidak ditemukan";
        }

        $country = $response->json()[0];

        return view('detail', compact('country'));
    }
}