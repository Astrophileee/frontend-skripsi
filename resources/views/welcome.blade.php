<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Konsultasi Hukum AI') }}</title>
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
        <div class="relative flex min-h-screen flex-col overflow-hidden">
            <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950"></div>
            <div class="pointer-events-none absolute -left-24 top-16 -z-10 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 bottom-16 -z-10 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>

            <header class="border-b border-white/10 backdrop-blur-sm">
                <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-6">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-bold tracking-[0.2em] text-cyan-300">
                        <span>LITeRA</span>
                    </a>

                    <nav class="flex items-center gap-2 text-sm font-medium">
                        <a href="{{ url('/') }}" class="rounded-full bg-white/10 px-4 py-2 text-white">
                            Welcome
                        </a>
                        <a href="{{ url('/tutorial') }}" class="rounded-full px-4 py-2 text-slate-300 transition hover:bg-white/10 hover:text-white">
                            Tips
                        </a>
                        <a href="{{ url('/chatbot') }}" class="rounded-full px-4 py-2 text-slate-300 transition hover:bg-white/10 hover:text-white">
                            Chatbot
                        </a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto flex w-full max-w-6xl flex-1 items-center px-6 py-12 md:py-20">
                <div class="grid w-full gap-10 md:grid-cols-2 md:items-center">
                    <section class="space-y-6">
                        <p class="inline-flex rounded-full border border-cyan-300/30 bg-cyan-300/10 px-4 py-1 text-sm font-semibold text-cyan-200">
                            Pengembangan Chatbot Hukum Berbasis RAG
                        </p>

                        <h1 class="text-4xl font-extrabold leading-tight md:text-5xl">
                            Konsultasi Hukum Pidana dan ITE dengan dukungan
                            <span class="text-cyan-300">Llama3:8B Instruct</span>
                        </h1>

                        <p class="max-w-xl text-base leading-relaxed text-slate-300">
                            Platform ini dirancang untuk membantu pengguna memahami persoalan hukum pidana dan UU ITE secara lebih cepat,
                            dengan jawaban yang diperkuat proses retrieval dokumen hukum relevan.
                        </p>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ url('/chatbot') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
                                Mulai Konsultasi
                            </a>
                            <a href="{{ url('/tutorial') }}" class="rounded-xl border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                                Lihat Tips
                            </a>
                        </div>
                    </section>

                    <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <p class="text-sm font-semibold text-cyan-200">Contoh Alur Jawaban</p>
                            <span class="rounded-full bg-emerald-400/20 px-3 py-1 text-xs font-semibold text-emerald-200">
                                RAG Active
                            </span>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="rounded-2xl bg-slate-900/80 p-4 text-slate-200">
                                "Jika seseorang menyebarkan data pribadi tanpa izin, akan terkena pasal apa?"
                            </div>
                            <div class="rounded-2xl bg-cyan-300/15 p-4 text-cyan-100">
                                Sistem mengambil referensi pasal relevan dari UU ITE dan sumber pendukung,
                                lalu menghasilkan jawaban terstruktur agar mudah dipahami pengguna.
                            </div>
                        </div>

                        <div class="mt-6 space-y-2 text-sm text-slate-300">
                            <p class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                                Pencarian dokumen hukum otomatis
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                                Respons ringkas dan kontekstual
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                                Fokus pada kasus pidana dan ITE
                            </p>
                        </div>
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
