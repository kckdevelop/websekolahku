<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('storage/logomusaba.png') }}" type="image/png">
    <title>Tes Matematika Dasar | SPMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .modal-overlay { transition: opacity 0.3s ease; }
        .modal-container { transition: opacity 0.3s ease, transform 0.3s ease; }
        .hidden-modal { opacity: 0; pointer-events: none; }
        .hidden-modal .modal-container { transform: scale(0.95); opacity: 0; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen py-8 px-4 font-sans text-gray-800">

    <div class="max-w-3xl mx-auto">

        <!-- Stepper -->
        <div class="flex items-center justify-center gap-3 mb-6 text-xs sm:text-sm font-semibold">
            <div class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-3.5 py-1.5 rounded-full border border-emerald-200">
                <i class="fas fa-check-circle"></i>
                <span>1. Tes Gaya Belajar</span>
            </div>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <div class="inline-flex items-center gap-2 bg-indigo-600 text-white px-3.5 py-1.5 rounded-full shadow-sm">
                <i class="fas fa-calculator"></i>
                <span>2. Tes Matematika Dasar</span>
            </div>
        </div>

        <!-- Header -->
        <header class="text-center mb-6">
            <div class="inline-flex items-center gap-2 bg-indigo-100 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-medium mb-3">
                <i class="fas fa-id-badge"></i>
                Session: {{ $pendaftaran->no_daftar }}
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 mb-2">
                Tes Matematika Dasar
            </h1>
            <p class="text-gray-500">Jawab seluruh {{ count($soalList) }} soal pilihan ganda dengan teliti</p>
        </header>

        <!-- Info Box -->
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-500 mt-0.5 flex-shrink-0"></i>
                <div class="text-sm text-blue-800">
                    <p class="font-semibold">Petunjuk Pengerjaan:</p>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li>Terdapat <strong>{{ count($soalList) }} soal</strong> matematika dasar (Paket B)</li>
                        <li>Pilih satu jawaban yang paling tepat (<strong>A, B, C, atau D</strong>)</li>
                        <li>Pastikan semua soal terjawab sebelum menekan tombol <strong>Kirim Jawaban</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Sticky Progress Bar -->
        <div class="sticky top-3 z-30 bg-white/95 backdrop-blur-md border border-indigo-100 rounded-2xl shadow-md px-5 py-3 mb-6">
            <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                <span>Progres Pengerjaan</span>
                <span id="progress-text" class="text-indigo-600">0 / {{ count($soalList) }} terjawab</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                <div id="progress-bar" class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <form id="mathQuizForm" action="{{ route('spmb.tes-matematika.simpan') }}" method="POST">
                @csrf

                <!-- Identitas Section -->
                <div class="p-6 bg-indigo-50 border-b border-indigo-100 space-y-4">
                    <h2 class="font-bold text-indigo-800 flex items-center gap-2">
                        <i class="fas fa-user-graduate"></i>
                        Data Diri Siswa
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Pendaftaran</label>
                            <div class="px-4 py-2 bg-white/80 border border-indigo-100 rounded-lg text-gray-800 font-medium">
                                {{ $pendaftaran->no_daftar }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <div class="px-4 py-2 bg-white/80 border border-indigo-100 rounded-lg text-gray-800 font-medium">
                                {{ $pendaftaran->nama_lengkap }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loading-state" class="hidden p-10 text-center">
                    <div class="inline-flex items-center gap-3 text-indigo-600">
                        <svg class="animate-spin h-6 w-6" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="font-medium">Menghitung dan menyimpan hasil tes...</span>
                    </div>
                </div>

                <!-- Daftar Soal -->
                <div class="p-6 space-y-6 divide-y divide-gray-100" id="question-container">
                    @foreach($soalList as $soal)
                        <div class="pt-6 first:pt-0 transition-all rounded-xl" id="q-card-{{ $soal['id'] }}">
                            <p class="font-medium text-gray-800 mb-3 leading-relaxed">
                                <span class="inline-flex items-center justify-center w-7 h-7 bg-indigo-100 text-indigo-700 font-bold rounded-full text-xs mr-2">{{ $soal['nomor'] ?? $loop->iteration }}</span>
                                {{ $soal['pertanyaan'] }}
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($soal['opsi'] as $huruf => $teks)
                                    <label class="cursor-pointer group">
                                        <input type="radio"
                                               name="q{{ $soal['id'] }}"
                                               value="{{ $huruf }}"
                                               class="hidden peer math-radio"
                                               data-qid="{{ $soal['id'] }}">
                                        <div class="w-full text-left py-3 px-4 rounded-xl border-2 border-gray-200 text-gray-700
                                                    peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-800
                                                    peer-checked:font-semibold group-hover:bg-gray-50 transition-all text-sm flex items-center gap-3">
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full border border-gray-300 bg-white text-xs font-bold text-gray-600 flex-shrink-0">
                                                {{ $huruf }}
                                            </span>
                                            <span>{{ $teks }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Submit Button -->
                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    <button type="submit" id="submit-btn"
                            class="w-full py-4 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-lg font-bold rounded-xl shadow-lg transform transition hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-300">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Jawaban &amp; Lihat Hasil
                    </button>
                    <p class="text-xs text-gray-400 text-center mt-3">
                        Hasil tes akan langsung tersimpan ke data pendaftaran Anda
                    </p>
                </div>
            </form>
        </div>

        <!-- Footer Info -->
        <footer class="text-center mt-8 text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} Sistem Penerimaan Siswa Baru |
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-indigo-500 hover:underline">Keluar Sekarang</a>
            </p>
        </footer>
    </div>

    <!-- Hidden Logout Form -->
    <form id="logout-form" action="{{ route('spmb.tes-gaya-belajar.logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <!-- Modal Hasil Tes Matematika -->
    <div id="result-modal" class="fixed inset-0 z-50 overflow-y-auto hidden-modal modal-overlay flex items-center justify-center min-h-screen px-4" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="fixed inset-0 bg-gray-800 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>

        <div class="modal-container inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-2xl relative">

            <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition" aria-label="Tutup dan keluar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-emerald-100 mb-4">
                    <i class="fas fa-check-circle text-3xl text-emerald-600"></i>
                </div>
                <h3 id="modal-title" class="text-2xl font-bold text-gray-900">Tes Matematika Selesai!</h3>
                <p class="text-sm text-gray-500 mt-1">Seluruh rangkaian tes awal telah selesai dikerjakan</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mb-5 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Peserta</p>
                <p class="text-lg font-semibold text-gray-800" id="result-name">-</p>
            </div>

            <!-- Skor Utama -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 p-5 rounded-2xl text-center border border-indigo-100 mb-5">
                <p class="text-xs uppercase tracking-wide text-indigo-600 font-semibold mb-1">Nilai Tes Matematika Dasar</p>
                <div class="text-5xl font-extrabold text-indigo-700 my-2" id="res-skor">0</div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700" id="res-kategori">-</span>
            </div>

            <!-- Rincian Benar / Salah -->
            <div class="grid grid-cols-3 gap-3 mb-6 text-center">
                <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3">
                    <p class="text-xs text-emerald-600 font-semibold">Benar</p>
                    <p class="text-xl font-bold text-emerald-700" id="res-benar">0</p>
                </div>
                <div class="bg-rose-50 border border-rose-100 rounded-xl p-3">
                    <p class="text-xs text-rose-600 font-semibold">Salah</p>
                    <p class="text-xl font-bold text-rose-700" id="res-salah">0</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                    <p class="text-xs text-slate-600 font-semibold">Total Soal</p>
                    <p class="text-xl font-bold text-slate-700" id="res-total">{{ count($soalList) }}</p>
                </div>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-amber-500 mt-0.5 flex-shrink-0"></i>
                    <div class="text-sm text-amber-800">
                        <p class="font-semibold">Perhatian:</p>
                        <p class="mt-1">
                            Klik tombol <strong>"Tutup &amp; Keluar dari Sistem"</strong> di bawah untuk mengakhiri sesi tes Anda.
                        </p>
                    </div>
                </div>
            </div>

            <button onclick="closeModal()"
                    class="w-full py-4 bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-800 hover:to-gray-900 text-white font-semibold rounded-xl transition shadow-md flex items-center justify-center gap-2 focus:outline-none focus:ring-4 focus:ring-gray-300">
                <i class="fas fa-sign-out-alt"></i>
                Tutup &amp; Keluar dari Sistem
            </button>
        </div>
    </div>

    <script>
        const totalQuestions = {{ count($soalList) }};
        const questionIds = @json(collect($soalList)->pluck('id')->values());

        function updateProgress() {
            const answered = document.querySelectorAll('.math-radio:checked').length;
            const pct = totalQuestions > 0 ? Math.round((answered / totalQuestions) * 100) : 0;
            document.getElementById('progress-text').textContent = `${answered} / ${totalQuestions} terjawab`;
            document.getElementById('progress-bar').style.width = `${pct}%`;
        }

        document.querySelectorAll('.math-radio').forEach(radio => {
            radio.addEventListener('change', function () {
                const card = document.getElementById(`q-card-${this.dataset.qid}`);
                if (card) {
                    card.classList.remove('ring-2', 'ring-red-400', 'p-3', 'bg-red-50/40');
                }
                updateProgress();
            });
        });

        function openModal() {
            const modal = document.getElementById('result-modal');
            modal.classList.remove('hidden-modal');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('result-modal');
            modal.style.opacity = '0';
            modal.style.pointerEvents = 'none';
            setTimeout(() => {
                document.getElementById('logout-form').submit();
            }, 300);
        }

        document.getElementById('mathQuizForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const answeredCount = document.querySelectorAll('.math-radio:checked').length;
            if (answeredCount < totalQuestions) {
                alert(`Mohon jawab semua ${totalQuestions} soal sebelum mengirim. (${totalQuestions - answeredCount} soal belum dijawab)`);

                for (const qId of questionIds) {
                    const checked = document.querySelector(`input[name="q${qId}"]:checked`);
                    if (!checked) {
                        const card = document.getElementById(`q-card-${qId}`);
                        if (card) {
                            card.classList.add('ring-2', 'ring-red-400', 'p-3', 'bg-red-50/40');
                            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        break;
                    }
                }
                return;
            }

            const submitBtn = document.getElementById('submit-btn');
            const loadingState = document.getElementById('loading-state');
            const questionContainer = document.getElementById('question-container');

            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            questionContainer.classList.add('hidden');
            loadingState.classList.remove('hidden');

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            })
            .then(async response => {
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response server tidak valid');
                }
                const json = await response.json();
                if (!response.ok) {
                    throw new Error(json.message || 'Terjadi kesalahan pada server');
                }
                return json;
            })
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('result-name').textContent = data.nama;
                    document.getElementById('res-skor').textContent = data.skor;
                    document.getElementById('res-kategori').textContent = data.kategori;
                    document.getElementById('res-benar').textContent = data.benar;
                    document.getElementById('res-salah').textContent = data.salah;
                    document.getElementById('res-total').textContent = data.total;
                    openModal();
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan pada server');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(`Gagal menyimpan: ${error.message}\n\nSilakan periksa koneksi internet atau hubungi admin.`);
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                questionContainer.classList.remove('hidden');
                loadingState.classList.add('hidden');
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('result-modal');
                if (!modal.classList.contains('hidden-modal')) {
                    closeModal();
                }
            }
        });
    </script>
</body>
</html>

