<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar {{ ucfirst($type) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-50 to-pink-100 py-12 px-4">

    <div class="max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-10">
            <a href="{{ url('/select/' . $type) }}" class="text-red-400 hover:text-red-600 text-sm mb-4 inline-block">← Pilih Grup Lain</a>
            <h1 class="text-3xl font-bold text-gray-800">Belajar {{ ucfirst($type) }}</h1>
            <p class="text-gray-500 mt-1">
                {{ $groups->count() }} grup &bull;
                {{ $groups->sum(fn($g) => $g->characters->count()) }} karakter
            </p>
        </div>

        {{-- Per Grup --}}
        @foreach($groups as $group)
        <div class="mb-10">
            <h2 class="text-xl font-bold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-red-400 rounded-full inline-block"></span>
                {{ $group->group_name }}
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                @foreach($group->characters as $char)
                <div class="bg-white rounded-xl shadow hover:shadow-lg transition-all duration-200
                            hover:-translate-y-1 p-4 text-center cursor-default group">
                    {{-- Karakter --}}
                    <div class="text-5xl font-bold text-gray-800 mb-2 group-hover:text-red-500 transition-colors">
                        {{ $char->character }}
                    </div>
                    {{-- Romaji --}}
                    <div class="text-lg font-semibold text-red-400 mb-3">
                        {{ $char->romaji }}
                    </div>
                    {{-- Contoh kata --}}
                    @if($char->example_word)
                    <div class="border-t pt-2">
                        <p class="text-base text-gray-700">{{ $char->example_word }}</p>
                        <p class="text-xs text-gray-400">{{ $char->example_romaji }}</p>
                        <p class="text-xs text-blue-400 font-medium">{{ $char->example_meaning }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Tombol bawah --}}
<div class="text-center mt-8 flex justify-center gap-4 flex-wrap">
    <a href="{{ url('/select/' . $type) }}"
       class="bg-white text-red-500 border border-red-300 hover:bg-red-50 font-semibold
              py-3 px-8 rounded-xl transition-colors duration-200">
        ← Pilih Grup Lain
    </a>
    <a href="{{ url('/quiz/' . $type) . '?' . http_build_query(['groups' => request()->input('groups', [])]) }}"
       class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold
              py-3 px-8 rounded-xl transition-colors duration-200">
        🎯 Mulai Kuis
    </a>
    <a href="{{ url('/') }}"
       class="bg-red-500 hover:bg-red-600 text-white font-semibold
              py-3 px-8 rounded-xl transition-colors duration-200">
        Ke Halaman Awal
    </a>
</div>

    </div>

</body>
</html>