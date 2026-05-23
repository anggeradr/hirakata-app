<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Typing Kuis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4">

    <div class="max-w-2xl mx-auto">

        @php
            $total = $correct + $wrong;
            $pct   = $total > 0 ? round(($correct / $total) * 100) : 0;
            $emoji = $pct >= 80 ? '🏆' : ($pct >= 50 ? '😊' : '💪');
        @endphp

        {{-- Badge Stage --}}
        <div class="text-center mb-4">
            <span class="inline-block bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full">
                ⌨️ STAGE 2 — TYPING MODE
            </span>
        </div>

        {{-- Skor --}}
        <div class="bg-white rounded-2xl shadow-lg p-8 text-center mb-6">
            <div class="text-6xl mb-3">{{ $emoji }}</div>
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Hasil Typing Kuis</h1>
            <div class="text-6xl font-bold text-blue-500 my-4">{{ $pct }}%</div>
            <div class="flex justify-center gap-8 text-center">
                <div>
                    <p class="text-3xl font-bold text-green-500">{{ $correct }}</p>
                    <p class="text-sm text-gray-400">Benar</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-red-400">{{ $wrong }}</p>
                    <p class="text-sm text-gray-400">Salah</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-gray-600">{{ $total }}</p>
                    <p class="text-sm text-gray-400">Total</p>
                </div>
            </div>
        </div>

        {{-- Detail --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-700 mb-4">Detail Jawaban</h2>
            <div class="space-y-3">
                @foreach($details as $d)
                <div class="flex items-center justify-between p-3 rounded-lg
                            {{ $d['correct'] ? 'bg-green-50' : 'bg-red-50' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">{{ $d['character'] }}</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">
                                Jawaban benar: <span class="text-green-600">{{ $d['answer'] }}</span>
                            </p>
                            @if(!$d['correct'])
                            <p class="text-xs text-red-400">
                                Jawabanmu: {{ $d['user_answer'] ?: '-' }}
                            </p>
                            @endif
                        </div>
                    </div>
                    <span class="text-xl">{{ $d['correct'] ? '✅' : '❌' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex gap-3 flex-wrap">
    <a href="{{ url('/quiz/' . $type . '/typing?' . http_build_query(['groups' => $slugs])) }}"
       class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-4 rounded-xl
              text-center transition-colors duration-200">
        Ulangi Stage 2
    </a>
    <a href="{{ url('/quiz/' . $type . '/race?' . http_build_query(['groups' => $slugs])) }}"
       class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl
              text-center transition-colors duration-200">
        🏁 Next Stage →
    </a>
    <a href="{{ url('/select/' . $type) }}"
       class="flex-1 bg-white text-blue-500 border border-blue-300 hover:bg-blue-50 font-bold
              py-4 rounded-xl text-center transition-colors duration-200">
        Pilih Grup Lain
    </a>
</div>

    </div>

</body>
</html>