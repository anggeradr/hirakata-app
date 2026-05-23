<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis Typing {{ ucfirst($type) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4">

    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="inline-block bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full mb-3">
                ⌨️ STAGE 2 — TYPING MODE
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Kuis Typing {{ ucfirst($type) }}</h1>
            <p class="text-gray-500 mt-1">Ketik romaji yang tepat untuk setiap karakter</p>
            <div class="mt-3">
                <span id="progress-text" class="text-sm text-blue-400 font-semibold">
                    Soal 1 dari {{ count($questions) }}
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                <div id="progress-bar" class="bg-blue-400 h-2 rounded-full transition-all duration-500"
                     style="width: {{ count($questions) > 0 ? (1/count($questions))*100 : 0 }}%">
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form id="quizForm" action="{{ route('quiz.typing.result', $type) }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="slugs" value='{{ json_encode($slugs) }}'>
            <input type="hidden" name="questions" id="questionsInput"
                   value='{!! json_encode($questions) !!}'>

            @foreach($questions as $index => $q)
            <div class="question-card {{ $index > 0 ? 'hidden' : '' }}" data-index="{{ $index }}">

                {{-- Karakter --}}
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center mb-4">
                    <div class="text-8xl font-bold text-gray-800 mb-2">{{ $q['character'] }}</div>
                    <p class="text-gray-400 text-sm">Ketik romaji karakter ini</p>
                </div>

                {{-- Input Typing --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <input type="hidden" name="answers[{{ $q['id'] }}]" id="ans-{{ $q['id'] }}">
                    <input type="text"
                           id="input-{{ $index }}"
                           class="typing-input w-full text-center text-3xl font-bold border-b-4 border-blue-300
                                  focus:border-blue-500 outline-none py-3 text-gray-700 bg-transparent
                                  transition-colors duration-200"
                           placeholder="..."
                           autocomplete="off"
                           data-index="{{ $index }}"
                           data-question-id="{{ $q['id'] }}"
                           data-answer="{{ $q['answer'] }}">

                    {{-- Feedback --}}
                    <div id="feedback-{{ $index }}" class="mt-4 text-center text-lg font-semibold hidden"></div>

                    {{-- Tombol Cek --}}
                    <button type="button"
                        class="check-btn mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white font-bold
                               py-3 rounded-xl transition-colors duration-200"
                        data-index="{{ $index }}"
                        data-question-id="{{ $q['id'] }}"
                        data-answer="{{ $q['answer'] }}">
                        Cek Jawaban →
                    </button>
                </div>

            </div>
            @endforeach

            {{-- Submit --}}
            <div id="submitBtn" class="hidden mt-6">
                <button type="submit"
                    class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-4 rounded-xl
                           text-lg shadow-lg transition-colors duration-200">
                    Lihat Hasil →
                </button>
            </div>

        </form>

    </div>

    <script>
        const total = {{ count($questions) }};
        let current = 0;

        // Auto focus input pertama
        document.getElementById('input-0').focus();

        function checkAnswer(index, questionId, answer) {
            const input    = document.getElementById('input-' + index);
            const feedback = document.getElementById('feedback-' + index);
            const userAns  = input.value.trim().toLowerCase();

            if (userAns === '') return;

            // Simpan jawaban
            document.getElementById('ans-' + questionId).value = userAns;

            // Disable input & tombol
            input.disabled = true;
            document.querySelectorAll('.check-btn')[index].disabled = true;

            // Feedback
            feedback.classList.remove('hidden');
            if (userAns === answer) {
                feedback.textContent = '✅ Benar! ' + answer;
                feedback.className = 'mt-4 text-center text-lg font-semibold text-green-500';
                input.classList.add('border-green-400', 'text-green-600');
                input.classList.remove('border-blue-300');
            } else {
                feedback.textContent = '❌ Salah! Jawaban: ' + answer;
                feedback.className = 'mt-4 text-center text-lg font-semibold text-red-500';
                input.classList.add('border-red-400', 'text-red-500');
                input.classList.remove('border-blue-300');
            }

            // Pindah soal berikutnya
            setTimeout(() => {
                const cards = document.querySelectorAll('.question-card');
                cards[current].classList.add('hidden');
                current++;

                if (current < total) {
                    cards[current].classList.remove('hidden');
                    const pct = ((current + 1) / total) * 100;
                    document.getElementById('progress-bar').style.width = pct + '%';
                    document.getElementById('progress-text').textContent =
                        `Soal ${current + 1} dari ${total}`;
                    // Auto focus input berikutnya
                    document.getElementById('input-' + current).focus();
                } else {
                    document.getElementById('submitBtn').classList.remove('hidden');
                    document.getElementById('progress-bar').style.width = '100%';
                    document.getElementById('progress-text').textContent = 'Semua soal selesai!';
                }
            }, 1000);
        }

        // Tombol cek
        document.querySelectorAll('.check-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const index      = parseInt(this.dataset.index);
                const questionId = this.dataset.questionId;
                const answer     = this.dataset.answer;
                checkAnswer(index, questionId, answer);
            });
        });

        // Enter untuk cek
        document.querySelectorAll('.typing-input').forEach(input => {
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    const index      = parseInt(this.dataset.index);
                    const questionId = this.dataset.questionId;
                    const answer     = this.dataset.answer;
                    checkAnswer(index, questionId, answer);
                }
            });
        });
    </script>

</body>
</html>