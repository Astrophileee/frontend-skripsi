<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Chatbot - {{ config('app.name', 'Konsultasi Hukum AI') }}</title>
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
                        <a href="{{ route('tutorial') }}" class="rounded-full px-4 py-2 text-slate-300 transition hover:bg-white/10 hover:text-white">
                            Tips
                        </a>
                        <a href="{{ route('chatbot') }}" class="rounded-full bg-white/10 px-4 py-2 text-white">
                            Chatbot
                        </a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto flex w-full max-w-6xl flex-1 px-6 py-8 md:py-10">
                <section class="mx-auto flex w-full max-w-5xl flex-1 flex-col rounded-3xl border border-white/10 bg-white/5 p-4 shadow-2xl backdrop-blur-sm md:p-6">
                    <div class="mb-4 flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <p class="text-sm font-semibold text-cyan-200">Asisten Konsultasi Hukum</p>
                            <h1 class="mt-1 text-xl font-bold text-white">Chatbot Pidana & ITE</h1>
                        </div>
                    </div>

                    <div id="chat-messages" class="flex-1 overflow-y-auto rounded-2xl border border-white/10 bg-slate-950/30 p-4 md:p-6">
                        <div id="message-list" class="space-y-7">
                            <div class="space-y-2">
                                <p class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Chatbot</p>
                                <article class="mr-auto max-w-[90%] rounded-2xl rounded-bl-md border border-white/10 bg-slate-900/80 px-4 py-3 text-sm leading-relaxed text-slate-100 whitespace-pre-line md:max-w-[80%] md:text-base">
                                    Halo, saya siap membantu konsultasi hukum pidana dan UU ITE. Tulis pertanyaan kamu, lalu saya akan analisis berdasarkan konteks pasal yang relevan.
                                </article>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-white/10 pt-4">
                        <div class="mb-3 flex flex-wrap gap-2">
                            <button
                                type="button"
                                data-template="Menurut kronologi berikut, ini kena pasal apa? [TULIS KRONOLOGI]"
                                class="template-btn rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-300 transition hover:bg-white/10 hover:text-white"
                            >
                                Pasal apa?
                            </button>
                            <button
                                type="button"
                                data-template="Menurut kronologi berikut, pasal yang paling tepat apa dan sanksinya berapa? [TULIS KRONOLOGI]"
                                class="template-btn rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-300 transition hover:bg-white/10 hover:text-white"
                            >
                                Pasal + sanksi
                            </button>
                            <button
                                type="button"
                                data-template="Untuk kronologi ini lebih tepat [A] atau [B]? Jelaskan fakta kunci yang perlu dipastikan. [TULIS KRONOLOGI]"
                                class="template-btn rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-300 transition hover:bg-white/10 hover:text-white"
                            >
                                Perbandingan pasal
                            </button>
                        </div>

                        <form id="chat-form" class="flex items-center gap-3">
                            <div class="flex-1">
                                <label for="question" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Pertanyaan
                                </label>
                                <textarea
                                    id="question"
                                    rows="3"
                                    placeholder="Tulis pertanyaan konsultasi hukum kamu di sini..."
                                    class="w-full resize-none rounded-2xl border border-white/15 bg-slate-900/80 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-cyan-300 focus:outline-none"
                                ></textarea>
                            </div>
                            <button
                                id="send-button"
                                type="submit"
                                class="rounded-2xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                Kirim
                            </button>
                        </form>
                        <p class="mt-2 text-xs text-slate-500">
                            Tekan Enter untuk kirim, Shift+Enter untuk baris baru.
                        </p>
                    </div>
                </section>
            </main>

            <footer class="border-t border-white/10">
                <div class="mx-auto w-full max-w-6xl px-6 py-5 text-center text-sm text-slate-400">
                    &copy; {{ date('Y') }} IQBAL. Chatbot Konsultasi Hukum Pidana & ITE.
                </div>
            </footer>
        </div>

        <script>
            (() => {
                const form = document.getElementById('chat-form');
                const questionInput = document.getElementById('question');
                const sendButton = document.getElementById('send-button');
                const templateButtons = Array.from(document.querySelectorAll('.template-btn'));
                const chatMessages = document.getElementById('chat-messages');
                const messageList = document.getElementById('message-list');
                const askEndpoint = @json(route('chatbot.ask'));

                let isWaitingResponse = false;
                let loadingWrapper = null;

                const scrollToBottom = () => {
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                };

                const setTemplateButtonState = (activeButton = null) => {
                    templateButtons.forEach((button) => {
                        button.classList.remove('bg-cyan-300/20', 'border-cyan-300/40', 'text-cyan-100');
                        if (activeButton && button === activeButton) {
                            button.classList.add('bg-cyan-300/20', 'border-cyan-300/40', 'text-cyan-100');
                        }
                    });
                };

                const appendUserMessage = (text) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'space-y-2 flex flex-col items-end';

                    const label = document.createElement('p');
                    label.className = 'text-right text-xs font-semibold uppercase tracking-wider text-cyan-200';
                    label.textContent = 'Anda';

                    const bubble = document.createElement('article');
                    bubble.className = 'ml-auto max-w-[85%] rounded-2xl rounded-br-md bg-cyan-400 px-4 py-3 text-sm leading-relaxed text-slate-950 whitespace-pre-line md:max-w-[75%] md:text-base';
                    bubble.textContent = text;

                    wrapper.appendChild(label);
                    wrapper.appendChild(bubble);
                    messageList.appendChild(wrapper);
                    scrollToBottom();
                };

                const appendBotMessage = (text, sources = [], isError = false) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'space-y-2';

                    const label = document.createElement('p');
                    label.className = 'text-left text-xs font-semibold uppercase tracking-wider text-slate-400';
                    label.textContent = 'Chatbot';

                    const bubble = document.createElement('article');
                    bubble.className = isError
                        ? 'mr-auto max-w-[90%] rounded-2xl rounded-bl-md border border-rose-300/30 bg-rose-400/10 px-4 py-3 text-sm leading-relaxed text-rose-100 whitespace-pre-line md:max-w-[80%] md:text-base'
                        : 'mr-auto max-w-[90%] rounded-2xl rounded-bl-md border border-white/10 bg-slate-900/80 px-4 py-3 text-sm leading-relaxed text-slate-100 whitespace-pre-line md:max-w-[80%] md:text-base';
                    bubble.textContent = text;

                    wrapper.appendChild(label);
                    wrapper.appendChild(bubble);

                    if (!isError && Array.isArray(sources) && sources.length > 0) {
                        const uniqueSources = [...new Set(sources.filter((item) => typeof item === 'string' && item.trim() !== ''))];
                        if (uniqueSources.length > 0) {
                            const sourcesText = document.createElement('p');
                            sourcesText.className = 'text-xs text-slate-400';
                            sourcesText.textContent = `Sumber konteks: ${uniqueSources.join(', ')}`;
                            wrapper.appendChild(sourcesText);
                        }
                    }

                    messageList.appendChild(wrapper);
                    scrollToBottom();
                };

                const createLoadingMessage = () => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'space-y-2';
                    wrapper.id = 'loading-wrapper';

                    const label = document.createElement('p');
                    label.className = 'text-left text-xs font-semibold uppercase tracking-wider text-slate-400';
                    label.textContent = 'Chatbot';

                    const bubble = document.createElement('article');
                    bubble.className = 'mr-auto flex max-w-[90%] items-center gap-3 rounded-2xl rounded-bl-md border border-cyan-300/20 bg-cyan-300/10 px-4 py-3 text-sm text-cyan-100 md:max-w-[80%] md:text-base';

                    const spinner = document.createElement('span');
                    spinner.className = 'h-4 w-4 animate-spin rounded-full border-2 border-cyan-100 border-t-transparent';

                    const text = document.createElement('span');
                    text.textContent = 'Sedang membuat jawaban...';

                    bubble.appendChild(spinner);
                    bubble.appendChild(text);
                    wrapper.appendChild(label);
                    wrapper.appendChild(bubble);

                    return wrapper;
                };

                const setWaitingState = (state) => {
                    isWaitingResponse = state;
                    questionInput.disabled = state;
                    sendButton.disabled = state;

                    templateButtons.forEach((button) => {
                        button.disabled = state;
                        button.classList.toggle('opacity-60', state);
                        button.classList.toggle('cursor-not-allowed', state);
                    });

                    if (state) {
                        loadingWrapper = createLoadingMessage();
                        messageList.appendChild(loadingWrapper);
                        scrollToBottom();
                    } else if (loadingWrapper) {
                        loadingWrapper.remove();
                        loadingWrapper = null;
                    }
                };

                templateButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        if (isWaitingResponse) {
                            return;
                        }

                        questionInput.value = button.dataset.template || '';
                        setTemplateButtonState(button);
                        questionInput.focus();
                    });
                });

                questionInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' && !event.shiftKey) {
                        event.preventDefault();
                        form.requestSubmit();
                    }
                });

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    if (isWaitingResponse) {
                        return;
                    }

                    const question = questionInput.value.trim();
                    if (question === '') {
                        questionInput.focus();
                        return;
                    }

                    appendUserMessage(question);
                    questionInput.value = '';
                    setTemplateButtonState();
                    setWaitingState(true);

                    try {
                        const response = await fetch(`${askEndpoint}?pertanyaan=${encodeURIComponent(question)}`, {
                            method: 'GET',
                            headers: { 'Accept': 'application/json' },
                        });

                        const payload = await response.json().catch(() => ({}));
                        if (!response.ok) {
                            throw new Error(payload.message || 'Gagal mengambil jawaban dari chatbot.');
                        }

                        const answer = typeof payload.jawaban === 'string' && payload.jawaban.trim() !== ''
                            ? payload.jawaban
                            : 'Maaf, jawaban tidak tersedia.';
                        const sources = Array.isArray(payload.sumber) ? payload.sumber : [];

                        appendBotMessage(answer, sources, false);
                    } catch (error) {
                        const message = error instanceof Error
                            ? error.message
                            : 'Terjadi kesalahan saat menghubungi chatbot.';
                        appendBotMessage(`Terjadi kendala: ${message}`, [], true);
                    } finally {
                        setWaitingState(false);
                        questionInput.focus();
                    }
                });

                scrollToBottom();
            })();
        </script>
    </body>
</html>
