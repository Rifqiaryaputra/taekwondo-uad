@php
    $pengaturan = \App\Models\PengaturanProfil::instance();
    $sidebarLogo = $pengaturan->logoUnitUrl() ?: (file_exists(public_path('tkd uad logo hd .png')) ? asset('tkd uad logo hd .png') : null);
    $faviconPath = $pengaturan->logoUnitUrl() ?: asset('favicon.ico');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Sekretaris &mdash; UKM Taekwondo UAD</title>
    <link rel="icon" href="{{ $faviconPath }}">

    <!-- Google Fonts: Poppins (Headings) & Inter (Body/UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Material Symbols Outlined (Filled Variant) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500,1,0" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- PDF.js CDN untuk auto-fill surat dari file PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        if (window.pdfjsLib) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }
    </script>

    <!-- Tailwind Configuration sesuai Design System UKM Taekwondo -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#3554D1',
                            hover: '#2841A8',
                            light: '#EEF2FF',
                        },
                        page: '#F4F7FE',
                        status: {
                            hadirBg: '#EDFCF4',
                            hadirText: '#16A34A',
                            izinBg: '#EFF6FF',
                            izinText: '#3B82F6',
                            sakitBg: '#FEFCE8',
                            sakitText: '#CA8A04',
                            alfaBg: '#FEF2F2',
                            alfaText: '#EF4444',
                        }
                    },
                    boxShadow: {
                        card: '0 4px 20px -4px rgba(0, 0, 0, 0.03)',
                        soft: '0 10px 40px -10px rgba(0, 0, 0, 0.05)',
                        colored: '0 8px 20px -4px rgba(53, 84, 209, 0.30)',
                        greenSoft: '0 8px 20px -4px rgba(22, 163, 74, 0.25)',
                    }
                }
            }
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
        /* Animasi masuk halaman & modal */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.25s ease-out forwards;
        }
        /* Scrollbar tipis */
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

        /* Perbaikan tampilan dropdown select agar ikon panah rapi */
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

    <!-- ==================== SIDEBAR NAVIGASI DESKTOP (FIXED 256px) ==================== -->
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
                <button onclick="navigateTo('dashboard')" data-nav="dashboard" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">dashboard</span>
                        <span>Dashboard</span>
                    </div>
                </button>

                <button onclick="navigateTo('surat-masuk')" data-nav="surat-masuk" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">move_to_inbox</span>
                        <span>Surat Masuk</span>
                    </div>
                </button>

                <button onclick="navigateTo('surat-keluar')" data-nav="surat-keluar" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">outbox</span>
                        <span>Surat Keluar</span>
                    </div>
                </button>

                <button onclick="navigateTo('arsip')" data-nav="arsip" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">folder_managed</span>
                        <span>Notulensi & Arsip</span>
                    </div>
                </button>

                <a href="{{ route('sekretaris.generator-surat') }}" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">edit_document</span>
                        <span>Generator Surat</span>
                    </div>
                </a>

                <a href="{{ route('sekretaris.anggota.index') }}" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">groups</span>
                        <span>Data Anggota</span>
                    </div>
                </a>

                <a href="{{ route('sekretaris.settings.index') }}" class="nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200">
                    <div class="flex items-center gap-3.5">
                        <span class="material-symbols-outlined text-[20px]">settings</span>
                        <span>Pengaturan</span>
                    </div>
                </a>
            </nav>
        </div>

        <!-- Footer Sidebar: Dark Mode & Logout -->
        <div class="px-4 py-5 border-t border-gray-100 space-y-1.5">
            <button onclick="toggleDarkMode()" id="btn-darkmode" class="w-full flex items-center gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-gray-500 hover:bg-brand-light hover:text-brand-blue transition-all duration-200">
                <span id="darkmode-icon" class="material-symbols-outlined text-[20px]">dark_mode</span>
                <span id="darkmode-label">Dark Mode</span>
            </button>
            <button onclick="openLogoutConfirm()" class="w-full flex items-center gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-status-alfaText hover:bg-status-alfaBg transition-all duration-200">
                <span class="material-symbols-outlined text-[20px]">logout</span>
                <span>Logout</span>
            </button>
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
                <p id="mobile-page-subtitle" class="text-[10px] sm:text-[11px] font-medium text-gray-400 truncate">Sekretaris - Dashboard</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button onclick="toggleDarkMode()" class="p-2 sm:p-2.5 rounded-xl bg-page text-gray-600 hover:text-brand-blue transition active:scale-95" title="Ganti Tema" aria-label="Ganti Tema">
                <span id="mobile-darkmode-icon" class="material-symbols-outlined text-[19px] sm:text-[20px]">dark_mode</span>
            </button>
            <button onclick="openLogoutConfirm()" class="px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-xl bg-status-alfaBg text-status-alfaText hover:bg-status-alfaText hover:text-white text-xs font-bold flex items-center gap-1.5 transition active:scale-95" title="Logout" aria-label="Logout">
                <span class="material-symbols-outlined text-[18px] sm:text-[19px]">logout</span>
                <span class="hidden sm:inline">Logout</span>
            </button>
        </div>
    </header>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <main class="lg:ml-64 min-h-screen pb-24 md:pb-8">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-10 py-4 sm:py-6 lg:py-8">

            <!-- ========================================================== -->
            <!-- HALAMAN 1: DASHBOARD SEKRETARIS                            -->
            <!-- ========================================================== -->
            <section id="page-dashboard" class="page-section space-y-5 sm:space-y-7 animate-fade-in">
                <!-- Header Halaman -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 sm:gap-4">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-brand-blue mb-1">Kesekretariatan UKM</p>
                        <h1 class="font-poppins font-extrabold text-xl sm:text-2xl lg:text-3xl text-gray-900 tracking-tight">Dashboard Sekretaris</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola arsip surat masuk, surat keluar, serta dokumen notulensi UKM secara ringkas.</p>
                    </div>
                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-3">
                        <button onclick="openIncomingModal()" class="px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-full bg-white text-gray-700 border border-gray-200 hover:border-brand-blue hover:text-brand-blue text-xs sm:text-sm font-semibold transition flex items-center justify-center gap-1.5 sm:gap-2">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">move_to_inbox</span>
                            <span>Surat Masuk</span>
                        </button>
                        <button onclick="openOutgoingModal()" class="px-3.5 sm:px-6 py-2 sm:py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-xs sm:text-sm font-semibold shadow-colored transition flex items-center justify-center gap-1.5 sm:gap-2">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">send</span>
                            <span>Surat Keluar</span>
                        </button>
                    </div>
                </div>

                <!-- Grid 3 KPI Cards (Ringkas) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-5 lg:gap-6">
                    <!-- KPI 1: Surat Masuk -->
                    <div onclick="navigateTo('surat-masuk')" class="cursor-pointer bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 lg:p-6 shadow-card hover:-translate-y-1 transition-all duration-200">
                        <div class="flex items-center justify-between gap-1.5 mb-3 sm:mb-4">
                            <div class="w-10 h-10 sm:w-11 sm:h-11 lg:w-12 lg:h-12 rounded-xl sm:rounded-2xl bg-brand-light text-brand-blue flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px] sm:text-[22px] lg:text-[24px]">move_to_inbox</span>
                            </div>
                            <span class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-brand-light text-brand-blue text-[10px] sm:text-[11px] font-bold whitespace-nowrap">Masuk</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400 leading-tight">Total Surat Masuk</p>
                        <p id="kpi-surat-masuk" class="font-poppins font-extrabold text-2xl lg:text-3xl text-gray-900 mt-1">0</p>
                    </div>

                    <!-- KPI 2: Surat Keluar -->
                    <div onclick="navigateTo('surat-keluar')" class="cursor-pointer bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 lg:p-6 shadow-card hover:-translate-y-1 transition-all duration-200">
                        <div class="flex items-center justify-between gap-1.5 mb-3 sm:mb-4">
                            <div class="w-10 h-10 sm:w-11 sm:h-11 lg:w-12 lg:h-12 rounded-xl sm:rounded-2xl bg-status-hadirBg text-status-hadirText flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px] sm:text-[22px] lg:text-[24px]">outbox</span>
                            </div>
                            <span class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-status-hadirBg text-status-hadirText text-[10px] sm:text-[11px] font-bold whitespace-nowrap">Keluar</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400 leading-tight">Total Surat Keluar</p>
                        <p id="kpi-surat-keluar" class="font-poppins font-extrabold text-2xl lg:text-3xl text-gray-900 mt-1">0</p>
                    </div>

                    <!-- KPI 3: Notulensi & Arsip -->
                    <div onclick="navigateTo('arsip')" class="cursor-pointer bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 lg:p-6 shadow-card hover:-translate-y-1 transition-all duration-200">
                        <div class="flex items-center justify-between gap-1.5 mb-3 sm:mb-4">
                            <div class="w-10 h-10 sm:w-11 sm:h-11 lg:w-12 lg:h-12 rounded-xl sm:rounded-2xl bg-status-izinBg text-status-izinText flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px] sm:text-[22px] lg:text-[24px]">folder_managed</span>
                            </div>
                            <span class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-status-izinBg text-status-izinText text-[10px] sm:text-[11px] font-bold whitespace-nowrap">Dokumen</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400 leading-tight">Notulensi & Arsip</p>
                        <p id="kpi-arsip" class="font-poppins font-extrabold text-2xl lg:text-3xl text-gray-900 mt-1">0</p>
                    </div>
                </div>

                <!-- Ringkasan Arus Persuratan (Ringkas tanpa status berlebih) -->
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 shadow-card">
                    <div class="flex items-start sm:items-center justify-between gap-3 mb-4 sm:mb-5">
                        <div class="min-w-0">
                            <h2 class="font-poppins font-bold text-base sm:text-lg text-gray-900 leading-snug">Ringkasan Arus Persuratan</h2>
                            <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">Perbandingan surat masuk & surat keluar yang tercatat</p>
                        </div>
                        <span id="dash-total-letters" class="shrink-0 whitespace-nowrap px-3 py-1 rounded-full bg-page text-xs font-bold text-gray-600">0 Total Surat</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div onclick="navigateTo('surat-masuk')" class="cursor-pointer p-3.5 sm:p-4 rounded-2xl bg-page hover:bg-brand-light/70 transition border border-transparent hover:border-brand-blue/20">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-2.5 sm:px-3 py-1 rounded-full bg-brand-light text-brand-blue text-[10px] sm:text-[11px] font-bold flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[14px]">move_to_inbox</span> Surat Masuk
                                </span>
                                <span id="dash-in-pct" class="text-xs font-bold text-brand-blue">0%</span>
                            </div>
                            <p id="dash-in-count" class="font-poppins font-extrabold text-xl sm:text-2xl text-gray-900">0 Surat</p>
                            <div class="w-full h-2 bg-white rounded-full mt-2.5 sm:mt-3 overflow-hidden">
                                <div id="dash-in-bar" class="h-full bg-brand-blue rounded-full transition-all duration-500" style="width: 0%"></div>
                            </div>
                        </div>

                        <div onclick="navigateTo('surat-keluar')" class="cursor-pointer p-3.5 sm:p-4 rounded-2xl bg-page hover:bg-status-hadirBg/50 transition border border-transparent hover:border-green-300/40">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-2.5 sm:px-3 py-1 rounded-full bg-status-hadirBg text-status-hadirText text-[10px] sm:text-[11px] font-bold flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[14px]">outbox</span> Surat Keluar
                                </span>
                                <span id="dash-out-pct" class="text-xs font-bold text-status-hadirText">0%</span>
                            </div>
                            <p id="dash-out-count" class="font-poppins font-extrabold text-xl sm:text-2xl text-gray-900">0 Surat</p>
                            <div class="w-full h-2 bg-white rounded-full mt-2.5 sm:mt-3 overflow-hidden">
                                <div id="dash-out-bar" class="h-full bg-status-hadirText rounded-full transition-all duration-500" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Persuratan Terbaru -->
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 sm:mb-5">
                        <div>
                            <h2 class="font-poppins font-bold text-base sm:text-lg text-gray-900">Aktivitas Persuratan Terbaru</h2>
                            <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">Gabungan surat masuk dan surat keluar yang terakhir dicatat</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="navigateTo('surat-masuk')" class="px-3.5 py-1.5 rounded-full bg-brand-light text-brand-blue text-[11px] sm:text-xs font-bold hover:bg-brand-blue hover:text-white transition">
                                Surat Masuk
                            </button>
                            <button onclick="navigateTo('surat-keluar')" class="px-3.5 py-1.5 rounded-full bg-page text-gray-600 text-[11px] sm:text-xs font-bold hover:bg-brand-light hover:text-brand-blue transition">
                                Surat Keluar
                            </button>
                        </div>
                    </div>
                    <!-- Card Mobile -->
                    <div id="dash-recent-cards" class="md:hidden space-y-3"></div>
                    <!-- Tabel Tablet & Desktop -->
                    <div class="hidden md:block w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/80 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                    <th class="py-3.5 px-4 rounded-l-xl">Jenis</th>
                                    <th class="py-3.5 px-4">Nomor Surat</th>
                                    <th class="py-3.5 px-4">Pengirim / Divisi</th>
                                    <th class="py-3.5 px-4">Isi / Keterangan</th>
                                    <th class="py-3.5 px-4">Tanggal</th>
                                    <th class="py-3.5 px-4 text-right rounded-r-xl">File</th>
                                </tr>
                            </thead>
                            <tbody id="dash-recent-body" class="divide-y divide-gray-100 text-sm"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ========================================================== -->
            <!-- HALAMAN 2: SURAT MASUK                                     -->
            <!-- ========================================================== -->
            <section id="page-surat-masuk" class="page-section hidden space-y-5 sm:space-y-6 animate-fade-in">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 sm:gap-4">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-brand-blue mb-1">Agenda Persuratan</p>
                        <h1 class="font-poppins font-extrabold text-xl sm:text-2xl lg:text-3xl text-gray-900 tracking-tight">Surat Masuk</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Catat tanggal masuk, tanggal kegiatan, nomor surat, isi surat, pengirim, dan lampiran filenya.</p>
                    </div>
                    <button onclick="openIncomingModal()" class="w-full sm:w-auto justify-center px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-xs sm:text-sm font-semibold shadow-colored transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] sm:text-[19px]">add_circle</span>
                        <span>Catat Surat Masuk</span>
                    </button>
                </div>

                <!-- Bar Search Surat Masuk -->
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-card">
                    <div class="relative mb-5">
                        <span class="material-symbols-outlined text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 text-[20px]">search</span>
                        <input id="in-search" oninput="renderIncoming()" type="text" placeholder="Cari nomor surat, isi surat, atau pengirim..." class="w-full pl-11 pr-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light transition">
                    </div>

                    <!-- Mobile Cards -->
                    <div id="in-cards-body" class="md:hidden space-y-3"></div>
                    <!-- Desktop/Tablet Table -->
                    <div class="hidden md:block w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/80 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                    <th class="py-3.5 px-4 rounded-l-xl">Tgl Masuk & Kegiatan</th>
                                    <th class="py-3.5 px-4">Nomor Surat</th>
                                    <th class="py-3.5 px-4">Isi Surat</th>
                                    <th class="py-3.5 px-4">Pengirim</th>
                                    <th class="py-3.5 px-4">Lampiran File</th>
                                    <th class="py-3.5 px-4 text-right rounded-r-xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="in-table-body" class="divide-y divide-gray-100 text-sm"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ========================================================== -->
            <!-- HALAMAN 3: SURAT KELUAR                                    -->
            <!-- ========================================================== -->
            <section id="page-surat-keluar" class="page-section hidden space-y-5 sm:space-y-6 animate-fade-in">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 sm:gap-4">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-brand-blue mb-1">Penomoran & Distribusi</p>
                        <h1 class="font-poppins font-extrabold text-xl sm:text-2xl lg:text-3xl text-gray-900 tracking-tight">Surat Keluar</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Catat nomor surat, jenis surat, event/keterangan, BPH/divisi, serta lampiran filenya.</p>
                    </div>
                    <button onclick="openOutgoingModal()" class="w-full sm:w-auto justify-center px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-xs sm:text-sm font-semibold shadow-colored transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] sm:text-[19px]">send</span>
                        <span>Buat Surat Keluar</span>
                    </button>
                </div>

                <!-- Bar Search Surat Keluar -->
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-card">
                    <div class="relative mb-5">
                        <span class="material-symbols-outlined text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 text-[20px]">search</span>
                        <input id="out-search" oninput="renderOutgoing()" type="text" placeholder="Cari nomor surat, jenis surat, event/keterangan, atau divisi..." class="w-full pl-11 pr-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light transition">
                    </div>

                    <!-- Mobile Cards -->
                    <div id="out-cards-body" class="md:hidden space-y-3"></div>
                    <!-- Desktop/Tablet Table -->
                    <div class="hidden md:block w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/80 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                    <th class="py-3.5 px-4 rounded-l-xl">Nomor Surat</th>
                                    <th class="py-3.5 px-4">Jenis Surat</th>
                                    <th class="py-3.5 px-4">Event / Keterangan</th>
                                    <th class="py-3.5 px-4">BPH / Divisi</th>
                                    <th class="py-3.5 px-4">Lampiran File</th>
                                    <th class="py-3.5 px-4 text-right rounded-r-xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="out-table-body" class="divide-y divide-gray-100 text-sm"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ========================================================== -->
            <!-- HALAMAN 4: NOTULENSI & ARSIP DOKUMEN                       -->
            <!-- ========================================================== -->
            <section id="page-arsip" class="page-section hidden space-y-5 sm:space-y-6 animate-fade-in">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 sm:gap-4">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-brand-blue mb-1">Dokumentasi Organisasi</p>
                        <h1 class="font-poppins font-extrabold text-xl sm:text-2xl lg:text-3xl text-gray-900 tracking-tight">Notulensi & Arsip</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Simpan catatan hasil rapat pengurus, arsip proposal, LPJ, serta tautan dokumen resmi.</p>
                    </div>
                    <button onclick="openArchiveModal()" class="w-full sm:w-auto justify-center px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-xs sm:text-sm font-semibold shadow-colored transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] sm:text-[19px]">note_add</span>
                        <span>Tambah Notulensi / Arsip</span>
                    </button>
                </div>

                <!-- Filter Tab & Search Arsip -->
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-100">
                        <div class="flex flex-wrap items-center gap-2">
                            <button onclick="setArchiveTypeFilter('ALL')" data-arc-type="ALL" class="arc-tab px-4 py-2 rounded-full text-xs font-bold transition">Semua</button>
                            <button onclick="setArchiveTypeFilter('Notulensi Rapat')" data-arc-type="Notulensi Rapat" class="arc-tab px-4 py-2 rounded-full text-xs font-bold transition">Notulensi Rapat</button>
                            <button onclick="setArchiveTypeFilter('Proposal')" data-arc-type="Proposal" class="arc-tab px-4 py-2 rounded-full text-xs font-bold transition">Proposal</button>
                            <button onclick="setArchiveTypeFilter('LPJ')" data-arc-type="LPJ" class="arc-tab px-4 py-2 rounded-full text-xs font-bold transition">LPJ</button>
                            <button onclick="setArchiveTypeFilter('SK & Dokumen Lain')" data-arc-type="SK & Dokumen Lain" class="arc-tab px-4 py-2 rounded-full text-xs font-bold transition">SK & Lainnya</button>
                        </div>
                        <span id="arc-result-count" class="text-xs font-semibold text-gray-400">0 dokumen</span>
                    </div>

                    <div class="relative">
                        <span class="material-symbols-outlined text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 text-[20px]">search</span>
                        <input id="arc-search" oninput="renderArchives()" type="text" placeholder="Cari judul notulensi, nama rapat, atau isi ringkasan..." class="w-full pl-11 pr-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light transition">
                    </div>
                </div>

                <!-- Grid Kartu Notulensi & Arsip -->
                <div id="arc-grid-container" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
                    <!-- Diisi JS -->
                </div>
            </section>

        </div>
    </main>

    <!-- ==================== MOBILE & TABLET BOTTOM NAVIGATION BAR ==================== -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-gray-100 shadow-soft px-2 py-1.5">
        <div class="max-w-lg mx-auto grid grid-cols-5 gap-1">
            <button onclick="navigateTo('dashboard')" data-bottom-nav="dashboard" class="bottom-nav-btn flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition">
                <span class="material-symbols-outlined text-[21px] mb-0.5">grid_view</span>
                <span>Beranda</span>
            </button>
            <button onclick="navigateTo('surat-masuk')" data-bottom-nav="surat-masuk" class="bottom-nav-btn flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition">
                <span class="material-symbols-outlined text-[21px] mb-0.5">move_to_inbox</span>
                <span>Masuk</span>
            </button>
            <button onclick="navigateTo('surat-keluar')" data-bottom-nav="surat-keluar" class="bottom-nav-btn flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition">
                <span class="material-symbols-outlined text-[21px] mb-0.5">outbox</span>
                <span>Keluar</span>
            </button>
            <a href="{{ route('sekretaris.anggota.index') }}" class="bottom-nav-btn flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue">
                <span class="material-symbols-outlined text-[21px] mb-0.5">groups</span>
                <span>Anggota</span>
            </a>
            <button type="button" id="bottomNavMoreBtn" data-bottom-nav="lainnya" onclick="toggleSekretarisMoreSheet()" aria-expanded="false" aria-controls="sekretaris-more-sheet" class="bottom-nav-btn flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue">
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
                $indexPageParam = request('page');
                $moreItemActive = 'flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold bg-brand-light text-brand-blue transition-colors';
                $moreItemIdle = 'flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-gray-600 hover:bg-brand-light hover:text-brand-blue transition-colors';
            @endphp
            <div class="space-y-1.5">
                <a href="{{ route('sekretaris.index', ['page' => 'arsip']) }}" onclick="closeSekretarisMoreSheet()" class="{{ $indexPageParam === 'arsip' ? $moreItemActive : $moreItemIdle }}">
                    <span class="material-symbols-outlined text-[21px]">folder_managed</span>
                    <span>Notulensi & Arsip</span>
                </a>
                <a href="{{ route('sekretaris.generator-surat') }}" onclick="closeSekretarisMoreSheet()" class="{{ $moreItemIdle }}">
                    <span class="material-symbols-outlined text-[21px]">edit_document</span>
                    <span>Generator Surat</span>
                </a>
                <a href="{{ route('sekretaris.settings.index') }}" onclick="closeSekretarisMoreSheet()" class="{{ $moreItemIdle }}">
                    <span class="material-symbols-outlined text-[21px]">settings</span>
                    <span>Pengaturan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MODAL 1: TAMBAH / EDIT SURAT MASUK (RINGKAS + UPLOAD FILE) -->
    <!-- ========================================================== -->
    <div id="modal-incoming" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-soft w-full max-w-lg p-5 sm:p-7 animate-fade-in max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-5">
                <h2 id="modal-in-title" class="font-poppins font-bold text-xl text-gray-900">Catat Surat Masuk</h2>
                <button onclick="closeModal('modal-incoming')" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form id="form-incoming" onsubmit="saveIncoming(event)" class="space-y-4">
                <input type="hidden" id="in-id">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Tanggal Masuk *</label>
                        <input id="in-date" type="date" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Tanggal Kegiatan *</label>
                        <input id="in-event-date" type="date" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Nomor Surat *</label>
                    <input id="in-number" type="text" required placeholder="Mis. 067/SEKRE/A/PANPUS-P2K/UAD/IX/2025" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Isi Surat *</label>
                    <input id="in-subject" type="text" required placeholder="Mis. Rapat Koordinasi Program Pengenalan Kampus (P2K) UAD" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Pengirim *</label>
                    <input id="in-sender" type="text" required placeholder="Mis. Biro Kemahasiswaan dan Alumni / UKM Seni Musik" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Upload File Surat (PDF / Word / Gambar)</label>
                    <div class="flex items-center gap-2 p-2.5 pr-3 rounded-2xl border-2 border-dashed border-gray-200 hover:border-brand-blue bg-page/70 transition">
                        <label class="flex items-center gap-3 p-1 cursor-pointer min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-brand-light text-brand-blue flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">upload_file</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p id="in-file-label" class="text-xs font-bold text-gray-700 truncate">Pilih file surat untuk diunggah...</p>
                                <p class="text-[11px] text-gray-400">PDF, DOCX, JPG, atau PNG</p>
                            </div>
                            <input id="in-file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="handleFileSelect(this, 'in')" class="hidden">
                        </label>
                        <button type="button" id="in-file-clear" onclick="clearSelectedFile('in')" title="Hapus file" class="hidden p-1.5 rounded-xl text-gray-400 hover:bg-status-alfaBg hover:text-status-alfaText transition shrink-0">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-incoming')" class="w-full sm:w-auto min-h-[44px] px-5 py-3 sm:py-2.5 rounded-full border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-6 py-3 sm:py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-sm font-semibold shadow-colored">Simpan Surat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MODAL 2: TAMBAH / EDIT SURAT KELUAR (RINGKAS + UPLOAD FILE)-->
    <!-- ========================================================== -->
    <div id="modal-outgoing" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-soft w-full max-w-lg p-5 sm:p-7 animate-fade-in max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-5">
                <h2 id="modal-out-title" class="font-poppins font-bold text-xl text-gray-900">Buat Surat Keluar</h2>
                <button onclick="closeModal('modal-outgoing')" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form id="form-outgoing" onsubmit="saveOutgoing(event)" class="space-y-4">
                <input type="hidden" id="out-id">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Kode Surat *</label>
                        <select id="out-code" onchange="handleOutgoingCodeChange(true)" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm bg-white focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                            <option value="A">A - Proposal</option>
                            <option value="B">B - LPJ</option>
                            <option value="C">C - Surat Keterangan</option>
                            <option value="D" selected>D - Surat Permohonan</option>
                            <option value="E">E - Lain-lain (Undangan, dll)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">BPH / Divisi *</label>
                        <select id="out-division" onchange="handleOutgoingCodeChange(false)" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm bg-white focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                            <option value="BPH" selected>BPH</option>
                            <option value="UKT Kejuaraan">UKT Kejuaraan</option>
                            <option value="HUMED">HUMED</option>
                            <option value="PERKAP">PERKAP</option>
                            <option value="MIKAT">MIKAT</option>
                        </select>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400">Nomor Surat *</label>
                        <button type="button" onclick="generateOutgoingNumber()" class="text-[11px] font-bold text-brand-blue hover:underline flex items-center gap-0.5">
                            <span class="material-symbols-outlined text-[14px]">auto_awesome</span> Generate Auto
                        </button>
                    </div>
                    <input id="out-number" type="text" required placeholder="01/D/SEKRE/TKD/XI/2026" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm font-medium focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Jenis Surat *</label>
                        <input id="out-type" type="text" required placeholder="Mis. Surat Undangan / Proposal" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Tanggal Surat *</label>
                        <input id="out-date" type="date" required onchange="handleOutgoingCodeChange(false)" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Event / Keterangan *</label>
                    <input id="out-subject" type="text" required placeholder="Mis. Proposal Kejuaraan Pugnator International Championship" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Upload File Surat (PDF / Word / Gambar)</label>
                    <div class="flex items-center gap-2 p-2.5 pr-3 rounded-2xl border-2 border-dashed border-gray-200 hover:border-brand-blue bg-page/70 transition">
                        <label class="flex items-center gap-3 p-1 cursor-pointer min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-brand-light text-brand-blue flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">upload_file</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p id="out-file-label" class="text-xs font-bold text-gray-700 truncate">Pilih file surat untuk diunggah...</p>
                                <p class="text-[11px] text-gray-400">PDF, DOCX, JPG, atau PNG</p>
                            </div>
                            <input id="out-file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="handleFileSelect(this, 'out')" class="hidden">
                        </label>
                        <button type="button" id="out-file-clear" onclick="clearSelectedFile('out')" title="Hapus file" class="hidden p-1.5 rounded-xl text-gray-400 hover:bg-status-alfaBg hover:text-status-alfaText transition shrink-0">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-outgoing')" class="w-full sm:w-auto min-h-[44px] px-5 py-3 sm:py-2.5 rounded-full border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-6 py-3 sm:py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-sm font-semibold shadow-colored">Simpan Surat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MODAL 3: TAMBAH / EDIT NOTULENSI & ARSIP (RINGKAS + FILE)  -->
    <!-- ========================================================== -->
    <div id="modal-archive" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-soft w-full max-w-lg p-5 sm:p-7 animate-fade-in max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-5">
                <h2 id="modal-arc-title" class="font-poppins font-bold text-xl text-gray-900">Tambah Notulensi / Arsip</h2>
                <button onclick="closeModal('modal-archive')" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form id="form-archive" onsubmit="saveArchive(event)" class="space-y-4">
                <input type="hidden" id="arc-id">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Judul Dokumen / Rapat *</label>
                    <input id="arc-title" type="text" required placeholder="Mis. Notulensi Rapat Persiapan Kejuaraan" class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Jenis Dokumen *</label>
                        <select id="arc-type" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm bg-white focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                            <option value="Notulensi Rapat">Notulensi Rapat</option>
                            <option value="Proposal">Proposal</option>
                            <option value="LPJ">LPJ</option>
                            <option value="SK & Dokumen Lain">SK & Dokumen Lain</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Tanggal *</label>
                        <input id="arc-date" type="date" required class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Catatan / Ringkasan (Opsional)</label>
                    <textarea id="arc-content" rows="3" placeholder="Tuliskan catatan singkat hasil rapat atau keterangan dokumen..." class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-sm focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Upload File Dokumen (PDF / Word / Gambar)</label>
                    <div class="flex items-center gap-2 p-2.5 pr-3 rounded-2xl border-2 border-dashed border-gray-200 hover:border-brand-blue bg-page/70 transition">
                        <label class="flex items-center gap-3 p-1 cursor-pointer min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-brand-light text-brand-blue flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">upload_file</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p id="arc-file-label" class="text-xs font-bold text-gray-700 truncate">Pilih file dokumen untuk diunggah...</p>
                                <p class="text-[11px] text-gray-400">PDF, DOCX, JPG, atau PNG</p>
                            </div>
                            <input id="arc-file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="handleFileSelect(this, 'arc')" class="hidden">
                        </label>
                        <button type="button" id="arc-file-clear" onclick="clearSelectedFile('arc')" title="Hapus file" class="hidden p-1.5 rounded-xl text-gray-400 hover:bg-status-alfaBg hover:text-status-alfaText transition shrink-0">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-archive')" class="w-full sm:w-auto min-h-[44px] px-5 py-3 sm:py-2.5 rounded-full border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-6 py-3 sm:py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-sm font-semibold shadow-colored">Simpan Arsip</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MODAL 4: BACA DETAIL NOTULENSI / ARSIP                     -->
    <!-- ========================================================== -->
    <div id="modal-detail-archive" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-soft w-full max-w-lg p-5 sm:p-7 animate-fade-in max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <span id="detail-arc-badge" class="inline-block mb-2"></span>
                    <h2 id="detail-arc-title" class="font-poppins font-bold text-xl text-gray-900">Judul Dokumen</h2>
                    <p id="detail-arc-meta" class="text-xs text-gray-400 mt-1"></p>
                </div>
                <button onclick="closeModal('modal-detail-archive')" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100 shrink-0">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-4 rounded-2xl bg-page text-sm text-gray-700 whitespace-pre-line leading-relaxed" id="detail-arc-content"></div>
            <div id="detail-arc-file-box" class="mt-4 hidden">
                <button id="detail-arc-file-btn" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-brand-light text-brand-blue hover:bg-brand-blue hover:text-white text-xs font-bold transition">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    <span id="detail-arc-file-name">Unduh File</span>
                </button>
            </div>
            <div class="flex justify-end mt-6">
                <button onclick="closeModal('modal-detail-archive')" class="px-6 py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-sm font-semibold shadow-colored">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MODAL PREVIEW FILE LAMPIRAN                                -->
    <!-- ========================================================== -->
    <div id="modal-preview-file" class="fixed inset-0 z-50 hidden items-center justify-center p-2 sm:p-4 bg-gray-900/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-soft w-full max-w-5xl p-2 sm:p-4 animate-fade-in max-h-[90vh] overflow-y-auto flex flex-col">
            <div class="flex items-center justify-between gap-2 sm:gap-3 mb-2 sm:mb-4">
                <div class="flex items-center gap-2 min-w-0 flex-1">
                    <span class="material-symbols-outlined text-brand-blue shrink-0">attach_file</span>
                    <h2 id="preview-file-name" class="font-poppins font-bold text-sm sm:text-lg text-gray-900 truncate">Nama File</h2>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <a id="preview-file-download" href="#" target="_blank" rel="noopener" download class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full bg-brand-light text-brand-blue hover:bg-brand-blue hover:text-white text-xs sm:text-sm font-bold transition whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        <span>Unduh</span>
                    </a>
                    <button type="button" onclick="closeModal('modal-preview-file')" class="px-3 sm:px-4 py-2 rounded-full border border-gray-200 text-xs sm:text-sm font-semibold text-gray-600 hover:bg-gray-50 transition whitespace-nowrap">
                        Tutup
                    </button>
                </div>
            </div>
            <div id="preview-file-body" class="flex-1 overflow-auto"></div>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MODAL 5: KONFIRMASI (PENGGANTI window.confirm)             -->
    <!-- ========================================================== -->
    <div id="modal-confirm" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-soft w-full max-w-sm max-h-[90vh] overflow-y-auto p-6 text-center animate-fade-in">
            <div id="confirm-icon-box" class="w-14 h-14 rounded-2xl bg-status-alfaBg text-status-alfaText flex items-center justify-center mx-auto mb-4">
                <span id="confirm-icon" class="material-symbols-outlined text-[28px]">warning</span>
            </div>
            <h3 id="confirm-title" class="font-poppins font-bold text-lg text-gray-900">Konfirmasi</h3>
            <p id="confirm-message" class="text-sm text-gray-500 mt-1.5">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            <div class="flex justify-center gap-3 mt-6">
                <button onclick="closeModal('modal-confirm')" class="px-5 py-2.5 rounded-full border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                <button id="confirm-ok-btn" class="px-6 py-2.5 rounded-full bg-status-alfaText hover:bg-red-600 text-white text-sm font-semibold transition">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- ==================== TOAST NOTIFICATION ==================== -->
    <div id="toast-container" class="fixed bottom-20 lg:bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- ========================================================== -->
    <!-- JAVASCRIPT: STATE & LOGIKA DASHBOARD SEKRETARIS            -->
    <!-- ========================================================== -->
    <script>
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
        const THEME_KEY = 'tkd_theme_mode';
        const STORAGE_BASE = @json(asset('storage'));
        const ROUTES = {
            incomingStore: @json(route('sekretaris.surat-masuk.store')),
            incomingUpdate: @json(url('/sekretaris/surat-masuk')),
            incomingDestroy: @json(url('/sekretaris/surat-masuk')),
            outgoingStore: @json(route('sekretaris.surat-keluar.store')),
            outgoingUpdate: @json(url('/sekretaris/surat-keluar')),
            outgoingDestroy: @json(url('/sekretaris/surat-keluar')),
            archiveStore: @json(route('sekretaris.arsip.store')),
            archiveUpdate: @json(url('/sekretaris/arsip')),
            archiveDestroy: @json(url('/sekretaris/arsip')),
        };

        // File yang dipilih pada modal (disimpan sementara sampai tombol simpan ditekan)
        const pendingFiles = { in: null, out: null, arc: null };
        const defaultFilePlaceholders = {
            in: 'Pilih file surat untuk diunggah...',
            out: 'Pilih file surat untuk diunggah...',
            arc: 'Pilih file dokumen untuk diunggah...'
        };

        // ---------- DATA DARI CONTROLLER ----------
        const appState = {
            activePage: 'dashboard',
            archiveTypeFilter: 'ALL',
            incomingLetters: @json($incomingLetters),
            outgoingLetters: @json($outgoingLetters),
            archives: @json($archives),
        };

        // ---------- HELPER TANGGAL & ERROR ----------
        function formatDate(value) {
            if (!value) return '-';
            return String(value).slice(0, 10);
        }

        function fileUrl(item) {
            if (!item || !item.file_path) return null;
            return `${STORAGE_BASE}/${String(item.file_path).replace(/^\/+/, '')}`;
        }

        function apiErrorMessage(data, fallback) {
            if (data && data.errors) {
                const first = Object.values(data.errors).flat()[0];
                if (first) return first;
            }
            return (data && data.message) || fallback || 'Terjadi kesalahan saat memproses permintaan.';
        }

        // ---------- BOTTOM SHEET MENU LAINNYA ----------
        let sekretarisMoreSheetPreviousOverflow = '';

        function openSekretarisMoreSheet() {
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
        }

        function closeSekretarisMoreSheet() {
            const sheet = document.getElementById('sekretaris-more-sheet');
            if (!sheet) return;
            sheet.classList.remove('is-open');
            sheet.setAttribute('aria-hidden', 'true');
            const trigger = document.getElementById('bottomNavMoreBtn');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = sekretarisMoreSheetPreviousOverflow || '';
            sekretarisMoreSheetPreviousOverflow = '';
        }

        function toggleSekretarisMoreSheet() {
            const sheet = document.getElementById('sekretaris-more-sheet');
            if (!sheet) return;
            if (sheet.classList.contains('is-open')) {
                closeSekretarisMoreSheet();
            } else {
                openSekretarisMoreSheet();
            }
        }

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
                    closeSekretarisMoreSheet();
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
                if (sheet && sheet.classList.contains('is-open')) closeSekretarisMoreSheet();
            }
        });

        // ---------- NAVIGASI ----------
        function navigateTo(pageName) {
            appState.activePage = pageName;

            document.querySelectorAll('.page-section').forEach(sec => sec.classList.add('hidden'));
            const target = document.getElementById(`page-${pageName}`);
            if (target) target.classList.remove('hidden');

            // Style tombol sidebar desktop
            document.querySelectorAll('.nav-btn').forEach(btn => {
                const isActive = btn.dataset.nav === pageName;
                if (isActive) {
                    btn.className = 'nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200 bg-brand-blue text-white shadow-colored';
                } else {
                    btn.className = 'nav-btn w-full flex items-center justify-between gap-3.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-left transition-all duration-200 text-gray-500 hover:bg-brand-light hover:text-brand-blue';
                }
            });

            // Style bottom navigation mobile/tablet
            document.querySelectorAll('.bottom-nav-btn').forEach(btn => {
                const isActive = btn.dataset.bottomNav === pageName
                    || (btn.dataset.bottomNav === 'lainnya' && pageName === 'arsip');
                if (isActive) {
                    btn.className = 'bottom-nav-btn relative flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition bg-brand-light text-brand-blue';
                } else {
                    btn.className = 'bottom-nav-btn relative flex flex-col items-center justify-center py-2 px-1 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue';
                }
            });

            const subtitles = {
                dashboard: 'Sekretaris - Dashboard',
                'surat-masuk': 'Sekretaris - Surat Masuk',
                'surat-keluar': 'Sekretaris - Surat Keluar',
                arsip: 'Sekretaris - Notulensi & Arsip'
            };
            const subtitleEl = document.getElementById('mobile-page-subtitle');
            if (subtitleEl) subtitleEl.textContent = subtitles[pageName] || 'Sekretaris - Dashboard';

            renderAll();
        }

        // ---------- DARK MODE & LOGOUT ----------
        function applyTheme(isDark) {
            const html = document.documentElement;
            const icon = document.getElementById('darkmode-icon');
            const label = document.getElementById('darkmode-label');
            const mobileIcon = document.getElementById('mobile-darkmode-icon');
            if (isDark) {
                html.classList.add('dark');
                if (icon) icon.textContent = 'light_mode';
                if (label) label.textContent = 'Light Mode';
                if (mobileIcon) mobileIcon.textContent = 'light_mode';
            } else {
                html.classList.remove('dark');
                if (icon) icon.textContent = 'dark_mode';
                if (label) label.textContent = 'Dark Mode';
                if (mobileIcon) mobileIcon.textContent = 'dark_mode';
            }
        }

        function toggleDarkMode() {
            const isDark = !document.documentElement.classList.contains('dark');
            applyTheme(isDark);
            try {
                localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
            } catch (e) {}
        }

        function openLogoutConfirm() {
            showConfirm(
                'Keluar dari Sistem?',
                'Apakah Anda yakin ingin keluar dari sesi Dashboard Sekretaris UKM Taekwondo?',
                () => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = @json(route('logout'));
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = CSRF_TOKEN;
                    form.appendChild(csrf);
                    document.body.appendChild(form);
                    form.submit();
                }
            );
        }

        // ---------- HELPER FILE UPLOAD & DOWNLOAD ----------
        function formatFileSize(bytes) {
            if (!bytes) return '';
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        function updateFileClearButton(key, show) {
            const btn = document.getElementById(`${key}-file-clear`);
            if (btn) btn.classList.toggle('hidden', !show);
        }

        function clearSelectedFile(key) {
            const inputEl = document.getElementById(`${key}-file`);
            const labelEl = document.getElementById(`${key}-file-label`);
            if (inputEl) inputEl.value = '';
            pendingFiles[key] = null;
            if (labelEl) labelEl.textContent = defaultFilePlaceholders[key] || 'Pilih file untuk diunggah...';
            updateFileClearButton(key, false);
        }

        function handleFileSelect(inputEl, key) {
            const file = inputEl.files && inputEl.files[0];
            const labelEl = document.getElementById(`${key}-file-label`);
            if (!file) {
                pendingFiles[key] = null;
                if (labelEl) labelEl.textContent = defaultFilePlaceholders[key] || 'Pilih file untuk diunggah...';
                updateFileClearButton(key, false);
                return;
            }
            pendingFiles[key] = file;
            if (labelEl) labelEl.textContent = `${file.name} (${formatFileSize(file.size)})`;
            updateFileClearButton(key, true);

            const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name || '');
            if (isPdf && key === 'in') {
                autoFillIncomingFromPdf(file);
            } else if (isPdf && key === 'out') {
                autoFillOutgoingFromPdf(file);
            }
        }

        // ---------- AUTO-FILL SURAT DARI PDF (PDF.js) ----------
        async function extractPdfText(file) {
            if (!window.pdfjsLib) {
                throw new Error('PDF.js belum termuat.');
            }
            const arrayBuffer = await file.arrayBuffer();
            const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
            const totalPages = Math.min(pdf.numPages, 2);
            let fullText = '';
            for (let pageNum = 1; pageNum <= totalPages; pageNum++) {
                const page = await pdf.getPage(pageNum);
                const content = await page.getTextContent();
                let pageText = '';
                let prevItem = null;

                content.items.forEach(item => {
                    if (!item || typeof item.str !== 'string') return;
                    const str = item.str;
                    const currentX = Array.isArray(item.transform) ? Number(item.transform[4]) || 0 : 0;
                    const currentY = Array.isArray(item.transform) ? Number(item.transform[5]) || 0 : 0;

                    if (prevItem && pageText && !pageText.endsWith('\n')) {
                        const prevX = Array.isArray(prevItem.transform) ? Number(prevItem.transform[4]) || 0 : 0;
                        const prevY = Array.isArray(prevItem.transform) ? Number(prevItem.transform[5]) || 0 : 0;
                        const prevWidth = Number(prevItem.width) || 0;
                        const xDiff = Math.abs(currentX - prevX);
                        const gap = currentX - (prevX + prevWidth);
                        const lineChanged = Math.abs(currentY - prevY) > 2;

                        if (lineChanged) {
                            pageText += '\n';
                        } else if (str && !/\s$/.test(pageText) && !/^\s/.test(str) && xDiff >= 2 && gap >= 2) {
                            pageText += ' ';
                        }
                    }

                    pageText += str;
                    if (item.hasEOL) pageText += '\n';
                    prevItem = item;
                });

                fullText += pageText + '\n';
            }
            return fullText;
        }

        function indonesianDateToIso(match) {
            const months = {
                januari: '01', februari: '02', maret: '03', april: '04',
                mei: '05', juni: '06', juli: '07', agustus: '08',
                september: '09', oktober: '10', november: '11', desember: '12'
            };
            if (!match) return '';
            const day = String(match[1]).padStart(2, '0');
            const month = months[String(match[2] || '').toLowerCase()];
            const year = match[3];
            if (!month) return '';
            return `${year}-${month}-${day}`;
        }

        function findIndonesianDates(text) {
            const source = String(text || '');
            const regex = /(\d{1,2})\s+(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)\s+(\d{4})/gi;
            const dates = [];
            let match;
            while ((match = regex.exec(source)) !== null) {
                const value = indonesianDateToIso(match);
                if (value) {
                    dates.push({
                        value,
                        index: match.index,
                        endIndex: match.index + match[0].length
                    });
                }
                if (match.index === regex.lastIndex) regex.lastIndex++;
            }
            return dates;
        }

        function parseIndonesianDate(text) {
            const dates = findIndonesianDates(text);
            return dates.length ? dates[0].value : '';
        }

        function parseTanggalKegiatanSurat(text) {
            const source = String(text || '');
            const dates = findIndonesianDates(source);
            if (!dates.length) return '';

            const labelRegexes = [
                /Hari\s*[/,]?\s*Tanggal\s*[:：]/gi,
                /Tanggal\s*[:：]/gi,
                /dilaksanakan\s+pada/gi
            ];
            const candidates = [];

            labelRegexes.forEach(labelRegex => {
                let labelMatch;
                while ((labelMatch = labelRegex.exec(source)) !== null) {
                    const afterLabelIndex = labelMatch.index + labelMatch[0].length;
                    const nextDate = dates.find(d => d.index >= afterLabelIndex);
                    if (nextDate) {
                        candidates.push(nextDate);
                    }
                    if (labelMatch.index === labelRegex.lastIndex) labelRegex.lastIndex++;
                }
            });

            if (candidates.length) {
                candidates.sort((a, b) => a.index - b.index);
                return candidates[0].value;
            }

            return dates.length > 1 ? dates[1].value : dates[0].value;
        }

        function parseNomorSurat(text) {
            const match = String(text || '').match(/(?:Nomor|No\.?)\s*[:：]\s*([^\n\r]+)/i);
            return match ? match[1].replace(/\s+/g, '').trim() : '';
        }

        function parsePerihalSurat(text) {
            const match = String(text || '').match(/(?:Perihal|Hal)\s*[:：]\s*([^\n\r]+)/i);
            return match ? match[1].trim().replace(/\s{2,}/g, ' ') : '';
        }

        function parsePengirimSurat(text) {
            const lines = String(text || '')
                .split(/\r?\n/)
                .map(line => line.trim().replace(/\s+/g, ' '))
                .filter(line => line.length > 2)
                .slice(0, 12);

            const isNonSenderLine = line => (
                /Contact Person/i.test(line) ||
                /CP\s*:/i.test(line) ||
                /Telp/i.test(line) ||
                /Email/i.test(line) ||
                /http/i.test(line) ||
                /\bJl\./i.test(line) ||
                /\bJalan\b/i.test(line) ||
                /@/.test(line) ||
                /\bYth\b/i.test(line) ||
                /\bKepada\b/i.test(line) ||
                /\d{4}[\s-]+\d{3,}/.test(line)
            );
            const isExcludedLine = line => {
                const normalized = line.toUpperCase().replace(/[^A-Z\s]/g, ' ').replace(/\s+/g, ' ').trim();
                return /^(UNIVERSITAS AHMAD DAHLAN|YOGYAKARTA|SEKRETARIAT)$/.test(normalized);
            };
            const kopLines = lines.filter(line => !isNonSenderLine(line) && !isExcludedLine(line));
            if (!kopLines.length) return '';

            const toTitleCase = value => String(value || '')
                .toLowerCase()
                .replace(/\b([a-z])/g, (_, char) => char.toUpperCase())
                .trim();

            // 1. Resimen Mahasiswa / MENWA
            if (kopLines.some(line => /RESIMEN MAHASISWA|\bMENWA\b/i.test(line))) {
                return 'Resimen Mahasiswa (MENWA) UAD';
            }

            // 2. Biro Kemahasiswaan dan Alumni / BIMAWA
            if (kopLines.some(line => /BIMAWA|Biro Kemahasiswaan dan Alumni/i.test(line))) {
                return 'Biro Kemahasiswaan dan Alumni';
            }

            // 3. Pengda TI DIY / Pengurus Daerah
            if (kopLines.some(line => /Pengda\s+TI\s+DIY|Pengurus Daerah/i.test(line))) {
                return 'Pengda TI DIY';
            }

            // 4. Panitia Pusat / P2K
            if (kopLines.some(line => /Panitia Pusat|\bP2K\b/i.test(line))) {
                return 'Panitia Pusat P2K UAD';
            }

            // 5. Unit Kegiatan Mahasiswa / UKM -> normalisasi menjadi "UKM <Nama>"
            const unitLine = kopLines.find(line => /UNIT KEGIATAN MAHASISWA/i.test(line));
            if (unitLine) {
                const unitMatch = unitLine.match(/UNIT KEGIATAN MAHASISWA\s+(.+)$/i);
                if (unitMatch) {
                    const name = unitMatch[1].replace(/^\(?UKM\)?\s*/i, '').trim();
                    if (name) return `UKM ${toTitleCase(name)}`;
                }
            }

            const ukmLine = kopLines.find(line => /\bUKM\b/i.test(line));
            if (ukmLine) {
                if (/^UKM\b/i.test(ukmLine)) return ukmLine;
                const ukmMatch = ukmLine.match(/\bUKM\b\s*(.+)$/i);
                return ukmMatch && ukmMatch[1].trim()
                    ? `UKM ${ukmMatch[1].trim()}`
                    : ukmLine;
            }

            // 6. Fallback: baris organisasi lainnya yang bukan alamat/kontak
            const orgLine = kopLines.find(line => /\b(?:BEM|BPM|HMJ|HMPS|FAKULTAS|PANITIA)\b/i.test(line));
            return orgLine || '';
        }

        function detectOutgoingCode(text, nomor, perihal) {
            // Prioritas utama: kode surat diambil dari segmen nomor surat, mis. 349/E/HUMED/TKD/XII/2026 -> E
            const codeMatch = String(nomor || '').match(/\/([A-E])\//i);
            if (codeMatch) return codeMatch[1].toUpperCase();

            // Fallback: deteksi dari teks Perihal
            const source = String(perihal || '');
            if (/Proposal/i.test(source)) return 'A';
            if (/LPJ/i.test(source)) return 'B';
            if (/Keterangan/i.test(source)) return 'C';
            if (/Permohonan/i.test(source)) return 'D';
            return 'E';
        }

        function detectOutgoingDivision(nomor) {
            const source = String(nomor || '').toUpperCase();
            if (/SEKRE/.test(source)) return 'BPH';
            if (/UKT/.test(source)) return 'UKT Kejuaraan';
            if (/HUMED/.test(source)) return 'HUMED';
            if (/PERKAP/.test(source)) return 'PERKAP';
            if (/MIKAT/.test(source)) return 'MIKAT';
            return '';
        }

        function parseOutgoingSubject(text, perihal) {
            const match = String(text || '').match(/(?:Sehubungan dengan|dalam rangka)\s+([^\n\r]+)/i);
            if (match && match[1].trim()) {
                return match[1].trim().replace(/^[,:\s-]+/, '').replace(/[.;]+$/, '');
            }
            return perihal || '';
        }

        async function autoFillIncomingFromPdf(file) {
            showToast('Membaca isi file PDF surat masuk...', 'info');
            try {
                const text = await extractPdfText(file);
                if (!text.trim()) {
                    showToast('PDF tidak memiliki teks (kemungkinan berupa gambar/scan). Silakan isi data secara manual.', 'info');
                    return;
                }

                const nomor = parseNomorSurat(text);
                const perihal = parsePerihalSurat(text);
                const pengirim = parsePengirimSurat(text);
                const tanggalKegiatan = parseTanggalKegiatanSurat(text);

                if (nomor) document.getElementById('in-number').value = nomor;
                if (perihal) document.getElementById('in-subject').value = perihal;
                if (pengirim) document.getElementById('in-sender').value = pengirim;
                if (tanggalKegiatan) document.getElementById('in-event-date').value = tanggalKegiatan;

                showToast('Data surat masuk otomatis diisi dari PDF. Silakan periksa kembali.', 'success');
            } catch (err) {
                showToast('Gagal membaca PDF surat masuk. Silakan isi data secara manual.', 'error');
            }
        }

        async function autoFillOutgoingFromPdf(file) {
            showToast('Membaca isi file PDF surat keluar...', 'info');
            try {
                const text = await extractPdfText(file);
                if (!text.trim()) {
                    showToast('PDF tidak memiliki teks (kemungkinan berupa gambar/scan). Silakan isi data secara manual.', 'info');
                    return;
                }

                const nomor = parseNomorSurat(text);
                const perihal = parsePerihalSurat(text);
                const kode = detectOutgoingCode(text, nomor, perihal);
                const divisi = detectOutgoingDivision(nomor);
                const tanggalSurat = parseIndonesianDate(text);
                const keterangan = parseOutgoingSubject(text, perihal);

                if (nomor) document.getElementById('out-number').value = nomor;
                if (perihal) document.getElementById('out-type').value = perihal;
                document.getElementById('out-code').value = kode;
                if (divisi) document.getElementById('out-division').value = divisi;
                if (tanggalSurat) document.getElementById('out-date').value = tanggalSurat;
                if (keterangan) document.getElementById('out-subject').value = keterangan;

                showToast('Data surat keluar otomatis diisi dari PDF. Silakan periksa kembali.', 'success');
            } catch (err) {
                showToast('Gagal membaca PDF surat keluar. Silakan isi data secara manual.', 'error');
            }
        }

        function renderFilePill(item, collection) {
            if (!item || (!item.file_name && !item.file_path)) {
                return `<span class="text-xs text-gray-400">Tidak ada file</span>`;
            }
            const name = item.file_name || 'Lihat file';
            const url = fileUrl(item);
            if (!url) {
                return `<span class="text-xs text-gray-400">${escapeHtml(name)}</span>`;
            }
            return `
                <button type="button" onclick="openFilePreview('${escapeHtml(collection || '')}', '${item.id}')" title="Preview ${escapeHtml(name)}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-brand-light hover:bg-brand-blue text-brand-blue hover:text-white text-xs font-bold transition max-w-[180px]">
                    <span class="material-symbols-outlined text-[15px] shrink-0">description</span>
                    <span class="truncate">${escapeHtml(name)}</span>
                </button>
            `;
        }

        function openFilePreview(collection, id) {
            const list = appState[collection] || [];
            const item = list.find(x => String(x.id) === String(id));
            if (!item) return;
            const url = fileUrl(item);
            if (!url) {
                showToast('File lampiran tidak tersedia.', 'error');
                return;
            }
            const name = item.file_name || 'Lampiran';
            const ext = (name.split('.').pop() || '').toLowerCase();
            const isPdf = ext === 'pdf';
            const isImage = ['jpg', 'jpeg', 'png'].includes(ext);
            const isOther = ['doc', 'docx'].includes(ext) || (!isPdf && !isImage);

            document.getElementById('preview-file-name').textContent = name;
            const downloadLink = document.getElementById('preview-file-download');
            downloadLink.href = url;
            downloadLink.setAttribute('download', name);

            const body = document.getElementById('preview-file-body');
            if (isPdf) {
                body.innerHTML = `
                    <div id="pdf-preview-container" class="w-full h-[65vh] sm:h-[75vh] overflow-y-auto bg-gray-100 dark:bg-slate-900 rounded-xl p-2 sm:p-4 space-y-3">
                        <div data-pdf-loading class="flex items-center justify-center gap-2 h-full text-sm font-semibold text-gray-500">
                            <span class="material-symbols-outlined animate-spin text-[20px]">progress_activity</span>
                            <span>Memuat halaman PDF...</span>
                        </div>
                    </div>
                `;
                openModal('modal-preview-file');
                renderPdfPreview(body.querySelector('#pdf-preview-container'), url, name);
                return;
            } else if (isImage) {
                body.innerHTML = `<img src="${escapeHtml(url)}" alt="${escapeHtml(name)}" class="max-h-[65vh] sm:max-h-[75vh] mx-auto rounded-xl object-contain">`;
            } else if (isOther) {
                body.innerHTML = `
                    <div class="p-8 rounded-2xl bg-page text-center">
                        <div class="w-14 h-14 rounded-2xl bg-brand-light text-brand-blue flex items-center justify-center mx-auto mb-3">
                            <span class="material-symbols-outlined text-[28px]">description</span>
                        </div>
                        <p class="font-poppins font-bold text-gray-900">Preview tidak tersedia untuk file ini</p>
                        <p class="text-xs text-gray-400 mt-1 mb-4">Silakan unduh file untuk membukanya di aplikasi yang sesuai.</p>
                        <a href="${escapeHtml(url)}" target="_blank" rel="noopener" download="${escapeHtml(name)}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-sm font-semibold shadow-colored transition">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            <span>Unduh ${escapeHtml(name)}</span>
                        </a>
                    </div>
                `;
            }
            openModal('modal-preview-file');
        }

        function renderPdfPreviewFallback(container, url, name) {
            if (!container) return;
            container.innerHTML = `
                <div class="p-6 rounded-2xl bg-white dark:bg-gray-800 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-brand-light text-brand-blue flex items-center justify-center mx-auto mb-3">
                        <span class="material-symbols-outlined text-[28px]">description</span>
                    </div>
                    <p class="font-poppins font-bold text-gray-900 dark:text-white">Preview PDF tidak dapat ditampilkan</p>
                    <p class="text-xs text-gray-400 mt-1 mb-4">Silakan unduh file untuk membukanya di aplikasi PDF.</p>
                    <a href="${escapeHtml(url)}" target="_blank" rel="noopener" download="${escapeHtml(name)}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-brand-blue hover:bg-brand-hover text-white text-sm font-semibold shadow-colored transition">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        <span>Unduh ${escapeHtml(name)}</span>
                    </a>
                </div>
            `;
        }

        async function renderPdfPreview(container, url, name) {
            if (!container) return;
            try {
                if (!window.pdfjsLib) {
                    throw new Error('PDF.js belum termuat.');
                }

                const loadingTask = pdfjsLib.getDocument(url);
                const pdf = await loadingTask.promise;
                const loadingEl = container.querySelector('[data-pdf-loading]');
                if (loadingEl) loadingEl.remove();

                await new Promise(resolve => requestAnimationFrame(resolve));

                const containerStyle = window.getComputedStyle(container);
                const paddingX = parseFloat(containerStyle.paddingLeft || '0') + parseFloat(containerStyle.paddingRight || '0');
                const containerWidth = Math.max(container.clientWidth - paddingX, 200);

                for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                    const page = await pdf.getPage(pageNum);
                    const unscaledViewport = page.getViewport({ scale: 1 });
                    const scale = (containerWidth / unscaledViewport.width) * (window.devicePixelRatio || 1);
                    const viewport = page.getViewport({ scale });

                    const canvas = document.createElement('canvas');
                    canvas.className = 'block w-full h-auto rounded-xl border border-gray-200 dark:border-gray-700 bg-white shadow-sm';
                    canvas.width = Math.floor(viewport.width);
                    canvas.height = Math.floor(viewport.height);
                    canvas.style.width = '100%';
                    canvas.style.height = 'auto';

                    const context = canvas.getContext('2d');
                    container.appendChild(canvas);

                    await page.render({
                        canvasContext: context,
                        viewport: viewport
                    }).promise;
                }
            } catch (err) {
                renderPdfPreviewFallback(container, url, name);
            }
        }

        // ---------- HELPER UI: BADGE, MODAL, CONFIRM, TOAST ----------
        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
        }

        function getArchiveTypeBadge(type) {
            if (type === 'Notulensi Rapat') {
                return `<span class="px-2.5 py-1 rounded-full bg-brand-light text-brand-blue text-[11px] font-bold">Notulensi Rapat</span>`;
            }
            if (type === 'Proposal') {
                return `<span class="px-2.5 py-1 rounded-full bg-status-izinBg text-status-izinText text-[11px] font-bold">Proposal</span>`;
            }
            if (type === 'LPJ') {
                return `<span class="px-2.5 py-1 rounded-full bg-status-hadirBg text-status-hadirText text-[11px] font-bold">LPJ</span>`;
            }
            return `<span class="px-2.5 py-1 rounded-full bg-violet-50 text-violet-600 text-[11px] font-bold">${escapeHtml(type)}</span>`;
        }

        function getDivisionBadge(div) {
            if (div === 'BPH') {
                return `<span class="inline-block px-3 py-1 rounded-full bg-status-alfaBg text-status-alfaText text-[11px] font-bold whitespace-nowrap">BPH</span>`;
            }
            if (div === 'UKT Kejuaraan') {
                return `<span class="inline-block px-3 py-1 rounded-full bg-status-sakitBg text-status-sakitText text-[11px] font-bold whitespace-nowrap">UKT Kejuaraan</span>`;
            }
            if (div === 'HUMED') {
                return `<span class="inline-block px-3 py-1 rounded-full bg-status-izinBg text-status-izinText text-[11px] font-bold whitespace-nowrap">HUMED</span>`;
            }
            if (div === 'PERKAP') {
                return `<span class="inline-block px-3 py-1 rounded-full bg-status-hadirBg text-status-hadirText text-[11px] font-bold whitespace-nowrap">PERKAP</span>`;
            }
            if (div === 'MIKAT') {
                return `<span class="inline-block px-3 py-1 rounded-full bg-violet-50 text-violet-600 text-[11px] font-bold whitespace-nowrap">MIKAT</span>`;
            }
            return `<span class="inline-block px-3 py-1 rounded-full bg-page text-gray-600 text-[11px] font-bold whitespace-nowrap">${escapeHtml(div || '-')}</span>`;
        }

        function openModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        let confirmCallback = null;
        function showConfirm(title, message, onOk, variant = 'danger') {
            document.getElementById('confirm-title').textContent = title;
            document.getElementById('confirm-message').textContent = message;

            const iconBox = document.getElementById('confirm-icon-box');
            const icon = document.getElementById('confirm-icon');
            const okBtn = document.getElementById('confirm-ok-btn');

            if (variant === 'success') {
                iconBox.className = 'w-14 h-14 rounded-2xl bg-status-hadirBg text-status-hadirText flex items-center justify-center mx-auto mb-4';
                icon.textContent = 'task_alt';
                okBtn.className = 'px-6 py-2.5 rounded-full bg-status-hadirText hover:bg-green-700 text-white text-sm font-semibold shadow-greenSoft transition';
                okBtn.textContent = 'Ya, Tandai Selesai';
            } else if (variant === 'warning') {
                iconBox.className = 'w-14 h-14 rounded-2xl bg-status-sakitBg text-status-sakitText flex items-center justify-center mx-auto mb-4';
                icon.textContent = 'info';
                okBtn.className = 'px-6 py-2.5 rounded-full bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition';
                okBtn.textContent = 'Ya, Ubah Status';
            } else {
                iconBox.className = 'w-14 h-14 rounded-2xl bg-status-alfaBg text-status-alfaText flex items-center justify-center mx-auto mb-4';
                icon.textContent = 'warning';
                okBtn.className = 'px-6 py-2.5 rounded-full bg-status-alfaText hover:bg-red-600 text-white text-sm font-semibold transition';
                okBtn.textContent = 'Ya, Lanjutkan';
            }

            confirmCallback = onOk;
            openModal('modal-confirm');
        }

        document.getElementById('confirm-ok-btn').addEventListener('click', () => {
            closeModal('modal-confirm');
            const cb = confirmCallback;
            confirmCallback = null;
            if (typeof cb === 'function') cb();
        });

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgClass = type === 'success'
                ? 'bg-gray-900 text-white'
                : type === 'info'
                    ? 'bg-brand-blue text-white'
                    : 'bg-status-alfaText text-white';
            const icon = type === 'success' ? 'check_circle' : type === 'info' ? 'info' : 'error';
            toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-2xl shadow-soft text-sm font-semibold animate-fade-in ${bgClass}`;
            toast.innerHTML = `<span class="material-symbols-outlined text-[18px]">${icon}</span><span>${escapeHtml(message)}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(8px)';
                toast.style.transition = 'all 0.25s ease';
                setTimeout(() => toast.remove(), 250);
            }, 2600);
        }

        // ---------- RENDER MASTER ----------
        function renderAll() {
            renderDashboard();
            renderIncoming();
            renderOutgoing();
            renderArchives();
        }

        // ---------- RENDER HALAMAN 1: DASHBOARD ----------
        function renderDashboard() {
            const inCount = appState.incomingLetters.length;
            const outCount = appState.outgoingLetters.length;
            const totalLetters = inCount + outCount;
            const arsipCount = appState.archives.length;

            // KPI
            document.getElementById('kpi-surat-masuk').textContent = inCount;
            document.getElementById('kpi-surat-keluar').textContent = outCount;
            document.getElementById('kpi-arsip').textContent = arsipCount;

            // Perbandingan Arus Surat
            const inPct = totalLetters ? Math.round((inCount / totalLetters) * 100) : 0;
            const outPct = totalLetters ? Math.round((outCount / totalLetters) * 100) : 0;
            document.getElementById('dash-total-letters').textContent = `${totalLetters} Total Surat`;
            document.getElementById('dash-in-pct').textContent = `${inPct}%`;
            document.getElementById('dash-in-count').textContent = `${inCount} Surat`;
            document.getElementById('dash-in-bar').style.width = `${inPct}%`;
            document.getElementById('dash-out-pct').textContent = `${outPct}%`;
            document.getElementById('dash-out-count').textContent = `${outCount} Surat`;
            document.getElementById('dash-out-bar').style.width = `${outPct}%`;

            // Aktivitas Persuratan Terbaru (Gabungan Masuk & Keluar)
            const combined = [
                ...appState.incomingLetters.map(l => ({
                    raw: l,
                    collection: 'incomingLetters',
                    kind: 'Masuk',
                    number: l.nomor_surat,
                    party: l.pengirim,
                    subject: l.isi_surat,
                    date: formatDate(l.tanggal_masuk),
                    createdAt: Date.parse(l.created_at) || 0
                })),
                ...appState.outgoingLetters.map(l => ({
                    raw: l,
                    collection: 'outgoingLetters',
                    kind: 'Keluar',
                    number: l.nomor_surat,
                    party: l.divisi || '-',
                    subject: l.keterangan,
                    date: formatDate(l.tanggal_surat),
                    createdAt: Date.parse(l.created_at) || 0
                }))
            ].sort((a, b) => b.createdAt - a.createdAt).slice(0, 6);

            const tbody = document.getElementById('dash-recent-body');
            const cardsEl = document.getElementById('dash-recent-cards');

            if (combined.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="py-10 text-center text-gray-400 text-sm">Belum ada data surat masuk maupun surat keluar.</td></tr>`;
                cardsEl.innerHTML = `<div class="py-8 text-center text-gray-400 text-sm">Belum ada data surat masuk maupun surat keluar.</div>`;
                return;
            }

            tbody.innerHTML = combined.map(item => {
                const kindBadge = item.kind === 'Masuk'
                    ? `<span class="px-2.5 py-1 rounded-full bg-brand-light text-brand-blue text-[11px] font-bold">Masuk</span>`
                    : `<span class="px-2.5 py-1 rounded-full bg-status-hadirBg text-status-hadirText text-[11px] font-bold">Keluar</span>`;
                return `
                    <tr class="hover:bg-brand-light/30 transition">
                        <td class="py-3.5 px-4">${kindBadge}</td>
                        <td class="py-3.5 px-4 font-poppins font-bold text-xs text-gray-800">${escapeHtml(item.number)}</td>
                        <td class="py-3.5 px-4 font-semibold text-gray-700">${escapeHtml(item.party)}</td>
                        <td class="py-3.5 px-4 text-gray-600">${escapeHtml(item.subject)}</td>
                        <td class="py-3.5 px-4 text-xs text-gray-400">${escapeHtml(item.date)}</td>
                        <td class="py-3.5 px-4 text-right">${renderFilePill(item.raw, item.collection)}</td>
                    </tr>
                `;
            }).join('');

            cardsEl.innerHTML = combined.map(item => {
                const kindBadge = item.kind === 'Masuk'
                    ? `<span class="px-2.5 py-0.5 rounded-full bg-brand-light text-brand-blue text-[10px] font-bold">Surat Masuk</span>`
                    : `<span class="px-2.5 py-0.5 rounded-full bg-status-hadirBg text-status-hadirText text-[10px] font-bold">Surat Keluar</span>`;
                return `
                    <div class="p-4 rounded-2xl bg-page/70 border border-gray-100 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            ${kindBadge}
                            <span class="text-[11px] text-gray-400">${escapeHtml(item.date)}</span>
                        </div>
                        <p class="font-bold text-sm text-gray-900 break-words">${escapeHtml(item.subject)}</p>
                        <p class="text-xs text-gray-500 break-words">${escapeHtml(item.party)} - <span class="font-semibold">${escapeHtml(item.number)}</span></p>
                        <div class="pt-1">${renderFilePill(item.raw, item.collection)}</div>
                    </div>
                `;
            }).join('');
        }

        // ---------- RENDER & CRUD HALAMAN 2: SURAT MASUK ----------
        function renderIncoming() {
            const q = (document.getElementById('in-search').value || '').toLowerCase();

            const filtered = appState.incomingLetters.filter(l => {
                const blob = `${l.nomor_surat || ''} ${l.pengirim || ''} ${l.isi_surat || ''} ${formatDate(l.tanggal_masuk)} ${formatDate(l.tanggal_kegiatan)} ${l.file_name || ''}`.toLowerCase();
                return !q || blob.includes(q);
            });

            const tbody = document.getElementById('in-table-body');
            const cardsEl = document.getElementById('in-cards-body');

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="py-10 text-center text-gray-400">Belum ada data surat masuk yang cocok.</td></tr>`;
                cardsEl.innerHTML = `<div class="py-10 text-center text-gray-400 text-sm">Belum ada data surat masuk yang cocok.</div>`;
                return;
            }

            tbody.innerHTML = filtered.map(l => `
                <tr class="hover:bg-brand-light/30 transition">
                    <td class="py-3.5 px-4 whitespace-nowrap">
                        <p class="text-xs font-bold text-gray-800">Masuk: ${escapeHtml(formatDate(l.tanggal_masuk))}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Kegiatan: ${escapeHtml(formatDate(l.tanggal_kegiatan))}</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="inline-block px-2.5 py-1 rounded-xl bg-page font-poppins font-bold text-xs text-brand-blue border border-brand-light">${escapeHtml(l.nomor_surat)}</span>
                    </td>
                    <td class="py-3.5 px-4 font-semibold text-gray-900">${escapeHtml(l.isi_surat)}</td>
                    <td class="py-3.5 px-4 text-gray-600">${escapeHtml(l.pengirim)}</td>
                    <td class="py-3.5 px-4">${renderFilePill(l, 'incomingLetters')}</td>
                    <td class="py-3.5 px-4 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button onclick="openIncomingModal('${l.id}')" title="Edit" class="p-2 rounded-xl text-gray-500 hover:bg-brand-light hover:text-brand-blue transition">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <button onclick="deleteIncoming('${l.id}')" title="Hapus" class="p-2 rounded-xl text-gray-400 hover:bg-status-alfaBg hover:text-status-alfaText transition">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');

            cardsEl.innerHTML = filtered.map(l => `
                <div class="p-4 rounded-2xl bg-page/70 border border-gray-100 space-y-3">
                    <div class="space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-xl bg-white font-poppins font-bold text-[11px] text-brand-blue border border-brand-light break-all">${escapeHtml(l.nomor_surat)}</span>
                        <p class="font-bold text-sm text-gray-900 break-words">${escapeHtml(l.isi_surat)}</p>
                        <p class="text-xs text-gray-600 break-words">Pengirim: ${escapeHtml(l.pengirim)}</p>
                        <p class="text-[11px] text-gray-400">Masuk: ${escapeHtml(formatDate(l.tanggal_masuk))} - Kegiatan: ${escapeHtml(formatDate(l.tanggal_kegiatan))}</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-100">
                        ${renderFilePill(l, 'incomingLetters')}
                        <div class="flex items-center gap-1.5">
                            <button onclick="openIncomingModal('${l.id}')" title="Edit" class="p-2 rounded-xl bg-white text-gray-500 hover:text-brand-blue"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                            <button onclick="deleteIncoming('${l.id}')" class="p-2 rounded-xl bg-white text-gray-400 hover:text-status-alfaText"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function openIncomingModal(editId = null) {
            document.getElementById('form-incoming').reset();
            clearSelectedFile('in');
            const today = new Date().toISOString().split('T')[0];

            if (editId) {
                const l = appState.incomingLetters.find(x => String(x.id) === String(editId));
                if (!l) return;
                document.getElementById('modal-in-title').textContent = 'Edit Surat Masuk';
                document.getElementById('in-id').value = l.id;
                document.getElementById('in-number').value = l.nomor_surat || '';
                document.getElementById('in-date').value = formatDate(l.tanggal_masuk);
                document.getElementById('in-event-date').value = formatDate(l.tanggal_kegiatan);
                document.getElementById('in-sender').value = l.pengirim || '';
                document.getElementById('in-subject').value = l.isi_surat || '';
                if (l.file_name) {
                    document.getElementById('in-file-label').textContent = l.file_name;
                }
            } else {
                document.getElementById('modal-in-title').textContent = 'Catat Surat Masuk';
                document.getElementById('in-id').value = '';
                document.getElementById('in-date').value = today;
                document.getElementById('in-event-date').value = today;
            }
            openModal('modal-incoming');
        }

        async function saveIncoming(e) {
            e.preventDefault();
            const id = document.getElementById('in-id').value;
            const formData = new FormData();
            formData.append('nomor_surat', document.getElementById('in-number').value.trim());
            formData.append('tanggal_masuk', document.getElementById('in-date').value);
            formData.append('tanggal_kegiatan', document.getElementById('in-event-date').value);
            formData.append('pengirim', document.getElementById('in-sender').value.trim());
            formData.append('isi_surat', document.getElementById('in-subject').value.trim());
            if (pendingFiles.in) formData.append('file', pendingFiles.in);

            const url = id ? `${ROUTES.incomingUpdate}/${id}` : ROUTES.incomingStore;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    showToast(apiErrorMessage(data, 'Gagal menyimpan surat masuk'), 'error');
                    return;
                }

                if (id) {
                    const idx = appState.incomingLetters.findIndex(x => String(x.id) === String(id));
                    if (idx !== -1) appState.incomingLetters[idx] = data;
                    else appState.incomingLetters.unshift(data);
                } else {
                    appState.incomingLetters.unshift(data);
                }
                clearSelectedFile('in');
                closeModal('modal-incoming');
                renderAll();
                showToast(id ? 'Surat masuk berhasil diperbarui' : 'Surat masuk berhasil dicatat');
            } catch (err) {
                showToast('Gagal terhubung ke server', 'error');
            }
        }

        function deleteIncoming(id) {
            const l = appState.incomingLetters.find(x => String(x.id) === String(id));
            if (!l) return;
            showConfirm('Hapus Surat Masuk?', `Hapus catatan surat "${l.isi_surat}" (${l.nomor_surat})?`, async () => {
                try {
                    const res = await fetch(`${ROUTES.incomingDestroy}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        showToast(apiErrorMessage(data, 'Gagal menghapus surat masuk'), 'error');
                        return;
                    }
                    appState.incomingLetters = appState.incomingLetters.filter(x => String(x.id) !== String(id));
                    renderAll();
                    showToast('Surat masuk dihapus');
                } catch (err) {
                    showToast('Gagal terhubung ke server', 'error');
                }
            });
        }

        // ---------- RENDER & CRUD HALAMAN 3: SURAT KELUAR ----------
        const divisionToCodeMap = {
            'BPH': 'SEKRE',
            'UKT Kejuaraan': 'UKT-Kej',
            'HUMED': 'HUMED',
            'PERKAP': 'PERKAP',
            'MIKAT': 'MIKAT'
        };
        const codeToJenisMap = {
            'A': 'Proposal',
            'B': 'LPJ',
            'C': 'Surat Keterangan',
            'D': 'Surat Permohonan',
            'E': 'Surat Undangan'
        };

        function generateOutgoingNumber() {
            const dateVal = document.getElementById('out-date').value;
            const refDate = dateVal ? new Date(dateVal + 'T00:00:00') : new Date();
            const romans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
            const nextSeq = String(appState.outgoingLetters.length + 1).padStart(2, '0');
            const code = document.getElementById('out-code').value || 'D';
            const division = document.getElementById('out-division').value || 'BPH';
            const divCode = divisionToCodeMap[division] || division;
            const monthRoman = romans[refDate.getMonth()];
            const year = refDate.getFullYear();
            document.getElementById('out-number').value = `${nextSeq}/${code}/${divCode}/TKD/${monthRoman}/${year}`;
        }

        function handleOutgoingCodeChange(updateType = false) {
            if (updateType) {
                const code = document.getElementById('out-code').value;
                document.getElementById('out-type').value = codeToJenisMap[code] || '';
            }
            if (!document.getElementById('out-id').value) {
                generateOutgoingNumber();
            }
        }

        function renderOutgoing() {
            const q = (document.getElementById('out-search').value || '').toLowerCase();

            const filtered = appState.outgoingLetters.filter(l => {
                const blob = `${l.nomor_surat || ''} ${l.jenis_surat || ''} ${l.keterangan || ''} ${l.divisi || ''} ${l.file_name || ''}`.toLowerCase();
                return !q || blob.includes(q);
            });

            const tbody = document.getElementById('out-table-body');
            const cardsEl = document.getElementById('out-cards-body');

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="py-10 text-center text-gray-400">Belum ada data surat keluar yang cocok.</td></tr>`;
                cardsEl.innerHTML = `<div class="py-10 text-center text-gray-400 text-sm">Belum ada data surat keluar yang cocok.</div>`;
                return;
            }

            tbody.innerHTML = filtered.map(l => `
                <tr class="hover:bg-brand-light/30 transition">
                    <td class="py-3.5 px-4">
                        <span class="inline-block px-2.5 py-1 rounded-xl bg-page font-poppins font-bold text-xs text-brand-blue border border-brand-light">${escapeHtml(l.nomor_surat)}</span>
                        <p class="text-[11px] text-gray-400 mt-1 pl-0.5">${escapeHtml(formatDate(l.tanggal_surat))}</p>
                    </td>
                    <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">${escapeHtml(l.jenis_surat || '-')}</td>
                    <td class="py-3.5 px-4 font-medium text-gray-700">${escapeHtml(l.keterangan)}</td>
                    <td class="py-3.5 px-4">${getDivisionBadge(l.divisi)}</td>
                    <td class="py-3.5 px-4">${renderFilePill(l, 'outgoingLetters')}</td>
                    <td class="py-3.5 px-4 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button onclick="openOutgoingModal('${l.id}')" title="Edit" class="p-2 rounded-xl text-gray-500 hover:bg-brand-light hover:text-brand-blue transition">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <button onclick="deleteOutgoing('${l.id}')" title="Hapus" class="p-2 rounded-xl text-gray-400 hover:bg-status-alfaBg hover:text-status-alfaText transition">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');

            cardsEl.innerHTML = filtered.map(l => `
                <div class="p-4 rounded-2xl bg-page/70 border border-gray-100 space-y-3">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-xl bg-white font-poppins font-bold text-[11px] text-brand-blue border border-brand-light">${escapeHtml(l.nomor_surat)}</span>
                            ${getDivisionBadge(l.divisi)}
                        </div>
                        <p class="text-xs font-bold text-brand-blue break-words">${escapeHtml(l.jenis_surat || '-')}</p>
                        <p class="font-bold text-sm text-gray-900 break-words">${escapeHtml(l.keterangan)}</p>
                        <p class="text-[11px] text-gray-400">${escapeHtml(formatDate(l.tanggal_surat))}</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-100">
                        ${renderFilePill(l, 'outgoingLetters')}
                        <div class="flex items-center gap-1.5">
                            <button onclick="openOutgoingModal('${l.id}')" title="Edit" class="p-2 rounded-xl bg-white text-gray-500 hover:text-brand-blue"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                            <button onclick="deleteOutgoing('${l.id}')" class="p-2 rounded-xl bg-white text-gray-400 hover:text-status-alfaText"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function openOutgoingModal(editId = null) {
            document.getElementById('form-outgoing').reset();
            clearSelectedFile('out');

            if (editId) {
                const l = appState.outgoingLetters.find(x => String(x.id) === String(editId));
                if (!l) return;
                document.getElementById('modal-out-title').textContent = 'Edit Surat Keluar';
                document.getElementById('out-id').value = l.id;
                document.getElementById('out-code').value = l.kode_surat || 'D';
                document.getElementById('out-division').value = l.divisi || 'BPH';
                document.getElementById('out-number').value = l.nomor_surat || '';
                document.getElementById('out-type').value = l.jenis_surat || '';
                document.getElementById('out-date').value = formatDate(l.tanggal_surat);
                document.getElementById('out-subject').value = l.keterangan || '';
                if (l.file_name) {
                    document.getElementById('out-file-label').textContent = l.file_name;
                }
            } else {
                document.getElementById('modal-out-title').textContent = 'Buat Surat Keluar';
                document.getElementById('out-id').value = '';
                document.getElementById('out-code').value = 'D';
                document.getElementById('out-division').value = 'BPH';
                document.getElementById('out-type').value = codeToJenisMap['D'];
                document.getElementById('out-date').value = new Date().toISOString().split('T')[0];
                generateOutgoingNumber();
            }
            openModal('modal-outgoing');
        }

        async function saveOutgoing(e) {
            e.preventDefault();
            const id = document.getElementById('out-id').value;
            const formData = new FormData();
            formData.append('kode_surat', document.getElementById('out-code').value);
            formData.append('divisi', document.getElementById('out-division').value);
            formData.append('nomor_surat', document.getElementById('out-number').value.trim());
            formData.append('jenis_surat', document.getElementById('out-type').value.trim());
            formData.append('tanggal_surat', document.getElementById('out-date').value);
            formData.append('keterangan', document.getElementById('out-subject').value.trim());
            if (pendingFiles.out) formData.append('file', pendingFiles.out);

            const url = id ? `${ROUTES.outgoingUpdate}/${id}` : ROUTES.outgoingStore;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    showToast(apiErrorMessage(data, 'Gagal menyimpan surat keluar'), 'error');
                    return;
                }

                if (id) {
                    const idx = appState.outgoingLetters.findIndex(x => String(x.id) === String(id));
                    if (idx !== -1) appState.outgoingLetters[idx] = data;
                    else appState.outgoingLetters.unshift(data);
                } else {
                    appState.outgoingLetters.unshift(data);
                }
                clearSelectedFile('out');
                closeModal('modal-outgoing');
                renderAll();
                showToast(id ? 'Surat keluar berhasil diperbarui' : 'Surat keluar berhasil dicatat');
            } catch (err) {
                showToast('Gagal terhubung ke server', 'error');
            }
        }

        function deleteOutgoing(id) {
            const l = appState.outgoingLetters.find(x => String(x.id) === String(id));
            if (!l) return;
            showConfirm('Hapus Surat Keluar?', `Hapus catatan surat "${l.keterangan}" (${l.nomor_surat})?`, async () => {
                try {
                    const res = await fetch(`${ROUTES.outgoingDestroy}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        showToast(apiErrorMessage(data, 'Gagal menghapus surat keluar'), 'error');
                        return;
                    }
                    appState.outgoingLetters = appState.outgoingLetters.filter(x => String(x.id) !== String(id));
                    renderAll();
                    showToast('Surat keluar dihapus');
                } catch (err) {
                    showToast('Gagal terhubung ke server', 'error');
                }
            });
        }

        // ---------- RENDER & CRUD HALAMAN 4: NOTULENSI & ARSIP ----------
        function setArchiveTypeFilter(type) {
            appState.archiveTypeFilter = type;
            renderArchives();
        }

        function renderArchives() {
            document.querySelectorAll('.arc-tab').forEach(btn => {
                const active = btn.dataset.arcType === appState.archiveTypeFilter;
                btn.className = active
                    ? 'arc-tab px-4 py-2 rounded-full text-xs font-bold transition bg-brand-blue text-white shadow-colored'
                    : 'arc-tab px-4 py-2 rounded-full text-xs font-bold transition bg-page text-gray-600 hover:bg-brand-light hover:text-brand-blue';
            });

            const q = (document.getElementById('arc-search').value || '').toLowerCase();
            const typeFilter = appState.archiveTypeFilter;

            const filtered = appState.archives.filter(a => {
                const matchType = typeFilter === 'ALL' || a.jenis_dokumen === typeFilter;
                const blob = `${a.judul || ''} ${a.jenis_dokumen || ''} ${a.ringkasan || ''} ${a.file_name || ''}`.toLowerCase();
                return matchType && (!q || blob.includes(q));
            });

            document.getElementById('arc-result-count').textContent = `${filtered.length} dokumen`;

            const grid = document.getElementById('arc-grid-container');
            if (filtered.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full bg-white rounded-3xl p-10 text-center shadow-card">
                        <div class="w-14 h-14 rounded-2xl bg-brand-light text-brand-blue flex items-center justify-center mx-auto mb-3">
                            <span class="material-symbols-outlined text-[28px]">folder_open</span>
                        </div>
                        <p class="font-poppins font-bold text-gray-900">Belum ada notulensi atau arsip</p>
                        <p class="text-xs text-gray-400 mt-1">Klik tombol "Tambah Notulensi / Arsip" untuk mulai mendokumentasikan kegiatan.</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = filtered.map(a => `
                <div class="bg-white rounded-2xl sm:rounded-3xl p-5 shadow-card hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            ${getArchiveTypeBadge(a.jenis_dokumen)}
                            <span class="text-[11px] font-semibold text-gray-400">${escapeHtml(formatDate(a.tanggal))}</span>
                        </div>
                        <h3 class="font-poppins font-bold text-base text-gray-900 leading-snug break-words">${escapeHtml(a.judul)}</h3>
                        ${a.ringkasan ? `<p class="text-xs text-gray-500 mt-2.5 line-clamp-3 leading-relaxed">${escapeHtml(a.ringkasan)}</p>` : ''}
                        <div class="mt-3">${renderFilePill(a, 'archives')}</div>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-4 mt-4 border-t border-gray-100">
                        <button onclick="openArchiveDetail('${a.id}')" class="px-3.5 py-1.5 rounded-full bg-page hover:bg-brand-light text-gray-600 hover:text-brand-blue text-xs font-bold transition flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px]">visibility</span> Detail
                        </button>
                        <div class="flex items-center gap-1">
                            <button onclick="openArchiveModal('${a.id}')" title="Edit" class="p-2 rounded-xl text-gray-400 hover:bg-brand-light hover:text-brand-blue transition">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <button onclick="deleteArchive('${a.id}')" title="Hapus" class="p-2 rounded-xl text-gray-400 hover:bg-status-alfaBg hover:text-status-alfaText transition">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function openArchiveModal(editId = null) {
            document.getElementById('form-archive').reset();
            clearSelectedFile('arc');

            if (editId) {
                const a = appState.archives.find(x => String(x.id) === String(editId));
                if (!a) return;
                document.getElementById('modal-arc-title').textContent = 'Edit Notulensi / Arsip';
                document.getElementById('arc-id').value = a.id;
                document.getElementById('arc-title').value = a.judul || '';
                document.getElementById('arc-type').value = a.jenis_dokumen || 'Notulensi Rapat';
                document.getElementById('arc-date').value = formatDate(a.tanggal);
                document.getElementById('arc-content').value = a.ringkasan || '';
                if (a.file_name) {
                    document.getElementById('arc-file-label').textContent = a.file_name;
                }
            } else {
                document.getElementById('modal-arc-title').textContent = 'Tambah Notulensi / Arsip';
                document.getElementById('arc-id').value = '';
                document.getElementById('arc-date').value = new Date().toISOString().split('T')[0];
            }
            openModal('modal-archive');
        }

        async function saveArchive(e) {
            e.preventDefault();
            const id = document.getElementById('arc-id').value;
            const formData = new FormData();
            formData.append('judul', document.getElementById('arc-title').value.trim());
            formData.append('jenis_dokumen', document.getElementById('arc-type').value);
            formData.append('tanggal', document.getElementById('arc-date').value);
            formData.append('ringkasan', document.getElementById('arc-content').value.trim());
            if (pendingFiles.arc) formData.append('file', pendingFiles.arc);

            const url = id ? `${ROUTES.archiveUpdate}/${id}` : ROUTES.archiveStore;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    showToast(apiErrorMessage(data, 'Gagal menyimpan arsip'), 'error');
                    return;
                }

                if (id) {
                    const idx = appState.archives.findIndex(x => String(x.id) === String(id));
                    if (idx !== -1) appState.archives[idx] = data;
                    else appState.archives.unshift(data);
                } else {
                    appState.archives.unshift(data);
                }
                clearSelectedFile('arc');
                closeModal('modal-archive');
                renderAll();
                showToast(id ? 'Notulensi / arsip berhasil diperbarui' : 'Notulensi / arsip berhasil disimpan');
            } catch (err) {
                showToast('Gagal terhubung ke server', 'error');
            }
        }

        function openArchiveDetail(id) {
            const a = appState.archives.find(x => String(x.id) === String(id));
            if (!a) return;
            document.getElementById('detail-arc-badge').innerHTML = getArchiveTypeBadge(a.jenis_dokumen);
            document.getElementById('detail-arc-title').textContent = a.judul;
            document.getElementById('detail-arc-meta').textContent = formatDate(a.tanggal);
            document.getElementById('detail-arc-content').textContent = a.ringkasan || 'Tidak ada catatan tambahan.';

            const fileBox = document.getElementById('detail-arc-file-box');
            const fileBtn = document.getElementById('detail-arc-file-btn');
            const fileName = document.getElementById('detail-arc-file-name');
            const url = fileUrl(a);
            if (a.file_name && url) {
                fileName.textContent = `Unduh ${a.file_name}`;
                fileBtn.onclick = () => {
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = a.file_name || 'dokumen';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                };
                fileBox.classList.remove('hidden');
            } else {
                fileBox.classList.add('hidden');
            }
            openModal('modal-detail-archive');
        }

        function deleteArchive(id) {
            const a = appState.archives.find(x => String(x.id) === String(id));
            if (!a) return;
            showConfirm('Hapus Arsip?', `Apakah Anda yakin ingin menghapus dokumen "${a.judul}"?`, async () => {
                try {
                    const res = await fetch(`${ROUTES.archiveDestroy}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        showToast(apiErrorMessage(data, 'Gagal menghapus arsip'), 'error');
                        return;
                    }
                    appState.archives = appState.archives.filter(x => String(x.id) !== String(id));
                    renderAll();
                    showToast('Dokumen arsip dihapus');
                } catch (err) {
                    showToast('Gagal terhubung ke server', 'error');
                }
            });
        }

        // ---------- INISIALISASI ----------
        window.addEventListener('DOMContentLoaded', () => {
            try {
                const savedTheme = localStorage.getItem(THEME_KEY);
                applyTheme(savedTheme === 'dark');
            } catch (e) {}
            const pageParam = new URLSearchParams(window.location.search).get('page');
            const allowedPages = ['dashboard', 'surat-masuk', 'surat-keluar', 'arsip'];
            const initialPage = allowedPages.includes(pageParam) ? pageParam : (appState.activePage || 'dashboard');
            navigateTo(initialPage);
        });
    </script>
</body>
</html>
