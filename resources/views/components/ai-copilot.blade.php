@props(['class' => ''])

<div x-data="aiCopilot()" x-init="initWidget()" class="fixed bottom-6 right-6 z-50 flex flex-col items-end {{ $class }}"
    x-cloak>

    <!-- Chat Window -->
    <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-10 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-10 scale-95"
        class="w-80 sm:w-96 h-[500px] bg-slate-900/95 backdrop-blur-xl border border-indigo-500/30 rounded-2xl shadow-2xl flex flex-col overflow-hidden mb-4">

        <!-- Header -->
        <div
            class="p-4 bg-gradient-to-r from-indigo-900/50 to-purple-900/50 border-b border-indigo-500/20 flex justify-between items-center cursor-move">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <h3 class="text-sm font-bold text-white tracking-wider uppercase">Ariba Copilot</h3>
            </div>
            <button @click="isOpen = false" class="text-slate-400 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Messages -->
        <div x-ref="chatBox" class="flex-1 overflow-y-auto p-4 space-y-4 scroll-smooth">
            <!-- Loading State -->
            <div x-show="loading" class="flex justify-center py-4">
                <svg class="w-6 h-6 text-indigo-500 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>

            <!-- Empty State -->
            <div x-show="!loading && messages.length === 0" class="text-center py-8">
                <p class="text-slate-500 text-xs uppercase tracking-widest mb-4">System Ready</p>
                <div class="grid grid-cols-1 gap-2">
                    <template x-for="q in suggestedQuestions" :key="q">
                        <button @click="ask(q)"
                            class="text-left text-xs text-indigo-300 hover:text-white hover:bg-indigo-500/20 p-2 rounded transition border border-indigo-500/10">
                            <span x-text="q"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Message List -->
            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.user_id === {{ auth()->id() }} ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.user_id === {{ auth()->id() }} ? 'bg-indigo-600/80 text-white rounded-l-lg rounded-tr-lg' : 'bg-slate-800/80 text-slate-200 rounded-r-lg rounded-tl-lg border border-white/5'"
                        class="max-w-[85%] px-3 py-2 text-sm shadow-sm backdrop-blur-sm">
                        <p x-text="msg.message || msg.response" class="whitespace-pre-wrap leading-relaxed"></p>
                    </div>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="isTyping" class="flex justify-start">
                <div class="bg-slate-800/80 rounded-lg p-3 border border-white/5 flex space-x-1">
                    <div class="w-1.5 h-1.5 bg-slate-500 rounded-full animate-bounce"></div>
                    <div class="w-1.5 h-1.5 bg-slate-500 rounded-full animate-bounce delay-100"></div>
                    <div class="w-1.5 h-1.5 bg-slate-500 rounded-full animate-bounce delay-200"></div>
                </div>
            </div>
        </div>

        <!-- Input -->
        <div class="p-3 bg-slate-900 border-t border-indigo-500/20">
            <form @submit.prevent="sendMessage" class="relative">
                <input x-model="input" type="text" placeholder="Scanning for threats..."
                    class="w-full bg-slate-800 text-white text-sm rounded-lg pl-3 pr-10 py-2.5 focus:ring-1 focus:ring-indigo-500 border border-slate-700 placeholder-slate-500"
                    :disabled="isTyping">
                <button type="submit"
                    class="absolute right-2 top-2 text-indigo-400 hover:text-white transition disabled:opacity-50"
                    :disabled="isTyping || !input.trim()">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Floating Toggle Button -->
    <button @click="toggle()"
        class="group relative flex items-center justify-center w-14 h-14 bg-indigo-600 hover:bg-indigo-500 text-white rounded-full shadow-lg shadow-indigo-500/40 transition-all hover:scale-105 active:scale-95 focus:outline-none focus:ring-4 focus:ring-indigo-500/30">
        <!-- Ping Animation -->
        <span
            class="absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-20 animate-ping group-hover:opacity-40"></span>

        <!-- Icon -->
        <svg x-show="!isOpen" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <svg x-show="isOpen" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
</div>

<script>
    function aiCopilot() {
        return {
            isOpen: false,
            loading: false,
            isTyping: false,
            initialized: false,
            input: '',
            messages: [],
            suggestedQuestions: [],

            toggle() {
                this.isOpen = !this.isOpen;
                if (this.isOpen && !this.initialized) {
                    this.loadData();
                }
                if (this.isOpen) {
                    setTimeout(() => this.scrollToBottom(), 100);
                }
            },

            initWidget() {
                // Optional: Listen for global events to open chat
                window.addEventListener('open-copilot', () => this.toggle());
            },

            async loadData() {
                this.loading = true;
                try {
                    const res = await fetch('{{ route('chatbot.init') }}');
                    const data = await res.json();
                    this.messages = data.messages;
                    this.suggestedQuestions = data.suggestedQuestions;
                    this.initialized = true;
                } catch (e) {
                    console.error('Copilot Error:', e);
                } finally {
                    this.loading = false;
                    this.scrollToBottom();
                }
            },

            async sendMessage() {
                const text = this.input.trim();
                if (!text) return;

                // Add User Msg
                this.messages.push({ user_id: {{ auth()->id() }}, message: text });
                this.input = '';
                this.isTyping = true;
                this.scrollToBottom();

                try {
                    const res = await fetch('{{ route('chatbot.send') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: text })
                    });
                    const data = await res.json();

                    // Add AI Msg
                    if (data.success) {
                        this.messages.push({
                            user_id: null,
                            response: data.response
                        });
                    }
                } catch (e) {
                    console.error('Copilot Send Error:', e);
                    this.messages.push({ user_id: null, response: 'Connection failed. Check console.' });
                } finally {
                    this.isTyping = false;
                    this.scrollToBottom();
                }
            },

            ask(q) {
                this.input = q;
                this.sendMessage();
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const box = this.$refs.chatBox;
                    if (box) box.scrollTop = box.scrollHeight;
                });
            }
        }
    }
</script>