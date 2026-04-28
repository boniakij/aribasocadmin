document.addEventListener('DOMContentLoaded', function () {
    // Create Modal HTML and inject it into the body
    const paletteHtml = `
    <div id="command-palette-backdrop" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-[9999] hidden transition-opacity duration-200" aria-hidden="true">
        <div id="command-palette-modal" class="w-full max-w-2xl mx-auto mt-24 bg-white dark:bg-gray-800 rounded-xl shadow-2xl transform scale-95 opacity-0 transition-all duration-200 overflow-hidden border border-gray-200 dark:border-gray-700">
            
            <!-- Search Input -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" id="command-palette-input" 
                    class="block w-full pl-11 pr-4 py-4 bg-transparent border-0 text-gray-900 dark:text-gray-100 placeholder-gray-500 focus:ring-0 sm:text-lg"
                    placeholder="Search alerts, tickets, settings... (Type 2+ chars)"
                    autocomplete="off">
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <span class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-500 px-2 py-1 rounded">ESC</span>
                </div>
            </div>

            <!-- Loading State -->
            <div id="command-palette-loading" class="hidden px-4 py-3 border-t border-gray-100 dark:border-gray-700 text-center text-sm text-gray-500">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-indigo-500 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Searching...
            </div>

            <!-- Results List -->
            <ul id="command-palette-results" class="max-h-[60vh] overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700">
                <!-- Results inejcted here -->
                <li class="px-5 py-12 text-center text-sm text-gray-500">
                    <p>Press <kbd class="font-sans font-semibold">Ctrl + K</kbd> to open</p>
                    <p class="mt-1">Type to search across the entire platform.</p>
                </li>
            </ul>

            <!-- Footer -->
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700/50 flex justify-between text-xs text-gray-500 border-t border-gray-100 dark:border-gray-700">
                <span>Select &darr;&uarr;</span>
                <span>Open &larr;</span>
            </div>
        </div>
    </div>
    `;

    document.body.insertAdjacentHTML('beforeend', paletteHtml);

    // Elements
    const backdrop = document.getElementById('command-palette-backdrop');
    const modal = document.getElementById('command-palette-modal');
    const input = document.getElementById('command-palette-input');
    const resultsContainer = document.getElementById('command-palette-results');
    const loading = document.getElementById('command-palette-loading');

    let debounceTimer;
    let selectedIndex = -1;
    let resultItems = [];

    // Toggle Visibility
    function togglePalette() {
        if (backdrop.classList.contains('hidden')) {
            openPalette();
        } else {
            closePalette();
        }
    }

    function openPalette() {
        backdrop.classList.remove('hidden');
        input.value = '';
        resultsContainer.innerHTML = `
            <li class="px-5 py-4 text-center text-sm text-gray-500">
                Start typing to search...
            </li>`;

        // Animation
        setTimeout(() => {
            modal.classList.remove('scale-95', 'opacity-0');
            modal.classList.add('scale-100', 'opacity-100');
            input.focus();
        }, 10);

        document.body.style.overflow = 'hidden'; // Prevent calling background scroll
    }

    function closePalette() {
        modal.classList.remove('scale-100', 'opacity-100');
        modal.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            backdrop.classList.add('hidden');
            document.body.style.overflow = '';
        }, 200);
    }

    // Event Listeners
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            togglePalette();
        }
        if (e.key === 'Escape' && !backdrop.classList.contains('hidden')) {
            closePalette();
        }
    });

    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closePalette();
    });

    input.addEventListener('input', (e) => {
        clearTimeout(debounceTimer);
        const query = e.target.value.trim();

        if (query.length < 2) {
            resultsContainer.innerHTML = '';
            return;
        }

        loading.classList.remove('hidden');
        resultsContainer.classList.add('hidden');

        debounceTimer = setTimeout(() => {
            performSearch(query);
        }, 300);
    });

    // Navigation
    input.addEventListener('keydown', (e) => {
        const items = resultsContainer.querySelectorAll('li[data-url]');
        if (items.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            selectedIndex = (selectedIndex + 1) % items.length;
            updateSelection(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selectedIndex = (selectedIndex - 1 + items.length) % items.length;
            updateSelection(items);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (selectedIndex >= 0 && items[selectedIndex]) {
                window.location.href = items[selectedIndex].dataset.url;
            }
        }
    });

    function updateSelection(items) {
        items.forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('bg-indigo-50', 'dark:bg-indigo-900/30');
                item.scrollIntoView({ block: 'nearest' });
            } else {
                item.classList.remove('bg-indigo-50', 'dark:bg-indigo-900/30');
            }
        });
    }

    async function performSearch(query) {
        try {
            const response = await fetch(`/search?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            loading.classList.add('hidden');
            resultsContainer.classList.remove('hidden');

            renderResults(data.results);
        } catch (error) {
            console.error('Search failed:', error);
            loading.classList.add('hidden');
        }
    }

    function renderResults(results) {
        if (results.length === 0) {
            resultsContainer.innerHTML = `
                <li class="px-5 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    No results found.
                </li>
            `;
            return;
        }

        selectedIndex = 0; // Select first result by default

        resultsContainer.innerHTML = results.map((item, index) => `
            <li data-url="${item.url}" 
                class="cursor-pointer px-4 py-3 flex items-center justify-between group hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors ${index === 0 ? 'bg-indigo-50 dark:bg-indigo-900/30' : ''}">
                <div class="flex items-center min-w-0">
                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500">
                        ${getIcon(item.icon)}
                    </div>
                    <div class="ml-4 truncate">
                        <div class="text-sm font-medium text-gray-900 dark:text-white truncate">
                            ${item.type === 'ticket' ? '<span class="text-indigo-600 mr-1">T</span>' : ''}
                            ${escapeHtml(item.title)}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                            ${escapeHtml(item.subtitle)}
                        </div>
                    </div>
                </div>
                ${item.severity ? `<span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${getSeverityColor(item.severity)} capitalize">${item.severity}</span>` : ''}
                <div class="ml-2 flex-shrink-0 text-gray-400 opacity-0 group-hover:opacity-100">
                    &crarr;
                </div>
            </li>
        `).join('');

        // Attach click listeners
        const listItems = resultsContainer.querySelectorAll('li[data-url]');
        listItems.forEach(li => {
            li.addEventListener('click', () => {
                window.location.href = li.dataset.url;
            });
            // Hover logic
            li.addEventListener('mouseenter', () => {
                selectedIndex = -1; // Clear keyboard selection to avoid conflict
                updateSelection(listItems);
                li.classList.add('bg-indigo-50', 'dark:bg-indigo-900/30');
            });
            li.addEventListener('mouseleave', () => {
                li.classList.remove('bg-indigo-50', 'dark:bg-indigo-900/30');
            });
        });
    }

    function getIcon(name) {
        // Simple mapping, or better yet, using Feather Icons / Heroicons SVGs inline
        // For simplicity, returning generic SVGs based on name
        const icons = {
            'bell': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>',
            'ticket': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2a2 2 0 002 2 3 3 0 013 3v5a3 3 0 01-3 3 2 2 0 00-2 2v2M9 5v2a2 2 0 01-2 2 3 3 0 00-3 3v5a3 3 0 003 3 2 2 0 012 2v2"></path></svg>',
            'server': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>',
            'user': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>',
            'shield': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>',
            'home': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>',
        };
        return icons[name] || icons['home'];
    }

    function getSeverityColor(sev) {
        const colors = {
            'critical': 'bg-red-100 text-red-800',
            'high': 'bg-orange-100 text-orange-800',
            'medium': 'bg-yellow-100 text-yellow-800',
            'low': 'bg-green-100 text-green-800',
        };
        return colors[sev] || 'bg-gray-100 text-gray-800';
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function (m) { return map[m]; });
    }
});
