<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Steam Wrapped - Katalog Gier</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-8">

<div class="max-w-7xl mx-auto">
    <header class="mb-12 text-center">
        <h1 class="text-4xl font-bold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-indigo-600 uppercase tracking-tighter">
            Twoja Biblioteka Steam
        </h1>
    </header>

    <form action="{{ route('games.index') }}" method="GET" class="mb-12">
        <input type="text" name="search" placeholder="Szukaj gry po tytule..."
               class="w-full p-5 bg-gray-900 text-white focus:outline-none focus:ring-1 focus:ring-indigo-500 border-none outline-none shadow-inner"
               value="{{ request('search') }}">
    </form>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
        @foreach($games as $game)
            <a href="{{route('games.show', $game->id)}}" class="bg-gray-900 group relative aspect-[2/3] overflow-hidden transition-all duration-300 hover:scale-105 hover:z-20 cursor-pointer" title="{{ $game->title }}">

                <img src="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{{ $game->steam_appid }}/library_600x900.jpg"
                     alt="{{ $game->title }}"
                     class="absolute inset-0 w-full h-full object-cover z-10 transition-opacity duration-300 "
                     onerror="this.style.opacity='0';">

                <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center z-0 bg-gray-900">
                    <span class="text-6xl mb-6 grayscale ">🤷‍♂️</span>
                    <p class="text-xs font-black text-gray-500 font-mono uppercase tracking-widest leading-tight">
                        nie ma obrazka<br>(halo steam pls)
                    </p>
                    <p class="text-[9px] text-gray-700 mt-4 truncate w-full px-2 uppercase font-mono tracking-tighter">
                        {{ $game->title }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-16 mb-10">
        {{ $games->appends(request()->query())->links() }}
    </div>
</div>

</body>
</html>
