<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Hiragana & Katakana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-50 to-pink-100 flex items-center justify-center">

    <div class="text-center px-6">

        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-5xl font-bold text-red-600 mb-3">日本語を学ぼう</h1>
            <p class="text-xl text-gray-600">Belajar Aksara Jepang</p>
            <p class="text-sm text-gray-400 mt-1">Pilih jenis aksara yang ingin kamu pelajari</p>
        </div>

        {{-- Pilihan Kartu --}}
        <div class="flex flex-col sm:flex-row gap-6 justify-center">

            {{-- Hiragana --}}
            <a href="{{ url('/select/hiragana') }}"
               class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 w-72 cursor-pointer hover:-translate-y-2">
                <div class="text-7xl mb-4 group-hover:scale-110 transition-transform duration-300">あ</div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Hiragana</h2>
                <p class="text-gray-500 text-sm">Aksara dasar bahasa Jepang untuk kata-kata asli Jepang</p>
                <div class="mt-4 flex justify-center gap-2 text-2xl text-gray-300">
                    <span>い</span><span>う</span><span>え</span><span>お</span>
                </div>
                <div class="mt-5">
                    <span class="bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 rounded-full">
                        46 Karakter
                    </span>
                </div>
            </a>

            {{-- Katakana --}}
            <a href="{{ url('/select/katakana') }}"
               class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 w-72 cursor-pointer hover:-translate-y-2">
                <div class="text-7xl mb-4 group-hover:scale-110 transition-transform duration-300">ア</div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Katakana</h2>
                <p class="text-gray-500 text-sm">Aksara untuk kata serapan dari bahasa asing</p>
                <div class="mt-4 flex justify-center gap-2 text-2xl text-gray-300">
                    <span>イ</span><span>ウ</span><span>エ</span><span>オ</span>
                </div>
                <div class="mt-5">
                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-3 py-1 rounded-full">
                        46 Karakter
                    </span>
                </div>
            </a>

        </div>

        {{-- Footer kecil --}}
        <p class="mt-12 text-gray-400 text-xs">がんばって！ — Semangat belajar!</p>

    </div>

</body>
</html>