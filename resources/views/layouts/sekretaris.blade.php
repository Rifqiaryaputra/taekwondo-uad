@php
    $pengaturan = \App\Models\PengaturanProfil::instance();
    $faviconPath = $pengaturan->logoUnitUrl();
    $sidebarLogo = $faviconPath ?: (file_exists(public_path('tkd uad logo hd .png')) ? asset('tkd uad logo hd .png') : null);

    $pageParam = request('page');
    $menuItems = [
        [
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'href' => route('sekretaris.index'),
            'active' => request()->routeIs('sekretaris.index') && blank($pageParam),
        ],
        [
            'label' => 'Surat Masuk',
            'icon' => 'move_to_inbox',
            'href' => route('sekretaris.index', ['page' => 'surat-masuk']),
            'active' => request()->routeIs('sekretaris.index') && $pageParam === 'surat-masuk',
        ],
        [
            'label' => 'Surat Keluar',
            'icon' => 'outbox',
            'href' => route('sekretaris.index', ['page' => 'surat-keluar']),
            'active' => request()->routeIs('sekretaris.index') && $pageParam === 'surat-keluar',
        ],
        [
            'label' => 'Notulensi & Arsip',
            'icon' => 'folder_managed',
            'href' => route('sekretaris.index', ['page' => 'arsip']),
            'active' => request()->routeIs('sekretaris.index') && $pageParam === 'arsip',
        ],
        [
            'label' => 'Generator Surat',
            'icon' => 'edit_document',
            'href' => route('sekretaris.generator-surat'),
            'active' => request()->routeIs('sekretaris.generator-surat'),
        ],
        [
            'label' => 'Data Anggota',
            'icon' => 'groups',
            'href' => route('sekretaris.anggota.index'),
            'active' => request()->routeIs('sekretaris.anggota.*'),
        ],
        [
            'label' => 'Pengaturan',
            'icon' => 'settings',
            'href' => route('sekretaris.settings.index'),
            'active' => request()->routeIs('sekretaris.settings.*'),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sekretaris - UKM Taekwondo')</title>
    <link rel="icon" href="{{ $faviconPath ?: asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    @livewireStyles

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        /* Pengaturan dasar font dan scrollbar halus */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4F7FE;
            color: #111827;
        }
        h1, h2, h3, .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.25s ease-out forwards;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Bottom sheet Menu Lainnya Sekretaris */
        #sekretaris-more-sheet {
            pointer-events: none;
        }
        #sekretaris-more-sheet.is-open {
            pointer-events: auto;
        }
        #sekretaris-more-backdrop {
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        #sekretaris-more-panel {
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #sekretaris-more-sheet.is-open #sekretaris-more-backdrop {
            opacity: 1;
        }
        #sekretaris-more-sheet.is-open #sekretaris-more-panel {
            transform: translateY(0);
        }
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 2.75rem !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
            cursor: pointer;
        }

        /* ==================== DARK MODE THEME ==================== */
        html.dark body {
            background-color: #0F172A;
            color: #F8FAFC;
        }
        html.dark .bg-page {
            background-color: #0F172A !important;
        }
        html.dark .bg-page\/70 {
            background-color: rgba(15, 23, 42, 0.75) !important;
            border-color: #334155 !important;
        }
        html.dark .bg-white,
        html.dark .bg-white\/90,
        html.dark .bg-white\/95 {
            background-color: #1E293B !important;
        }
        html.dark .bg-gray-50\/80 {
            background-color: rgba(15, 23, 42, 0.65) !important;
        }
        html.dark .bg-gray-100 {
            background-color: #334155 !important;
        }
        html.dark .hover\:bg-gray-50:hover,
        html.dark .hover\:bg-gray-100:hover,
        html.dark .hover\:bg-gray-200:hover,
        html.dark .hover\:bg-white:hover {
            background-color: #334155 !important;
        }
        html.dark .text-gray-900,
        html.dark .text-gray-800 {
            color: #F8FAFC !important;
        }
        html.dark .text-gray-700,
        html.dark .text-gray-600 {
            color: #CBD5E1 !important;
        }
        html.dark .text-gray-500,
        html.dark .text-gray-400 {
            color: #94A3B8 !important;
        }
        html.dark .border-gray-100,
        html.dark .border-gray-200,
        html.dark .divide-gray-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: #334155 !important;
        }
        html.dark .border-brand-light,
        html.dark .hover\:border-brand-light:hover {
            border-color: rgba(99, 102, 241, 0.35) !important;
        }
        html.dark input:not([type="checkbox"]),
        html.dark textarea,
        html.dark select {
            background-color: #0F172A !important;
            border-color: #334155 !important;
            color: #F8FAFC !important;
        }
        html.dark select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394A3B8' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        }
        html.dark .bg-brand-light {
            background-color: rgba(53, 84, 209, 0.25) !important;
        }
        html.dark .text-brand-blue {
            color: #818CF8 !important;
        }
        html.dark .bg-brand-blue.text-white,
        html.dark .bg-brand-blue.text-white .text-brand-blue {
            color: #FFFFFF !important;
        }
        html.dark .hover\:bg-brand-light:hover,
        html.dark .hover\:bg-brand-light\/30:hover,
        html.dark .hover\:bg-brand-light\/40:hover,
        html.dark .hover\:bg-brand-light\/70:hover {
            background-color: rgba(53, 84, 209, 0.20) !important;
        }
        html.dark .bg-violet-50 {
            background-color: rgba(139, 92, 246, 0.18) !important;
        }
        html.dark .text-violet-600 {
            color: #A78BFA !important;
        }
        html.dark .bg-status-hadirBg,
        html.dark .bg-status-hadirBg\/50 {
            background-color: rgba(22, 163, 74, 0.18) !important;
        }
        html.dark .text-status-hadirText {
            color: #4ADE80 !important;
        }
        html.dark .bg-status-izinBg {
            background-color: rgba(59, 130, 246, 0.18) !important;
        }
        html.dark .text-status-izinText {
            color: #60A5FA !important;
        }
        html.dark .bg-status-sakitBg {
            background-color: rgba(234, 179, 8, 0.18) !important;
        }
        html.dark .text-status-sakitText {
            color: #FACC15 !important;
        }
        html.dark .bg-status-alfaBg {
            background-color: rgba(239, 68, 68, 0.18) !important;
        }
        html.dark .text-status-alfaText {
            color: #F87171 !important;
        }
        html.dark ::-webkit-scrollbar-thumb {
            background: #475569;
        }
    </style>
