<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Typing Race {{ ucfirst($type) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .char-wrap {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            margin: 0 6px;
        }
        .char-jp {
            font-size: 2.8rem;
            font-weight: bold;
            line-height: 1;
            margin-bottom: 6px;
            transition: color 0.15s;
        }
        .char-jp.pending  { color: #d1d5db; }
        .char-jp.active   { color: #1d4ed8; }
        .char-jp.correct  { color: #6b7280; }
        .char-jp.wrong    { color: #ef4444; }

        .char-romaji {
            font-size: 0.85rem;
            font-weight: 600;
            min-width: 28px;
            text-align: center;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 2px;
            letter-spacing: 1px;
            transition: all 0.15s;
            min-height: 22px;
        }
        .char-romaji.pending  { color: transparent; border-color: #e5e7eb; }
        .char-romaji.active   { color: #3b82f6; border-color: #3b82f6; }
        .char-romaji.correct  { color: #22c55e; border-color: #22c55e; }
        .char-romaji.wrong    { color: #ef4444; border-color: #ef4444; }

        .char-wrap.active .char-jp {
            transform: scale(1.15);
        }

        #hiddenInput {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            width: 1px;
            height: 1px;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 to-emerald-100 py-12 px-4"
      onclick="document.getElementById('hiddenInput').focus()">

    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ url('/select/' . $type) }}" class="text-green-400 hover:text-green-600 text-sm mb-4 inline-block">← Pilih Grup Lain</a>
            <div class="inline-block bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full mb-3 ml-2">
                🏁 STAGE 3 — TYPING RACE
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Typing Race {{ ucfirst($type) }}</h1>
            <p class="text-gray-500 mt-1">Ketik romaji di bawah setiap karakter</p>

            <div class="mt-3">
                <span id="progress-text" class="text-sm text-green-600 font-semibold">
                    Sesi 1 dari {{ count($questions) }}
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                <div id="progress-bar" class="bg-green-400 h-2 rounded-full transition-all duration-500"
                     style="width: {{ count($questions) > 0 ? (1/count($questions))*100 : 0 }}%">
                </div>
            </div>
            <div class="mt-3 text-2xl font-mono font-bold text-green-600" id="stopwatch">00:00</div>
        </div>

        {{-- Form --}}
        <form id="raceForm" action="{{ route('quiz.race.result', $type) }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="slugs" value='{{ json_encode($slugs) }}'>
            <input type="hidden" name="questions" value='{!! json_encode($questions) !!}'>
            <input type="hidden" name="total_time" id="totalTimeInput" value="0">

            @foreach($questions as $q)
            <input type="hidden" name="answers[{{ $q['id'] }}]" id="ans-{{ $q['id'] }}">
            @endforeach

            {{-- Input tersembunyi --}}
            <input type="text" id="hiddenInput" autocomplete="off"
                   autocorrect="off" autocapitalize="off" spellcheck="false">

            {{-- Kartu Soal --}}
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-4 cursor-text"
                 onclick="document.getElementById('hiddenInput').focus()">
                <div class="flex justify-center flex-wrap gap-1" id="char-display"></div>
            </div>

            {{-- Feedback --}}
            <div id="feedback" class="text-center text-sm font-semibold mb-4 h-5 text-gray-400">
                Klik area karakter lalu mulai mengetik...
            </div>

            {{-- Submit --}}
            <div id="submitBtn" class="hidden mt-6">
                <button type="submit"
                    class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl
                           text-lg shadow-lg transition-colors duration-200">
                    🏁 Lihat Hasil →
                </button>
            </div>
        </form>
    </div>

    <script>
        const questions = {!! json_encode($questions) !!};
        const total     = questions.length;
        let current     = 0;
        let seconds     = 0;
        let timerInterval;

        // Tiap karakter punya state: pending | active | correct | wrong
        // Dan typed romaji yang sudah diketik user
        let charStates  = []; // 'pending' | 'active' | 'correct' | 'wrong'
        let charTyped   = []; // romaji yang sudah diketik per karakter
        let romajiParts = []; // romaji yg benar per karakter
        let cursor      = 0;  // posisi karakter aktif

        // ── Stopwatch ──────────────────────────────────
        function startTimer() {
            timerInterval = setInterval(() => {
                seconds++;
                const m = String(Math.floor(seconds / 60)).padStart(2, '0');
                const s = String(seconds % 60).padStart(2, '0');
                document.getElementById('stopwatch').textContent = `${m}:${s}`;
            }, 1000);
        }
        function stopTimer() {
            clearInterval(timerInterval);
            document.getElementById('totalTimeInput').value = seconds;
        }

        // ── Pecah romaji per karakter ──────────────────
        function getRomajiParts(wordLength, romaji) {
            const knownRomaji = [
                'shi','chi','tsu',
                'ka','ki','ku','ke','ko',
                'sa','su','se','so',
                'ta','te','to',
                'na','ni','nu','ne','no',
                'ha','hi','fu','he','ho',
                'ma','mi','mu','me','mo',
                'ya','yu','yo',
                'ra','ri','ru','re','ro',
                'wa','wo',
                'a','i','u','e','o','n',
            ];
            let parts = [], remaining = romaji;
            for (let i = 0; i < wordLength; i++) {
                let found = false;
                for (const r of knownRomaji) {
                    if (remaining.startsWith(r)) {
                        parts.push(r);
                        remaining = remaining.slice(r.length);
                        found = true;
                        break;
                    }
                }
                if (!found && remaining.length > 0) {
                    parts.push(remaining[0]);
                    remaining = remaining.slice(1);
                }
            }
            return parts;
        }

        // ── Render display ─────────────────────────────
        function renderDisplay() {
            const q     = questions[current];
            const chars = [...q.word]; // split unicode aware
            const display = document.getElementById('char-display');

            display.innerHTML = chars.map((c, i) => {
                const state  = charStates[i];
                const typed  = charTyped[i] || '';
                return `
                    <div class="char-wrap ${state === 'active' ? 'active' : ''}">
                        <div class="char-jp ${state}">${c}</div>
                        <div class="char-romaji ${state}">${typed || '&nbsp;'}</div>
                    </div>
                `;
            }).join('');
        }

        // ── Load soal ──────────────────────────────────
        function loadQuestion(index) {
            cursor = 0;
            const q     = questions[index];
            const chars = [...q.word];

            romajiParts = getRomajiParts(chars.length, q.word_romaji);
            charStates  = chars.map((_, i) => i === 0 ? 'active' : 'pending');
            charTyped   = chars.map(() => '');

            document.getElementById('hiddenInput').value = '';
            document.getElementById('feedback').textContent = 'Klik area karakter lalu mulai mengetik...';
            document.getElementById('feedback').className = 'text-center text-sm font-semibold mb-4 h-5 text-gray-400';
            document.getElementById('progress-text').textContent = `Sesi ${index + 1} dari ${total}`;
            document.getElementById('progress-bar').style.width = `${((index + 1) / total) * 100}%`;

            renderDisplay();
            document.getElementById('hiddenInput').focus();
        }

        // ── Selesai sesi ───────────────────────────────
        function finishQuestion(typed) {
            const q = questions[current];
            document.getElementById('ans-' + q.id).value = typed;
            current++;

            if (current < total) {
                setTimeout(() => loadQuestion(current), 500);
            } else {
                stopTimer();
                document.getElementById('char-display').innerHTML =
                    '<div class="text-green-500 text-2xl py-4">🎉 Semua selesai!</div>';
                document.getElementById('submitBtn').classList.remove('hidden');
                document.getElementById('progress-bar').style.width = '100%';
                document.getElementById('progress-text').textContent = 'Selesai!';
                document.getElementById('feedback').textContent = '';
            }
        }

        // ── Input handler ──────────────────────────────
        document.getElementById('hiddenInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const q = questions[current];
        document.getElementById('feedback').textContent = `⏭ Dilewati. Jawaban: ${q.word_romaji}`;
        document.getElementById('feedback').className = 'text-center text-sm font-semibold mb-4 h-5 text-yellow-500';
        finishQuestion('');
        return;
    }

    if (e.key === 'Backspace') {
        e.preventDefault();

        // Kalau karakter aktif ada isian, hapus dulu
        if (charTyped[cursor] && charTyped[cursor].length > 0) {
            charTyped[cursor] = '';
            charStates[cursor] = 'active';
        } else if (cursor > 0) {
            // Mundur ke karakter sebelumnya
            cursor--;
            charTyped[cursor] = '';
            charStates[cursor] = 'active';
            // Reset karakter setelahnya jadi pending
            if (cursor + 1 < charStates.length) {
                charStates[cursor + 1] = 'pending';
                charTyped[cursor + 1]  = '';
            }
        }

        document.getElementById('feedback').textContent = '';
        renderDisplay();
        return;
    }

    if (e.key.length !== 1) return;
    e.preventDefault();

    const key      = e.key.toLowerCase();
    const expected = romajiParts[cursor];
    const newTyped = charTyped[cursor] + key;

    if (expected.startsWith(newTyped)) {
        charTyped[cursor]  = newTyped;
        charStates[cursor] = 'active';

        if (newTyped === expected) {
            charStates[cursor] = 'correct';
            cursor++;

            if (cursor >= romajiParts.length) {
                document.getElementById('feedback').textContent = '✅ Benar!';
                document.getElementById('feedback').className = 'text-center text-sm font-semibold mb-4 h-5 text-green-500';
                renderDisplay();
                finishQuestion(questions[current].word_romaji);
                return;
            } else {
                charStates[cursor] = 'active';
                document.getElementById('feedback').textContent = '';
            }
        }
    } else {
        // Salah → merah → langsung next, tapi bisa backspace balik
        charTyped[cursor]  = expected;
        charStates[cursor] = 'wrong';
        cursor++;

        if (cursor >= romajiParts.length) {
            renderDisplay();
            finishQuestion(questions[current].word_romaji);
            return;
        } else {
            charStates[cursor] = 'active';
        }
    }

    renderDisplay();
});

        // ── Start ──────────────────────────────────────
        startTimer();
        loadQuestion(0);
    </script>

</body>
</html>