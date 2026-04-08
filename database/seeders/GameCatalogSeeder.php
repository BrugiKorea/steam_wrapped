<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http; // <--- TEGO BRAKOWAŁO
use App\Models\Game;

class GameCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apiKey = env("STEAM_API_KEY");
        $maxResultsPerRequest = 50000;
        $totalPaczki = 4;

        $lastAppId = Game::max('steam_appid') ?? 0;
        $this->command->info("Pobieranie gier");
        for ($i = 0; $i < $totalPaczki; $i++) {
            $response = Http::withOptions(['verify' => false])
                ->get("https://api.steampowered.com/IStoreService/GetAppList/v1/", [
                    'key' => $apiKey,
                    'include_games' => true,
                    'max_results_per_request' => $maxResultsPerRequest,
                    'last_appid' => $lastAppId,
                ]);
            if ($response->successful()) {
                $this->command->error("Błąd API: ". $response->body());
            }
            $apps = $response->json()['responmse']['apps'];

            $count = 0;
            foreach ($apps as $app) {
                $appid = $app['appid'];
                $name = $app['name'];

                $header = "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$appid}/header.jpg";
                $poster = "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$appid}/library_600x900.jpg";

                Game::updateOrCreate(
                    ['steam_appid' => $appid],
                    [
                        'title' => $name,
                        'header_image' => $header,
                        'poster_path' => $poster,
                    ]
                );

                $lastAppId = $appid;
                $count++;

            }

        }
    }
}
