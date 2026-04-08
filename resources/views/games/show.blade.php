<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>{{ $game->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">

<div class="max-w-2xl mx-auto">
    <a href="{{ route('games.index') }}" class="text-indigo-400 hover:underline">
        ← Powrót do listy
    </a>

    <div class="mt-10 bg-gray-800 p-8 rounded-xl shadow-2xl">
        <h1 class="text-5xl font-black uppercase">{{ $game->title }}</h1>

        <p class="mt-4 text-gray-400 font-mono">
            Steam AppID: <span class="text-indigo-400">{{ $game->steam_appid }}</span>
        </p>

        <div class="mt-8 border-t border-gray-700 pt-8">
            <p class="text-gray-300">
                Tu w przyszłości pojawią się Twoje suwaki i recenzja dla gry
                <strong>{{ $game->title }}</strong>.
            </p>
        </div>
    </div>
</div>

</body>
</html>
