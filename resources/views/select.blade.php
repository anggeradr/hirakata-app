<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Grup - {{ ucfirst($type) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-50 to-pink-100 py-12 px-4">

    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="text-red-400 hover:text-red-600 text-sm mb-4 inline-block">← Kembali</a>
            <h1 class="text-3xl font-bold text-gray-800">
                Belajar {{ ucfirst($type) }}
            </h1>
            <p class="text-gray-500 mt-1">Pilih grup yang ingin dipelajari (bisa lebih dari satu)</p>
        </div>

        {{-- Error --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-600 text-sm px-4 py-3 rounded-lg mb-6 text-center">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ url('/learn/' . $type) }}" method="GET">

            {{-- Tombol Pilih Semua --}}
            <div class="flex justify-end mb-3">
                <button type="button" id="selectAll"
                    class="text-sm text-red-500 hover:text-red-700 font-medium">
                    Pilih Semua
                </button>
                <span class="mx-2 text-gray-300">|</span>
                <button type="button" id="clearAll"
                    class="text-sm text-gray-400 hover:text-gray-600 font-medium">
                    Hapus Semua
                </button>
            </div>

            {{-- Grid Grup --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                @foreach($groups as $group)
                <label class="group cursor-pointer">
                    <input type="checkbox" name="groups[]" value="{{ $group->slug }}"
                           class="hidden peer">
                    <div class="bg-white rounded-xl p-5 shadow hover:shadow-md transition-all duration-200
                                border-2 border-transparent peer-checked:border-red-400 peer-checked:bg-red-50
                                flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-gray-700">{{ $group->group_name }}</p>
                            <div class="flex gap-1 mt-2">
                                @foreach($group->characters->take(5) as $char)
                                    <span class="text-lg text-gray-400 group-hover:text-gray-600">
                                        {{ $char->character }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 border-gray-200 peer-checked:border-red-400
                                    flex items-center justify-center flex-shrink-0 ml-3
                                    transition-colors duration-200 check-indicator">
                            <svg class="w-3 h-3 text-red-400 hidden check-icon" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            {{-- Tombol Mulai --}}
            <button type="submit"
                class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-4 rounded-xl
                       transition-colors duration-200 text-lg shadow-lg hover:shadow-xl">
                Mulai Belajar →
            </button>

        </form>

    </div>

    <script>
        // Tampilkan centang saat checkbox aktif
        document.querySelectorAll('input[type=checkbox]').forEach(cb => {
            cb.addEventListener('change', function () {
                const icon = this.closest('label').querySelector('.check-icon');
                icon.classList.toggle('hidden', !this.checked);
            });
        });

        // Pilih semua
        document.getElementById('selectAll').addEventListener('click', () => {
            document.querySelectorAll('input[type=checkbox]').forEach(cb => {
                cb.checked = true;
                cb.closest('label').querySelector('.check-icon').classList.remove('hidden');
            });
        });

        // Hapus semua
        document.getElementById('clearAll').addEventListener('click', () => {
            document.querySelectorAll('input[type=checkbox]').forEach(cb => {
                cb.checked = false;
                cb.closest('label').querySelector('.check-icon').classList.add('hidden');
            });
        });
    </script>

</body>
</html>