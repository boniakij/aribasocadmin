<x-app-layout title="AI Security Assistant">
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 leading-tight flex items-center">
                    <svg class="w-8 h-8 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    AI Security Assistant
                </h2>
                <p class="text-sm text-slate-600 mt-1">Ask questions about your security infrastructure</p>
            </div>
            <button onclick="clearChat()"
                class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-semibold transition-colors">
                Clear History
            </button>
        </div>
    </x-slot>

    <div class="py-6 bg-[#0f172a] min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Chat Container -->
            <div class="bg-slate-900 rounded-2xl shadow-2xl border border-indigo-500/20 overflow-hidden relative"
                style="height: calc(100vh - 200px);">

                <!-- Background Glow -->
                <div
                    class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-purple-500/10 rounded-full blur-[100px] pointer-events-none">
                </div>
                <div
                    class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none">
                </div>

                <!-- Messages Area -->
                <div id="chatMessages" class="p-6 overflow-y-auto relative z-10" style="height: calc(100% - 140px);">
                    @forelse($messages as $msg)
                        <!-- User Message -->
                        <div class="mb-6 flex justify-end">
                            <div
                                class="bg-indigo-600 text-white rounded-2xl rounded-tr-sm px-6 py-3 max-w-2xl shadow-lg border border-indigo-500/30">
                                <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                                <p class="text-[10px] text-indigo-200 mt-2 text-right">
                                    {{ $msg->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="ml-3 mt-1 flex-shrink-0">
                                @if(auth()->user()->profile_picture)
                                    <img class="h-8 w-8 rounded-full border border-indigo-500/50"
                                        src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="User">
                                @else
                                    <div
                                        class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold text-white">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- AI Response -->
                        <div class="mb-8 flex justify-start">
                            <div class="mr-3 mt-1 flex-shrink-0">
                                <div
                                    class="h-8 w-8 rounded-full bg-purple-600 flex items-center justify-center border border-purple-400/50">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                            </div>
                            <div
                                class="bg-slate-800 text-slate-200 rounded-2xl rounded-tl-sm px-6 py-4 max-w-3xl border border-slate-700 shadow-md">
                                <p class="text-sm whitespace-pre-wrap leading-loose">{{ $msg->response }}</p>
                                <p class="text-[10px] text-slate-500 mt-2 font-mono flex items-center">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                    ARIBA SENTRY AI
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-20">
                            <div
                                class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-800 border-2 border-dashed border-slate-700 mb-6 relative">
                                <div class="absolute inset-0 bg-indigo-500/20 rounded-full blur-xl animate-pulse"></div>
                                <svg class="w-10 h-10 text-indigo-400 relative z-10" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2 tracking-tight">System Secure</h3>
                            <p class="text-slate-400 mb-8 font-mono text-sm max-w-md mx-auto">Analyze logs, check threat
                                vectors, or ask about system status.</p>

                            <!-- Suggested Questions -->
                            <div class="max-w-3xl mx-auto px-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($suggestedQuestions as $question)
                                        <button onclick="askQuestion('{{ $question }}')"
                                            class="p-4 bg-slate-800/50 hover:bg-indigo-600/10 border border-slate-700 hover:border-indigo-500 rounded-xl text-left text-sm text-slate-300 hover:text-white transition-all group flex items-start">
                                            <span class="mr-3 mt-0.5 text-indigo-500 group-hover:text-indigo-400">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                </svg>
                                            </span>
                                            {{ $question }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Input Area -->
                <div class="absolute bottom-0 w-full border-t border-slate-700/50 bg-slate-900/95 backdrop-blur-sm p-6">
                    <form id="chatForm" class="relative max-w-4xl mx-auto">
                        @csrf
                        <div class="relative">
                            <input type="text" id="messageInput"
                                class="w-full bg-slate-800 text-white pl-5 pr-14 py-4 rounded-xl border border-slate-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm placeholder-slate-500 shadow-inner"
                                placeholder="Command Ariba AI..." autocomplete="off" required>

                            <button type="submit" id="sendButton"
                                class="absolute right-2 top-2 p-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg transition-all shadow-lg hover:shadow-indigo-500/25">
                                <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </div>
                    </form>
                    <p class="text-[10px] text-slate-500 mt-3 text-center font-mono">
                        <span class="text-emerald-500">●</span>
                        ENCRYPTED CHANNEL // AI MODEL V4.2
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const chatMessages = document.getElementById('chatMessages');
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');

        // Auto-scroll to bottom
        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Send message
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            // Disable input
            messageInput.disabled = true;
            sendButton.disabled = true;

            // Add user message to UI
            addMessage(message, 'user');
            messageInput.value = '';

            // Show typing indicator
            const typingId = showTyping();

            try {
                const response = await fetch('{{ route('chatbot.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();
                removeTyping(typingId);

                if (data.success) {
                    addMessage(data.response, 'ai', data.timestamp);
                } else {
                    addMessage('Sorry, something went wrong. Please try again.', 'ai');
                }
            } catch (error) {
                removeTyping(typingId);
                addMessage('Error connecting to AI service. Please try again.', 'ai');
            }

            // Re-enable input
            messageInput.disabled = false;
            sendButton.disabled = false;
            messageInput.focus();
        });

        function addMessage(text, type, timestamp = 'Just now') {
            const messageDiv = document.createElement('div');
            messageDiv.className = `mb-${type === 'user' ? '4' : '6'} flex justify-${type === 'user' ? 'end' : 'start'}`;

            const bubble = document.createElement('div');
            bubble.className = type === 'user'
                ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl rounded-tr-sm px-6 py-3 max-w-2xl shadow-lg'
                : 'bg-slate-100 text-slate-900 rounded-2xl rounded-tl-sm px-6 py-3 max-w-2xl border border-slate-200';

            bubble.innerHTML = `
                <p class="text-sm whitespace-pre-wrap">${text}</p>
                <p class="text-xs ${type === 'user' ? 'text-indigo-200' : 'text-slate-500'} mt-1">${type === 'user' ? timestamp : 'AribaSentry AI'}</p>
            `;

            messageDiv.appendChild(bubble);
            chatMessages.appendChild(messageDiv);
            scrollToBottom();
        }

        function showTyping() {
            const id = 'typing-' + Date.now();
            const typingDiv = document.createElement('div');
            typingDiv.id = id;
            typingDiv.className = 'mb-6 flex justify-start';
            typingDiv.innerHTML = `
                <div class="bg-slate-100 rounded-2xl rounded-tl-sm px-6 py-3 border border-slate-200">
                    <div class="flex space-x-2">
                        <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            `;
            chatMessages.appendChild(typingDiv);
            scrollToBottom();
            return id;
        }

        function removeTyping(id) {
            const typing = document.getElementById(id);
            if (typing) typing.remove();
        }

        function askQuestion(question) {
            messageInput.value = question;
            chatForm.dispatchEvent(new Event('submit'));
        }

        async function clearChat() {
            if (!confirm('Clear all chat history?')) return;

            try {
                await fetch('{{ route('chatbot.clear') }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                location.reload();
            } catch (error) {
                alert('Error clearing chat history');
            }
        }

        // Initial scroll
        scrollToBottom();
    </script>
</x-app-layout>