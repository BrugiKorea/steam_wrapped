<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SteamController extends Controller
{
    public function testProfile(){
        $key = config('services.steam.key');
        $steamId = '76561198095523369';

        $response = Http::get("https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v2/", [
            'key' => $key,
            'steamids' => $steamId
        ]);

        return $response->json();//
        //dd($response->json());

    }
}
