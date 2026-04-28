<x-app-layout title="SOC Team Chat">
    <div class="h-[calc(100vh-65px)] flex bg-gray-50 dark:bg-slate-950" x-data="chatApp()">

        <!-- LEFT COLUMN: Sidebar (25%) - ARIBA THEME: Dark Navy -->
        <div class="w-80 flex-shrink-0 flex flex-col bg-slate-900 border-r border-slate-800 z-20">
            <!-- Header -->
            <div class="px-5 py-4 border-b border-slate-800">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-white tracking-tight">Messages</h2>
                        <p class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">SOC Operations</p>
                    </div>
                    <button @click="openNewChatModal()"
                        class="p-2 rounded-lg bg-orange-600/10 hover:bg-orange-600/20 text-orange-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                </div>

                <!-- Tabs (Dark Theme) -->
                <div class="flex p-1 rounded-lg bg-slate-950 border border-slate-800">
                    <template x-for="tab in tabs">
                        <button @click="activeTab = tab.id"
                            class="flex-1 py-1.5 text-[10px] uppercase font-bold rounded-md transition-all duration-200 tracking-wide"
                            :class="activeTab === tab.id ? 'bg-slate-800 text-white shadow-sm ring-1 ring-slate-700' : 'text-slate-500 hover:text-slate-300'">
                            <span x-text="tab.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Search -->
            <div class="px-4 py-3">
                <div class="relative group">
                    <span
                        class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 group-focus-within:text-orange-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" x-model="searchQuery" placeholder="Search threads..."
                        class="w-full pl-9 pr-4 py-2.5 bg-slate-950 border border-slate-800 rounded-lg focus:ring-1 focus:ring-orange-500/50 focus:border-orange-500 text-sm text-slate-200 placeholder-slate-600 transition-all shadow-inner">
                </div>
            </div>

            <!-- List -->
            <div class="flex-1 overflow-y-auto custom-scrollbar px-2 space-y-1 pb-2">
                <template x-for="conv in filteredConversations" :key="conv.id">
                    <div @click="selectConversation(conv)"
                        class="group p-3 rounded-lg cursor-pointer transition-all border border-transparent hover:bg-slate-800/80"
                        :class="activeConversation && activeConversation.id === conv.id ? 'bg-slate-800 border-l-2 border-l-orange-500 border-t-slate-700 border-b-slate-700 border-r-slate-700 shadow-md' : 'border-transparent'">
                        <div class="flex items-start space-x-3">
                            <div class="relative flex-shrink-0">
                                <template x-if="getAvatarUrl(conv)">
                                    <img :src="getAvatarUrl(conv)"
                                        class="w-10 h-10 rounded-full object-cover shadow-sm border border-slate-700/50">
                                </template>
                                <template x-if="!getAvatarUrl(conv)">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold shadow-sm"
                                        :class="conv.type === 'ticket' ? 'bg-orange-900/40 text-orange-400 ring-1 ring-orange-500/30' : (conv.type === 'direct' ? 'bg-blue-900/40 text-blue-400 ring-1 ring-blue-500/30' : 'bg-slate-700 text-slate-300 ring-1 ring-slate-600')">
                                        <span x-text="getAvatarLetters(conv)"></span>
                                    </div>
                                </template>
                                <span x-show="conv.type === 'ticket'"
                                    class="absolute -bottom-1 -right-1 bg-slate-900 rounded-full p-0.5">
                                    <span
                                        class="block w-2.5 h-2.5 bg-orange-500 rounded-full border-2 border-slate-900"></span>
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline">
                                    <h3 class="text-sm font-semibold truncate transition-colors"
                                        :class="activeConversation && activeConversation.id === conv.id ? 'text-white' : 'text-slate-300 group-hover:text-white'"
                                        x-text="getConversationTitle(conv)"></h3>
                                    <span class="text-[10px] text-slate-600 font-mono"
                                        x-text="formatTime(conv.updated_at)"></span>
                                </div>
                                <p class="text-xs truncate mt-1"
                                    :class="!conv.is_read ? 'text-white font-medium' : 'text-slate-500'"
                                    x-text="conv.latest_message ? conv.latest_message.body : 'No messages yet'"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- User Status Footer -->
            <div class="p-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-xs text-slate-400 uppercase tracking-widest font-bold">System Online</span>
                </div>
                <!-- Mini Settings Icon -->
                <button class="text-slate-600 hover:text-slate-400"><svg class="w-4 h-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg></button>
            </div>
        </div>

        <!-- CENTER COLUMN: Chat Thread (Light/White Theme) -->
        <div class="flex-1 flex flex-col bg-white dark:bg-slate-900 relative min-w-0 z-0">
            <!-- Background Texture -->
            <div class="absolute inset-0 opacity-[0.4]"
                style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 24px 24px;">
            </div>

            <template x-if="activeConversation">
                <div class="flex flex-col h-full z-10">
                    <!-- Header -->
                    <div
                        class="h-16 px-6 bg-white/90 dark:bg-slate-900/90 backdrop-blur border-b border-gray-200 dark:border-slate-800 flex justify-between items-center shadow-sm">
                        <div class="flex items-center space-x-4">
                            <template x-if="getAvatarUrl(activeConversation)">
                                <img :src="getAvatarUrl(activeConversation)"
                                    class="w-10 h-10 rounded-full object-cover shadow-md border border-slate-200 dark:border-slate-700">
                            </template>
                            <template x-if="!getAvatarUrl(activeConversation)">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-md"
                                    :class="activeConversation.type === 'ticket' ? 'bg-orange-500' : (activeConversation.type === 'direct' ? 'bg-blue-600' : 'bg-slate-600')">
                                    <span x-text="getAvatarLetters(activeConversation)"></span>
                                </div>
                            </template>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-lg">
                                    <span x-text="getConversationTitle(activeConversation)"></span>
                                    <span x-show="activeConversation.type === 'ticket'"
                                        class="px-2 py-0.5 rounded text-[10px] bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-300 font-bold uppercase tracking-wider border border-orange-200 dark:border-orange-500/30">Ticket</span>
                                </h3>
                                <p
                                    class="text-xs text-slate-500 dark:text-slate-400 font-medium flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    <span x-text="activeConversation.participants.length + ' involved'"></span>
                                    <span class="text-slate-300 mx-1">|</span>
                                    <span class="text-slate-400">Secure Channel</span>
                                </p>
                            </div>
                        </div>
                        <!-- Header Tools -->
                        <div class="flex items-center space-x-1">
                            <button @click="showContextPanel = !showContextPanel"
                                class="p-2 border border-gray-200 dark:border-slate-700 text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition"
                                :class="{'bg-blue-50 text-blue-600 border-blue-200': showContextPanel}"
                                title="Toggle Context Panel">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </button>
                            <button
                                class="p-2 border border-gray-200 dark:border-slate-700 text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-slate-800 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div class="flex-1 overflow-y-auto px-8 py-8 space-y-8 scroll-smooth custom-scrollbar"
                        id="messages-container">
                        <template x-for="msg in messages" :key="msg.id">
                            <div class="flex w-full group"
                                :class="msg.user_id === {{ Auth::id() }} ? 'justify-end' : 'justify-start'">
                                <!-- Avatar Others -->
                                <div x-show="msg.user_id !== {{ Auth::id() }}" class="flex-shrink-0 mr-4 self-end">
                                    <template x-if="getUserAvatarUrl(msg.user)">
                                        <img :src="getUserAvatarUrl(msg.user)"
                                            class="w-9 h-9 rounded-full object-cover border border-slate-200 dark:border-slate-700">
                                    </template>
                                    <template x-if="!getUserAvatarUrl(msg.user)">
                                        <div
                                            class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300">
                                            <span x-text="msg.user.name.charAt(0)"></span>
                                        </div>
                                    </template>
                                </div>

                                <div class="max-w-[75%]"
                                    :class="msg.user_id === {{ Auth::id() }} ? 'items-end flex flex-col' : ''">
                                    <div class="flex items-center gap-2 mb-1.5 px-1"
                                        :class="msg.user_id === {{ Auth::id() }} ? 'flex-row-reverse' : ''">
                                        <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300"
                                            x-text="msg.user.name"></span>
                                        <span class="text-[10px] text-slate-400 font-mono"
                                            x-text="formatTime(msg.created_at)"></span>
                                    </div>

                                    <!-- Message Bubble -->
                                    <div class="relative px-5 py-3 shadow-sm text-[14px] leading-relaxed"
                                        :class="msg.user_id === {{ Auth::id() }} 
                                            ? 'bg-blue-600 text-white rounded-2xl rounded-tr-sm shadow-blue-200/50' 
                                            : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-2xl rounded-tl-sm border border-gray-100 dark:border-slate-700 shadow-sm'">
                                        <div x-text="msg.body" class="whitespace-pre-wrap"></div>

                                        <!-- Attachments -->
                                        <template x-if="msg.attachments && msg.attachments.length > 0">
                                            <div class="mt-3 space-y-2 pt-2 border-t border-white/20">
                                                <template x-for="att in msg.attachments">
                                                    <a :href="'/storage/' + att.file_path" target="_blank"
                                                        class="flex items-center p-2 rounded-lg transition overflow-hidden"
                                                        :class="msg.user_id === {{ Auth::id() }} ? 'bg-black/10 hover:bg-black/20' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-700'">
                                                        <svg class="w-4 h-4 flex-shrink-0 mr-2 opacity-70" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                        </svg>
                                                        <span class="text-xs truncate font-medium"
                                                            x-text="att.file_name"></span>
                                                    </a>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Composer (Refined Layout: Send Box Outside) -->
                    <div class="px-6 py-5 bg-white dark:bg-slate-900 border-t border-gray-200 dark:border-slate-800">
                        <div class="flex items-end space-x-3 max-w-5xl mx-auto">
                            <!-- Paper Clip (Inside Gray Pill or Outside? Image shows Paperclip inside left) -->
                            <div
                                class="flex-1 bg-gray-100 dark:bg-slate-800 border-transparent focus-within:bg-white dark:focus-within:bg-slate-950 focus-within:ring-2 focus-within:ring-pink-500/20 rounded-[28px] px-2 flex items-center transition-all">

                                <button @click="$refs.fileInput.click()"
                                    class="p-2 ml-1 mr-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-full transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                </button>
                                <input type="file" x-ref="fileInput" class="hidden" @change="handleFileUpload">

                                <textarea x-model="newMessage" @keydown.enter.prevent="sendMessage()" rows="1"
                                    placeholder="Your message..."
                                    class="flex-1 bg-transparent border-0 focus:ring-0 py-3 text-slate-800 dark:text-slate-100 placeholder-slate-400 resize-none max-h-32 leading-relaxed h-[48px] pt-3.5"></textarea>

                                <!-- Mic Icon (Visual) -->
                                <button class="p-2 mr-1 text-slate-400 hover:text-slate-600 rounded-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Send Button (Separate & Pink) -->
                            <button @click="sendMessage()"
                                class="flex-shrink-0 w-12 h-12 rounded-[18px] flex items-center justify-center text-white shadow-lg transition-transform transform active:scale-95"
                                :class="newMessage.trim() || attachment ? 'bg-pink-500 hover:bg-pink-600 shadow-pink-200' : 'bg-pink-300 cursor-not-allowed'"
                                :disabled="!newMessage.trim() && !attachment">
                                <svg class="w-6 h-6 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </div>

                        <div x-show="attachment" class="mt-2 ml-4" x-transition>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-pink-50 text-pink-600 border border-pink-100">
                                <span x-text="attachment ? attachment.name : ''"></span>
                                <button @click="attachment = null" class="ml-2 hover:text-pink-800">×</button>
                            </span>
                        </div>
                    </div>
                </div>
            </template>

            <template x-if="!activeConversation">
                <div class="flex-1 flex flex-col items-center justify-center text-slate-400">
                    <div
                        class="w-24 h-24 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <p class="text-xl font-bold text-slate-700 dark:text-slate-200">Select a Conversation</p>
                    <p class="text-sm text-slate-400 mt-2">Choose a thread from the sidebar or start a new one.</p>
                </div>
            </template>
        </div>

        <!-- RIGHT COLUMN: Context Panel (20-25%) - ARIBA THEME -->
        <div x-show="showContextPanel && activeConversation" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
            class="w-80 border-l border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 hidden lg:flex flex-col z-20 shadow-[-5px_0_15px_-5px_rgba(0,0,0,0.02)]">

            <div
                class="px-5 py-4 border-b border-gray-100 dark:border-slate-800 flex justify-between items-center bg-gray-50/50 dark:bg-slate-900">
                <h3 class="font-bold text-slate-800 dark:text-white uppercase tracking-widest text-xs">Context</h3>
                <button @click="showContextPanel = false" class="text-slate-400 hover:text-slate-600"><svg
                        class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg></button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 bg-white dark:bg-slate-900">
                <!-- Fallback Loading -->
                <div x-show="loadingContext" class="flex justify-center py-10">
                    <svg class="w-6 h-6 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>

                <!-- TICKET Data -->
                <template x-if="!loadingContext && contextData && contextData.type === 'ticket'">
                    <div class="space-y-8">
                        <div>
                            <div class="flex items-center space-x-2 mb-3">
                                <span
                                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-orange-700 border border-orange-200 uppercase tracking-widest">Incident</span>
                                <span class="text-xs text-slate-400 font-mono">#<span
                                        x-text="contextData.data.id"></span></span>
                            </div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-lg leading-snug"
                                x-text="contextData.data.title"></h4>
                            <p class="text-sm text-slate-500 mt-2 leading-relaxed"
                                x-text="contextData.data.description || 'No description provided.'"></p>
                        </div>

                        <div class="space-y-5">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-1">Status
                                    </p>
                                    <span class="inline-flex items-center space-x-1.5">
                                        <span class="w-2 h-2 rounded-full"
                                            :class="contextData.data.status === 'open' ? 'bg-green-500' : 'bg-slate-400'"></span>
                                        <span
                                            class="text-sm font-semibold text-slate-800 dark:text-slate-200 capitalize"
                                            x-text="contextData.data.status"></span>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-1">
                                        Priority</p>
                                    <span class="text-sm font-bold capitalize"
                                        :class="contextData.data.priority === 'critical' ? 'text-red-600' : (contextData.data.priority === 'high' ? 'text-orange-600' : 'text-slate-700')"
                                        x-text="contextData.data.priority"></span>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-2">Assigned
                                    Agent</p>
                                <div
                                    class="flex items-center p-3 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
                                    <div
                                        class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-indigo-600 dark:text-indigo-300 mr-3">
                                        <span
                                            x-text="contextData.data.assigned_agent ? contextData.data.assigned_agent.name.charAt(0) : '?'"></span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800 dark:text-white"
                                            x-text="contextData.data.assigned_agent ? contextData.data.assigned_agent.name : 'Unassigned'">
                                        </p>
                                        <p class="text-[10px] text-slate-400">SOC Level 1</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-gray-100 dark:border-slate-800">
                            <a :href="'/tickets/' + contextData.data.id"
                                class="flex items-center justify-center w-full px-4 py-3 bg-slate-900 dark:bg-slate-800 text-white rounded-xl text-sm font-bold hover:bg-slate-800 dark:hover:bg-slate-700 transition shadow-lg shadow-slate-200 dark:shadow-none">
                                <span>Open Ticket Dashboard</span>
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </template>

                <!-- DIRECT Data -->
                <template
                    x-if="!loadingContext && (!contextData || contextData.type !== 'ticket') && activeConversation.type === 'direct'">
                    <div class="text-center py-12">
                        <div
                            class="w-24 h-24 bg-blue-50 dark:bg-slate-800 rounded-full mx-auto flex items-center justify-center text-4xl font-bold text-blue-500 mb-6 border-4 border-white dark:border-slate-700 shadow-sm">
                            <span x-text="getAvatarLetters(activeConversation)"></span>
                        </div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-xl"
                            x-text="getConversationTitle(activeConversation)"></h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">SOC Analyst</p>

                        <div class="mt-8 grid grid-cols-2 gap-3">
                            <button
                                class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 transition">
                                <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span class="text-xs font-semibold">Email</span>
                            </button>
                            <button
                                class="flex flex-col items-center justify-center p-4 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 transition">
                                <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-xs font-semibold">Activity</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- NEW CHAT MODAL - ARIBA THEMING -->
    <div x-show="showNewChat" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity backdrop-blur-sm bg-slate-900/60" @click="showNewChat = false">
            </div>
            <div
                class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100 dark:border-slate-800">
                <div
                    class="px-6 py-5 border-b border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">New Communication</h3>
                    <button @click="showNewChat = false" class="text-slate-400 hover:text-slate-600"><svg
                            class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg></button>
                </div>
                <div class="p-6 bg-gray-50 dark:bg-slate-900">
                    <input type="text" x-model="userSearchQuery" placeholder="Search team members or roles..."
                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500 mb-4 text-sm dark:text-white shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Suggested People</p>
                    <div class="h-64 overflow-y-auto custom-scrollbar space-y-2">
                        <template x-for="user in filteredUsers" :key="user.id">
                            <div @click="startDirectChat(user.id)"
                                class="flex items-center p-3 bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 hover:border-blue-400 hover:shadow-md rounded-xl cursor-pointer transition group">
                                <template x-if="getUserAvatarUrl(user)">
                                    <img :src="getUserAvatarUrl(user)"
                                        class="w-10 h-10 rounded-full object-cover mr-3 border border-slate-200 dark:border-slate-600">
                                </template>
                                <template x-if="!getUserAvatarUrl(user)">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-50 dark:bg-slate-700 flex items-center justify-center text-blue-600 dark:text-blue-300 font-bold mr-3 group-hover:bg-blue-600 group-hover:text-white transition">
                                        <span x-text="user.name.charAt(0)"></span>
                                    </div>
                                </template>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white" x-text="user.name">
                                        </p>
                                        <span
                                            class="text-[10px] uppercase font-bold text-slate-400 bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded"
                                            x-text="user.role_name || 'Staff'"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400" x-text="user.email"></p>
                                </div>
                            </div>
                        </template>
                        <div x-show="filteredUsers.length === 0" class="text-center py-8 text-slate-400">
                            <p>No users found matching your search.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script same as before, just ensuring data bindings match -->
    <script>
        function chatApp() {
            return {
                conversations: [],
                messages: [],
                activeConversation: null,
                searchQuery: '',
                newMessage: '',
                attachment: null,
                pollInterval: null,
                activeTab: 'all',
                tabs: [
                    { id: 'all', label: 'All' },
                    { id: 'direct', label: 'People' },
                    { id: 'ticket', label: 'Tickets' },
                    { id: 'group', label: 'Groups' }
                ],

                // Context Panel
                showContextPanel: true,
                loadingContext: false,
                contextData: null,

                // Modal
                showNewChat: false,
                users: [],
                userSearchQuery: '',

                // Modal
                showNewChat: false,
                users: [],
                userSearchQuery: '',
                createMode: 'direct', // 'direct' or 'group'
                groupName: '',
                selectedUserIds: [], // for group creation

                async init() {
                    await this.loadConversations();
                    this.loadUsers();

                    // Auto-open URL param
                    const initId = {{ request('conversation_id') ?? 'null' }};
                    // Ensure type matches if needed, or simple finding
                    if (initId) {
                        const c = this.conversations.find(x => x.id == initId);
                        if (c) this.selectConversation(c);
                    }
                },

                get filteredConversations() {
                    let c = this.conversations;
                    if (this.activeTab !== 'all') {
                        c = c.filter(x => x.type === this.activeTab);
                    }
                    if (this.searchQuery) {
                        const q = this.searchQuery.toLowerCase();
                        c = c.filter(x => {
                            const title = this.getConversationTitle(x).toLowerCase();
                            return title.includes(q);
                        });
                    }
                    return c;
                },

                get filteredUsers() {
                    if (!this.userSearchQuery) return this.users;
                    const q = this.userSearchQuery.toLowerCase();
                    return this.users.filter(u => (u.name || '').toLowerCase().includes(q));
                },

                getConversationTitle(conv) {
                    if (conv.title) return conv.title;
                    if (conv.type === 'direct' && conv.participants) {
                        // Find other user
                        const other = conv.participants.find(p => p.user_id !== {{ Auth::id() }});
                        if (other && other.user) return other.user.name;
                        // Fallback if no other user (self chat?) or data missing
                        const first = conv.participants.find(p => p.user);
                        if (first && first.user) return first.user.name;
                    }
                    return 'Unknown Chat';
                },

                getAvatarLetters(conv) {
                    const title = this.getConversationTitle(conv);
                    return title.substring(0, 2).toUpperCase();
                },

                getAvatarUrl(conv) {
                    if (conv.type !== 'direct' || !conv.participants) return null;
                    const other = conv.participants.find(p => p.user_id !== {{ Auth::id() }});
                    if (other && other.user && other.user.profile_picture) {
                        return '/storage/' + other.user.profile_picture;
                    }
                    return null;
                },

                getUserAvatarUrl(user) {
                    if (user && user.profile_picture) {
                        return '/storage/' + user.profile_picture;
                    }
                    return null;
                },



                openNewChatModal() {
                    this.showNewChat = true;
                },

                async loadConversations() {
                    try {
                        let res = await fetch('{{ route("chat.api.conversations") }}');
                        let json = await res.json();
                        this.conversations = json.data;
                    } catch (e) { }
                },

                async loadUsers() {
                    try {
                        let res = await fetch('{{ route("chat.api.users") }}');
                        this.users = await res.json();
                    } catch (e) { }
                },

                startDirectChat(id) {
                    window.location.href = `{{ route('chat.start') }}?type=user&id=${id}`;
                },

                toggleUserSelection(id) {
                    if (this.selectedUserIds.includes(id)) {
                        this.selectedUserIds = this.selectedUserIds.filter(x => x !== id);
                    } else {
                        this.selectedUserIds.push(id);
                    }
                },

                async createGroup() {
                    if (!this.groupName.trim()) return alert('Please enter a group name');
                    if (this.selectedUserIds.length === 0) return alert('Please select at least one member');

                    try {
                        let res = await fetch('{{ route("chat.api.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                type: 'group',
                                title: this.groupName,
                                participants: this.selectedUserIds
                            })
                        });

                        if (!res.ok) throw new Error();

                        let conv = await res.json();
                        this.showNewChat = false;
                        await this.loadConversations();
                        this.selectConversation(conv);

                        // Reset
                        this.groupName = '';
                        this.selectedUserIds = [];
                        this.createMode = 'direct';

                    } catch (e) {
                        alert('Failed to create group');
                    }
                },

                async selectConversation(conv) {
                    // Leave previous channel
                    if (this.activeConversation && window.Echo) {
                        window.Echo.leave(`chat.${this.activeConversation.id}`);
                    }

                    this.activeConversation = conv;
                    this.messages = [];
                    this.contextData = null;

                    if (this.pollInterval) clearInterval(this.pollInterval);

                    this.loadMessages(conv.id);
                    this.loadContext(conv);

                    // Subscribe to new channel
                    if (window.Echo) {
                        window.Echo.private(`chat.${conv.id}`)
                            .listen('MessageSent', (e) => {
                                console.log('Message Received', e);
                                // Prevent duplicate if we just sent it
                                if (!this.messages.find(m => m.id === e.id)) {
                                    this.messages.push(e); // Event data structure should match message
                                    this.scrollToBottom();
                                }
                            });
                    }

                    // Backup Poll (15s)
                    this.pollInterval = setInterval(() => this.pollMessages(conv.id), 15000);
                },

                async loadMessages(id) {
                    try {
                        let res = await fetch(`/api/chat/conversations/${id}/messages`);
                        let json = await res.json();
                        this.messages = json.data.reverse();
                        this.scrollToBottom();
                    } catch (e) { }
                },

                async loadContext(conv) {
                    this.loadingContext = true;
                    try {
                        let res = await fetch(`/api/chat/conversations/${conv.id}/context`);
                        this.contextData = await res.json();
                    } catch (e) { }
                    this.loadingContext = false;
                },

                async pollMessages(id) {
                    if (!this.activeConversation || this.activeConversation.id !== id) return;
                    let lastId = this.messages.length ? this.messages[this.messages.length - 1].id : 0;
                    try {
                        let res = await fetch(`/api/chat/conversations/${id}/poll?after_id=${lastId}`);
                        let newMsgs = await res.json();
                        if (newMsgs.length) {
                            this.messages = [...this.messages, ...newMsgs];
                            this.scrollToBottom();
                        }
                    } catch (e) { }
                },

                async sendMessage() {
                    if ((!this.newMessage.trim() && !this.attachment) || !this.activeConversation) return;
                    let formData = new FormData();
                    formData.append('body', this.newMessage);
                    if (this.attachment) formData.append('attachment', this.attachment);

                    this.newMessage = '';
                    this.attachment = null;

                    try {
                        let res = await fetch(`/api/chat/conversations/${this.activeConversation.id}/messages`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: formData
                        });
                        let msg = await res.json();
                        // this.messages.push(msg); // Echo listener will handle it? 
                        // Actually, broadcast(..)->toOthers() excludes current user by socket ID.
                        // So we MUST push it manually here for the sender.
                        if (!this.messages.find(m => m.id === msg.id)) {
                            this.messages.push(msg);
                            this.scrollToBottom();
                        }
                    } catch (e) { alert('Failed to send'); }
                },

                handleFileUpload(e) {
                    if (e.target.files.length) this.attachment = e.target.files[0];
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        let el = document.getElementById('messages-container');
                        if (el) el.scrollTop = el.scrollHeight;
                    });
                },

                formatTime(ts) {
                    return new Date(ts).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                }
            }
        }
    </script>
</x-app-layout>