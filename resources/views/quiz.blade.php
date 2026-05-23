<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis {{ ucfirst($type) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-50 to-pink-100 py-12 px-4">

    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Kuis {{ ucfirst($type) }}</h1>
            <p class="text-gray-500 mt-1">Pilih romaji yang tepat untuk setiap karakter</p>
            <div class="mt-3">
                <span id="progress-text" class="text-sm text-red-400 font-semibold">
                    Soal 1 dari {{ count($questions) }}
                </span>
            </div>
            {{-- Progress bar --}}
            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                <div id="progress-bar" class="bg-red-400 h-2 rounded-full transition-all duration-500"
                     style="width: {{ count($questions) > 0 ? (1/count($questions))*100 : 0 }}%">
                </div>
            </div>
        </div>

        {{-- Form Kuis --}}
        <form id="quizForm" action="{{ route('quiz.result', $type) }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="slugs" value="{{ json_encode($slugs) }}">
            <input type="hidden" name="questions" id="questionsInput"
       value='{!! json_encode($questions) !!}'>

            @foreach($questions as $index => $q)
            <div class="question-card {{ $index > 0 ? 'hidden' : '' }}"
                 data-index="{{ $index }}">

                <div class="bg-white rounded-2xl shadow-lg p-8 text-center mb-4">
                    {{-- Karakter --}}
                    <div class="text-8xl font-bold text-gray-800 mb-2">{{ $q['character'] }}</div>
                    <p class="text-gray-400 text-sm">Apa bacaan romaji karakter ini?</p>
                </div>

                {{-- Pilihan --}}
                <div class="grid grid-cols-2 gap-3">
                    @foreach($q['options'] as $option)
                    <button type="button"
                        class="option-btn bg-white rounded-xl py-4 text-xl font-semibold text-gray-700
                               shadow hover:shadow-md border-2 border-transparent
                               hover:border-red-300 transition-all duration-200"
                        data-question-id="{{ $q['id'] }}"
                        data-answer="{{ $q['answer'] }}"
                        data-value="{{ $option }}">
                        {{ $option }}
                    </button>
                    @endforeach
                </div>

                {{-- Hidden input untuk jawaban --}}
                <input type="hidden" name="answers[{{ $q['id'] }}]" id="ans-{{ $q['id'] }}">

            </div>
            @endforeach

            {{-- Tombol Submit (muncul di soal terakhir) --}}
            <div id="submitBtn" class="hidden mt-6">
                <button type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-4 rounded-xl
                           text-lg shadow-lg transition-colors duration-200">
                    Lihat Hasil →
                </button>
            </div>

        </form>

    </div>

    <script>
        const total = {{ count($questions) }};
        let current = 0;
        let answered = 0;

        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const qId     = this.dataset.questionId;
                const answer  = this.dataset.answer;
                const value   = this.dataset.value;
                const isRight = value === answer;

                // Simpan jawaban
                document.getElementById('ans-' + qId).value = value;

                // Warna feedback
                document.querySelectorAll(`[data-question-id="${qId}"]`).forEach(b => {
                    b.disabled = true;
                    if (b.dataset.value === answer) {
                        b.classList.add('bg-green-100', 'border-green-400', 'text-green-700');
                    } else if (b === this && !isRight) {
                        b.classList.add('bg-red-100', 'border-red-400', 'text-red-700');
                    }
                });

                answered++;

                // Pindah ke soal berikutnya
                setTimeout(() => {
                    const cards = document.querySelectorAll('.question-card');
                    cards[current].classList.add('hidden');
                    current++;

                    if (current < total) {
                        cards[current].classList.remove('hidden');
                        // Update progress
                        const pct = ((current + 1) / total) * 100;
                        document.getElementById('progress-bar').style.width = pct + '%';
                        document.getElementById('progress-text').textContent =
                            `Soal ${current + 1} dari ${total}`;
                    } else {
                        document.getElementById('submitBtn').classList.remove('hidden');
                        document.getElementById('progress-bar').style.width = '100%';
                        document.getElementById('progress-text').textContent = 'Semua soal selesai!';
                    }
                }, 800);
            });
        });
    </script>

</body>
</html>