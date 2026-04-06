<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Tips Penggunaan - {{ config('app.name', 'Konsultasi Hukum AI') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('logo-litera.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
            rel="stylesheet"
        >

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100 antialiased font-['Plus_Jakarta_Sans']">
        <div class="relative flex min-h-screen flex-col overflow-x-hidden">
            <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950"></div>
            <div class="pointer-events-none absolute -left-24 top-16 -z-10 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 bottom-16 -z-10 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>

            <header class="border-b border-white/10 backdrop-blur-sm">
                <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-6">
                    <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 text-sm font-bold tracking-[0.2em] text-cyan-300">
                        <span>LITeRA</span>
                    </a>

                    <nav class="flex items-center gap-2 text-sm font-medium">
                        <a href="{{ route('welcome') }}" class="rounded-full px-4 py-2 text-slate-300 transition hover:bg-white/10 hover:text-white">
                            Welcome
                        </a>
                        <a href="{{ route('tutorial') }}" class="rounded-full bg-white/10 px-4 py-2 text-white">
                            Tips
                        </a>
                        <a href="{{ url('/chatbot') }}" class="rounded-full px-4 py-2 text-slate-300 transition hover:bg-white/10 hover:text-white">
                            Chatbot
                        </a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto flex w-full max-w-6xl flex-1 px-6 py-12 md:py-16">
                <div class="mx-auto w-full max-w-5xl space-y-10 md:space-y-12">
                    <section class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-sm md:p-10">
                        <p class="mb-3 inline-flex rounded-full border border-cyan-300/30 bg-cyan-300/10 px-4 py-1 text-xs font-semibold uppercase tracking-wider text-cyan-200">
                            Tips Penggunaan Chatbot
                        </p>
                        <h1 class="text-3xl font-extrabold leading-tight md:text-4xl">
                            Cara bertanya supaya hasil chatbot lebih akurat
                        </h1>
                        <p class="mt-5 max-w-3xl leading-relaxed text-slate-300">
                            Chatbot ini sudah punya mode khusus untuk deteksi pasal, sanksi, dan perbandingan pasal.
                            Jadi kuncinya adalah menulis pertanyaan dengan format yang tepat dan fakta yang cukup jelas.
                        </p>
                    </section>

                    <section class="grid gap-6 md:grid-cols-2 md:gap-8">
                        <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 md:p-7">
                            <h2 class="mb-5 text-lg font-bold text-cyan-200">1) Tentukan jenis pertanyaan</h2>
                            <ul class="space-y-4 text-sm leading-relaxed text-slate-300 md:text-base">
                                <li><span class="font-semibold text-white">Sebut Pasal:</span> contoh kalimat seperti "pasal 29A ITE isinya apa?" atau "Pasal 486 KUHP itu apa?".</li>
                                <li><span class="font-semibold text-white">Pasal saja:</span> gunakan kalimat seperti "ini pasal apa?" atau "kena pasal berapa?".</li>
                                <li><span class="font-semibold text-white">Pasal + sanksi:</span> tambahkan kata "sanksi", "pidana", "denda", atau "penjara".</li>
                                <li><span class="font-semibold text-white">Perbandingan:</span> pakai "Pencurian atau Penggelapan", "vs", "mana yang lebih tepat".</li>
                                <li><span class="font-semibold text-white">Perbandingan + sanksi:</span> gabungkan mode perbandingan dengan kata "sanksi/ancaman pidana".</li>
                            </ul>
                        </article>

                        <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 md:p-7">
                            <h2 class="mb-5 text-lg font-bold text-cyan-200">2) Jelaskan fakta inti kasus</h2>
                            <ul class="space-y-4 text-sm leading-relaxed text-slate-300 md:text-base">
                                <li>Tulis kronologi singkat: siapa, apa yang dilakukan, dan akibatnya.</li>
                                <li>Untuk ranah online, sebutkan medianya: WhatsApp, DM, Telegram, Instagram, email, dan lainnya.</li>
                                <li>Jika ada, sebut bukti: chat, rekaman, transfer, saksi, visum, atau screenshot.</li>
                                <li>Hindari kalimat terlalu umum seperti "saya jadi korban, pasal berapa?" tanpa detail.</li>
                            </ul>
                        </article>
                    </section>

                    <section class="grid gap-6 md:grid-cols-2 md:gap-8">
                        <article class="rounded-2xl border border-white/10 bg-white/5 p-6 md:p-7">
                            <h2 class="mb-5 text-lg font-bold text-cyan-200">3) Bedakan konteks KUHP vs UU ITE</h2>
                            <ul class="space-y-4 text-sm leading-relaxed text-slate-300 md:text-base">
                                <li>Kalau ingin fokus offline/fisik, tulis eksplisit: "fokus KUHP".</li>
                                <li>Kalau kasus elektronik/online, tulis eksplisit: "menurut UU ITE".</li>
                                <li>Jika menyebut pasal langsung (contoh "Pasal 27A"), chatbot akan memprioritaskan pasal itu.</li>
                                <li>Jika butuh ayat spesifik, tulis lengkap, misalnya "Pasal 29 ayat (1)".</li>
                            </ul>
                        </article>

                        <article class="rounded-2xl border border-white/10 bg-white/5 p-6 md:p-7">
                            <h2 class="mb-5 text-lg font-bold text-cyan-200">4) Gunakan format siap pakai</h2>
                            <div class="space-y-4 text-sm leading-relaxed text-slate-300 md:text-base">
                                <p class="rounded-xl bg-slate-900/70 p-4">
                                    "Kronologi: [singkat]. Menurut KUHP, saya kena pasal apa?"
                                </p>
                                <p class="rounded-xl bg-slate-900/70 p-4">
                                    "Apakah ini lebih tepat [Pencabulan] atau [Pelecehan]? Jelaskan fakta kunci yang harus dipastikan."
                                </p>
                                <p class="rounded-xl bg-slate-900/70 p-4">
                                    "Untuk kasus ini, pasal yang paling tepat apa dan sanksinya berapa?"
                                </p>
                            </div>
                        </article>
                    </section>

                    <section class="rounded-3xl border border-emerald-300/30 bg-emerald-300/10 p-7 md:p-8">
                        <h2 class="mb-4 text-xl font-bold text-emerald-100">Catatan Penting</h2>
                        <p class="text-sm leading-relaxed text-emerald-50/90 md:text-base">
                            Hasil chatbot bersifat bantuan informasi awal berbasis dokumen hukum yang di-retrieve sistem.
                            Untuk keputusan hukum final dan strategi perkara, tetap konsultasikan dengan advokat.
                        </p>
                    </section>
                </div>
            </main>

            <footer class="border-t border-white/10">
                <div class="mx-auto w-full max-w-6xl px-6 py-5 text-center text-sm text-slate-400">
                    &copy; {{ date('Y') }} IQBAL. Chatbot Konsultasi Hukum Pidana & ITE.
                </div>
            </footer>
        </div>
    </body>
</html>