</head>
<body class="bg-page text-gray-900 antialiased overflow-x-hidden">

    <aside id="sidebar" class="hidden lg:flex fixed top-0 left-0 z-50 h-screen w-64 bg-white shadow-soft flex-col justify-between">
        <div>
            <!-- Logo & Brand Header -->
            <div class="px-4 pt-7 pb-6 flex items-center gap-3.5">
                <!-- Logo UKM Taekwondo UAD (File PNG + Fallback SVG) -->
                <div class="w-12 h-12 shrink-0 flex items-center justify-center relative">
                    @if ($sidebarLogo)
                        <img
                            src="{{ $sidebarLogo }}"
                            alt="Logo UKM Taekwondo UAD"
                            class="w-12 h-12 object-contain drop-shadow-sm rounded-xl"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                        >
                    @endif
                    <svg viewBox="0 0 200 200" class="{{ $sidebarLogo ? 'hidden' : '' }} w-full h-full drop-shadow-sm" xmlns="http://www.w3.org/2000/svg" aria-label="Logo Taekwondo UAD">
                        <defs>
                            <path id="uad-arc" d="M 55 82 A 48 48 0 0 1 145 82" />
                        </defs>
                        <polygon points="100,8 188,74 154,188 46,188 12,74" fill="#65B741" />
                        <polygon points="100,16 180,76 149,181 51,181 20,76" fill="#FFF200" stroke="#FFF200" stroke-width="1.5" />
                        <polygon points="100,21 174,77 145,177 55,177 26,77" fill="#FFF200" stroke="#65B741" stroke-width="2" />
                        <text fill="#111111" font-family="Arial, sans-serif" font-weight="800" font-size="11.5" letter-spacing="0.4">
                            <textPath href="#uad-arc" startOffset="50%" text-anchor="middle">UNIVERSITAS AHMAD DAHLAN</textPath>
                        </text>
                        <polygon points="100,42 103.8,52 114.5,52 105.8,58.2 109,68.5 100,62.2 91,68.5 94.2,58.2 85.5,52 96.2,52" fill="#FFFFFF" />
                        <path d="M 67 149 C 69 135 69 116 68 106 C 60 108 55 103 54 96 C 48 94 46 87 51 83 C 56 79 62 79 66 84 C 73 78 82 65 92 55 C 94 54 95 57 93 60 C 86 73 79 92 77 104 C 78 120 78 136 76 149 C 72 153 66 154 67 149 Z" fill="#171717" />
                        <path d="M 133 149 C 131 135 131 116 132 106 C 140 108 145 103 146 96 C 152 94 154 87 149 83 C 144 79 138 79 134 84 C 127 78 118 65 108 55 C 106 54 105 57 107 60 C 114 73 121 92 123 104 C 122 120 122 136 124 149 C 128 153 134 154 133 149 Z" fill="#171717" />
                        <g stroke="#3B2B1E" stroke-width="1.6" stroke-linejoin="round">
                            <rect x="83" y="88" width="34" height="24" rx="7" fill="#EBC3A3" />
                            <line x1="91.5" y1="88" x2="91.5" y2="105" />
                            <line x1="100" y1="88" x2="100" y2="105" />
                            <line x1="108.5" y1="88" x2="108.5" y2="105" />
                            <path d="M 96 105 C 102 103 111 103 115 106 C 117 109 114 114 106 114 L 96 114 C 92 114 92 107 96 105 Z" fill="#EBC3A3" />
                        </g>
                        <text x="100" y="148" text-anchor="middle" fill="#1D2B8A" font-family="Poppins, sans-serif" font-weight="800" font-style="italic" font-size="16" letter-spacing="-0.5">UAD</text>
                        <text x="100" y="170" text-anchor="middle" fill="#E31E24" font-family="Poppins, sans-serif" font-weight="900" font-size="15.5" letter-spacing="0.5">TAE KWON DO</text>
                    </svg>
                </div>
                <div>
                    <h1 class="font-poppins font-extrabold text-[17px] leading-tight text-gray-900">UKM Taekwondo</h1>
                    <p class="text-[11px] font-semibold tracking-wider text-gray-400">Sekretaris UKM</p>
                </div>
            </div>

            <!-- Menu Navigasi Sekretaris -->
            <nav class="px-4 space-y-1.5 mt-2">
                @foreach ($menuItems as $item)
                    @if ($item['active'])
                        <a href="{{ $item['href'] }}" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200 bg-brand-blue text-white shadow-colored">
                            <div class="flex items-center gap-3.5">
                                <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </div>
                        </a>
                    @else
                        <a href="{{ $item['href'] }}" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200 text-gray-500 hover:bg-brand-light hover:text-brand-blue">
                            <div class="flex items-center gap-3.5">
                                <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </div>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        <!-- Footer Sidebar: Dark Mode & Logout -->
        <div class="px-4 py-5 border-t border-gray-100 space-y-1.5">
            <button onclick="toggleDarkMode()" id="btn-darkmode" class="w-full flex items-center gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-gray-500 hover:bg-brand-light hover:text-brand-blue transition-all duration-200">
                <span id="darkmode-icon" class="material-symbols-outlined text-[20px]">dark_mode</span>
                <span id="darkmode-label">Dark Mode</span>
            </button>
            <button type="button" onclick="document.getElementById('logout-form').submit()" class="w-full flex items-center gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-status-alfaText hover:bg-status-alfaBg transition-all duration-200">
                <span class="material-symbols-outlined text-[20px]">logout</span>
                <span>Logout</span>
            </button>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
            </form>
        </div>
    </aside>

    <!-- ==================== MOBILE & TABLET TOP HEADER ==================== -->
    <header class="lg:hidden sticky top-0 z-30 bg-white/90 backdrop-blur-md px-4 sm:px-6 py-2.5 sm:py-3 shadow-card flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            @if ($sidebarLogo)
                <img
                    src="{{ $sidebarLogo }}"
                    alt="Logo UKM Taekwondo UAD"
                    class="w-9 h-9 sm:w-10 sm:h-10 object-contain shrink-0"
                    onerror="this.classList.add('hidden');"
                >
            @else
                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-brand-blue text-white rounded-xl flex items-center justify-center font-heading font-bold text-sm shrink-0">UT</div>
            @endif
            <div class="min-w-0">
                <h1 class="font-poppins font-extrabold text-sm sm:text-base text-gray-900 leading-tight truncate">UKM Taekwondo</h1>
                <p id="mobile-page-subtitle" class="text-[10px] sm:text-[11px] font-medium text-gray-400 truncate">Sekretaris - @yield('mobileHeaderTitle', 'Dashboard')</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button onclick="toggleDarkMode()" class="p-2 sm:p-2.5 rounded-xl bg-page text-gray-600 hover:text-brand-blue transition active:scale-95" title="Ganti Tema" aria-label="Ganti Tema">
                <span id="mobile-darkmode-icon" class="material-symbols-outlined text-[19px] sm:text-[20px]">dark_mode</span>
            </button>
            <button type="button" onclick="document.getElementById('logout-form').submit()" class="px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-xl bg-status-alfaBg text-status-alfaText hover:bg-status-alfaText hover:text-white text-xs font-bold flex items-center gap-1.5 transition active:scale-95" title="Logout" aria-label="Logout">
                <span class="material-symbols-outlined text-[18px] sm:text-[19px]">logout</span>
                <span class="hidden sm:inline">Logout</span>
            </button>
        </div>
    </header>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <main class="lg:ml-64 min-h-screen pb-24 md:pb-8">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-10 py-4 sm:py-6 lg:py-8">
            @yield('content')
        </div>
    </main>

    <!-- ==================== MOBILE & TABLET BOTTOM NAVIGATION BAR ==================== -->
    @php
        $moreActive = request()->routeIs('sekretaris.generator-surat')
            || request()->routeIs('sekretaris.settings.*')
            || (request()->routeIs('sekretaris.index') && $pageParam === 'arsip');
    @endphp
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-gray-100 shadow-soft px-2 py-1.5">
        <div class="max-w-lg mx-auto grid grid-cols-5 gap-1">
            @php
                $bottomActive = 'relative flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition bg-brand-light text-brand-blue';
                $bottomIdle = 'relative flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue';
                $moreActiveClass = 'relative flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition ' . ($moreActive ? 'bg-brand-light text-brand-blue' : 'text-gray-400 hover:text-brand-blue');
            @endphp
            <a href="{{ route('sekretaris.index') }}" class="bottom-nav-btn {{ request()->routeIs('sekretaris.index') && blank($pageParam) ? $bottomActive : $bottomIdle }}">
                <span class="material-symbols-outlined text-[21px] mb-0.5">grid_view</span>
                <span>Beranda</span>
            </a>
            <a href="{{ route('sekretaris.index', ['page' => 'surat-masuk']) }}" class="bottom-nav-btn {{ request()->routeIs('sekretaris.index') && $pageParam === 'surat-masuk' ? $bottomActive : $bottomIdle }}">
                <span class="material-symbols-outlined text-[21px] mb-0.5">move_to_inbox</span>
                <span>Masuk</span>
            </a>
            <a href="{{ route('sekretaris.index', ['page' => 'surat-keluar']) }}" class="bottom-nav-btn {{ request()->routeIs('sekretaris.index') && $pageParam === 'surat-keluar' ? $bottomActive : $bottomIdle }}">
                <span class="material-symbols-outlined text-[21px] mb-0.5">outbox</span>
                <span>Keluar</span>
            </a>
            <a href="{{ route('sekretaris.anggota.index') }}" class="bottom-nav-btn {{ request()->routeIs('sekretaris.anggota.*') ? $bottomActive : $bottomIdle }}">
                <span class="material-symbols-outlined text-[21px] mb-0.5">groups</span>
                <span>Anggota</span>
            </a>
            <button type="button" id="bottomNavMoreBtn" onclick="toggleSekretarisMoreSheet()" aria-expanded="false" aria-controls="sekretaris-more-sheet" class="bottom-nav-btn {{ $moreActiveClass }}">
                <span class="material-symbols-outlined text-[21px] mb-0.5">apps</span>
                <span>Lainnya</span>
            </button>
        </div>
    </nav>

    <!-- ==================== BOTTOM SHEET MENU LAINNYA ==================== -->
    <div id="sekretaris-more-sheet" class="lg:hidden fixed inset-0 z-40" aria-hidden="true">
        <div id="sekretaris-more-backdrop" onclick="closeSekretarisMoreSheet()" class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"></div>
        <div id="sekretaris-more-panel" class="absolute bottom-0 left-0 right-0 mx-auto max-w-lg max-h-[90vh] overflow-y-auto rounded-t-3xl bg-white text-gray-900 border-t border-gray-100 shadow-2xl px-4 pt-3 pb-6">
            <div class="w-10 h-1.5 rounded-full bg-gray-100 mx-auto mb-3"></div>
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Navigasi</p>
                    <h2 class="font-heading font-bold text-lg">Menu Lainnya</h2>
                </div>
                <button type="button" onclick="closeSekretarisMoreSheet()" class="p-2 rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors" aria-label="Tutup menu lainnya">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            @php
                $moreItemActive = 'flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold bg-brand-light text-brand-blue transition-colors';
                $moreItemIdle = 'flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-gray-600 hover:bg-brand-light hover:text-brand-blue transition-colors';
            @endphp
            <div class="space-y-1.5">
                <a href="{{ route('sekretaris.index', ['page' => 'arsip']) }}" onclick="closeSekretarisMoreSheet()" class="{{ request()->routeIs('sekretaris.index') && $pageParam === 'arsip' ? $moreItemActive : $moreItemIdle }}">
                    <span class="material-symbols-outlined text-[21px]">folder_managed</span>
                    <span>Notulensi & Arsip</span>
                </a>
                <a href="{{ route('sekretaris.generator-surat') }}" onclick="closeSekretarisMoreSheet()" class="{{ request()->routeIs('sekretaris.generator-surat') ? $moreItemActive : $moreItemIdle }}">
                    <span class="material-symbols-outlined text-[21px]">edit_document</span>
                    <span>Generator Surat</span>
                </a>
                <a href="{{ route('sekretaris.settings.index') }}" onclick="closeSekretarisMoreSheet()" class="{{ request()->routeIs('sekretaris.settings.*') ? $moreItemActive : $moreItemIdle }}">
                    <span class="material-symbols-outlined text-[21px]">settings</span>
                    <span>Pengaturan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-20 md:top-5 right-5 z-[100] flex flex-col gap-3"></div>

    <!-- Toast Notification -->
    <div id="toast" class="flex items-center gap-3 px-4 py-3 bg-white dark:bg-gray-800 rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.2)] dark:shadow-black/50 border border-gray-100 dark:border-gray-700 min-w-[300px]">
        <div id="toastIconContainer" class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-green-100 text-green-600">
            <span id="toastIcon" class="material-symbols-outlined text-[20px]">check_circle</span>
        </div>
        <div class="flex-1">
            <h4 id="toastTitle" class="text-sm font-bold text-gray-900 dark:text-white leading-tight">Berhasil</h4>
            <p id="toastMessage" class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Pesan notifikasi.</p>
        </div>
    </div>

    <script>
        let sekretarisMoreSheetPreviousOverflow = '';

        window.openSekretarisMoreSheet = function () {
            const sheet = document.getElementById('sekretaris-more-sheet');
            if (!sheet) return;
            sheet.classList.add('is-open');
            sheet.setAttribute('aria-hidden', 'false');
            const trigger = document.getElementById('bottomNavMoreBtn');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
            if (sekretarisMoreSheetPreviousOverflow === '') {
                sekretarisMoreSheetPreviousOverflow = document.body.style.overflow || '';
            }
            document.body.style.overflow = 'hidden';
        };

        window.closeSekretarisMoreSheet = function () {
            const sheet = document.getElementById('sekretaris-more-sheet');
            if (!sheet) return;
            sheet.classList.remove('is-open');
            sheet.setAttribute('aria-hidden', 'true');
            const trigger = document.getElementById('bottomNavMoreBtn');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            if (!document.querySelector('.modal-overlay.active')) {
                document.body.style.overflow = sekretarisMoreSheetPreviousOverflow || '';
            }
            sekretarisMoreSheetPreviousOverflow = '';
        };

        window.toggleSekretarisMoreSheet = function () {
            const sheet = document.getElementById('sekretaris-more-sheet');
            if (!sheet) return;
            if (sheet.classList.contains('is-open')) {
                window.closeSekretarisMoreSheet();
            } else {
                window.openSekretarisMoreSheet();
            }
        };

        function initSekretarisMoreSheetSwipe() {
            const sheet = document.getElementById('sekretaris-more-sheet');
            const panel = document.getElementById('sekretaris-more-panel');
            if (!sheet || !panel || panel.dataset.swipeBound === '1') return;
            panel.dataset.swipeBound = '1';

            let touchStartY = 0;
            let lastDeltaY = 0;
            let dragging = false;

            panel.addEventListener('touchstart', (e) => {
                if (!sheet.classList.contains('is-open') || e.touches.length !== 1) return;
                touchStartY = e.touches[0].clientY;
                lastDeltaY = 0;
                dragging = true;
                panel.style.transition = 'none';
            }, { passive: true });

            panel.addEventListener('touchmove', (e) => {
                if (!dragging || e.touches.length !== 1) return;
                const deltaY = e.touches[0].clientY - touchStartY;
                lastDeltaY = deltaY;
                if (deltaY > 0) {
                    if (e.cancelable) e.preventDefault();
                    panel.style.transform = `translateY(${deltaY}px)`;
                } else {
                    panel.style.transform = 'translateY(0px)';
                }
            }, { passive: false });

            const finishSwipe = () => {
                if (!dragging) return;
                dragging = false;
                panel.style.transition = '';
                void panel.offsetHeight;
                if (lastDeltaY > 80) {
                    window.closeSekretarisMoreSheet();
                    panel.style.transform = '';
                } else {
                    panel.style.transform = '';
                }
                lastDeltaY = 0;
            };

            panel.addEventListener('touchend', finishSwipe);
            panel.addEventListener('touchcancel', finishSwipe);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSekretarisMoreSheetSwipe);
        } else {
            initSekretarisMoreSheetSwipe();
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const sheet = document.getElementById('sekretaris-more-sheet');
                if (sheet && sheet.classList.contains('is-open')) {
                    window.closeSekretarisMoreSheet();
                }
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const syncDarkModeLabels = () => {
                const isDark = document.documentElement.classList.contains('dark');
                const icon = document.getElementById('darkmode-icon');
                const label = document.getElementById('darkmode-label');
                const mobileIcon = document.getElementById('mobile-darkmode-icon');
                if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
                if (label) label.textContent = isDark ? 'Light Mode' : 'Dark Mode';
                if (mobileIcon) mobileIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
            };

            syncDarkModeLabels();

            const btn = document.getElementById('btn-darkmode');
            if (btn) {
                btn.addEventListener('click', () => setTimeout(syncDarkModeLabels, 0));
            }
        });
    </script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
