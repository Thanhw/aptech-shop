<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AptechShop - Sàn mua bán đồ cũ')</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        [x-cloak] {
            display: none !important;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Search suggestions - z-index cao hơn */
        #hero-search-suggestions,
        #navbar-search-suggestions {
            z-index: 9999 !important;
        }

        /* Province dropdown - z-index cao hơn */
        #province-dropdown {
            z-index: 9999 !important;
        }

        /* Hero search wrapper - z-index cao */
        #hero-search-wrapper {
            z-index: 100;
            position: relative;
        }

        /* Scrollbar đẹp hơn */
        #province-dropdown .overflow-y-auto::-webkit-scrollbar,
        #hero-search-suggestions-content::-webkit-scrollbar {
            width: 6px;
        }

        #province-dropdown .overflow-y-auto::-webkit-scrollbar-track,
        #hero-search-suggestions-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        #province-dropdown .overflow-y-auto::-webkit-scrollbar-thumb,
        #hero-search-suggestions-content::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }

        #province-dropdown .overflow-y-auto::-webkit-scrollbar-thumb:hover,
        #hero-search-suggestions-content::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
    @include('partials.navbar')

    @yield('hero')

    <main class="flex-1">
        {{-- ✅ CHỈ DÙNG PARTIAL ALERTS (đã bao gồm tất cả session messages) --}}
        @include('partials.alerts')
        
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- ==================== GLOBAL JAVASCRIPT ==================== --}}
    <script>
        // ==================== PROVINCE DROPDOWN ====================
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('province-toggle');
            const dropdown = document.getElementById('province-dropdown');
            const input = document.getElementById('province-input');
            const label = document.getElementById('province-label');
            const searchInput = document.getElementById('province-search');

            if (toggle && dropdown) {
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('hidden');
                    if (!dropdown.classList.contains('hidden') && searchInput) {
                        searchInput.focus();
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target) && !toggle.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });

                // Search filter
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        const keyword = this.value.toLowerCase();
                        document.querySelectorAll('.province-option').forEach(opt => {
                            const text = opt.textContent.toLowerCase();
                            opt.style.display = text.includes(keyword) ? '' : 'none';
                        });
                    });
                }
            }
        });

        function selectProvince(value, label) {
            document.getElementById('province-input').value = value;
            document.getElementById('province-label').textContent = label;
            document.getElementById('province-dropdown').classList.add('hidden');

            // Auto submit form
            document.getElementById('province-input').closest('form').submit();
        }

        // ==================== SEARCH SUGGESTIONS ====================
        document.addEventListener('DOMContentLoaded', function() {
            const searchConfigs = [{
                    inputId: 'hero-search-input',
                    clearId: 'hero-search-clear',
                    suggestId: 'hero-search-suggestions',
                    contentId: 'hero-search-suggestions-content',
                },
                {
                    inputId: 'navbar-search-input',
                    clearId: 'navbar-search-clear',
                    suggestId: 'navbar-search-suggestions',
                    contentId: 'navbar-search-suggestions-content',
                    loadingId: 'navbar-search-loading',
                }
            ];

            searchConfigs.forEach(config => {
                const input = document.getElementById(config.inputId);
                const clearBtn = document.getElementById(config.clearId);
                const suggestBox = document.getElementById(config.suggestId);
                const contentBox = document.getElementById(config.contentId);
                const loading = config.loadingId ? document.getElementById(config.loadingId) : null;

                if (!input || !suggestBox || !contentBox) return;

                let debounceTimer;

                input.addEventListener('input', function() {
                    const keyword = this.value.trim();

                    if (clearBtn) {
                        clearBtn.classList.toggle('hidden', keyword.length === 0);
                    }

                    clearTimeout(debounceTimer);

                    if (keyword.length < 1) {
                        suggestBox.classList.add('hidden');
                        return;
                    }

                    if (loading) loading.classList.remove('hidden');

                    debounceTimer = setTimeout(() => {
                        fetch(`{{ route('api.search-suggest') }}?q=${encodeURIComponent(keyword)}`)
                            .then(res => res.json())
                            .then(data => {
                                if (loading) loading.classList.add('hidden');

                                if ((!data.products || data.products.length === 0) &&
                                    (!data.categories || data.categories.length === 0)) {
                                    contentBox.innerHTML = `
                                        <div class="p-6 text-center text-sm text-gray-500">
                                            Không tìm thấy kết quả cho "<strong>${keyword}</strong>"
                                        </div>
                                    `;
                                    suggestBox.classList.remove('hidden');
                                    return;
                                }

                                let html = '';

                                if (data.categories && data.categories.length > 0) {
                                    html += `
                                        <div class="p-3 border-b border-gray-100">
                                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 px-2">
                                                Danh mục
                                            </div>
                                            <div class="space-y-0.5">
                                                ${data.categories.map(cat => `
                                                    <a href="${cat.url}" class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-orange-50 transition-colors">
                                                        <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center overflow-hidden shrink-0">
                                                            ${cat.icon 
                                                                ? `<img src="${cat.icon}" class="w-5 h-5 object-contain">` 
                                                                : `<span class="text-sm">📁</span>`}
                                                        </div>
                                                        <span class="text-sm text-gray-700">${cat.name}</span>
                                                    </a>
                                                `).join('')}
                                            </div>
                                        </div>
                                    `;
                                }

                                if (data.products && data.products.length > 0) {
                                    html += `
                                        <div class="p-3">
                                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 px-2">
                                                Sản phẩm
                                            </div>
                                            <div class="space-y-0.5">
                                                ${data.products.map(p => `
                                                    <a href="${p.url}" class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-orange-50 transition-colors">
                                                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                                            ${p.image 
                                                                ? `<img src="${p.image}" class="w-full h-full object-cover">` 
                                                                : `<span class="text-sm">📦</span>`}
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <div class="text-sm text-gray-800 truncate">${p.title}</div>
                                                            <div class="text-xs text-red-600 font-semibold">${p.price}</div>
                                                        </div>
                                                    </a>
                                                `).join('')}
                                            </div>
                                        </div>
                                    `;
                                }

                                html += `
                                    <a href="{{ route('home') }}?keyword=${encodeURIComponent(keyword)}" 
                                       class="block p-3 text-center text-sm text-orange-600 hover:bg-orange-50 font-medium border-t border-gray-100">
                                        Xem tất cả kết quả cho "${keyword}" →
                                    </a>
                                `;

                                contentBox.innerHTML = html;
                                suggestBox.classList.remove('hidden');
                            })
                            .catch(err => {
                                if (loading) loading.classList.add('hidden');
                                console.error('Search suggest error:', err);
                            });
                    }, 300);
                });

                if (clearBtn) {
                    clearBtn.addEventListener('click', function() {
                        input.value = '';
                        input.focus();
                        suggestBox.classList.add('hidden');
                        this.classList.add('hidden');
                    });
                }

                document.addEventListener('click', function(e) {
                    if (!input.contains(e.target) && !suggestBox.contains(e.target)) {
                        suggestBox.classList.add('hidden');
                    }
                });

                input.addEventListener('focus', function() {
                    if (this.value.trim().length > 0) {
                        this.dispatchEvent(new Event('input'));
                    }
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        suggestBox.classList.add('hidden');
                    }
                });
            });
        });
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>