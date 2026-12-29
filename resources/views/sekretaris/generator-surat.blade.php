@php
  $kopUniversitas = trim(strtoupper($namaUniversitas ?: 'UNIVERSITAS AHMAD DAHLAN'));
  if (!str_contains($kopUniversitas, 'YOGYAKARTA')) {
      $kopUniversitas = trim($kopUniversitas.' YOGYAKARTA');
  }

  $kopAlamat = trim((string) ($alamatSekretariat ?? ''));
  if ($kopAlamat === '') {
      $kopAlamat = 'Sekretariat: Gedung ITC. Jalan Kapas No. 9 Semaki Yogyakarta 55166 Telp. (0274)563515';
  } elseif (preg_match('/^Sekretariat\s*:\s*/i', $kopAlamat)) {
      $kopAlamat = preg_replace('/^Sekretariat\s*:\s*/i', 'Sekretariat: ', $kopAlamat);
  } else {
      $kopAlamat = 'Sekretariat: '.ltrim($kopAlamat);
  }
@endphp
<!DOCTYPE html>
<html lang="id" class="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Generator Surat Resmi - {{ $namaUnitKegiatan }} {{ $namaUniversitas }}</title>

  <!-- Google Fonts: Poppins (Headings), Inter (Body/UI), & Amiri (Basmalah Arab) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet" />

  <!-- Material Symbols Outlined (Filled Variant — sama seperti Dashboard Sekretaris) -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500,1,0" rel="stylesheet" />

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- html2pdf.js untuk ekspor PDF langsung -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

  <!-- SheetJS (xlsx) untuk baca & unduh template Excel Lampiran & Senior -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

  <!-- JSZip untuk mengemas banyak surat ke dalam 1 file .ZIP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

  <!-- Tailwind Configuration sesuai Design System Dashboard Sekretaris UKM Taekwondo -->
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            poppins: ['Poppins', 'sans-serif'],
            inter: ['Inter', 'sans-serif'],
            sans: ['Inter', 'system-ui', 'sans-serif'],
            serifLetter: ['"Times New Roman"', 'Times', 'Georgia', 'serif'],
            arabic: ['Amiri', '"Traditional Arabic"', 'serif'],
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
            },
          },
          boxShadow: {
            card: '0 4px 20px -4px rgba(0, 0, 0, 0.03)',
            soft: '0 10px 40px -10px rgba(0, 0, 0, 0.05)',
            colored: '0 8px 20px -4px rgba(53, 84, 209, 0.30)',
            greenSoft: '0 8px 20px -4px rgba(22, 163, 74, 0.25)',
          },
        },
      },
    };
  </script>

  <style>
    /* Pengaturan dasar font dan animasi halus sesuai Dashboard Sekretaris */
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

    /* Dropdown select rapi dengan panah custom */
    select {
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      padding-right: 2.5rem !important;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 0.9rem center;
      background-size: 0.95rem;
      cursor: pointer;
    }

    /* ==================== DARK MODE THEME (SESUAI DASHBOARD SEKRETARIS) ==================== */
    html.dark body {
      background-color: #0F172A;
      color: #F8FAFC;
    }
    html.dark .ui-surface {
      background-color: #1E293B !important;
    }
    html.dark .ui-surface-soft {
      background-color: rgba(15, 23, 42, 0.72) !important;
      border-color: #334155 !important;
    }
    html.dark .ui-header {
      background-color: rgba(30, 41, 59, 0.92) !important;
      border-color: #334155 !important;
    }
    html.dark .ui-border {
      border-color: #334155 !important;
    }
    html.dark .ui-input {
      background-color: #0F172A !important;
      border-color: #334155 !important;
      color: #F8FAFC !important;
    }
    html.dark select.ui-input {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394A3B8' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
    }
    html.dark .ui-pill-inactive {
      background-color: #0F172A !important;
      color: #CBD5E1 !important;
      border-color: #334155 !important;
    }
    html.dark .ui-pill-inactive:hover {
      background-color: rgba(53, 84, 209, 0.22) !important;
      color: #818CF8 !important;
      border-color: rgba(99, 102, 241, 0.35) !important;
    }
    html.dark .ui-btn-secondary {
      background-color: #1E293B !important;
      border-color: #334155 !important;
      color: #E2E8F0 !important;
    }
    html.dark .ui-btn-secondary:hover {
      background-color: #334155 !important;
      border-color: #818CF8 !important;
      color: #FFFFFF !important;
    }
    html.dark ::-webkit-scrollbar-thumb {
      background: #475569;
    }

    /* ==================== STYLING KERTAS SURAT A4 (TETAP PUTIH DI DARK MODE) ==================== */
    .letter-paper {
      font-family: 'Times New Roman', Times, serif;
      color: #000000 !important;
      background-color: #ffffff !important;
      line-height: 1.42;
      box-sizing: border-box;
      transform-origin: top left;
    }

    /* Sorotan kuning untuk teks contoh yang belum diubah */
    .sample-highlight {
      background-color: #fef08a;
      border-radius: 3px;
      padding: 0 2px;
      transition: background-color 0.2s ease, outline 0.15s ease;
      cursor: text;
    }
    .sample-highlight:hover {
      background-color: #fde047;
    }
    .editable-field:focus {
      outline: 2px solid #3554D1;
      outline-offset: 1px;
      background-color: #EEF2FF;
      border-radius: 3px;
    }
    .clean-export .sample-highlight {
      background-color: transparent !important;
      padding: 0 !important;
    }

    /* Styling khusus cetak (A4 penuh, bersih tanpa bingkai luar) */
    @media print {
      @page {
        size: A4 portrait;
        margin: 0;
      }
      html,
      body {
        width: 210mm !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .no-print {
        display: none !important;
      }
      #app-outer,
      #app-grid-card,
      #print-wrapper,
      #paper-viewport,
      #paper-scale-container,
      #pages-stack {
        display: block !important;
        position: static !important;
        width: 100% !important;
        max-width: none !important;
        height: auto !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: transparent !important;
        overflow: visible !important;
        transform: none !important;
        gap: 0 !important;
        --tw-ring-shadow: 0 0 #0000 !important;
      }
      #letter-sheet,
      #lampiran-sheet {
        transform: none !important;
        width: 210mm !important;
        min-height: 296mm !important;
        padding: 11mm 16mm 10mm 16mm !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        margin: 0 !important;
      }
      #lampiran-sheet {
        page-break-before: always !important;
        break-before: page !important;
        min-height: 296mm !important;
      }
      #makrab-rundown-table thead {
        display: table-header-group;
      }
      #makrab-rundown-table tr {
        page-break-inside: avoid;
        break-inside: avoid;
      }
      #preview-ttd-1,
      #preview-ttd-2 {
        height: 64px !important;
      }
      #sig-block-default.sig-aktif > table {
        margin-top: 20px !important;
      }
      #sig-block-default.sig-aktif #preview-ttd-1,
      #sig-block-default.sig-aktif #preview-ttd-2 {
        height: 54px !important;
      }
      #preview-ttd-3 {
        height: 62px !important;
      }
      #preview-ttd3-block {
        margin-top: 14px !important;
      }
      .sample-highlight {
        background-color: transparent !important;
        padding: 0 !important;
      }
    }
    #sig-block-default.sig-aktif > table {
      margin-top: 20px;
    }
    #sig-block-default.sig-aktif #preview-ttd-1,
    #sig-block-default.sig-aktif #preview-ttd-2 {
      height: 64px;
    }
  </style>
</head>
<body class="min-h-screen bg-page text-gray-900 dark:text-slate-100 transition-colors duration-200 antialiased overflow-x-hidden selection:bg-brand-light selection:text-brand-blue">

  <!-- ==================== TOAST NOTIFICATION (GAYA DASHBOARD SEKRETARIS) ==================== -->
  <div id="toast" class="no-print fixed bottom-20 md:bottom-6 right-5 z-50 hidden items-center gap-2.5 rounded-2xl bg-gray-900 dark:bg-white px-4 py-3 text-xs sm:text-sm font-semibold text-white dark:text-gray-900 shadow-soft animate-fade-in">
    <span class="material-symbols-outlined text-[18px] text-status-hadirText">check_circle</span>
    <span id="toast-message">Berhasil!</span>
  </div>

  <!-- ==================== TOP HEADER BAR (GAYA DASHBOARD SEKRETARIS) ==================== -->
  <header class="no-print ui-header sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-card">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-3">
      <!-- Brand Logo & Title -->
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('sekretaris.index') }}" title="Kembali ke Dashboard" class="ui-btn-secondary inline-flex shrink-0 items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:border-brand-blue hover:text-brand-blue transition active:scale-95">
          <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          <span class="hidden sm:inline">Kembali ke Dashboard</span>
          <span class="sm:hidden">Kembali</span>
        </a>
        <div class="ml-1 sm:ml-2 w-10 h-10 sm:w-11 sm:h-11 shrink-0 flex items-center justify-center relative">
          @if ($logoUnitUrl)
            <img
              src="{{ $logoUnitUrl }}"
              alt="Logo UKM Taekwondo"
              class="w-10 h-10 sm:w-11 sm:h-11 object-contain drop-shadow-sm rounded-xl"
              onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
            />
          @endif
          <svg viewBox="0 0 200 200" class="{{ $logoUnitUrl ? 'hidden' : '' }} w-full h-full drop-shadow-sm" xmlns="http://www.w3.org/2000/svg" aria-label="Logo Taekwondo UAD">
            <defs>
              <path id="header-uad-arc" d="M 55 82 A 48 48 0 0 1 145 82" />
            </defs>
            <polygon points="100,8 188,74 154,188 46,188 12,74" fill="#65B741" />
            <polygon points="100,16 180,76 149,181 51,181 20,76" fill="#FFF200" stroke="#FFF200" stroke-width="1.5" />
            <polygon points="100,21 174,77 145,177 55,177 26,77" fill="#FFF200" stroke="#65B741" stroke-width="2" />
            <text fill="#111111" font-family="Arial, sans-serif" font-weight="800" font-size="11.5" letter-spacing="0.4">
              <textPath href="#header-uad-arc" startOffset="50%" text-anchor="middle">UNIVERSITAS AHMAD DAHLAN</textPath>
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
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <h1 class="font-poppins font-extrabold text-sm sm:text-base lg:text-lg text-gray-900 dark:text-white leading-tight truncate">UKM Taekwondo</h1>
            <span class="hidden sm:inline-flex shrink-0 items-center whitespace-nowrap px-2.5 py-0.5 rounded-full bg-brand-light dark:bg-brand-blue/25 text-brand-blue dark:text-indigo-300 text-[10px] font-bold uppercase tracking-wider">Generator Surat</span>
          </div>
          <p class="text-[11px] font-medium text-gray-400 truncate">Kesekretariatan — {{ $namaUniversitas }}</p>
        </div>
      </div>

      <!-- Tombol Kanan: Dark Mode & Reset -->
      <div class="flex items-center gap-2 shrink-0">
        <button
          type="button"
          id="themeToggle"
          title="Ganti Tema Terang/Gelap"
          class="ui-btn-secondary px-3 py-2 rounded-full bg-page border border-gray-200 text-gray-600 hover:border-brand-blue hover:text-brand-blue text-xs font-semibold flex items-center gap-1.5 transition active:scale-95"
        >
          <span id="theme-icon" class="material-symbols-outlined text-[18px]">dark_mode</span>
          <span id="theme-label" class="hidden sm:inline">Dark Mode</span>
        </button>

        <button
          type="button"
          id="btn-reset"
          title="Kembalikan ke contoh awal"
          class="px-3.5 py-2 rounded-full bg-status-alfaBg dark:bg-red-500/20 text-status-alfaText dark:text-red-400 hover:bg-status-alfaText hover:text-white text-xs font-bold flex items-center gap-1.5 transition active:scale-95"
        >
          <span class="material-symbols-outlined text-[18px]">restart_alt</span>
          <span class="hidden sm:inline">Reset</span>
        </button>
      </div>
    </div>
  </header>

  <!-- ==================== MAIN CONTAINER (RESPONSIF) ==================== -->
  <div id="app-outer" class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 pb-24 md:pb-8 animate-fade-in">
    <div id="app-grid-card" class="grid grid-cols-1 gap-5 md:grid-cols-12 md:items-start lg:gap-7">

      <!-- =========================================================
           KOLOM KIRI: FORMULIR INPUT DATA SURAT (CARD GAYA SEKRETARIS)
      ========================================================== -->
      <aside id="form-column" class="no-print ui-surface bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-card flex flex-col gap-6 md:col-span-5">

        <!-- Intro Header Form -->
        <div class="pb-4 border-b border-gray-100 ui-border">
          <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-brand-blue dark:text-indigo-400 mb-1">Pembuatan Surat Otomatis</p>
          <h2 class="font-poppins font-extrabold text-lg sm:text-xl text-gray-900 dark:text-white tracking-tight">Formulir Data Surat</h2>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Isi detail surat di bawah atau klik langsung teks pada pratinjau dokumen.</p>
        </div>

        <!-- SECTION 1: PILIH JENIS SURAT -->
        <section class="space-y-3">
          <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-xl bg-brand-light dark:bg-brand-blue/25 text-brand-blue dark:text-indigo-300 flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[16px]">description</span>
            </span>
            <h3 class="font-poppins font-bold text-xs uppercase tracking-wider text-gray-700 dark:text-slate-200">Pilih Jenis Surat</h3>
          </div>

          <!-- 4 Tab Jenis Surat -->
          <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
            <button type="button" data-letter-type="kejuaraan" class="letter-type-btn rounded-2xl px-2.5 py-2.5 text-center text-xs font-bold transition-all duration-200 bg-brand-blue text-white shadow-colored">
              Undangan Kejuaraan
            </button>
            <button type="button" data-letter-type="makrab" class="letter-type-btn ui-pill-inactive rounded-2xl px-2.5 py-2.5 text-center text-xs font-semibold transition-all duration-200 bg-page text-gray-600 hover:bg-brand-light hover:text-brand-blue">
              Undangan Makrab
            </button>
            <button type="button" data-letter-type="kongres" class="letter-type-btn ui-pill-inactive rounded-2xl px-2.5 py-2.5 text-center text-xs font-semibold transition-all duration-200 bg-page text-gray-600 hover:bg-brand-light hover:text-brand-blue">
              Undangan Kongres
            </button>
            <button type="button" data-letter-type="aktif" class="letter-type-btn ui-pill-inactive rounded-2xl px-2.5 py-2.5 text-center text-xs font-semibold transition-all duration-200 bg-page text-gray-600 hover:bg-brand-light hover:text-brand-blue">
              Surat Aktif
            </button>
          </div>

          <!-- Opsi Penerima Khusus Undangan Kejuaraan -->
          <div id="kejuaraan-recipient-box" class="ui-surface-soft space-y-2.5 rounded-2xl border border-gray-100 bg-page/80 p-3.5">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400">Ditujukan Kepada (Kejuaraan)</label>
            <div class="grid grid-cols-3 gap-2">
              <button type="button" data-recipient="danang" class="recipient-btn rounded-full px-3 py-2 text-center text-xs font-bold transition-all bg-brand-blue text-white shadow-colored">
                Pak Danang
              </button>
              <button type="button" data-recipient="gatot" class="recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Pak Gatot
              </button>
              <button type="button" data-recipient="hadi" class="recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Pak Hadi
              </button>
            </div>
          </div>

          <!-- Opsi Penerima Khusus Undangan Makrab, Ghasuku & Kongres -->
          <div id="makrab-recipient-box" class="ui-surface-soft hidden space-y-3 rounded-2xl border border-gray-100 bg-page/80 p-3.5">
            <label id="makrab-recipient-label" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400">Ditujukan Kepada (Makrab &amp; Ghasuku)</label>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
              <button type="button" data-makrab-recipient="gatot" class="makrab-recipient-btn rounded-full px-3 py-2 text-center text-xs font-bold transition-all bg-brand-blue text-white shadow-colored">
                Pak Gatot
              </button>
              <button type="button" data-makrab-recipient="danang" class="makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Pak Danang
              </button>
              <button type="button" data-makrab-recipient="hadi" class="makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Pak Hadi
              </button>
              <button type="button" data-makrab-recipient="kholid" class="makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Sabeum Kholid
              </button>
              <button type="button" data-makrab-recipient="belvi" class="makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Sabeum Belvi
              </button>
              <button type="button" data-makrab-recipient="fajri" class="makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Pak Fajri
              </button>
              <button type="button" data-makrab-recipient="senior" class="makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Senior
              </button>
            </div>

            <!-- Input Khusus Penerima Senior (Sapaan Saudara/Saudari + Nama atau Import Excel Massal) -->
            <div id="makrab-senior-fields" class="hidden space-y-3 border-t border-gray-200/80 ui-border pt-3">
              <!-- Switch Mode: Input Satuan vs Import Excel Banyak -->
              <div class="ui-surface grid grid-cols-2 gap-1.5 rounded-2xl bg-white p-1 border border-gray-100 ui-border">
                <button type="button" data-senior-mode="single" class="senior-mode-btn rounded-xl bg-brand-blue px-2.5 py-2 text-xs font-bold text-white shadow-colored transition-all">
                  Input Satuan
                </button>
                <button type="button" data-senior-mode="excel" class="senior-mode-btn rounded-xl px-2.5 py-2 text-xs font-semibold text-gray-500 dark:text-slate-400 transition-all hover:text-brand-blue">
                  Import Excel (Banyak)
                </button>
              </div>

              <!-- Panel Input Satuan -->
              <div id="senior-single-panel" class="grid grid-cols-1 gap-2.5 sm:grid-cols-12">
                <div class="sm:col-span-5">
                  <label for="f-makrab-senior-sapaan" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Sapaan</label>
                  <select id="f-makrab-senior-sapaan" class="ui-input w-full rounded-2xl border border-gray-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light transition">
                    <option value="Saudara">Saudara</option>
                    <option value="Saudari">Saudari</option>
                  </select>
                </div>
                <div class="sm:col-span-7">
                  <label for="f-makrab-senior-nama" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Nama Senior</label>
                  <input id="f-makrab-senior-nama" data-key="makrabSeniorNama" type="text" placeholder="Contoh: Rayyid Sajid Ramdana" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-3.5 py-2.5 text-xs text-gray-800 placeholder-gray-400 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light transition" />
                </div>
              </div>

              <!-- Panel Import Excel Massal (Nomor Surat, Sapaan, Nama) -->
              <div id="senior-excel-panel" class="hidden space-y-2.5">
                <div class="flex flex-wrap items-center gap-2">
                  <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-brand-blue hover:bg-brand-hover px-4 py-2 text-xs font-semibold text-white shadow-colored transition">
                    <span class="material-symbols-outlined text-[16px]">upload_file</span>
                    <span>Upload Excel / CSV</span>
                    <input type="file" id="input-senior-excel" accept=".xlsx,.xls,.csv" class="hidden" />
                  </label>

                  <button type="button" id="btn-download-senior-excel-sample" class="ui-btn-secondary inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:border-brand-blue hover:text-brand-blue transition">
                    <span class="material-symbols-outlined text-[16px] text-status-hadirText">table_view</span>
                    <span>Contoh Excel</span>
                  </button>
                </div>

                <p id="senior-excel-status" class="text-[11px] leading-relaxed text-gray-500 dark:text-slate-400">
                  Format 3 kolom: <strong>Nomor Surat</strong>, <strong>Sapaan</strong> (Saudara/Saudari), <strong>Nama</strong>.
                </p>

                <!-- Navigator & Ekspor Massal -->
                <div id="senior-batch-nav" class="ui-surface hidden space-y-3 rounded-2xl border border-brand-light bg-white p-3.5 shadow-card">
                  <div class="flex items-center justify-between gap-2">
                    <span id="senior-batch-counter" class="px-2.5 py-1 rounded-full bg-brand-light dark:bg-brand-blue/25 text-[11px] font-bold text-brand-blue dark:text-indigo-300">Data 1 dari 0</span>
                    <button type="button" id="btn-clear-senior-batch" class="text-[11px] font-bold text-status-alfaText hover:underline">Hapus daftar</button>
                  </div>

                  <div class="flex items-center gap-1.5">
                    <button type="button" id="btn-senior-prev" title="Sebelumnya" class="ui-btn-secondary flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-gray-200 bg-page text-gray-700 hover:border-brand-blue hover:text-brand-blue transition">
                      <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>
                    <select id="senior-batch-select" class="ui-input h-9 min-w-0 flex-1 rounded-xl border border-gray-200 bg-white pl-3 text-xs font-medium text-gray-800 outline-none focus:border-brand-blue"></select>
                    <button type="button" id="btn-senior-next" title="Berikutnya" class="ui-btn-secondary flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-gray-200 bg-page text-gray-700 hover:border-brand-blue hover:text-brand-blue transition">
                      <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </button>
                  </div>

                  <!-- Tombol Ekspor Massal -->
                  <div class="grid grid-cols-1 gap-2 pt-1 sm:grid-cols-2">
                    <button type="button" id="btn-batch-word-zip" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-brand-blue hover:bg-brand-hover px-3.5 py-2.5 text-xs font-semibold text-white shadow-colored transition">
                      <span class="material-symbols-outlined text-[16px]">folder_zip</span>
                      <span>Semua Word (.ZIP)</span>
                    </button>
                    <button type="button" id="btn-batch-word-merged" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-brand-light dark:bg-brand-blue/25 text-brand-blue dark:text-indigo-300 hover:bg-brand-blue hover:text-white px-3.5 py-2.5 text-xs font-bold transition">
                      <span class="material-symbols-outlined text-[16px]">article</span>
                      <span>1 Word Gabungan</span>
                    </button>
                    <button type="button" id="btn-batch-pdf-zip" class="ui-btn-secondary inline-flex items-center justify-center gap-1.5 rounded-full border border-gray-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-gray-700 hover:border-brand-blue hover:text-brand-blue transition sm:col-span-2">
                      <span class="material-symbols-outlined text-[16px] text-status-alfaText">picture_as_pdf</span>
                      <span id="btn-batch-pdf-label">Unduh Semua PDF (.ZIP)</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- SECTION 2: DATA SURAT -->
        <section class="space-y-3.5 border-t border-gray-100 ui-border pt-5">
          <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-xl bg-status-hadirBg dark:bg-green-500/20 text-status-hadirText dark:text-green-400 flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[16px]">tag</span>
            </span>
            <h3 class="font-poppins font-bold text-xs uppercase tracking-wider text-gray-700 dark:text-slate-200">Data Surat</h3>
          </div>

          <div>
            <label for="f-nomor" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Nomor Surat</label>
            <input id="f-nomor" data-key="nomor" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
          </div>

          <div id="wrap-tgl-undangan" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
              <label for="f-tgl-hijri" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Tanggal Hijriah</label>
              <input id="f-tgl-hijri" data-key="tglHijri" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
            <div>
              <label for="f-tgl-masehi" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Tanggal Masehi</label>
              <input id="f-tgl-masehi" data-key="tglMasehi" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
          </div>

          <div id="wrap-tgl-aktif" class="hidden">
            <label for="f-aktif-tgl" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Tanggal Surat</label>
            <input id="f-aktif-tgl" data-key="aktifTanggal" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
          </div>
        </section>

        <!-- SECTION 3A: FORM UNDANGAN KEJUARAAN -->
        <section id="form-kejuaraan" class="space-y-3.5 border-t border-gray-100 ui-border pt-5">
          <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-xl bg-status-izinBg dark:bg-blue-500/20 text-status-izinText dark:text-blue-400 flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[16px]">emoji_events</span>
            </span>
            <h3 class="font-poppins font-bold text-xs uppercase tracking-wider text-gray-700 dark:text-slate-200">Detail Kejuaraan</h3>
          </div>

          <div>
            <label for="f-nama-acara" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Nama Kejuaraan</label>
            <input id="f-nama-acara" data-key="namaAcara" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
          </div>

          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
              <label for="f-hari-acara" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Hari</label>
              <input id="f-hari-acara" data-key="hariAcara" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
            <div>
              <label for="f-tgl-acara" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Tanggal Pelaksanaan</label>
              <input id="f-tgl-acara" data-key="tglAcara" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
          </div>

          <div>
            <label for="f-tempat-acara" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Tempat Kejuaraan</label>
            <input id="f-tempat-acara" data-key="tempatAcara" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
          </div>
        </section>

        <!-- SECTION 3B: FORM UNDANGAN MAKRAB -->
        <section id="form-makrab" class="hidden space-y-3.5 border-t border-gray-100 ui-border pt-5">
          <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-xl bg-status-sakitBg dark:bg-yellow-500/20 text-status-sakitText dark:text-yellow-400 flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[16px]">groups</span>
            </span>
            <h3 id="makrab-form-title" class="font-poppins font-bold text-xs uppercase tracking-wider text-gray-700 dark:text-slate-200">Detail Undangan Makrab &amp; Ghasuku</h3>
          </div>

          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
              <label for="f-makrab-lamp" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Lampiran</label>
              <input id="f-makrab-lamp" data-key="makrabLamp" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
            <div>
              <label for="f-makrab-perihal" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Perihal</label>
              <input id="f-makrab-perihal" data-key="makrabPerihal" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
          </div>

          <div>
            <label for="f-makrab-acara" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Nama Kegiatan</label>
            <input id="f-makrab-acara" data-key="makrabAcara" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
          </div>

          <div>
            <label for="f-makrab-haritgl" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Hari / Tanggal</label>
            <input id="f-makrab-haritgl" data-key="makrabHariTgl" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
          </div>

          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
              <label for="f-makrab-waktu" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Waktu</label>
              <input id="f-makrab-waktu" data-key="makrabWaktu" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
            <div>
              <label for="f-makrab-tempat" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Tempat</label>
              <input id="f-makrab-tempat" data-key="makrabTempat" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
          </div>

          <label class="ui-surface-soft flex cursor-pointer items-center justify-between rounded-2xl border border-gray-100 bg-page/80 px-4 py-3 text-xs font-semibold text-gray-700 dark:text-slate-200">
            <span class="flex items-center gap-2">
              <span class="material-symbols-outlined text-[18px] text-brand-blue dark:text-indigo-400">attach_file</span>
              <span>Sertakan Lampiran I (Susunan Kegiatan)</span>
            </span>
            <input id="toggle-makrab-lampiran" type="checkbox" class="h-4 w-4 rounded accent-[#3554D1]" />
          </label>

          <!-- Opsi Sumber Data Lampiran -->
          <div id="makrab-lampiran-options" class="ui-surface-soft hidden space-y-3 rounded-2xl border border-gray-100 bg-page/80 p-3.5">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-400">Sumber Data Lampiran I (Lembar 2 dst.)</label>
            <div class="grid grid-cols-2 gap-2">
              <button type="button" data-lampiran-source="template" class="lampiran-source-btn rounded-full px-3 py-2 text-center text-xs font-bold transition-all bg-brand-blue text-white shadow-colored">
                Template Bawaan
              </button>
              <button type="button" data-lampiran-source="excel" class="lampiran-source-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue">
                Import Excel
              </button>
            </div>

            <!-- Panel Upload Excel -->
            <div id="makrab-excel-panel" class="hidden space-y-2.5 pt-1">
              <div class="flex flex-wrap items-center gap-2">
                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-brand-blue hover:bg-brand-hover px-4 py-2 text-xs font-semibold text-white shadow-colored transition">
                  <span class="material-symbols-outlined text-[16px]">upload_file</span>
                  <span>Upload Excel / CSV</span>
                  <input type="file" id="input-lampiran-excel" accept=".xlsx,.xls,.csv" class="hidden" />
                </label>

                <button type="button" id="btn-download-excel-sample" class="ui-btn-secondary inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:border-brand-blue hover:text-brand-blue transition">
                  <span class="material-symbols-outlined text-[16px] text-status-hadirText">table_view</span>
                  <span>Contoh Excel</span>
                </button>
              </div>

              <p id="excel-status-text" class="text-[11px] leading-relaxed text-gray-500 dark:text-slate-400">
                Format 3 kolom: <strong>Hari/Tanggal</strong>, <strong>Waktu</strong>, <strong>Kegiatan</strong>. Tanggal yang sama/kosong otomatis digabung.
              </p>
            </div>
          </div>
        </section>

        <!-- SECTION 3C: FORM SURAT KETERANGAN AKTIF -->
        <section id="form-aktif" class="hidden space-y-3.5 border-t border-gray-100 ui-border pt-5">
          <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-xl bg-status-izinBg dark:bg-blue-500/20 text-status-izinText dark:text-blue-400 flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[16px]">badge</span>
            </span>
            <h3 class="font-poppins font-bold text-xs uppercase tracking-wider text-gray-700 dark:text-slate-200">Data Mahasiswa</h3>
          </div>

          <div>
            <label for="f-aktif-nama" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Nama Mahasiswa</label>
            <div id="aktif-nama-autocomplete" class="relative">
              <input id="f-aktif-nama" data-key="aktifNama" type="text" autocomplete="off" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              <div id="aktif-nama-dropdown" class="hidden absolute left-0 right-0 top-full z-40 mt-2 max-h-64 overflow-y-auto rounded-2xl border border-gray-100 bg-white p-1.5 shadow-soft dark:border-slate-700 dark:bg-slate-800">
                <div id="aktif-nama-options"></div>
                <div id="aktif-nama-empty" class="hidden px-3 py-2 text-xs text-gray-500 dark:text-slate-400">Data mahasiswa tidak ditemukan.</div>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
              <label for="f-aktif-nim" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">NIM</label>
              <input id="f-aktif-nim" data-key="aktifNim" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
            <div>
              <label for="f-aktif-prodi" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Program Studi</label>
              <input id="f-aktif-prodi" data-key="aktifProdi" type="text" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
            </div>
          </div>

          <div>
            <label for="f-aktif-keperluan" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400">Keperluan / Keterangan (Opsional)</label>
            <textarea id="f-aktif-keperluan" data-key="aktifKeperluan" rows="3" class="form-input ui-input w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-brand-light"></textarea>
          </div>
        </section>

        <!-- SECTION 4: PENANDA TANGAN (OPSIONAL / LIPAT) -->
        <details class="ui-surface-soft group rounded-2xl border border-gray-100 bg-page/80 p-4">
          <summary class="flex cursor-pointer list-none items-center justify-between text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 select-none group-open:text-brand-blue dark:group-open:text-indigo-300">
            <span class="flex items-center gap-2">
              <span class="material-symbols-outlined text-[18px] text-brand-blue dark:text-indigo-400">draw</span>
              <span>Penanda Tangan &amp; Upload TTD</span>
            </span>
            <span class="material-symbols-outlined text-[18px] text-gray-400 transition-transform group-open:rotate-180">expand_more</span>
          </summary>

          <div class="mt-4 space-y-3.5">
            <!-- Penanda Tangan 1 (Kiri) -->
            <div class="ui-surface space-y-2.5 rounded-2xl border border-gray-100 ui-border bg-white p-3.5 shadow-card">
              <div class="flex items-center justify-between gap-2">
                <span class="font-poppins text-xs font-bold text-gray-800 dark:text-slate-100">1. Ketua UKM</span>
                <div class="flex items-center gap-2">
                  <label class="cursor-pointer rounded-full bg-brand-light dark:bg-brand-blue/25 px-3 py-1 text-[11px] font-bold text-brand-blue dark:text-indigo-300 hover:bg-brand-blue hover:text-white transition">
                    Upload TTD
                    <input type="file" id="input-ttd-1" accept="image/png,image/jpeg,image/webp" class="hidden" />
                  </label>
                  <button type="button" id="clear-ttd-1" class="hidden text-[11px] font-bold text-status-alfaText hover:underline">Hapus</button>
                </div>
              </div>
              <input data-key="ttd1Jabatan" type="text" placeholder="Jabatan" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <input data-key="ttd1Nama" type="text" placeholder="Nama lengkap" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                <input data-key="ttd1Nim" type="text" placeholder="NIM / NIP" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              </div>
            </div>

            <!-- Penanda Tangan 2 (Kanan) -->
            <div class="ui-surface space-y-2.5 rounded-2xl border border-gray-100 ui-border bg-white p-3.5 shadow-card">
              <div class="flex items-center justify-between gap-2">
                <span class="font-poppins text-xs font-bold text-gray-800 dark:text-slate-100">2. Sekretaris UKM</span>
                <div class="flex items-center gap-2">
                  <label class="cursor-pointer rounded-full bg-brand-light dark:bg-brand-blue/25 px-3 py-1 text-[11px] font-bold text-brand-blue dark:text-indigo-300 hover:bg-brand-blue hover:text-white transition">
                    Upload TTD/Stempel
                    <input type="file" id="input-ttd-2" accept="image/png,image/jpeg,image/webp" class="hidden" />
                  </label>
                  <button type="button" id="clear-ttd-2" class="hidden text-[11px] font-bold text-status-alfaText hover:underline">Hapus</button>
                </div>
              </div>
              <input data-key="ttd2Jabatan" type="text" placeholder="Jabatan" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <input data-key="ttd2Nama" type="text" placeholder="Nama lengkap" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                <input data-key="ttd2Nim" type="text" placeholder="NIM / NIP" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              </div>
            </div>

            <!-- Penanda Tangan 3 (Tengah Bawah — Khusus Kejuaraan) -->
            <div id="ttd3-form-card" class="ui-surface space-y-2.5 rounded-2xl border border-gray-100 ui-border bg-white p-3.5 shadow-card">
              <div class="flex items-center justify-between gap-2">
                <span class="font-poppins text-xs font-bold text-gray-800 dark:text-slate-100">3. Manager Team</span>
                <div class="flex items-center gap-2">
                  <label class="cursor-pointer rounded-full bg-brand-light dark:bg-brand-blue/25 px-3 py-1 text-[11px] font-bold text-brand-blue dark:text-indigo-300 hover:bg-brand-blue hover:text-white transition">
                    Upload TTD
                    <input type="file" id="input-ttd-3" accept="image/png,image/jpeg,image/webp" class="hidden" />
                  </label>
                  <button type="button" id="clear-ttd-3" class="hidden text-[11px] font-bold text-status-alfaText hover:underline">Hapus</button>
                </div>
              </div>
              <input data-key="ttd3Jabatan" type="text" placeholder="Jabatan (mis. Manager Team)" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <input data-key="ttd3Nama" type="text" placeholder="Nama lengkap" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                <input data-key="ttd3Nim" type="text" placeholder="NIM / NIP (opsional)" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
              </div>
            </div>

            <!-- Penanda Tangan Panitia Makrab -->
            <div id="makrab-ttd-form-wrap" class="hidden space-y-3">
              <div class="ui-surface space-y-2.5 rounded-2xl border border-gray-100 ui-border bg-white p-3.5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-poppins text-xs font-bold text-gray-800 dark:text-slate-100">Panitia 1: Ketua Pelaksana</span>
                  <div class="flex items-center gap-2">
                    <label class="cursor-pointer rounded-full bg-brand-light dark:bg-brand-blue/25 px-3 py-1 text-[11px] font-bold text-brand-blue dark:text-indigo-300 hover:bg-brand-blue hover:text-white transition">
                      Upload TTD
                      <input type="file" id="input-ttd-makrab-1" accept="image/png,image/jpeg,image/webp" class="hidden" />
                    </label>
                    <button type="button" id="clear-ttd-makrab-1" class="hidden text-[11px] font-bold text-status-alfaText hover:underline">Hapus</button>
                  </div>
                </div>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                  <input data-key="makrabKetuaNama" type="text" placeholder="Nama Ketua Pelaksana" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                  <input data-key="makrabKetuaNim" type="text" placeholder="NIM" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                </div>
              </div>

              <div class="ui-surface space-y-2.5 rounded-2xl border border-gray-100 ui-border bg-white p-3.5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-poppins text-xs font-bold text-gray-800 dark:text-slate-100">Panitia 2: Sekretaris Pelaksana</span>
                  <div class="flex items-center gap-2">
                    <label class="cursor-pointer rounded-full bg-brand-light dark:bg-brand-blue/25 px-3 py-1 text-[11px] font-bold text-brand-blue dark:text-indigo-300 hover:bg-brand-blue hover:text-white transition">
                      Upload TTD/Stempel
                      <input type="file" id="input-ttd-makrab-2" accept="image/png,image/jpeg,image/webp" class="hidden" />
                    </label>
                    <button type="button" id="clear-ttd-makrab-2" class="hidden text-[11px] font-bold text-status-alfaText hover:underline">Hapus</button>
                  </div>
                </div>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                  <input data-key="makrabSekreNama" type="text" placeholder="Nama Sekretaris Pelaksana" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                  <input data-key="makrabSekreNim" type="text" placeholder="NIM" class="form-input ui-input w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-light" />
                </div>
              </div>
              <p class="text-[11px] text-gray-400">Bagian <strong>Mengetahui, Ketua UKM Tae Kwon Do</strong> otomatis mengambil data dari <strong>1. Ketua UKM</strong> di atas.</p>
            </div>
          </div>
        </details>

        <!-- Tombol Cepat ke Pratinjau khusus HP -->
        <button type="button" id="mobile-goto-preview-btn" class="flex min-h-[46px] w-full items-center justify-center gap-2 rounded-full bg-brand-blue hover:bg-brand-hover px-5 py-3 text-sm font-semibold text-white shadow-colored transition active:scale-[0.99] md:hidden">
          <span>Lihat Pratinjau &amp; Unduh</span>
          <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </button>
      </aside>

      <!-- =========================================================
           KOLOM KANAN: PRATINJAU LANGSUNG & TOMBOL EKSPOR
      ========================================================== -->
      <main id="print-wrapper" class="hidden flex-col gap-4 md:col-span-7 md:sticky md:top-[76px] md:flex">

        <!-- Toolbar Pratinjau & Aksi Ekspor (Card Gaya Dashboard Sekretaris) -->
        <div class="no-print ui-surface bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-card space-y-4">
          <div class="flex flex-wrap items-start sm:items-center justify-between gap-2.5">
            <div>
              <h2 class="font-poppins font-bold text-base text-gray-900 dark:text-white">Pratinjau Dokumen A4</h2>
              <p class="mt-0.5 text-xs text-gray-500 dark:text-slate-400">
                Bagian <span class="rounded-md bg-yellow-200 px-1.5 py-0.5 font-semibold text-gray-900">kuning</span> masih contoh. Klik teks di kertas untuk edit langsung.
              </p>
            </div>

            <label class="ui-surface-soft inline-flex cursor-pointer items-center gap-2 rounded-full bg-page px-3.5 py-1.5 text-xs font-semibold text-gray-600 dark:text-slate-300 border border-gray-100">
              <input id="toggle-highlight" type="checkbox" checked class="h-3.5 w-3.5 rounded accent-[#3554D1]" />
              <span>Sorot contoh</span>
            </label>
          </div>

          <!-- Tombol Aksi Ekspor (Pill Buttons Gaya Dashboard Sekretaris) -->
          <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-2.5">
            <button
              type="button"
              id="btn-download-word"
              class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-full bg-brand-blue hover:bg-brand-hover px-4 sm:px-5 text-xs sm:text-sm font-semibold text-white shadow-colored transition active:scale-[0.98]"
            >
              <span class="material-symbols-outlined text-[18px]">description</span>
              <span>Unduh Word</span>
            </button>

            <button
              type="button"
              id="btn-download-pdf"
              class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-full bg-status-hadirText hover:bg-green-700 px-4 sm:px-5 text-xs sm:text-sm font-semibold text-white shadow-greenSoft transition active:scale-[0.98]"
            >
              <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
              <span>Unduh PDF</span>
            </button>

            <button
              type="button"
              id="btn-copy-text"
              class="ui-btn-secondary inline-flex min-h-[42px] items-center justify-center gap-2 rounded-full border border-gray-200 bg-white px-4 text-xs sm:text-sm font-semibold text-gray-700 hover:border-brand-blue hover:text-brand-blue transition active:scale-[0.98]"
            >
              <span class="material-symbols-outlined text-[18px]">content_copy</span>
              <span>Salin Teks</span>
            </button>

            <button
              type="button"
              id="btn-print"
              class="ui-btn-secondary inline-flex min-h-[42px] items-center justify-center gap-2 rounded-full border border-gray-200 bg-white px-4 text-xs sm:text-sm font-semibold text-gray-700 hover:border-brand-blue hover:text-brand-blue transition active:scale-[0.98]"
            >
              <span class="material-symbols-outlined text-[18px]">print</span>
              <span>Cetak</span>
            </button>
          </div>
        </div>

        <!-- Container Responsif untuk Kertas Surat -->
        <div id="paper-viewport" class="ui-surface-soft w-full overflow-hidden rounded-2xl sm:rounded-3xl border border-gray-200/70 bg-white/60 p-2.5 sm:p-4 shadow-card">
          <div id="paper-scale-container" class="mx-auto overflow-hidden">
            <div id="pages-stack" class="flex w-[794px] origin-top-left flex-col gap-6">

            <!-- =====================================================
                 LEMBAR 1: DOKUMEN KERTAS SURAT (A4: 794px x 1120px)
            ====================================================== -->
            <div id="letter-sheet" class="letter-paper relative overflow-hidden w-[794px] min-h-[1120px] rounded-xl px-[64px] py-[36px] text-[15px] shadow-soft ring-1 ring-gray-900/5">
              <!-- Watermark Logo UKM (Tampil di Semua Jenis Surat) -->
              <div id="aktif-watermark" class="pointer-events-none absolute inset-x-0 top-[290px] z-0 flex items-center justify-center opacity-[0.22]">
                <div id="aktif-watermark-inner" class="flex h-[540px] w-[540px] items-center justify-center"></div>
              </div>

              <div class="relative z-10">
              <!-- KOP SURAT (Disalin otomatis ke semua lembar) -->
              <div id="main-kop-block">
              <table class="w-full border-collapse">
                <tr>
                  <!-- Logo Kiri (UKM Tae Kwon Do) -->
                  <td class="w-[104px] align-middle text-left">
                    <div id="preview-logo-left" class="flex h-[96px] w-[96px] items-center justify-center">
                      @if ($logoUnitUrl)
                        <img src="{{ $logoUnitUrl }}" alt="Logo {{ $namaUnitKegiatan }}" style="max-height:94px;max-width:94px;object-fit:contain;" />
                      @else
                        <!-- Default Inline SVG Logo UKM Tae Kwon Do UAD -->
                        <svg viewBox="0 0 200 200" class="h-[94px] w-[94px]" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                          <path id="tkdTopArc" d="M 55,96 A 50,50 0 0,1 145,96" />
                        </defs>
                        <polygon points="100,10 186,74 153,184 47,184 14,74" fill="#6cc036" stroke="#539e25" stroke-width="2"/>
                        <polygon points="100,20 176,77 146,175 54,175 24,77" fill="#fff200" stroke="#6cc036" stroke-width="2.5"/>
                        <polygon points="100,25 170,79 142,171 58,171 30,79" fill="none" stroke="#6cc036" stroke-width="1.5"/>
                        <text font-family="Arial, sans-serif" font-weight="800" font-size="11.2" fill="#111111" letter-spacing="0.4">
                          <textPath href="#tkdTopArc" startOffset="50%" text-anchor="middle">UNIVERSITAS AHMAD DAHLAN</textPath>
                        </text>
                        <polygon points="100,45 103.5,54 113,54 105.5,59.5 108.5,68.5 100,63 91.5,68.5 94.5,59.5 87,54 96.5,54" fill="#ffffff"/>
                        <path d="M92,62 C85,68 78,86 68,99 C64,90 56,88 51,95 C47,91 41,94 42,102 C43,108 49,108 49,116 C49,128 57,132 61,128 L59,138 L64,136 L67,162 L61,169 C66,170 72,167 74,163 L73,115 C81,98 86,80 92,66 Z" fill="#171717"/>
                        <path d="M108,62 C115,68 122,86 132,99 C136,90 144,88 149,95 C153,91 159,94 158,102 C157,108 151,108 151,116 C151,128 143,132 139,128 L141,138 L136,136 L133,162 L139,169 C134,170 128,167 126,163 L127,115 C119,98 114,80 108,66 Z" fill="#171717"/>
                        <g fill="#f1c5a4" stroke="#6b4423" stroke-width="1.4" stroke-linejoin="round">
                          <rect x="83" y="96" width="34" height="23" rx="7"/>
                          <line x1="91" y1="103" x2="91" y2="117"/>
                          <line x1="99" y1="102" x2="99" y2="117"/>
                          <line x1="107" y1="103" x2="107" y2="117"/>
                          <path d="M99,115 L115,115 C118,115 118,122 111,122 L99,122 Z"/>
                        </g>
                        <text x="100" y="149" text-anchor="middle" font-family="Georgia, serif" font-style="italic" font-weight="900" font-size="16" fill="#1e2278">UAD</text>
                        <text x="100" y="167" text-anchor="middle" font-family="Impact, Arial Black, sans-serif" font-weight="900" font-size="17" fill="#e11d1d" letter-spacing="0.8">TAE KWON DO</text>
                      </svg>
                      @endif
                    </div>
                  </td>

                  <!-- Teks Tengah Kop (PATEN) -->
                  <td class="px-2 text-center align-middle leading-[1.15]">
                    <div class="text-[19px] font-bold tracking-[0.02em] text-black uppercase">UNIT KEGIATAN MAHASISWA</div>
                    <div class="text-[28px] font-bold tracking-[0.04em] text-[#e11d1d] uppercase">{{ strtoupper($namaUnitKegiatan) }}</div>
                    <div class="text-[14.5px] font-normal tracking-[0.01em] text-black uppercase">{{ $kopUniversitas }}</div>
                    <div class="text-[11.5px] italic text-black">{{ $kopAlamat }}</div>
                  </td>

                  <!-- Logo Kanan (Universitas Ahmad Dahlan) -->
                  <td class="w-[104px] align-middle text-right">
                    <div id="preview-logo-right" class="ml-auto flex h-[96px] w-[96px] items-center justify-center">
                      @if ($logoUniversitasUrl)
                        <img src="{{ $logoUniversitasUrl }}" alt="Logo {{ $namaUniversitas }}" style="max-height:94px;max-width:94px;object-fit:contain;" />
                      @else
                        <!-- Default Inline SVG Logo Resmi UAD -->
                        <svg viewBox="0 0 200 200" class="h-[94px] w-[94px]" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                          <path id="uadOuterArc" d="M 32,126 A 74,74 0 1,1 168,126" />
                        </defs>
                        <circle cx="100" cy="100" r="96" fill="#ffffff" stroke="#facc15" stroke-width="4.5"/>
                        <text font-family="Arial, sans-serif" font-weight="800" font-size="18.5" fill="#003d6b" letter-spacing="0.6">
                          <textPath href="#uadOuterArc" startOffset="50%" text-anchor="middle">UNIVERSITAS AHMAD DAHLAN</textPath>
                        </text>
                        <circle cx="100" cy="100" r="68" fill="#004777" stroke="#facc15" stroke-width="3"/>
                        <g stroke="#ffd100" stroke-width="3.2" stroke-linecap="round">
                          <line x1="100" y1="36" x2="100" y2="164"/>
                          <line x1="36" y1="100" x2="164" y2="100"/>
                          <line x1="55" y1="55" x2="145" y2="145"/>
                          <line x1="145" y1="55" x2="55" y2="145"/>
                          <line x1="75" y1="41" x2="125" y2="159"/>
                          <line x1="125" y1="41" x2="75" y2="159"/>
                          <line x1="41" y1="75" x2="159" y2="125"/>
                          <line x1="159" y1="75" x2="41" y2="125"/>
                        </g>
                        <circle cx="100" cy="100" r="38" fill="#004777"/>
                        <text x="100" y="79" text-anchor="middle" font-family="Amiri, serif" font-size="11" fill="#ffffff">وَقُلْ رَبِّ زِدْنِي عِلْمًا</text>
                        <circle cx="100" cy="100" r="17" fill="#ffd100"/>
                        <text x="100" y="105" text-anchor="middle" font-family="Amiri, serif" font-weight="700" font-size="15" fill="#111111">محمد</text>
                        <path d="M76,120 Q88,114 99,122 L99,132 Q88,126 76,130 Z" fill="#ffffff" stroke="#111111" stroke-width="1"/>
                        <path d="M124,120 Q112,114 101,122 L101,132 Q112,126 124,130 Z" fill="#ffffff" stroke="#111111" stroke-width="1"/>
                        <path d="M40,145 Q60,168 82,170 L78,179 Q55,175 34,152 Z" fill="#004777" stroke="#facc15" stroke-width="1.5"/>
                        <path d="M160,145 Q140,168 118,170 L122,179 Q145,175 166,152 Z" fill="#004777" stroke="#facc15" stroke-width="1.5"/>
                        <text x="100" y="182" text-anchor="middle" font-family="Georgia, serif" font-weight="900" font-size="13" fill="#003d6b">UAD</text>
                        <text x="100" y="191" text-anchor="middle" font-family="Arial, sans-serif" font-weight="700" font-size="7" fill="#003d6b">1960</text>
                      </svg>
                      @endif
                    </div>
                  </td>
                </tr>
              </table>

              <!-- Garis Pembatas Kop (Sama untuk Semua Jenis Surat, tajam di layar, cetak, & PDF) -->
              <div id="kop-divider" class="mt-2">
                <div class="border-t-[2.5px] border-black"></div>
                <div class="mt-[2px] border-t-[1px] border-black"></div>
              </div>
              </div>

              <!-- Kaligrafi Basmalah -->
              <div id="preview-basmalah" class="mt-1.5 mb-2 flex items-center justify-center text-center font-arabic text-[23px] leading-none tracking-wide text-black">
                بِسْـــــــــــــــمِ اللَّهِ الرَّحْمَٰنِ الرَّحِـــــــــــــــيْمِ
              </div>

              <!-- ===================================================
                   BODY 1: UNDANGAN KEJUARAAN
              ==================================================== -->
              <div id="body-kejuaraan">
                <table class="mt-1 w-full border-collapse text-[14.5px]">
                  <tr>
                    <td class="w-[58%] align-top">
                      <table class="border-collapse">
                        <tr>
                          <td class="w-[56px] py-[1px] align-top">Nomor</td>
                          <td class="w-[12px] py-[1px] align-top">:</td>
                          <td class="py-[1px] align-top">
                            <span contenteditable="true" data-preview="nomor" class="editable-field sample-highlight">383/E/SEKRE/TKD/XII/2026</span>
                          </td>
                        </tr>
                        <tr>
                          <td class="py-[1px] align-top">Lamp.</td>
                          <td class="py-[1px] align-top">:</td>
                          <td class="py-[1px] align-top">-</td>
                        </tr>
                        <tr>
                          <td class="py-[1px] align-top">Hal</td>
                          <td class="py-[1px] align-top">:</td>
                          <td class="py-[1px] align-top font-bold">Surat Undangan</td>
                        </tr>
                      </table>
                    </td>
                    <td class="w-[42%] text-right align-top">
                      <div>
                        Yogyakarta,
                        <span contenteditable="true" data-preview="tglHijri" class="editable-field sample-highlight underline decoration-black underline-offset-2">9 Rajab 1448 H</span>
                      </div>
                      <div class="leading-tight -mt-0.5">
                        <span contenteditable="true" data-preview="tglMasehi" class="editable-field sample-highlight">18 Desember 2026 M</span>
                      </div>
                    </td>
                  </tr>
                </table>

                <div class="mt-7 text-[14.5px] leading-[1.45]">
                  <div>Yth. <strong id="kj-tujuan-line1">Biro Kemahasiswaan dan Alumni</strong></div>
                  <div><strong id="kj-tujuan-line2">Universitas Ahmad Dahlan</strong></div>
                  <div id="kj-tujuan-line3-wrap" class="hidden"><strong id="kj-tujuan-line3"></strong></div>
                  <div>di Tempat</div>
                </div>

                <div class="mt-5 text-[14.5px] italic">Assalamu’alaikum Wr.Wb.</div>

                <p class="mt-3 text-justify indent-[42px] text-[14.5px] leading-[1.48]">
                  Sehubungan dengan akan diselenggarakannya
                  <strong>“<span contenteditable="true" data-preview="namaAcara" class="editable-field sample-highlight uppercase">KEJUARAAN TAEKWONDO ADIWIRA CHAMPIONSHIP 2026</span>”</strong>
                  pada:
                </p>

                <table class="mt-2.5 ml-[46px] border-collapse text-[14.5px]">
                  <tr>
                    <td class="w-[88px] py-[2px] align-top">Hari</td>
                    <td class="w-[16px] py-[2px] align-top">:</td>
                    <td class="py-[2px] align-top"><span contenteditable="true" data-preview="hariAcara" class="editable-field sample-highlight">Senin - Selasa</span></td>
                  </tr>
                  <tr>
                    <td class="py-[2px] align-top">Tanggal</td>
                    <td class="py-[2px] align-top">:</td>
                    <td class="py-[2px] align-top"><span contenteditable="true" data-preview="tglAcara" class="editable-field sample-highlight">21 – 22 Desember 2026</span></td>
                  </tr>
                  <tr>
                    <td class="py-[2px] align-top">Tempat</td>
                    <td class="py-[2px] align-top">:</td>
                    <td class="py-[2px] align-top"><span contenteditable="true" data-preview="tempatAcara" class="editable-field sample-highlight">GOR Amongraga Yogyakarta</span></td>
                  </tr>
                </table>

                <div id="kj-isi-danang">
                  <p class="mt-4 text-justify text-[14.5px] leading-[1.48]">
                    Dengan ini kami mengundang <strong>Bapak beserta 2 Staff Bimawa</strong> untuk dapat mendampingi kami dalam <em>event</em> ini:
                  </p>
                  <table class="mt-2 ml-[46px] border-collapse text-[14.5px] leading-[1.48]">
                    <tr>
                      <td class="w-[88px] py-[1px] align-top">Nama</td>
                      <td class="w-[16px] py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top">Danang Sukantar, M.Pd.</td>
                    </tr>
                    <tr>
                      <td class="py-[1px] align-top">Jabatan</td>
                      <td class="py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top">Kepala Bidang Pembinaan Organisasi Kemahasiswaan dan Prestasi Mahasiswa</td>
                    </tr>
                  </table>
                  <p class="mt-4 text-justify indent-[42px] text-[14.5px] leading-[1.48]">
                    Demikian surat undangan ini kami sampaikan, atas perhatian dan dukungannya kami ucapkan terima kasih.
                  </p>
                </div>

                <div id="kj-isi-single" class="hidden">
                  <p class="mt-4 text-justify text-[14.5px] leading-[1.48]">
                    Dengan ini kami mengundang <strong>Bapak</strong> untuk dapat mendampingi kami dalam <em>event</em> ini.
                    Demikian surat undangan ini kami sampaikan, atas perhatian dan dukungannya kami ucapkan terima kasih.
                  </p>
                </div>

                <div class="mt-1 text-[14.5px] italic">Wassalamu’alaikum Wr.Wb.</div>
              </div>

              <!-- ===================================================
                   BODY 2: UNDANGAN MAKRAB & GHASUKU
              ==================================================== -->
              <div id="body-makrab" class="hidden">
                <table class="mt-1 w-full border-collapse text-[14.5px]">
                  <tr>
                    <td class="w-[58%] align-top">
                      <table class="border-collapse">
                        <tr>
                          <td class="w-[62px] py-[1px] align-top">Nomor</td>
                          <td class="w-[12px] py-[1px] align-top">:</td>
                          <td class="py-[1px] align-top">
                            <span contenteditable="true" data-preview="nomor" class="editable-field sample-highlight">251/E/HUMED/TKD/XI/2026</span>
                          </td>
                        </tr>
                        <tr>
                          <td class="py-[1px] align-top">Lamp.</td>
                          <td class="py-[1px] align-top">:</td>
                          <td class="py-[1px] align-top">
                            <span contenteditable="true" data-preview="makrabLamp" class="editable-field sample-highlight">1 Lembar</span>
                          </td>
                        </tr>
                        <tr>
                          <td class="py-[1px] align-top">Perihal</td>
                          <td class="py-[1px] align-top">:</td>
                          <td class="py-[1px] align-top">
                            <span contenteditable="true" data-preview="makrabPerihal" class="editable-field sample-highlight">Undangan Makrab &amp; Ghasuku</span>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="w-[42%] text-right align-top">
                      <div>
                        Yogyakarta,
                        <span contenteditable="true" data-preview="tglHijri" class="editable-field sample-highlight underline decoration-black underline-offset-2">6 Jumadil Akhir 1448 H</span>
                      </div>
                      <div class="leading-tight -mt-0.5">
                        <span contenteditable="true" data-preview="tglMasehi" class="editable-field sample-highlight">16 November 2026 M</span>
                      </div>
                    </td>
                  </tr>
                </table>

                <div class="mt-4 text-[14.5px] font-bold leading-[1.4]">
                  <div id="mk-tujuan-preset">
                    <div id="mk-tujuan-line1" contenteditable="true" spellcheck="false" class="outline-none focus:bg-brand-light">Yth. Wakil Rektor Bidang Kemahasiswaan dan Alumni</div>
                    <div id="mk-tujuan-line2" contenteditable="true" spellcheck="false" class="outline-none focus:bg-brand-light">Dr. Gatot Sugiharto, S.H., M.H.</div>
                  </div>
                  <div id="mk-tujuan-senior" class="hidden">
                    <div>Yth.</div>
                    <div>
                      <span id="mk-senior-sapaan-preview">Saudara</span>
                      <span contenteditable="true" data-preview="makrabSeniorNama" class="editable-field sample-highlight">Rayyid Sajid Ramdana</span>
                    </div>
                  </div>
                  <div>Di tempat</div>
                </div>

                <div class="mt-3 text-[14.5px] italic">Assalamu’alaikum Wr. Wb.</div>

                <p class="mt-1.5 text-justify indent-[42px] text-[14.5px] leading-[1.42]">
                  Puji dan Syukur senantiasa kita panjatkan kehadirat Allah SWT, atas Rahmat dan hidayah-Nya kepada kita semua. Aamiin.
                </p>

                <p class="mt-1 text-justify indent-[42px] text-[14.5px] leading-[1.42]">
                  Dengan hormat, kami sampaikan bahwa dalam rangka kegiatan
                  <strong><span contenteditable="true" data-preview="makrabAcara" class="editable-field sample-highlight">Malam Keakraban dan Ghasuku UKM Tae Kwon Do 2026</span></strong>
                  yang akan dilaksanakan pada:
                </p>

                <table class="mt-2 ml-[46px] border-collapse text-[14.5px]">
                  <tr>
                    <td class="w-[104px] py-[1px] align-top">Hari/Tanggal</td>
                    <td class="w-[16px] py-[1px] align-top">:</td>
                    <td class="py-[1px] align-top"><span contenteditable="true" data-preview="makrabHariTgl" class="editable-field sample-highlight">Sabtu – Minggu, 21 – 22 November 2026</span></td>
                  </tr>
                  <tr>
                    <td class="py-[1px] align-top">Waktu</td>
                    <td class="w-[16px] py-[1px] align-top">:</td>
                    <td class="py-[1px] align-top"><span contenteditable="true" data-preview="makrabWaktu" class="editable-field sample-highlight">18.00 WIB s.d selesai</span></td>
                  </tr>
                  <tr>
                    <td class="py-[1px] align-top">Tempat</td>
                    <td class="py-[1px] align-top">:</td>
                    <td class="py-[1px] align-top"><span contenteditable="true" data-preview="makrabTempat" class="editable-field sample-highlight">Wisma Pesanggrahan PU, Kaliurang</span></td>
                  </tr>
                </table>

                <p class="mt-2.5 text-justify indent-[42px] text-[14.5px] leading-[1.42]">
                  Kami atas nama Unit Kegiatan Mahasiswa Tae Kwon Do UAD bermaksud untuk mengundang
                  <strong id="mk-callout-bold">Bapak untuk dapat hadir</strong><span id="mk-callout-suffix"> dan memberikan sambutan dalam kegiatan tersebut.</span>
                </p>

                <p class="mt-1 text-justify indent-[42px] text-[14.5px] leading-[1.42]">
                  Demikian surat undangan ini kami buat, atas perhatian dan <span id="mk-closing-phrase">kerjasama Bapak</span> kami ucapkan terima kasih.
                </p>

                <div class="mt-1 text-[14.5px] italic">Wassalamu’alaikum Wr. Wb.</div>
              </div>

              <!-- ===================================================
                   BODY 3: SURAT KETERANGAN AKTIF
              ==================================================== -->
              <div id="body-aktif" class="hidden px-[18px]">
                <div class="mt-4 text-center">
                  <div class="text-[17px] font-bold underline decoration-black decoration-2 underline-offset-4 uppercase">SURAT KETERANGAN AKTIF KEGIATAN MAHASISWA</div>
                  <div class="mt-1 text-[15.5px] font-bold">
                    Nomor : <span contenteditable="true" data-preview="nomor" class="editable-field sample-highlight">270/C/SEKRE/TKD/XII/2026</span>
                  </div>
                </div>

                <div class="mt-6 text-[16px] leading-[1.45]">
                  <div>Yang bertanda tangan dibawah ini :</div>
                  <table class="mt-0.5 w-full border-collapse text-[16px]">
                    <tr>
                      <td class="w-[104px] py-[1px] align-top">Nama</td>
                      <td class="w-[14px] py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top"><span data-preview="ttd1Nama">Rifqi Arya Putra</span></td>
                    </tr>
                    <tr>
                      <td class="py-[1px] align-top">Jabatan</td>
                      <td class="py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top">Ketua Unit Kegiatan Mahasiswa Tae Kwon Do</td>
                    </tr>
                  </table>
                </div>

                <div class="mt-4 text-[16px] leading-[1.45]">
                  <div>Dengan ini menerangkan bahwa mahasiswa :</div>
                  <table class="mt-0.5 w-full border-collapse text-[16px]">
                    <tr>
                      <td class="w-[104px] py-[1px] align-top">Nama</td>
                      <td class="w-[14px] py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top"><span contenteditable="true" data-preview="aktifNama" class="editable-field sample-highlight">Trias Kanigoro Asdanu</span></td>
                    </tr>
                    <tr>
                      <td class="py-[1px] align-top">NIM</td>
                      <td class="py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top"><span contenteditable="true" data-preview="aktifNim" class="editable-field sample-highlight">2544010020</span></td>
                    </tr>
                    <tr>
                      <td class="py-[1px] align-top">Prodi</td>
                      <td class="py-[1px] align-top">:</td>
                      <td class="py-[1px] align-top"><span contenteditable="true" data-preview="aktifProdi" class="editable-field sample-highlight">Ekonomi Pembangunan</span></td>
                    </tr>
                  </table>
                </div>

                <p class="mt-4 text-justify indent-[48px] text-[15.5px] leading-[1.35]">
                  Adalah anggota aktif Unit Kegiatan Mahasiswa (UKM) Tae Kwon Do Universitas Ahmad Dahlan. <span id="aktif-keperluan-preview" contenteditable="true" data-preview="aktifKeperluan" class="editable-field sample-highlight">Surat ini dibuat untuk memenuhi syarat Monitoring dan Evaluasi (Monev) Beasiswa Prestasi Non-Akademik (Semester Gasal 2026/2027).</span>
                </p>
                <p class="mt-0 text-justify indent-[48px] text-[15.5px] leading-[1.35]">
                  Demikian surat ini kami buat dengan sebenarnya untuk dipergunakan sebaik-baiknya.
                </p>

                <div class="mt-7 ml-[58%] text-left text-[16px]">
                  Yogyakarta, <span contenteditable="true" data-preview="aktifTanggal" class="editable-field sample-highlight">4 Desember 2026</span>
                </div>
              </div>

              <!-- BLOK TANDA TANGAN DEFAULT (KEJUARAAN & SURAT AKTIF) -->
              <div id="sig-block-default">
                <table class="mt-7 w-full border-collapse text-center text-[14.5px]">
                  <tr>
                    <td class="w-1/2 align-top">
                      <div id="ttd1-jabatan-wrap" class="font-bold">
                        <span data-preview="ttd1Jabatan">Ketua UKM Tae Kwon Do</span>
                      </div>
                      <div id="preview-ttd-1" class="mx-auto flex h-[78px] w-[180px] items-center justify-center"></div>
                      <div>
                        <span data-preview="ttd1Nama" class="underline decoration-black underline-offset-2">Rifqi Arya Putra</span>
                      </div>
                      <div>
                        <span data-preview="ttd1Nim">NIM. 2200018249</span>
                      </div>
                    </td>
                    <td class="w-1/2 align-top">
                      <div id="ttd2-jabatan-wrap" class="font-bold">
                        <span data-preview="ttd2Jabatan">Sekretaris UKM Tae Kwon Do</span>
                      </div>
                      <div id="preview-ttd-2" class="mx-auto flex h-[78px] w-[180px] items-center justify-center"></div>
                      <div>
                        <span data-preview="ttd2Nama" class="underline decoration-black underline-offset-2">R.R. Dinda Florensia Kusuma S.</span>
                      </div>
                      <div>
                        <span data-preview="ttd2Nim">NIM. 2344024126</span>
                      </div>
                    </td>
                  </tr>
                </table>

                <div id="preview-ttd3-block" class="mt-6 text-center text-[14.5px]">
                  <div class="font-bold italic">
                    <span data-preview="ttd3Jabatan">Manager Team</span>
                  </div>
                  <div id="preview-ttd-3" class="mx-auto flex h-[76px] w-[180px] items-center justify-center"></div>
                  <div>
                    <span id="preview-ttd3-nama" data-preview="ttd3Nama" class="decoration-black underline-offset-2">Husnul Dzikri, S.Kom</span>
                  </div>
                  <div id="preview-ttd3-nim-wrap" class="hidden">
                    <span data-preview="ttd3Nim"></span>
                  </div>
                </div>
              </div>

              <!-- BLOK TANDA TANGAN KHUSUS MAKRAB -->
              <div id="sig-block-makrab" class="hidden">
                <table class="mt-3.5 w-full border-collapse text-center text-[14.5px]">
                  <tr>
                    <td class="w-1/2 align-top">
                      <div class="font-bold">Ketua Pelaksana</div>
                      <div id="preview-ttd-makrab-1" class="mx-auto flex h-[54px] w-[180px] items-center justify-center"></div>
                      <div class="font-bold">
                        <span data-preview="makrabKetuaNama" class="underline decoration-black underline-offset-2">Nur Hasanah</span>
                      </div>
                      <div>
                        <span data-preview="makrabKetuaNim">NIM. 2400031008</span>
                      </div>
                    </td>
                    <td class="w-1/2 align-top">
                      <div class="font-bold">Sekretaris Pelaksana</div>
                      <div id="preview-ttd-makrab-2" class="mx-auto flex h-[54px] w-[180px] items-center justify-center"></div>
                      <div class="font-bold">
                        <span data-preview="makrabSekreNama" class="underline decoration-black underline-offset-2">Vienada Shafia</span>
                      </div>
                      <div>
                        <span data-preview="makrabSekreNim">NIM. 2400030030</span>
                      </div>
                    </td>
                  </tr>
                </table>

                <div class="mt-2.5 text-center text-[14.5px]">
                  <div class="font-bold">Mengetahui,</div>
                  <div class="font-bold"><span data-preview="ttd1Jabatan">Ketua UKM Tae Kwon Do</span></div>
                  <div id="preview-ttd-makrab-ketua" class="mx-auto flex h-[52px] w-[180px] items-center justify-center"></div>
                  <div class="font-bold">
                    <span data-preview="ttd1Nama" class="underline decoration-black underline-offset-2">Rifqi Arya Putra</span>
                  </div>
                  <div>
                    <span data-preview="ttd1Nim">NIM. 2200018249</span>
                  </div>
                </div>
              </div>

              </div>
            </div>

            <!-- =====================================================
                 LEMBAR 2 DST: LAMPIRAN I MAKRAB (SUSUNAN KEGIATAN)
            ====================================================== -->
            <div id="lampiran-sheet" class="letter-paper relative hidden overflow-hidden w-[794px] min-h-[1120px] rounded-xl px-[64px] py-[36px] text-[15px] shadow-soft ring-1 ring-gray-900/5" style="page-break-before: always; break-before: page;">
              <div id="lampiran-watermark" class="pointer-events-none absolute inset-x-0 top-[290px] z-0 flex items-center justify-center opacity-[0.22]">
                <div id="lampiran-watermark-inner" class="flex h-[540px] w-[540px] items-center justify-center"></div>
              </div>

              <div class="relative z-10">
                <div class="no-print mb-3 flex items-center justify-between border-b border-gray-200 pb-2 font-sans text-[11px] font-medium text-gray-400">
                  <span>Halaman 2 — Lampiran I (Otomatis lanjut ke halaman berikutnya jika panjang)</span>
                  <span id="lampiran-source-badge" class="rounded-full bg-brand-light px-2.5 py-0.5 font-bold text-brand-blue">Template Bawaan</span>
                </div>

                <!-- Kop Surat Lembar Lampiran -->
                <div id="lampiran-kop-container" class="mb-3"></div>

                <div class="text-[13px] italic">Lampiran I</div>
                <div id="makrab-lampiran-title" contenteditable="true" spellcheck="false" class="mt-1.5 text-center text-[14.5px] font-bold leading-snug uppercase outline-none focus:bg-brand-light">
                  SUSUNAN KEGIATAN<br />
                  MAKRAB &amp; GHASUKU UKM TAE KWON DO<br />
                  UNIVERSITAS AHMAD DAHLAN 2026
                </div>

                <table id="makrab-rundown-table" contenteditable="true" spellcheck="false" class="mt-3.5 w-full border-collapse border border-black text-[12.5px] leading-[1.35] outline-none">
                  <thead>
                    <tr class="text-center font-bold">
                      <th class="w-[24%] border border-black px-2 py-1.5">Hari/Tanggal</th>
                      <th class="w-[20%] border border-black px-2 py-1.5">Waktu</th>
                      <th class="w-[56%] border border-black px-2 py-1.5">Kegiatan</th>
                    </tr>
                  </thead>
                  <tbody id="makrab-rundown-tbody">
                  <tr>
                    <td rowspan="9" class="border border-black px-2 py-1.5 text-center align-middle">21 November 2026</td>
                    <td class="border border-black px-2 py-1 text-center">13.00-13.30</td>
                    <td class="border border-black px-2 py-1">Kumpul</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">13.30-15.30</td>
                    <td class="border border-black px-2 py-1">Perjalanan menuju lokasi makrab</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">15.30</td>
                    <td class="border border-black px-2 py-1">Sampai di lokasi makrab</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">15.30-18.00</td>
                    <td class="border border-black px-2 py-1">- Pengkondisian peserta<br />- Ishoma</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">18.00-19.00</td>
                    <td class="border border-black px-2 py-1">- Sholat Isya</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">19.00-20.00</td>
                    <td class="border border-black px-2 py-1">
                      - Pembukaan Makrab<br />
                      1. Sambutan sambutan :<br />
                      a. Sambutan ketua UKM Taekwondo<br />
                      b. Sambutan Ketua Panitia<br />
                      c. Sambutan Pembina UKM<br />
                      d. Sambutan sabeum<br />
                      - Perkenalan pengurus UKM
                    </td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">20.00-21.00</td>
                    <td class="border border-black px-2 py-1">Games Pos Pos</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">21.00-22.30</td>
                    <td class="border border-black px-2 py-1">
                      Malam Pengakraban :<br />
                      - Pensi<br />
                      - Api Unggun<br />
                      - Jamming session<br />
                      - Dan lain-lain
                    </td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">22.30-04.30</td>
                    <td class="border border-black px-2 py-1">Tidur</td>
                  </tr>
                  <tr>
                    <td rowspan="9" class="border border-black px-2 py-1.5 text-center align-middle">22 November 2026</td>
                    <td class="border border-black px-2 py-1 text-center">04.30-05.30</td>
                    <td class="border border-black px-2 py-1">Sholat subuh persiapan Gashuku</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">05.30-06.00</td>
                    <td class="border border-black px-2 py-1">Senam</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">06.00-07.00</td>
                    <td class="border border-black px-2 py-1">Sarapan</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">07.00-07.30</td>
                    <td class="border border-black px-2 py-1">Upacara pelantikan &amp; Gashuku</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">07.30-09.00</td>
                    <td class="border border-black px-2 py-1">
                      Fun Game :<br />
                      • Campuran (Kemeja Balon, Estafet Kayu, Memasukan Paku dalam Botol, Lari Sarung)<br />
                      • Estafet Kardus<br />
                      • Ular Naga Pecah Balon
                    </td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">09.00-11.00</td>
                    <td class="border border-black px-2 py-1">Mandi</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">11.00-12.30</td>
                    <td class="border border-black px-2 py-1">ISHOMA</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">12.30-13.00</td>
                    <td class="border border-black px-2 py-1">Tukar kado</td>
                  </tr>
                  <tr>
                    <td class="border border-black px-2 py-1 text-center">13.00-15.00</td>
                    <td class="border border-black px-2 py-1">Perjalanan Pulang</td>
                  </tr>
                </tbody>
              </table>
              </div>
            </div>

            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <!-- ==================== MOBILE BOTTOM NAVIGATION BAR (GAYA DASHBOARD SEKRETARIS) ==================== -->
  <nav id="mobile-view-bar" class="no-print ui-header md:hidden fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-gray-100 shadow-soft px-3 py-2">
    <div class="max-w-md mx-auto grid grid-cols-2 gap-2">
      <button type="button" id="mobile-tab-form" class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-[11px] font-bold transition bg-brand-light text-brand-blue">
        <span class="material-symbols-outlined text-[20px] mb-0.5">edit_document</span>
        <span>Edit Form</span>
      </button>
      <button type="button" id="mobile-tab-preview" class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue">
        <span class="material-symbols-outlined text-[20px] mb-0.5">visibility</span>
        <span>Pratinjau &amp; Unduh</span>
      </button>
    </div>
  </nav>

  <!-- =========================================================
       JAVASCRIPT: STATE, SYNC, SCALING, & EKSPOR DOKUMEN
  ========================================================== -->
  <script>
    (function () {
      const THEME_KEY = 'tkd_theme_mode';
      const MEMBERS_DATA = @json($members ?? []);

      // Kop surat paten (tidak perlu diinput ulang)
      const KOP_STATIC = {
        kopTop: 'UNIT KEGIATAN MAHASISWA',
        kopMain: @json(strtoupper($namaUnitKegiatan)),
        kopUniv: @json($kopUniversitas),
        kopAddress: @json($kopAlamat),
      };

      // Preset 3 penerima khusus Undangan Kejuaraan
      const KEJUARAAN_RECIPIENTS = {
        danang: {
          label: 'Pak Danang',
          line1: 'Biro Kemahasiswaan dan Alumni',
          line2: 'Universitas Ahmad Dahlan',
          line3: '',
          hasDetailTable: true,
        },
        gatot: {
          label: 'Pak Gatot',
          line1: 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
          line2: 'Universitas Ahmad Dahlan',
          line3: 'Bapak Dr. Gatot Sugiharto, S.H., M.H.',
          hasDetailTable: false,
        },
        hadi: {
          label: 'Pak Hadi',
          line1: 'Pembina UKM Taekwondo',
          line2: 'Universitas Ahmad Dahlan',
          line3: 'Dr. Hadi Suyono, S.Psi., M.Si',
          hasDetailTable: false,
        },
      };

      // Preset 6 penerima khusus Undangan Makrab & Ghasuku
      const MAKRAB_RECIPIENTS = {
        gatot: {
          label: 'Pak Gatot',
          defaultNomor: '251/E/HUMED/TKD/XI/2026',
          line1: 'Yth. Wakil Rektor Bidang Kemahasiswaan dan Alumni',
          line2: 'Dr. Gatot Sugiharto, S.H., M.H.',
          calloutBold: 'Bapak untuk dapat hadir',
          calloutSuffix: ' dan memberikan sambutan dalam kegiatan tersebut.',
          closingPhrase: 'kerjasama Bapak',
          isSenior: false,
        },
        danang: {
          label: 'Pak Danang',
          defaultNomor: '252/E/HUMED/TKD/XI/2026',
          line1: 'Yth. Kepala Bidang Pembinaan Organisasi Kemahasiswaan dan Prestasi Mahasiswa',
          line2: 'Bpk. Danang Sukantar, M.Pd.',
          calloutBold: 'Bapak untuk dapat hadir',
          calloutSuffix: ' dalam kegiatan tersebut.',
          closingPhrase: 'kerjasama Bapak',
          isSenior: false,
        },
        hadi: {
          label: 'Pak Hadi',
          defaultNomor: '253/E/HUMED/TKD/XI/2026',
          line1: 'Yth. Pembina UKM Tae Kwon Do',
          line2: 'Dr. Hadi Suyono, S.Psi., M.Si.',
          calloutBold: 'Bapak untuk dapat hadir',
          calloutSuffix: ' dalam kegiatan tersebut.',
          closingPhrase: 'kerjasama Bapak',
          isSenior: false,
        },
        kholid: {
          label: 'Sabeum Kholid',
          defaultNomor: '254/E/HUMED/TKD/XI/2026',
          line1: 'Yth. Pelatih UKM Tae Kwon Do',
          line2: 'Sabeum Kholid Wahyudi',
          calloutBold: 'Sabeum untuk dapat hadir',
          calloutSuffix: ' dalam kegiatan tersebut.',
          closingPhrase: 'kerjasama Sabeum',
          isSenior: false,
        },
        belvi: {
          label: 'Sabeum Belvi',
          defaultNomor: '255/E/HUMED/TKD/XI/2026',
          line1: 'Yth. Pelatih UKM Tae Kwon Do',
          line2: 'Sabeum Belvi Leronza Randa Lembah',
          calloutBold: 'Sabeum untuk dapat hadir',
          calloutSuffix: ' dalam kegiatan tersebut.',
          closingPhrase: 'kerjasama Sabeum',
          isSenior: false,
        },
        fajri: {
          label: 'Pak Fajri',
          defaultNomor: '272/E/HUMED/TKD/XII/2026',
          line1: 'Yth. Kepala Biro Kemahasiswaan dan Alumni',
          line2: 'Dr. Choirul Fajri, S.I.Kom., M.A.',
          calloutBold: 'Bapak untuk dapat hadir',
          calloutSuffix: ' dalam kegiatan tersebut.',
          closingPhrase: 'kerjasama Bapak',
          isSenior: false,
        },
        senior: {
          label: 'Senior',
          defaultNomor: '096/E/SEKRE/TKD/XI/2026',
          line1: 'Yth.',
          line2: '',
          calloutBold: 'saudara/i',
          calloutSuffix: ' untuk dapat hadir mengikuti kegiatan tersebut.',
          closingPhrase: 'kerjasamanya',
          isSenior: true,
        },
      };

      // Data bawaan
      const DEFAULT_DATA = {
        nomor: '383/E/SEKRE/TKD/XII/2026',
        tglHijri: '9 Rajab 1448 H',
        tglMasehi: '18 Desember 2026 M',
        namaAcara: 'KEJUARAAN TAEKWONDO ADIWIRA CHAMPIONSHIP 2026',
        hariAcara: 'Senin - Selasa',
        tglAcara: '21 – 22 Desember 2026',
        tempatAcara: 'GOR Amongraga Yogyakarta',
        makrabLamp: '1 Lembar',
        makrabPerihal: 'Undangan Makrab & Ghasuku',
        makrabAcara: 'Malam Keakraban dan Ghasuku UKM Tae Kwon Do 2026',
        makrabHariTgl: 'Sabtu – Minggu, 21 – 22 November 2026',
        makrabWaktu: '18.00 WIB s.d selesai',
        makrabTempat: 'Wisma Pesanggrahan PU, Kaliurang',
        makrabSeniorSapaan: 'Saudara',
        makrabSeniorNama: 'Rayyid Sajid Ramdana',
        makrabKetuaNama: 'Nur Hasanah',
        makrabKetuaNim: 'NIM. 2400031008',
        makrabSekreNama: 'Vienada Shafia',
        makrabSekreNim: 'NIM. 2400030030',
        aktifTanggal: '4 Desember 2026',
        aktifNama: 'Trias Kanigoro Asdanu',
        aktifNim: '2544010020',
        aktifProdi: 'Ekonomi Pembangunan',
        aktifKeperluan: 'Surat ini dibuat untuk memenuhi syarat Monitoring dan Evaluasi (Monev) Beasiswa Prestasi Non-Akademik (Semester Gasal 2026/2027).',
        ttd1Jabatan: 'Ketua UKM Tae Kwon Do',
        ttd1Nama: 'Rifqi Arya Putra',
        ttd1Nim: 'NIM. 2200018249',
        ttd2Jabatan: 'Sekretaris UKM Tae Kwon Do',
        ttd2Nama: 'R.R. Dinda Florensia Kusuma S.',
        ttd2Nim: 'NIM. 2344024126',
        ttd3Jabatan: 'Manager Team',
        ttd3Nama: 'Husnul Dzikri, S.Kom',
        ttd3Nim: '',
      };

      const DEFAULT_NOMOR_BY_TYPE = {
        kejuaraan: DEFAULT_DATA.nomor,
        makrab: DEFAULT_DATA.nomor,
        kongres: '272/E/HUMED/TKD/XII/2026',
        aktif: '270/C/SEKRE/TKD/XII/2026',
      };

      // Data bawaan khusus Undangan Kongres (memakai field & tata letak yang sama dengan Makrab)
      const KONGRES_DEFAULTS = {
        nomor: '272/E/HUMED/TKD/XII/2026',
        tglHijri: '27 Jumadil Akhir 1448 H',
        tglMasehi: '07 Desember 2026 M',
        makrabLamp: '1 Lembar',
        makrabPerihal: 'Undangan Kongres UKM Taekwondo',
        makrabAcara: 'Kongres Pengurus UKM Tae Kwon Do 2026',
        makrabHariTgl: 'Minggu 13 Desember 2026',
        makrabWaktu: '08.00 WIB s.d selesai',
        makrabTempat: 'Ruang kelas 4.1.5.70 dan 4.1.5.71 Kampus 4 UAD',
      };

      const INVITATION_FIELD_KEYS = Object.keys(KONGRES_DEFAULTS);

      const pickInvitationFields = (source) => {
        const result = {};
        INVITATION_FIELD_KEYS.forEach((key) => {
          result[key] = source[key];
        });
        return result;
      };

      const INVITATION_DATA = {
        makrab: pickInvitationFields(DEFAULT_DATA),
        kongres: { ...KONGRES_DEFAULTS },
      };

      const isInvitationType = (type) => type === 'makrab' || type === 'kongres';

      const state = { ...DEFAULT_DATA };
      const editedKeys = new Set();
      let activeLetterType = 'kejuaraan';
      let activeRecipient = 'danang';
      let activeMakrabRecipient = 'gatot';
      const recipientByType = {
        makrab: 'gatot',
        kongres: 'fajri',
      };
      const kejuaraanHeader = {
        nomor: DEFAULT_DATA.nomor,
        tglHijri: DEFAULT_DATA.tglHijri,
        tglMasehi: DEFAULT_DATA.tglMasehi,
      };
      let showMakrabLampiran = false;
      let lampiranSource = 'template';
      let excelRowsCache = null;
      let seniorInputMode = 'single';
      let seniorBatchList = [];
      let seniorBatchIndex = 0;

      const letterSheet = document.getElementById('letter-sheet');
      const lampiranSheet = document.getElementById('lampiran-sheet');
      const pagesStack = document.getElementById('pages-stack');
      const paperViewport = document.getElementById('paper-viewport');
      const paperScaleContainer = document.getElementById('paper-scale-container');
      const toggleHighlight = document.getElementById('toggle-highlight');
      const ttd3NimWrap = document.getElementById('preview-ttd3-nim-wrap');
      const ttd3NamaEl = document.getElementById('preview-ttd3-nama');
      const aktifKeperluanPreview = document.getElementById('aktif-keperluan-preview');
      const previewTtd3Block = document.getElementById('preview-ttd3-block');
      const ttd3FormCard = document.getElementById('ttd3-form-card');
      const rundownTbody = document.getElementById('makrab-rundown-tbody');
      const defaultRundownHtml = rundownTbody ? rundownTbody.innerHTML : '';
      const lampiranTitleEl = document.getElementById('makrab-lampiran-title');
      const defaultLampiranTitleHtml = lampiranTitleEl ? lampiranTitleEl.innerHTML : '';

      const KONGRES_RUNDOWN_HTML = `
        <tr>
          <td rowspan="8" class="border border-black px-2 py-1.5 text-center align-middle">19 Desember 2026</td>
          <td class="border border-black px-2 py-1 text-center">08.00-08.30</td>
          <td class="border border-black px-2 py-1">Registrasi peserta</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">08.30-09.00</td>
          <td class="border border-black px-2 py-1">Pembukaan Kongres</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">09.00-09.30</td>
          <td class="border border-black px-2 py-1">Sambutan dan arahan pembina</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">09.30-12.00</td>
          <td class="border border-black px-2 py-1">Sidang pleno I</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">12.00-13.00</td>
          <td class="border border-black px-2 py-1">Ishoma</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">13.00-15.30</td>
          <td class="border border-black px-2 py-1">Sidang pleno II dan pembahasan program kerja</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">15.30-16.30</td>
          <td class="border border-black px-2 py-1">Pemilihan ketua UKM</td>
        </tr>
        <tr>
          <td class="border border-black px-2 py-1 text-center">16.30-17.00</td>
          <td class="border border-black px-2 py-1">Penutupan</td>
        </tr>
      `;

      const KONGRES_LAMPIRAN_TITLE_HTML = `SUSUNAN KEGIATAN<br />
                  KONGRES MAHASISWA / MUSYAWARAH BESAR<br />
                  UKM TAE KWON DO UNIVERSITAS AHMAD DAHLAN 2026`;

      const LAMPIRAN_TITLE_BY_TYPE = {
        makrab: defaultLampiranTitleHtml,
        kongres: KONGRES_LAMPIRAN_TITLE_HTML,
      };

      const RUNDOWN_HTML_BY_TYPE = {
        makrab: defaultRundownHtml,
        kongres: KONGRES_RUNDOWN_HTML,
      };

      const recipientLineOverrides = {
        makrab: {},
        kongres: {},
      };

      function getResolvedMakrabPreset(recipientKey, letterType = activeLetterType) {
        const preset = MAKRAB_RECIPIENTS[recipientKey];
        if (!preset) return null;
        const overrides = (recipientLineOverrides[letterType] && recipientLineOverrides[letterType][recipientKey]) || {};
        return {
          ...preset,
          line1: overrides.line1 !== undefined ? overrides.line1 : preset.line1,
          line2: overrides.line2 !== undefined ? overrides.line2 : preset.line2,
        };
      }

      function refreshEditableHighlight(key) {
        document.querySelectorAll(`[data-preview="${key}"].editable-field`).forEach((el) => {
          if (editedKeys.has(key)) {
            el.classList.remove('sample-highlight');
          } else {
            el.classList.add('sample-highlight');
          }
        });
      }

      function saveInvitationSnapshot(type) {
        if (!isInvitationType(type)) return;
        const snapshot = {};
        INVITATION_FIELD_KEYS.forEach((key) => {
          snapshot[key] = state[key];
        });
        INVITATION_DATA[type] = snapshot;
        if (lampiranTitleEl) LAMPIRAN_TITLE_BY_TYPE[type] = lampiranTitleEl.innerHTML;
        if (rundownTbody) RUNDOWN_HTML_BY_TYPE[type] = rundownTbody.innerHTML;
      }

      function loadInvitationSnapshot(type) {
        if (!isInvitationType(type)) return;
        const snapshot = INVITATION_DATA[type] || {};
        const defaults = type === 'kongres' ? KONGRES_DEFAULTS : DEFAULT_DATA;
        INVITATION_FIELD_KEYS.forEach((key) => {
          const value = snapshot[key] !== undefined ? snapshot[key] : defaults[key];
          updateField(key, value, null, false);
          if (value !== defaults[key]) {
            editedKeys.add(key);
          } else {
            editedKeys.delete(key);
          }
          refreshEditableHighlight(key);
        });
        if (lampiranTitleEl) {
          lampiranTitleEl.innerHTML = LAMPIRAN_TITLE_BY_TYPE[type] || '';
        }
        if (rundownTbody && !excelRowsCache) {
          rundownTbody.innerHTML = RUNDOWN_HTML_BY_TYPE[type] || defaultRundownHtml;
        }
      }

      const toast = document.getElementById('toast');
      const toastMsg = document.getElementById('toast-message');
      let toastTimer = null;

      function showToast(message) {
        if (!toast || !toastMsg) return;
        toastMsg.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
          toast.classList.add('hidden');
          toast.classList.remove('flex');
        }, 2800);
      }

      // Ganti Jenis Surat
      function setLetterType(type, skipInvitationSave = false) {
        const prevType = activeLetterType;
        if (prevType === 'kejuaraan' && prevType !== type) {
          Object.keys(kejuaraanHeader).forEach((key) => {
            kejuaraanHeader[key] = state[key];
          });
        }
        if (!skipInvitationSave && prevType !== type && isInvitationType(prevType)) {
          saveInvitationSnapshot(prevType);
        }
        activeLetterType = type;

        const isInvitation = isInvitationType(type);

        const defaultNomor = DEFAULT_NOMOR_BY_TYPE[type];
        if (defaultNomor && !editedKeys.has('nomor')) {
          updateField('nomor', defaultNomor, null, false);
        }

        if (prevType !== type && type === 'kejuaraan') {
          Object.keys(kejuaraanHeader).forEach((key) => {
            updateField(key, kejuaraanHeader[key], null, false);
            const isDefault = kejuaraanHeader[key] === DEFAULT_DATA[key];
            if (isDefault) {
              editedKeys.delete(key);
            } else {
              editedKeys.add(key);
            }
            refreshEditableHighlight(key);
          });
        }

        if (prevType !== type && isInvitation) {
          loadInvitationSnapshot(type);
        }

        document.querySelectorAll('.letter-type-btn').forEach((btn) => {
          const isMatch = btn.getAttribute('data-letter-type') === type;
          btn.className = isMatch
            ? 'letter-type-btn rounded-2xl px-2.5 py-2.5 text-center text-xs font-bold transition-all duration-200 bg-brand-blue text-white shadow-colored'
            : 'letter-type-btn ui-pill-inactive rounded-2xl px-2.5 py-2.5 text-center text-xs font-semibold transition-all duration-200 bg-page text-gray-600 hover:bg-brand-light hover:text-brand-blue';
        });

        document.getElementById('kejuaraan-recipient-box').classList.toggle('hidden', type !== 'kejuaraan');
        document.getElementById('makrab-recipient-box').classList.toggle('hidden', !isInvitation);
        const recipientLabel = document.getElementById('makrab-recipient-label');
        if (recipientLabel) {
          recipientLabel.textContent = type === 'kongres'
            ? 'Ditujukan Kepada (Kongres)'
            : 'Ditujukan Kepada (Makrab & Ghasuku)';
        }
        const formTitle = document.getElementById('makrab-form-title');
        if (formTitle) {
          formTitle.textContent = type === 'kongres'
            ? 'Detail Undangan Kongres'
            : 'Detail Undangan Makrab & Ghasuku';
        }
        document.getElementById('form-kejuaraan').classList.toggle('hidden', type !== 'kejuaraan');
        document.getElementById('form-makrab').classList.toggle('hidden', !isInvitation);
        document.getElementById('form-aktif').classList.toggle('hidden', type !== 'aktif');

        document.getElementById('wrap-tgl-undangan').classList.toggle('hidden', type === 'aktif');
        document.getElementById('wrap-tgl-aktif').classList.toggle('hidden', type !== 'aktif');

        document.getElementById('body-kejuaraan').classList.toggle('hidden', type !== 'kejuaraan');
        document.getElementById('body-makrab').classList.toggle('hidden', !isInvitation);
        document.getElementById('body-aktif').classList.toggle('hidden', type !== 'aktif');

        const basmalahEl = document.getElementById('preview-basmalah');
        basmalahEl.classList.toggle('hidden', type === 'aktif');
        basmalahEl.classList.toggle('flex', type !== 'aktif');

        const ttd1Wrap = document.getElementById('ttd1-jabatan-wrap');
        const ttd2Wrap = document.getElementById('ttd2-jabatan-wrap');
        if (ttd1Wrap && ttd2Wrap) {
          ttd1Wrap.classList.toggle('font-bold', type !== 'aktif');
          ttd2Wrap.classList.toggle('font-bold', type !== 'aktif');
        }

        const sigBlockDefault = document.getElementById('sig-block-default');
        sigBlockDefault.classList.toggle('hidden', isInvitation);
        sigBlockDefault.classList.toggle('sig-aktif', type === 'aktif');
        document.getElementById('sig-block-makrab').classList.toggle('hidden', !isInvitation);
        const makrabTtdFormWrap = document.getElementById('makrab-ttd-form-wrap');
        if (makrabTtdFormWrap) {
          makrabTtdFormWrap.classList.toggle('hidden', !isInvitation);
        }
        if (lampiranSheet) {
          lampiranSheet.classList.toggle('hidden', !(isInvitation && showMakrabLampiran));
        }

        previewTtd3Block.classList.toggle('hidden', type !== 'kejuaraan');
        ttd3FormCard.classList.toggle('hidden', type !== 'kejuaraan');

        if (isInvitation) {
          setMakrabRecipient(recipientByType[type] || (type === 'kongres' ? 'fajri' : 'gatot'));
        }

        requestAnimationFrame(updatePaperScale);
      }

      // Terapkan teks penerima aktif (Makrab / Kongres) ke pratinjau
      function refreshMakrabRecipientView() {
        const preset = getResolvedMakrabPreset(activeMakrabRecipient);
        if (!preset) return;

        document.getElementById('mk-tujuan-line1').textContent = preset.line1;
        document.getElementById('mk-tujuan-line2').textContent = preset.line2;
        document.getElementById('mk-tujuan-preset').classList.toggle('hidden', preset.isSenior);
        document.getElementById('mk-tujuan-senior').classList.toggle('hidden', !preset.isSenior);
        document.getElementById('makrab-senior-fields').classList.toggle('hidden', !preset.isSenior);
        document.getElementById('mk-callout-bold').textContent = preset.calloutBold;
        document.getElementById('mk-callout-suffix').textContent = preset.calloutSuffix;
        document.getElementById('mk-closing-phrase').textContent = preset.closingPhrase;
      }

      // Ganti Penerima Khusus Undangan Makrab, Ghasuku & Kongres
      function setMakrabRecipient(recipientKey) {
        const preset = MAKRAB_RECIPIENTS[recipientKey];
        if (!preset) return;
        activeMakrabRecipient = recipientKey;
        if (isInvitationType(activeLetterType)) {
          recipientByType[activeLetterType] = recipientKey;
        }

        document.querySelectorAll('.makrab-recipient-btn').forEach((btn) => {
          const isMatch = btn.getAttribute('data-makrab-recipient') === recipientKey;
          btn.className = isMatch
            ? 'makrab-recipient-btn rounded-full px-3 py-2 text-center text-xs font-bold transition-all bg-brand-blue text-white shadow-colored'
            : 'makrab-recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue';
        });

        refreshMakrabRecipientView();
        requestAnimationFrame(updatePaperScale);
      }

      // Simpan perubahan langsung baris tujuan (contenteditable) per jenis surat & penerima
      const mkTujuanLine1El = document.getElementById('mk-tujuan-line1');
      const mkTujuanLine2El = document.getElementById('mk-tujuan-line2');
      [mkTujuanLine1El, mkTujuanLine2El].forEach((el, idx) => {
        if (!el) return;
        el.addEventListener('input', () => {
          if (!isInvitationType(activeLetterType)) return;
          const key = idx === 0 ? 'line1' : 'line2';
          if (!recipientLineOverrides[activeLetterType][activeMakrabRecipient]) {
            recipientLineOverrides[activeLetterType][activeMakrabRecipient] = {};
          }
          recipientLineOverrides[activeLetterType][activeMakrabRecipient][key] = el.textContent;
        });
      });

      const makrabSeniorSapaanSelect = document.getElementById('f-makrab-senior-sapaan');
      const makrabSeniorSapaanPreview = document.getElementById('mk-senior-sapaan-preview');
      if (makrabSeniorSapaanSelect && makrabSeniorSapaanPreview) {
        makrabSeniorSapaanSelect.addEventListener('change', (e) => {
          state.makrabSeniorSapaan = e.target.value;
          makrabSeniorSapaanPreview.textContent = e.target.value;
        });
      }

      // =========================================================
      // FITUR IMPORT EXCEL MASSAL DAFTAR SENIOR (MAKRAB)
      // =========================================================
      const seniorSinglePanel = document.getElementById('senior-single-panel');
      const seniorExcelPanel = document.getElementById('senior-excel-panel');
      const seniorBatchNav = document.getElementById('senior-batch-nav');
      const seniorBatchSelect = document.getElementById('senior-batch-select');
      const seniorBatchCounter = document.getElementById('senior-batch-counter');
      const seniorExcelStatus = document.getElementById('senior-excel-status');
      const inputSeniorExcel = document.getElementById('input-senior-excel');

      function setSeniorInputMode(mode) {
        seniorInputMode = mode;
        document.querySelectorAll('.senior-mode-btn').forEach((btn) => {
          const isMatch = btn.getAttribute('data-senior-mode') === mode;
          btn.className = isMatch
            ? 'senior-mode-btn rounded-xl bg-brand-blue px-2.5 py-2 text-xs font-bold text-white shadow-colored transition-all'
            : 'senior-mode-btn rounded-xl px-2.5 py-2 text-xs font-semibold text-gray-500 dark:text-slate-400 transition-all hover:text-brand-blue';
        });
        if (seniorSinglePanel) seniorSinglePanel.classList.toggle('hidden', mode !== 'single');
        if (seniorExcelPanel) seniorExcelPanel.classList.toggle('hidden', mode !== 'excel');
      }

      document.querySelectorAll('.senior-mode-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          setSeniorInputMode(btn.getAttribute('data-senior-mode'));
        });
      });

      function applySeniorBatchItem(index) {
        if (!seniorBatchList.length) return;
        seniorBatchIndex = Math.max(0, Math.min(index, seniorBatchList.length - 1));
        const item = seniorBatchList[seniorBatchIndex];

        if (item.nomor) updateField('nomor', item.nomor, null);
        state.makrabSeniorSapaan = item.sapaan || 'Saudara';
        if (makrabSeniorSapaanSelect) makrabSeniorSapaanSelect.value = state.makrabSeniorSapaan;
        if (makrabSeniorSapaanPreview) makrabSeniorSapaanPreview.textContent = state.makrabSeniorSapaan;
        updateField('makrabSeniorNama', item.nama || '', null);

        if (seniorBatchSelect) seniorBatchSelect.value = String(seniorBatchIndex);
        if (seniorBatchCounter) {
          seniorBatchCounter.textContent = `Pratinjau ${seniorBatchIndex + 1} dari ${seniorBatchList.length} surat`;
        }
      }

      function renderSeniorBatchNav() {
        if (!seniorBatchNav || !seniorBatchSelect) return;
        if (seniorBatchList.length === 0) {
          seniorBatchNav.classList.add('hidden');
          return;
        }
        seniorBatchNav.classList.remove('hidden');
        seniorBatchSelect.innerHTML = seniorBatchList
          .map((item, idx) => `<option value="${idx}">${idx + 1}. ${escapeHtml(item.sapaan)} ${escapeHtml(item.nama)} (${escapeHtml(item.nomor || '-')})</option>`)
          .join('');
        applySeniorBatchItem(0);
      }

      if (seniorBatchSelect) {
        seniorBatchSelect.addEventListener('change', (e) => {
          applySeniorBatchItem(Number(e.target.value));
        });
      }
      const btnSeniorPrev = document.getElementById('btn-senior-prev');
      const btnSeniorNext = document.getElementById('btn-senior-next');
      const btnClearSeniorBatch = document.getElementById('btn-clear-senior-batch');
      if (btnSeniorPrev) {
        btnSeniorPrev.addEventListener('click', () => {
          if (seniorBatchList.length) applySeniorBatchItem((seniorBatchIndex - 1 + seniorBatchList.length) % seniorBatchList.length);
        });
      }
      if (btnSeniorNext) {
        btnSeniorNext.addEventListener('click', () => {
          if (seniorBatchList.length) applySeniorBatchItem((seniorBatchIndex + 1) % seniorBatchList.length);
        });
      }
      if (btnClearSeniorBatch) {
        btnClearSeniorBatch.addEventListener('click', () => {
          seniorBatchList = [];
          seniorBatchIndex = 0;
          if (inputSeniorExcel) inputSeniorExcel.value = '';
          if (seniorBatchNav) seniorBatchNav.classList.add('hidden');
          if (seniorExcelStatus) {
            seniorExcelStatus.innerHTML = 'Format 3 kolom: <strong>Nomor Surat</strong>, <strong>Sapaan</strong> (Saudara/Saudari), <strong>Nama</strong>.';
          }
          showToast('Daftar Excel senior dihapus.');
        });
      }

      if (inputSeniorExcel) {
        inputSeniorExcel.addEventListener('change', (e) => {
          const file = e.target.files && e.target.files[0];
          if (!file) return;
          if (typeof XLSX === 'undefined') {
            showToast('Library Excel belum termuat, muat ulang halaman.');
            return;
          }
          const reader = new FileReader();
          reader.onload = (ev) => {
            try {
              const data = new Uint8Array(ev.target.result);
              const workbook = XLSX.read(data, { type: 'array' });
              const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
              const rawRows = XLSX.utils.sheet_to_json(firstSheet, { header: 1, defval: '' });

              let rows = rawRows.filter((r) => r.some((cell) => String(cell ?? '').trim() !== ''));
              if (rows.length > 0) {
                const headerCheck = rows[0].map((c) => String(c).toLowerCase()).join(' ');
                if (headerCheck.includes('nomor') || headerCheck.includes('sapaan') || headerCheck.includes('nama')) {
                  rows = rows.slice(1);
                }
              }

              const parsed = rows
                .map((r) => {
                  const nomor = String(r[0] ?? '').trim();
                  const rawSapaan = String(r[1] ?? '').trim();
                  const nama = String(r[2] ?? '').trim();
                  if (!nama) return null;
                  const sapaan = rawSapaan.toLowerCase().startsWith('saudari') ? 'Saudari' : (rawSapaan || 'Saudara');
                  return { nomor, sapaan, nama };
                })
                .filter(Boolean);

              if (parsed.length === 0) {
                showToast('Tidak ada data nama ditemukan. Pastikan 3 kolom: Nomor Surat, Sapaan, Nama.');
                return;
              }

              seniorBatchList = parsed;
              renderSeniorBatchNav();
              if (seniorExcelStatus) {
                seniorExcelStatus.innerHTML = `<span class="font-bold text-status-hadirText">Berhasil memuat ${parsed.length} penerima</span> dari <strong>${escapeHtml(file.name)}</strong>.`;
              }
              showToast(`${parsed.length} surat senior siap diunduh!`);
            } catch (err) {
              console.error(err);
              showToast('Gagal membaca file Excel. Pastikan format .xlsx/.xls/.csv.');
            }
          };
          reader.readAsArrayBuffer(file);
        });
      }

      const btnDownloadSeniorSample = document.getElementById('btn-download-senior-excel-sample');
      if (btnDownloadSeniorSample) {
        btnDownloadSeniorSample.addEventListener('click', () => {
          try {
            if (typeof XLSX === 'undefined') {
              showToast('Library Excel belum termuat.');
              return;
            }
            const sampleRows = [
              ['Nomor Surat', 'Sapaan', 'Nama'],
              ['277/E/HUMED/TKD/XII/2026', 'Saudara', 'Andi Al Aziz'],
              ['282/E/HUMED/TKD/XII/2026', 'Saudari', 'Desi Fatmawati'],
              ['283/E/HUMED/TKD/XII/2026', 'Saudara', 'Sabeum Muhammad Faqihudin'],
              ['284/E/HUMED/TKD/XII/2026', 'Saudari', 'Safira Kariena P.'],
              ['285/E/HUMED/TKD/XII/2026', 'Saudara', 'Fajar Arisco'],
            ];
            const ws = XLSX.utils.aoa_to_sheet(sampleRows);
            ws['!cols'] = [{ wch: 28 }, { wch: 12 }, { wch: 30 }];
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Daftar Senior');
            XLSX.writeFile(wb, 'Contoh_Daftar_Senior_Makrab_TKD_UAD.xlsx');
            showToast('Contoh Excel daftar senior berhasil diunduh.');
          } catch (err) {
            console.error(err);
            showToast('Gagal membuat contoh Excel.');
          }
        });
      }

      // Ganti Penerima Khusus Undangan Kejuaraan
      function setRecipient(recipientKey) {
        const preset = KEJUARAAN_RECIPIENTS[recipientKey];
        if (!preset) return;
        activeRecipient = recipientKey;

        document.querySelectorAll('.recipient-btn').forEach((btn) => {
          const isMatch = btn.getAttribute('data-recipient') === recipientKey;
          btn.className = isMatch
            ? 'recipient-btn rounded-full px-3 py-2 text-center text-xs font-bold transition-all bg-brand-blue text-white shadow-colored'
            : 'recipient-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue';
        });

        document.getElementById('kj-tujuan-line1').textContent = preset.line1;
        document.getElementById('kj-tujuan-line2').textContent = preset.line2;
        const line3Wrap = document.getElementById('kj-tujuan-line3-wrap');
        const line3El = document.getElementById('kj-tujuan-line3');
        if (preset.line3) {
          line3El.textContent = preset.line3;
          line3Wrap.classList.remove('hidden');
        } else {
          line3El.textContent = '';
          line3Wrap.classList.add('hidden');
        }

        document.getElementById('kj-isi-danang').classList.toggle('hidden', !preset.hasDetailTable);
        document.getElementById('kj-isi-single').classList.toggle('hidden', preset.hasDetailTable);

        requestAnimationFrame(updatePaperScale);
      }

      // Sinkronisasi 2 arah antara input formulir dan elemen pratinjau
      function updateField(key, value, sourceEl, markEdited = true) {
        state[key] = value;

        if (markEdited) {
          if (value !== DEFAULT_DATA[key]) {
            editedKeys.add(key);
          } else {
            editedKeys.delete(key);
          }
        }

        document.querySelectorAll(`.form-input[data-key="${key}"]`).forEach((input) => {
          if (input !== sourceEl) {
            input.value = value;
          }
        });

        document.querySelectorAll(`[data-preview="${key}"]`).forEach((el) => {
          if (el !== sourceEl) {
            el.textContent = value;
          }
          if (el.classList.contains('editable-field')) {
            if (editedKeys.has(key)) {
              el.classList.remove('sample-highlight');
            } else {
              el.classList.add('sample-highlight');
            }
          }
        });

        if (key === 'ttd3Nim') {
          const hasNim = Boolean(value.trim());
          if (ttd3NimWrap) ttd3NimWrap.classList.toggle('hidden', !hasNim);
          if (ttd3NamaEl) ttd3NamaEl.classList.toggle('underline', hasNim);
        }

        if (key === 'aktifKeperluan' && aktifKeperluanPreview) {
          const hasKeperluan = Boolean(String(value || '').trim());
          if (hasKeperluan || document.activeElement !== aktifKeperluanPreview) {
            aktifKeperluanPreview.classList.toggle('hidden', !hasKeperluan);
          }
        }

        requestAnimationFrame(updatePaperScale);
      }

      function hydrateInitialValues() {
        Object.keys(DEFAULT_DATA).forEach((key) => {
          document.querySelectorAll(`.form-input[data-key="${key}"]`).forEach((input) => {
            input.value = state[key];
          });
          document.querySelectorAll(`[data-preview="${key}"]`).forEach((el) => {
            el.textContent = state[key];
            if (el.classList.contains('editable-field')) {
              if (editedKeys.has(key)) {
                el.classList.remove('sample-highlight');
              } else {
                el.classList.add('sample-highlight');
              }
            }
          });
        });
        if (ttd3NimWrap) {
          const hasNim = Boolean(state.ttd3Nim.trim());
          ttd3NimWrap.classList.toggle('hidden', !hasNim);
          if (ttd3NamaEl) ttd3NamaEl.classList.toggle('underline', hasNim);
        }
        if (aktifKeperluanPreview) {
          aktifKeperluanPreview.classList.toggle('hidden', !String(state.aktifKeperluan || '').trim());
        }
      }

      document.querySelectorAll('.form-input[data-key]').forEach((input) => {
        input.addEventListener('input', (e) => {
          const key = e.target.getAttribute('data-key');
          updateField(key, e.target.value, e.target);
        });
      });

      // Autocomplete Nama Mahasiswa untuk form Surat Aktif
      const aktifNamaAutocomplete = document.getElementById('aktif-nama-autocomplete');
      const aktifNamaInput = document.getElementById('f-aktif-nama');
      const aktifNamaDropdown = document.getElementById('aktif-nama-dropdown');
      const aktifNamaOptions = document.getElementById('aktif-nama-options');
      const aktifNamaEmpty = document.getElementById('aktif-nama-empty');
      let aktifNamaResults = [];

      function closeAktifNamaDropdown() {
        if (aktifNamaDropdown) aktifNamaDropdown.classList.add('hidden');
      }

      function renderAktifNamaOptions(query) {
        if (!aktifNamaDropdown || !aktifNamaOptions) return;

        const q = String(query || '').trim().toLowerCase();
        if (!q) {
          aktifNamaResults = [];
          closeAktifNamaDropdown();
          return;
        }

        aktifNamaResults = MEMBERS_DATA.filter((item) => {
          const nama = String(item.nama || '').toLowerCase();
          const nim = String(item.nim || '').toLowerCase();
          return nama.includes(q) || nim.includes(q);
        }).slice(0, 8);

        aktifNamaOptions.innerHTML = aktifNamaResults.map((item, index) => `
          <button
            type="button"
            data-member-index="${index}"
            class="flex w-full flex-col items-start rounded-xl px-3 py-2.5 text-left transition hover:bg-brand-light dark:hover:bg-slate-700"
          >
            <span class="w-full truncate text-sm font-semibold text-gray-800 dark:text-slate-100">${escapeHtml(item.nama || '-')}</span>
            <span class="w-full truncate text-[11px] text-gray-500 dark:text-slate-400">${escapeHtml(item.nim || '-')} &bull; ${escapeHtml(item.prodi || '-')}</span>
          </button>
        `).join('');

        if (aktifNamaEmpty) aktifNamaEmpty.classList.toggle('hidden', aktifNamaResults.length > 0);
        aktifNamaDropdown.classList.remove('hidden');
      }

      if (aktifNamaInput && aktifNamaDropdown && aktifNamaOptions) {
        aktifNamaInput.addEventListener('input', (e) => {
          renderAktifNamaOptions(e.target.value);
        });

        aktifNamaInput.addEventListener('focus', () => {
          if (aktifNamaInput.value.trim()) renderAktifNamaOptions(aktifNamaInput.value);
        });

        aktifNamaInput.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') closeAktifNamaDropdown();
        });

        aktifNamaOptions.addEventListener('click', (e) => {
          const btn = e.target.closest('button[data-member-index]');
          if (!btn) return;

          const item = aktifNamaResults[Number(btn.getAttribute('data-member-index'))];
          if (!item) return;

          updateField('aktifNama', item.nama || '');
          updateField('aktifNim', item.nim || '');
          updateField('aktifProdi', item.prodi || '');
          closeAktifNamaDropdown();
        });

        document.addEventListener('click', (e) => {
          if (!aktifNamaAutocomplete || !aktifNamaAutocomplete.contains(e.target)) {
            closeAktifNamaDropdown();
          }
        });
      }

      document.querySelectorAll('[contenteditable="true"][data-preview]').forEach((el) => {
        el.addEventListener('input', (e) => {
          const key = e.target.getAttribute('data-preview');
          updateField(key, e.target.textContent, e.target);
        });
        el.addEventListener('keydown', (e) => {
          if (e.key === 'Enter') {
            e.preventDefault();
            e.target.blur();
          }
        });
      });

      document.querySelectorAll('.letter-type-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          setLetterType(btn.getAttribute('data-letter-type'));
        });
      });

      document.querySelectorAll('.recipient-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          setRecipient(btn.getAttribute('data-recipient'));
        });
      });

      document.querySelectorAll('.makrab-recipient-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          setMakrabRecipient(btn.getAttribute('data-makrab-recipient'));
        });
      });

      const toggleMakrabLampiran = document.getElementById('toggle-makrab-lampiran');
      const makrabLampiranOptions = document.getElementById('makrab-lampiran-options');
      const makrabExcelPanel = document.getElementById('makrab-excel-panel');
      const lampiranSourceBadge = document.getElementById('lampiran-source-badge');
      const excelStatusText = document.getElementById('excel-status-text');

      function escapeHtml(str) {
        return String(str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function renderRundownFromRows(rows) {
        if (!rundownTbody || !rows || rows.length === 0) return;

        const groups = [];
        rows.forEach((row) => {
          const dateVal = String(row[0] ?? '').trim();
          const timeVal = String(row[1] ?? '').trim();
          const actVal = String(row[2] ?? '').trim();
          if (!dateVal && !timeVal && !actVal) return;

          if (groups.length > 0 && (!dateVal || dateVal === groups[groups.length - 1].date)) {
            groups[groups.length - 1].items.push({ time: timeVal, activity: actVal });
          } else {
            groups.push({
              date: dateVal || '-',
              items: [{ time: timeVal, activity: actVal }],
            });
          }
        });

        const htmlRows = [];
        groups.forEach((group) => {
          group.items.forEach((item, idx) => {
            const actHtml = escapeHtml(item.activity).replace(/\r?\n/g, '<br />');
            const dateCell =
              idx === 0
                ? `<td rowspan="${group.items.length}" class="border border-black px-2 py-1.5 text-center align-middle">${escapeHtml(group.date)}</td>`
                : '';
            htmlRows.push(`
              <tr>
                ${dateCell}
                <td class="border border-black px-2 py-1 text-center">${escapeHtml(item.time)}</td>
                <td class="border border-black px-2 py-1">${actHtml}</td>
              </tr>
            `);
          });
        });

        rundownTbody.innerHTML = htmlRows.join('');
        requestAnimationFrame(updatePaperScale);
      }

      function setLampiranSource(source) {
        lampiranSource = source;
        document.querySelectorAll('.lampiran-source-btn').forEach((btn) => {
          const isMatch = btn.getAttribute('data-lampiran-source') === source;
          btn.className = isMatch
            ? 'lampiran-source-btn rounded-full px-3 py-2 text-center text-xs font-bold transition-all bg-brand-blue text-white shadow-colored'
            : 'lampiran-source-btn ui-pill-inactive rounded-full px-3 py-2 text-center text-xs font-semibold transition-all bg-white text-gray-600 border border-gray-200 hover:border-brand-blue hover:text-brand-blue';
        });

        if (makrabExcelPanel) {
          makrabExcelPanel.classList.toggle('hidden', source !== 'excel');
        }

        if (source === 'template') {
          if (rundownTbody) rundownTbody.innerHTML = RUNDOWN_HTML_BY_TYPE[activeLetterType] || defaultRundownHtml;
          if (lampiranSourceBadge) lampiranSourceBadge.textContent = 'Template Bawaan';
        } else {
          if (excelRowsCache && excelRowsCache.length > 0) {
            renderRundownFromRows(excelRowsCache);
            if (lampiranSourceBadge) lampiranSourceBadge.textContent = 'Import Excel';
          } else {
            if (lampiranSourceBadge) lampiranSourceBadge.textContent = 'Menunggu File Excel';
          }
        }
        requestAnimationFrame(updatePaperScale);
      }

      document.querySelectorAll('.lampiran-source-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          setLampiranSource(btn.getAttribute('data-lampiran-source'));
        });
      });

      if (toggleMakrabLampiran) {
        toggleMakrabLampiran.addEventListener('change', (e) => {
          showMakrabLampiran = e.target.checked;
          if (makrabLampiranOptions) {
            makrabLampiranOptions.classList.toggle('hidden', !showMakrabLampiran);
          }
          if (lampiranSheet) {
            lampiranSheet.classList.toggle('hidden', !(isInvitationType(activeLetterType) && showMakrabLampiran));
          }
          requestAnimationFrame(updatePaperScale);
        });
      }

      const inputLampiranExcel = document.getElementById('input-lampiran-excel');
      if (inputLampiranExcel) {
        inputLampiranExcel.addEventListener('change', (e) => {
          const file = e.target.files && e.target.files[0];
          if (!file) return;
          if (typeof XLSX === 'undefined') {
            showToast('Library Excel belum termuat, muat ulang halaman.');
            return;
          }

          const reader = new FileReader();
          reader.onload = (ev) => {
            try {
              const data = new Uint8Array(ev.target.result);
              const workbook = XLSX.read(data, { type: 'array' });
              const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
              const rawRows = XLSX.utils.sheet_to_json(firstSheet, { header: 1, defval: '' });

              let dataRows = rawRows.filter((r) => r.some((cell) => String(cell ?? '').trim() !== ''));
              if (dataRows.length > 0) {
                const firstRowJoined = dataRows[0].map((c) => String(c).toLowerCase()).join(' ');
                if (firstRowJoined.includes('waktu') || firstRowJoined.includes('kegiatan') || firstRowJoined.includes('hari')) {
                  dataRows = dataRows.slice(1);
                }
              }

              if (dataRows.length === 0) {
                showToast('File Excel kosong atau format tidak dikenali.');
                return;
              }

              excelRowsCache = dataRows;
              renderRundownFromRows(dataRows);
              if (lampiranSourceBadge) lampiranSourceBadge.textContent = `Excel: ${file.name}`;
              if (excelStatusText) {
                excelStatusText.innerHTML = `<span class="font-bold text-status-hadirText">Berhasil memuat ${dataRows.length} baris</span> dari <strong>${escapeHtml(file.name)}</strong>. Anda tetap bisa mengedit sel langsung di pratinjau.`;
              }
              showToast(`Lampiran berhasil diimpor (${dataRows.length} baris).`);
            } catch (err) {
              console.error(err);
              showToast('Gagal membaca file Excel. Pastikan format .xlsx/.xls/.csv.');
            }
          };
          reader.readAsArrayBuffer(file);
        });
      }

      const btnDownloadExcelSample = document.getElementById('btn-download-excel-sample');
      if (btnDownloadExcelSample) {
        btnDownloadExcelSample.addEventListener('click', () => {
          try {
            if (typeof XLSX === 'undefined') {
              showToast('Library Excel belum termuat.');
              return;
            }
            const sampleData = [
              ['Hari/Tanggal', 'Waktu', 'Kegiatan'],
              ['21 November 2026', '13.00-13.30', 'Kumpul'],
              ['', '13.30-15.30', 'Perjalanan menuju lokasi makrab'],
              ['', '15.30', 'Sampai di lokasi makrab'],
              ['', '15.30-18.00', '- Pengkondisian peserta\n- Ishoma'],
              ['', '18.00-19.00', '- Sholat Isya'],
              ['', '19.00-20.00', '- Pembukaan Makrab\n- Sambutan-sambutan\n- Perkenalan pengurus UKM'],
              ['', '20.00-21.00', 'Games Pos Pos'],
              ['', '21.00-22.30', 'Malam Pengakraban :\n- Pensi\n- Api Unggun\n- Jamming session'],
              ['', '22.30-04.30', 'Tidur'],
              ['22 November 2026', '04.30-05.30', 'Sholat subuh persiapan Gashuku'],
              ['', '05.30-06.00', 'Senam'],
              ['', '06.00-07.00', 'Sarapan'],
              ['', '07.00-07.30', 'Upacara pelantikan & Gashuku'],
              ['', '07.30-09.00', 'Fun Game'],
              ['', '09.00-11.00', 'Mandi'],
              ['', '11.00-12.30', 'ISHOMA'],
              ['', '12.30-13.00', 'Tukar kado'],
              ['', '13.00-15.00', 'Perjalanan Pulang'],
            ];
            const ws = XLSX.utils.aoa_to_sheet(sampleData);
            ws['!cols'] = [{ wch: 20 }, { wch: 16 }, { wch: 48 }];
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Susunan Kegiatan');
            XLSX.writeFile(wb, 'Contoh_Lampiran_Makrab_TKD_UAD.xlsx');
            showToast('Contoh file Excel berhasil diunduh.');
          } catch (err) {
            console.error(err);
            showToast('Gagal membuat file contoh Excel.');
          }
        });
      }

      if (toggleHighlight) {
        toggleHighlight.addEventListener('change', (e) => {
          letterSheet.classList.toggle('clean-export', !e.target.checked);
        });
      }

      const btnReset = document.getElementById('btn-reset');
      if (btnReset) {
        btnReset.addEventListener('click', () => {
          Object.assign(state, DEFAULT_DATA);
          editedKeys.clear();
          INVITATION_DATA.makrab = pickInvitationFields(DEFAULT_DATA);
          INVITATION_DATA.kongres = { ...KONGRES_DEFAULTS };
          LAMPIRAN_TITLE_BY_TYPE.makrab = defaultLampiranTitleHtml;
          LAMPIRAN_TITLE_BY_TYPE.kongres = KONGRES_LAMPIRAN_TITLE_HTML;
          RUNDOWN_HTML_BY_TYPE.makrab = defaultRundownHtml;
          RUNDOWN_HTML_BY_TYPE.kongres = KONGRES_RUNDOWN_HTML;
          recipientLineOverrides.makrab = {};
          recipientLineOverrides.kongres = {};
          recipientByType.makrab = 'gatot';
          recipientByType.kongres = 'fajri';
          Object.assign(kejuaraanHeader, {
            nomor: DEFAULT_DATA.nomor,
            tglHijri: DEFAULT_DATA.tglHijri,
            tglMasehi: DEFAULT_DATA.tglMasehi,
          });
          if (lampiranTitleEl) lampiranTitleEl.innerHTML = defaultLampiranTitleHtml;
          if (rundownTbody) rundownTbody.innerHTML = defaultRundownHtml;
          showMakrabLampiran = false;
          excelRowsCache = null;
          seniorBatchList = [];
          seniorBatchIndex = 0;
          if (toggleMakrabLampiran) toggleMakrabLampiran.checked = false;
          if (makrabLampiranOptions) makrabLampiranOptions.classList.add('hidden');
          if (inputLampiranExcel) inputLampiranExcel.value = '';
          if (inputSeniorExcel) inputSeniorExcel.value = '';
          if (seniorBatchNav) seniorBatchNav.classList.add('hidden');
          setSeniorInputMode('single');
          if (makrabSeniorSapaanSelect) makrabSeniorSapaanSelect.value = DEFAULT_DATA.makrabSeniorSapaan;
          if (makrabSeniorSapaanPreview) makrabSeniorSapaanPreview.textContent = DEFAULT_DATA.makrabSeniorSapaan;
          hydrateInitialValues();
          setLetterType('kejuaraan', true);
          setRecipient('danang');
          setMakrabRecipient('gatot');
          setLampiranSource('template');
          showToast('Isi surat dikembalikan ke contoh awal.');
        });
      }

      function updatePaperScale() {
        const paperWidth = 794;
        const paperMinHeight = 1120;
        letterSheet.style.minHeight = paperMinHeight + 'px';

        if (!paperViewport || paperViewport.clientWidth === 0) return;

        const paddingOffset = window.innerWidth < 640 ? 20 : 32;
        const availableWidth = Math.max(260, paperViewport.clientWidth - paddingOffset);
        const scale = Math.min(1, availableWidth / paperWidth);

        pagesStack.style.transform = `scale(${scale})`;
        paperScaleContainer.style.width = Math.round(paperWidth * scale) + 'px';
        paperScaleContainer.style.height = Math.ceil(pagesStack.scrollHeight * scale) + 'px';
      }

      window.addEventListener('resize', updatePaperScale);

      // Navigasi Bottom Bar Khusus HP (< 768px)
      const formColumn = document.getElementById('form-column');
      const printWrapper = document.getElementById('print-wrapper');
      const mobileTabForm = document.getElementById('mobile-tab-form');
      const mobileTabPreview = document.getElementById('mobile-tab-preview');
      const mobileGotoPreviewBtn = document.getElementById('mobile-goto-preview-btn');

      function setMobileView(view) {
        if (!formColumn || !printWrapper) return;
        const isPreview = view === 'preview';

        formColumn.classList.toggle('hidden', isPreview);
        formColumn.classList.toggle('md:flex', true);
        printWrapper.classList.toggle('hidden', !isPreview);
        printWrapper.classList.toggle('flex', isPreview);
        printWrapper.classList.toggle('md:flex', true);

        if (mobileTabForm && mobileTabPreview) {
          mobileTabForm.className = !isPreview
            ? 'flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-[11px] font-bold transition bg-brand-light dark:bg-brand-blue/25 text-brand-blue dark:text-indigo-300'
            : 'flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue';
          mobileTabPreview.className = isPreview
            ? 'flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-[11px] font-bold transition bg-brand-light dark:bg-brand-blue/25 text-brand-blue dark:text-indigo-300'
            : 'flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-[11px] font-bold transition text-gray-400 hover:text-brand-blue';
        }

        if (isPreview) {
          requestAnimationFrame(() => {
            updatePaperScale();
            window.scrollTo({ top: 0, behavior: 'smooth' });
          });
        }
      }

      if (mobileTabForm) mobileTabForm.addEventListener('click', () => setMobileView('form'));
      if (mobileTabPreview) mobileTabPreview.addEventListener('click', () => setMobileView('preview'));
      if (mobileGotoPreviewBtn) mobileGotoPreviewBtn.addEventListener('click', () => setMobileView('preview'));

      function loadSavedStaticAssets() {
        try {
          const savedBasmalah = localStorage.getItem('ukm_tkd_basmalah');

          // Logo kiri & kanan selalu diambil dari pengaturan_profil (database).
          if (savedBasmalah) {
            const basEl = document.getElementById('preview-basmalah');
            if (basEl) basEl.innerHTML = `<img src="${savedBasmalah}" alt="Basmalah" style="max-height:34px;max-width:360px;object-fit:contain;" />`;
          }
        } catch (err) {
          console.warn('Gagal memuat aset tersimpan:', err);
        }
      }

      function syncAktifWatermark() {
        const logoLeft = document.getElementById('preview-logo-left');
        const targets = [
          { el: document.getElementById('aktif-watermark-inner'), suffix: 'WmMain' },
          { el: document.getElementById('lampiran-watermark-inner'), suffix: 'WmLamp' },
        ];
        if (logoLeft) {
          targets.forEach(({ el, suffix }) => {
            if (!el) return;
            el.innerHTML = logoLeft.innerHTML.replace(/tkdTopArc/g, `tkdTopArc${suffix}`);
            const imgOrSvg = el.querySelector('img, svg');
            if (imgOrSvg) {
              imgOrSvg.style.width = '540px';
              imgOrSvg.style.height = '540px';
              imgOrSvg.style.maxHeight = '540px';
              imgOrSvg.style.maxWidth = '540px';
              imgOrSvg.style.objectFit = 'contain';
            }
          });
        }

        const mainKop = document.getElementById('main-kop-block');
        const lampKop = document.getElementById('lampiran-kop-container');
        if (mainKop && lampKop) {
          lampKop.innerHTML = mainKop.innerHTML
            .replace(/id="preview-logo-left"/g, '')
            .replace(/id="preview-logo-right"/g, '')
            .replace(/id="kop-divider"/g, '')
            .replace(/tkdTopArc/g, 'tkdTopArcLampKop')
            .replace(/uadOuterArc/g, 'uadOuterArcLampKop');
        }
      }

      function setupSignatureUploader(inputId, clearBtnId, previewIds, storageKey) {
        const inputEl = document.getElementById(inputId);
        const clearBtn = document.getElementById(clearBtnId);
        const previewEls = previewIds.map((id) => document.getElementById(id)).filter(Boolean);

        function applyImage(dataUrl) {
          previewEls.forEach((el) => {
            el.innerHTML = dataUrl
              ? `<img src="${dataUrl}" alt="Tanda Tangan" style="max-height:100%;max-width:170px;object-fit:contain;" />`
              : '';
          });
          if (clearBtn) clearBtn.classList.toggle('hidden', !dataUrl);
        }

        try {
          const saved = localStorage.getItem(storageKey);
          if (saved) applyImage(saved);
        } catch (err) {
          console.warn(err);
        }

        if (inputEl) {
          inputEl.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
              const dataUrl = ev.target.result;
              applyImage(dataUrl);
              try {
                localStorage.setItem(storageKey, dataUrl);
              } catch (err) {
                console.warn(err);
              }
              showToast('Gambar tanda tangan berhasil dipasang.');
            };
            reader.readAsDataURL(file);
          });
        }

        if (clearBtn) {
          clearBtn.addEventListener('click', () => {
            applyImage('');
            if (inputEl) inputEl.value = '';
            try {
              localStorage.removeItem(storageKey);
            } catch (err) {
              console.warn(err);
            }
            showToast('Gambar tanda tangan dihapus.');
          });
        }
      }

      setupSignatureUploader('input-ttd-1', 'clear-ttd-1', ['preview-ttd-1', 'preview-ttd-makrab-ketua'], 'ukm_tkd_ttd_1');
      setupSignatureUploader('input-ttd-2', 'clear-ttd-2', ['preview-ttd-2'], 'ukm_tkd_ttd_2');
      setupSignatureUploader('input-ttd-3', 'clear-ttd-3', ['preview-ttd-3'], 'ukm_tkd_ttd_3');
      setupSignatureUploader('input-ttd-makrab-1', 'clear-ttd-makrab-1', ['preview-ttd-makrab-1'], 'ukm_tkd_ttd_makrab_1');
      setupSignatureUploader('input-ttd-makrab-2', 'clear-ttd-makrab-2', ['preview-ttd-makrab-2'], 'ukm_tkd_ttd_makrab_2');

      function sanitizeFileName(str) {
        return String(str || '')
          .trim()
          .replace(/[^a-zA-Z0-9\s_-]/g, '')
          .replace(/\s+/g, '_')
          .slice(0, 60);
      }

      function getExportFileName(ext) {
        if (activeLetterType === 'kejuaraan') {
          const rec = KEJUARAAN_RECIPIENTS[activeRecipient];
          return `Surat_Undangan_Kejuaraan_${sanitizeFileName(rec ? rec.label : 'UKM')}.${ext}`;
        }
        if (isInvitationType(activeLetterType)) {
          const typeLabel = activeLetterType === 'kongres' ? 'Kongres' : 'Makrab';
          if (activeMakrabRecipient === 'senior') {
            return `Surat_Undangan_${typeLabel}_${sanitizeFileName(state.makrabSeniorNama || 'Senior')}.${ext}`;
          }
          const rec = getResolvedMakrabPreset(activeMakrabRecipient);
          return `Surat_Undangan_${typeLabel}_${sanitizeFileName(rec ? rec.label : 'UKM')}.${ext}`;
        }
        return `Surat_Keterangan_Aktif_${sanitizeFileName(state.aktifNama || 'Mahasiswa')}.${ext}`;
      }

      function getSeniorBatchFilename(item, idx, ext) {
        const numPrefix = (item.nomor || '').split('/')[0].replace(/[^a-zA-Z0-9]/g, '') || String(idx + 1).padStart(3, '0');
        const typeLabel = activeLetterType === 'kongres' ? 'Kongres' : 'Makrab';
        return `${numPrefix}_Surat_Undangan_${typeLabel}_${sanitizeFileName(item.nama || 'Senior')}.${ext}`;
      }

      async function imageUrlToDataUrl(src) {
        if (!src) return '';
        if (src.startsWith('data:')) return src;
        try {
          const response = await fetch(src, { credentials: 'same-origin' });
          if (!response.ok) return src;
          const blob = await response.blob();
          return await new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = () => resolve(String(reader.result || ''));
            reader.onerror = () => resolve(src);
            reader.readAsDataURL(blob);
          });
        } catch (err) {
          return src;
        }
      }

      async function getContainerImageDataUrl(containerId, pixelSize = 260) {
        const el = document.getElementById(containerId);
        if (!el) return '';
        const img = el.querySelector('img');
        if (img && img.src) return await imageUrlToDataUrl(img.src);
        const svg = el.querySelector('svg');
        if (svg) {
          return (await svgElementToPngUrl(svg, pixelSize)) || '';
        }
        return '';
      }

      async function buildWordSingleBodyHtml(assets) {
        const kopHtml = `
          <table style="width:100%;border-collapse:collapse;">
            <tr>
              <td style="width:92px;vertical-align:middle;text-align:left;">
                ${assets.leftLogo ? `<img src="${assets.leftLogo}" width="84" height="84" style="width:84px;height:84px;object-fit:contain;" />` : ''}
              </td>
              <td style="text-align:center;vertical-align:middle;line-height:1.15;">
                <div style="font-size:14pt;font-weight:bold;">${KOP_STATIC.kopTop}</div>
                <div style="font-size:20pt;font-weight:bold;color:#e11d1d;">${KOP_STATIC.kopMain}</div>
                <div style="font-size:11pt;">${KOP_STATIC.kopUniv}</div>
                <div style="font-size:8.5pt;font-style:italic;">${KOP_STATIC.kopAddress}</div>
              </td>
              <td style="width:92px;vertical-align:middle;text-align:right;">
                ${assets.rightLogo ? `<img src="${assets.rightLogo}" width="84" height="84" style="width:84px;height:84px;object-fit:contain;" />` : ''}
              </td>
            </tr>
          </table>
          <div style="border-bottom:4px double #000;margin-top:6px;margin-bottom:8px;"></div>
        `;

        const basmalahHtml =
          activeLetterType === 'aktif'
            ? ''
            : assets.basmalahImg
            ? `<div style="text-align:center;margin:4px 0 8px 0;"><img src="${assets.basmalahImg}" height="28" style="height:28px;object-fit:contain;" /></div>`
            : `<div style="text-align:center;font-size:16pt;margin:4px 0 8px 0;">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيْمِ</div>`;

        let bodyHtml = '';
        let sigHtml = '';

        if (activeLetterType === 'kejuaraan') {
          const rec = KEJUARAAN_RECIPIENTS[activeRecipient];
          bodyHtml = `
            <table style="width:100%;border-collapse:collapse;font-size:11.5pt;">
              <tr>
                <td style="width:58%;vertical-align:top;">
                  <table style="border-collapse:collapse;font-size:11.5pt;">
                    <tr><td style="width:54px;">Nomor</td><td style="width:12px;">:</td><td>${escapeHtml(state.nomor)}</td></tr>
                    <tr><td>Lamp.</td><td>:</td><td>-</td></tr>
                    <tr><td>Hal</td><td>:</td><td><b>Surat Undangan</b></td></tr>
                  </table>
                </td>
                <td style="width:42%;text-align:right;vertical-align:top;">
                  <div>Yogyakarta, <span style="border-bottom:1px solid #000;">${escapeHtml(state.tglHijri)}</span></div>
                  <div>${escapeHtml(state.tglMasehi)}</div>
                </td>
              </tr>
            </table>
            <div style="margin-top:18px;font-size:11.5pt;line-height:1.4;">
              <div>Yth. <b>${escapeHtml(rec.line1)}</b></div>
              <div><b>${escapeHtml(rec.line2)}</b></div>
              ${rec.line3 ? `<div><b>${escapeHtml(rec.line3)}</b></div>` : ''}
              <div>di Tempat</div>
            </div>
            <p style="margin-top:14px;font-style:italic;">Assalamu’alaikum Wr.Wb.</p>
            <p style="text-align:justify;text-indent:36px;margin-top:8px;">
              Sehubungan dengan akan diselenggarakannya <b>“${escapeHtml(state.namaAcara.toUpperCase())}”</b> pada:
            </p>
            <table style="margin-left:38px;border-collapse:collapse;font-size:11.5pt;">
              <tr><td style="width:82px;">Hari</td><td style="width:14px;">:</td><td>${escapeHtml(state.hariAcara)}</td></tr>
              <tr><td>Tanggal</td><td>:</td><td>${escapeHtml(state.tglAcara)}</td></tr>
              <tr><td>Tempat</td><td>:</td><td>${escapeHtml(state.tempatAcara)}</td></tr>
            </table>
            ${
              rec.hasDetailTable
                ? `
                  <p style="text-align:justify;margin-top:12px;">Dengan ini kami mengundang <b>Bapak beserta 2 Staff Bimawa</b> untuk dapat mendampingi kami dalam <i>event</i> ini:</p>
                  <table style="margin-left:38px;border-collapse:collapse;font-size:11.5pt;">
                    <tr><td style="width:82px;vertical-align:top;">Nama</td><td style="width:14px;vertical-align:top;">:</td><td>Danang Sukantar, M.Pd.</td></tr>
                    <tr><td style="vertical-align:top;">Jabatan</td><td style="vertical-align:top;">:</td><td>Kepala Bidang Pembinaan Organisasi Kemahasiswaan dan Prestasi Mahasiswa</td></tr>
                  </table>
                  <p style="text-align:justify;text-indent:36px;margin-top:12px;">Demikian surat undangan ini kami sampaikan, atas perhatian dan dukungannya kami ucapkan terima kasih.</p>
                `
                : `
                  <p style="text-align:justify;margin-top:12px;">Dengan ini kami mengundang <b>Bapak</b> untuk dapat mendampingi kami dalam <i>event</i> ini. Demikian surat undangan ini kami sampaikan, atas perhatian dan dukungannya kami ucapkan terima kasih.</p>
                `
            }
            <p style="font-style:italic;margin-top:6px;">Wassalamu’alaikum Wr.Wb.</p>
          `;

          sigHtml = `
            <table style="width:100%;border-collapse:collapse;text-align:center;margin-top:20px;font-size:11.5pt;">
              <tr>
                <td style="width:50%;vertical-align:top;">
                  <div><b>${escapeHtml(state.ttd1Jabatan)}</b></div>
                  <div style="height:62px;">${assets.ttd1 ? `<img src="${assets.ttd1}" height="58" style="height:58px;object-fit:contain;" />` : ''}</div>
                  <div><u>${escapeHtml(state.ttd1Nama)}</u></div>
                  <div>${escapeHtml(state.ttd1Nim)}</div>
                </td>
                <td style="width:50%;vertical-align:top;">
                  <div><b>${escapeHtml(state.ttd2Jabatan)}</b></div>
                  <div style="height:62px;">${assets.ttd2 ? `<img src="${assets.ttd2}" height="58" style="height:58px;object-fit:contain;" />` : ''}</div>
                  <div><u>${escapeHtml(state.ttd2Nama)}</u></div>
                  <div>${escapeHtml(state.ttd2Nim)}</div>
                </td>
              </tr>
            </table>
            <div style="text-align:center;margin-top:14px;font-size:11.5pt;">
              <div><b><i>${escapeHtml(state.ttd3Jabatan)}</i></b></div>
              <div style="height:58px;">${assets.ttd3 ? `<img src="${assets.ttd3}" height="54" style="height:54px;object-fit:contain;" />` : ''}</div>
              <div>${state.ttd3Nim ? `<u>${escapeHtml(state.ttd3Nama)}</u>` : escapeHtml(state.ttd3Nama)}</div>
              ${state.ttd3Nim ? `<div>${escapeHtml(state.ttd3Nim)}</div>` : ''}
            </div>
          `;
        } else if (isInvitationType(activeLetterType)) {
          const rec = getResolvedMakrabPreset(activeMakrabRecipient);
          const tujuanHtml = rec.isSenior
            ? `<div><b>Yth.</b></div><div><b>${escapeHtml(state.makrabSeniorSapaan)} ${escapeHtml(state.makrabSeniorNama)}</b></div><div><b>Di tempat</b></div>`
            : `<div><b>${escapeHtml(rec.line1)}</b></div><div><b>${escapeHtml(rec.line2)}</b></div><div><b>Di tempat</b></div>`;

          bodyHtml = `
            <table style="width:100%;border-collapse:collapse;font-size:11.5pt;">
              <tr>
                <td style="width:58%;vertical-align:top;">
                  <table style="border-collapse:collapse;font-size:11.5pt;">
                    <tr><td style="width:58px;">Nomor</td><td style="width:12px;">:</td><td>${escapeHtml(state.nomor)}</td></tr>
                    <tr><td>Lamp.</td><td>:</td><td>${escapeHtml(state.makrabLamp)}</td></tr>
                    <tr><td>Perihal</td><td>:</td><td>${escapeHtml(state.makrabPerihal)}</td></tr>
                  </table>
                </td>
                <td style="width:42%;text-align:right;vertical-align:top;">
                  <div>Yogyakarta, <span style="border-bottom:1px solid #000;">${escapeHtml(state.tglHijri)}</span></div>
                  <div>${escapeHtml(state.tglMasehi)}</div>
                </td>
              </tr>
            </table>
            <div style="margin-top:16px;font-size:11.5pt;line-height:1.4;">${tujuanHtml}</div>
            <p style="margin-top:12px;font-style:italic;">Assalamu’alaikum Wr. Wb.</p>
            <p style="text-align:justify;text-indent:36px;margin-top:6px;">
              Puji dan Syukur senantiasa kita panjatkan kehadirat Allah SWT, atas Rahmat dan hidayah-Nya kepada kita semua. Aamiin.
            </p>
            <p style="text-align:justify;text-indent:36px;margin-top:4px;">
              Dengan hormat, kami sampaikan bahwa dalam rangka kegiatan <b>${escapeHtml(state.makrabAcara)}</b> yang akan dilaksanakan pada:
            </p>
            <table style="margin-left:38px;border-collapse:collapse;font-size:11.5pt;">
              <tr><td style="width:94px;">Hari/Tanggal</td><td style="width:14px;">:</td><td>${escapeHtml(state.makrabHariTgl)}</td></tr>
              <tr><td>Waktu</td><td>:</td><td>${escapeHtml(state.makrabWaktu)}</td></tr>
              <tr><td>Tempat</td><td>:</td><td>${escapeHtml(state.makrabTempat)}</td></tr>
            </table>
            <p style="text-align:justify;text-indent:36px;margin-top:10px;">
              Kami atas nama Unit Kegiatan Mahasiswa Tae Kwon Do UAD bermaksud untuk mengundang <b>${escapeHtml(rec.calloutBold)}</b>${escapeHtml(rec.calloutSuffix)}
            </p>
            <p style="text-align:justify;text-indent:36px;margin-top:4px;">
              Demikian surat undangan ini kami buat, atas perhatian dan ${escapeHtml(rec.closingPhrase)} kami ucapkan terima kasih.
            </p>
            <p style="font-style:italic;margin-top:4px;">Wassalamu’alaikum Wr. Wb.</p>
          `;

          sigHtml = `
            <table style="width:100%;border-collapse:collapse;text-align:center;margin-top:14px;font-size:11.5pt;">
              <tr>
                <td style="width:50%;vertical-align:top;">
                  <div><b>Ketua Pelaksana</b></div>
                  <div style="height:54px;">${assets.ttdMakrab1 ? `<img src="${assets.ttdMakrab1}" height="50" style="height:50px;object-fit:contain;" />` : ''}</div>
                  <div><b><u>${escapeHtml(state.makrabKetuaNama)}</u></b></div>
                  <div>${escapeHtml(state.makrabKetuaNim)}</div>
                </td>
                <td style="width:50%;vertical-align:top;">
                  <div><b>Sekretaris Pelaksana</b></div>
                  <div style="height:54px;">${assets.ttdMakrab2 ? `<img src="${assets.ttdMakrab2}" height="50" style="height:50px;object-fit:contain;" />` : ''}</div>
                  <div><b><u>${escapeHtml(state.makrabSekreNama)}</u></b></div>
                  <div>${escapeHtml(state.makrabSekreNim)}</div>
                </td>
              </tr>
            </table>
            <div style="text-align:center;margin-top:10px;font-size:11.5pt;">
              <div><b>Mengetahui,</b></div>
              <div><b>${escapeHtml(state.ttd1Jabatan)}</b></div>
              <div style="height:52px;">${assets.ttd1 ? `<img src="${assets.ttd1}" height="48" style="height:48px;object-fit:contain;" />` : ''}</div>
              <div><b><u>${escapeHtml(state.ttd1Nama)}</u></b></div>
              <div>${escapeHtml(state.ttd1Nim)}</div>
            </div>
          `;
        } else {
          bodyHtml = `
            <div style="text-align:center;margin-top:14px;">
              <div style="font-size:13pt;font-weight:bold;text-decoration:underline;">SURAT KETERANGAN AKTIF KEGIATAN MAHASISWA</div>
              <div style="font-size:12pt;font-weight:bold;margin-top:3px;">Nomor : ${escapeHtml(state.nomor)}</div>
            </div>
            <div style="margin-top:16px;font-size:12pt;">
              <div>Yang bertanda tangan dibawah ini :</div>
              <table style="width:100%;border-collapse:collapse;font-size:12pt;margin-top:2px;">
                <tr><td style="width:96px;">Nama</td><td style="width:14px;">:</td><td>${escapeHtml(state.ttd1Nama)}</td></tr>
                <tr><td>Jabatan</td><td>:</td><td>Ketua Unit Kegiatan Mahasiswa Tae Kwon Do</td></tr>
              </table>
            </div>
            <div style="margin-top:13px;font-size:12pt;">
              <div>Dengan ini menerangkan bahwa mahasiswa :</div>
              <table style="width:100%;border-collapse:collapse;font-size:12pt;margin-top:2px;">
                <tr><td style="width:96px;">Nama</td><td style="width:14px;">:</td><td>${escapeHtml(state.aktifNama)}</td></tr>
                <tr><td>NIM</td><td>:</td><td>${escapeHtml(state.aktifNim)}</td></tr>
                <tr><td>Prodi</td><td>:</td><td>${escapeHtml(state.aktifProdi)}</td></tr>
              </table>
            </div>
            <p style="text-align:justify;text-indent:36px;margin-top:15px;margin-bottom:0;font-size:12pt;line-height:1.35;">
              Adalah anggota aktif Unit Kegiatan Mahasiswa (UKM) Tae Kwon Do Universitas Ahmad Dahlan.${String(state.aktifKeperluan || '').trim() ? ` ${escapeHtml(state.aktifKeperluan.trim())}` : ''}
            </p>
            <p style="text-align:justify;text-indent:36px;margin-top:0;font-size:12pt;line-height:1.35;">
              Demikian surat ini kami buat dengan sebenarnya untuk dipergunakan sebaik-baiknya.
            </p>
            <div style="margin-top:21px;margin-left:58%;font-size:12pt;">
              Yogyakarta, ${escapeHtml(state.aktifTanggal)}
            </div>
          `;

          sigHtml = `
            <table style="width:100%;border-collapse:collapse;text-align:center;margin-top:18px;font-size:12pt;">
              <tr>
                <td style="width:50%;vertical-align:top;">
                  <div>${escapeHtml(state.ttd1Jabatan)}</div>
                  <div style="height:56px;">${assets.ttd1 ? `<img src="${assets.ttd1}" height="50" style="height:50px;object-fit:contain;" />` : ''}</div>
                  <div><u>${escapeHtml(state.ttd1Nama)}</u></div>
                  <div>${escapeHtml(state.ttd1Nim)}</div>
                </td>
                <td style="width:50%;vertical-align:top;">
                  <div>${escapeHtml(state.ttd2Jabatan)}</div>
                  <div style="height:56px;">${assets.ttd2 ? `<img src="${assets.ttd2}" height="50" style="height:50px;object-fit:contain;" />` : ''}</div>
                  <div><u>${escapeHtml(state.ttd2Nama)}</u></div>
                  <div>${escapeHtml(state.ttd2Nim)}</div>
                </td>
              </tr>
            </table>
          `;
        }

        let lampiranWordHtml = '';
        if (isInvitationType(activeLetterType) && showMakrabLampiran) {
          const titleEl = document.getElementById('makrab-lampiran-title');
          const tableEl = document.getElementById('makrab-rundown-table');
          lampiranWordHtml = `
            <br clear="all" style="page-break-before:always;" />
            ${kopHtml}
            <div style="font-size:10pt;font-style:italic;">Lampiran I</div>
            <div style="text-align:center;font-weight:bold;font-size:11pt;margin:6px 0 10px 0;">
              ${titleEl ? titleEl.innerHTML : 'SUSUNAN KEGIATAN'}
            </div>
            <table style="width:100%;border-collapse:collapse;font-size:9.5pt;" border="1" cellpadding="4">
              ${tableEl ? tableEl.innerHTML : ''}
            </table>
          `;
        }

        return `${kopHtml}${basmalahHtml}${bodyHtml}${sigHtml}${lampiranWordHtml}`;
      }

      function wrapWordDocumentHtml(innerHtml) {
        return `
          <html xmlns:o="urn:schemas-microsoft-com:office:office"
                xmlns:w="urn:schemas-microsoft-com:office:word"
                xmlns="http://www.w3.org/TR/REC-html40">
          <head>
            <meta charset="utf-8" />
            <style>
              @page Section1 {
                size: 210mm 297mm;
                margin: 12mm 16mm 12mm 16mm;
                mso-header-margin: 10mm;
                mso-footer-margin: 10mm;
              }
              div.Section1 { page: Section1; }
              body { font-family: "Times New Roman", Times, serif; color: #000000; font-size: 11.5pt; line-height: 1.38; }
              p { margin: 4px 0; }
              table { border-collapse: collapse; }
            </style>
          </head>
          <body><div class="Section1">${innerHtml}</div></body>
          </html>
        `;
      }

      async function collectWordAssets() {
        return {
          leftLogo: await getContainerImageDataUrl('preview-logo-left', 280),
          rightLogo: await getContainerImageDataUrl('preview-logo-right', 280),
          basmalahImg: document.querySelector('#preview-basmalah img') ? document.querySelector('#preview-basmalah img').src : '',
          ttd1: await getContainerImageDataUrl('preview-ttd-1', 220),
          ttd2: await getContainerImageDataUrl('preview-ttd-2', 220),
          ttd3: await getContainerImageDataUrl('preview-ttd-3', 220),
          ttdMakrab1: await getContainerImageDataUrl('preview-ttd-makrab-1', 220),
          ttdMakrab2: await getContainerImageDataUrl('preview-ttd-makrab-2', 220),
        };
      }

      const btnDownloadWord = document.getElementById('btn-download-word');
      if (btnDownloadWord) {
        btnDownloadWord.addEventListener('click', async () => {
          try {
            const assets = await collectWordAssets();
            const content = await buildWordSingleBodyHtml(assets);
            const fullHtml = wrapWordDocumentHtml(content);
            const blob = new Blob(['\ufeff', fullHtml], { type: 'application/msword;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = getExportFileName('doc');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            showToast('File Word (.doc) berhasil diunduh.');
          } catch (err) {
            console.error(err);
            showToast('Gagal mengekspor file Word.');
          }
        });
      }

      const btnBatchWordZip = document.getElementById('btn-batch-word-zip');
      if (btnBatchWordZip) {
        btnBatchWordZip.addEventListener('click', async () => {
          if (!seniorBatchList.length) return showToast('Upload daftar Excel senior terlebih dahulu.');
          if (typeof JSZip === 'undefined') return showToast('Library ZIP belum termuat.');

          const prevIdx = seniorBatchIndex;
          try {
            const assets = await collectWordAssets();
            const zip = new JSZip();
            const usedNames = new Set();

            for (let i = 0; i < seniorBatchList.length; i++) {
              const item = seniorBatchList[i];
              applySeniorBatchItem(i);
              const content = await buildWordSingleBodyHtml(assets);
              const fullHtml = wrapWordDocumentHtml(content);
              let fname = getSeniorBatchFilename(item, i, 'doc');
              if (usedNames.has(fname)) fname = fname.replace(/\.doc$/, `_${i + 1}.doc`);
              usedNames.add(fname);
              zip.file(fname, '\ufeff' + fullHtml);
            }

            const zipBlob = await zip.generateAsync({ type: 'blob' });
            const url = URL.createObjectURL(zipBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `Word_Surat_Undangan_${activeLetterType === 'kongres' ? 'Kongres' : 'Makrab'}_Senior_${seniorBatchList.length}_Surat.zip`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            showToast(`Berhasil mengunduh ${seniorBatchList.length} file Word dalam .ZIP!`);
          } catch (err) {
            console.error(err);
            showToast('Gagal mengekspor Word massal (.ZIP).');
          } finally {
            applySeniorBatchItem(prevIdx);
          }
        });
      }

      const btnBatchWordMerged = document.getElementById('btn-batch-word-merged');
      if (btnBatchWordMerged) {
        btnBatchWordMerged.addEventListener('click', async () => {
          if (!seniorBatchList.length) return showToast('Upload daftar Excel senior terlebih dahulu.');
          const prevIdx = seniorBatchIndex;
          try {
            const assets = await collectWordAssets();
            const pages = [];
            for (let i = 0; i < seniorBatchList.length; i++) {
              applySeniorBatchItem(i);
              pages.push(await buildWordSingleBodyHtml(assets));
            }
            const mergedHtml = wrapWordDocumentHtml(
              pages.join('<br clear="all" style="page-break-before:always;" />')
            );
            const blob = new Blob(['\ufeff', mergedHtml], { type: 'application/msword;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `Gabungan_Surat_Undangan_${activeLetterType === 'kongres' ? 'Kongres' : 'Makrab'}_Senior_${seniorBatchList.length}_Surat.doc`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            showToast(`Berhasil mengunduh 1 file Word gabungan (${seniorBatchList.length} surat)!`);
          } catch (err) {
            console.error(err);
            showToast('Gagal membuat file Word gabungan.');
          } finally {
            applySeniorBatchItem(prevIdx);
          }
        });
      }

      const svgPngCache = new Map();
      function svgElementToPngUrl(svgEl, pixelSize = 512) {
        return new Promise((resolve) => {
          try {
            const clone = svgEl.cloneNode(true);
            clone.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
            clone.setAttribute('width', String(pixelSize));
            clone.setAttribute('height', String(pixelSize));
            const svgStr = new XMLSerializer().serializeToString(clone);
            if (svgPngCache.has(svgStr)) return resolve(svgPngCache.get(svgStr));

            const blob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const img = new Image();
            img.onload = () => {
              const canvas = document.createElement('canvas');
              canvas.width = pixelSize;
              canvas.height = pixelSize;
              const ctx = canvas.getContext('2d');
              ctx.drawImage(img, 0, 0, pixelSize, pixelSize);
              URL.revokeObjectURL(url);
              const pngUrl = canvas.toDataURL('image/png');
              svgPngCache.set(svgStr, pngUrl);
              resolve(pngUrl);
            };
            img.onerror = () => {
              URL.revokeObjectURL(url);
              resolve(null);
            };
            img.src = url;
          } catch (err) {
            resolve(null);
          }
        });
      }

      async function buildCleanPdfClone(includeLampiran) {
        // Buat wrapper terisolasi tepat 793px (lebar A4) tanpa offset grid/overflow dari halaman utama
        const exportRoot = document.createElement('div');
        exportRoot.style.cssText = 'width:793px;margin:0;padding:0;background:#ffffff;box-sizing:border-box;';

        // Kloning halaman 1 (Surat Utama)
        const page1 = letterSheet.cloneNode(true);
        page1.removeAttribute('id');
        page1.classList.add('clean-export');
        page1.style.cssText =
          'width:793px;height:1120px;min-height:1120px;max-height:1120px;margin:0;padding:30px 58px 26px 58px;border-radius:0;box-shadow:none;background:#ffffff;position:relative;overflow:hidden;box-sizing:border-box;transform:none;';
        page1.querySelectorAll('.sample-highlight').forEach((el) => {
          el.style.backgroundColor = 'transparent';
          el.style.padding = '0';
        });
        page1.querySelectorAll('.no-print').forEach((el) => el.remove());
        exportRoot.appendChild(page1);

        // Kloning halaman 2 dst. (Lampiran I) jika aktif
        if (includeLampiran && lampiranSheet) {
          const page2 = lampiranSheet.cloneNode(true);
          page2.removeAttribute('id');
          page2.classList.remove('hidden');
          page2.style.cssText =
            'width:793px;min-height:1120px;margin:0;padding:30px 58px 26px 58px;border-radius:0;box-shadow:none;background:#ffffff;position:relative;overflow:hidden;box-sizing:border-box;transform:none;page-break-before:always;break-before:page;';
          page2.querySelectorAll('.no-print').forEach((el) => el.remove());
          exportRoot.appendChild(page2);
        }

        // Konversi semua inline <svg> di dalam kloning menjadi <img> PNG agar logo & watermark tampil tajam
        const svgs = Array.from(exportRoot.querySelectorAll('svg'));
        for (const svg of svgs) {
          const isWatermark = Boolean(svg.closest('#aktif-watermark, #lampiran-watermark'));
          const displaySize = isWatermark ? 540 : 94;
          const renderPixels = isWatermark ? 700 : 320;
          const pngUrl = await svgElementToPngUrl(svg, renderPixels);
          if (!pngUrl) continue;

          const img = document.createElement('img');
          img.src = pngUrl;
          img.width = displaySize;
          img.height = displaySize;
          img.style.width = displaySize + 'px';
          img.style.height = displaySize + 'px';
          img.style.display = 'block';
          img.style.objectFit = 'contain';
          img.style.margin = '0 auto';

          svg.parentNode.replaceChild(img, svg);
        }

        return exportRoot;
      }

      // Opsi html2pdf standar A4 tanpa distorsi windowWidth / offset scroll
      function getPdfOptions(filename) {
        const opt = {
          margin: 0,
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: {
            scale: 2,
            useCORS: true,
            logging: false,
            scrollX: 0,
            scrollY: 0,
            backgroundColor: '#ffffff',
          },
          pagebreak: { mode: ['css', 'legacy'] },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        };
        if (filename) opt.filename = filename;
        return opt;
      }

      // Ekspor Massal 3: Unduh Semua PDF dalam 1 file .ZIP
      const btnBatchPdfZip = document.getElementById('btn-batch-pdf-zip');
      const btnBatchPdfLabel = document.getElementById('btn-batch-pdf-label');
      if (btnBatchPdfZip) {
        btnBatchPdfZip.addEventListener('click', async () => {
          if (!seniorBatchList.length) return showToast('Upload daftar Excel senior terlebih dahulu.');
          if (typeof html2pdf === 'undefined' || typeof JSZip === 'undefined') {
            return showToast('Library PDF/ZIP belum termuat.');
          }

          btnBatchPdfZip.disabled = true;
          const prevIdx = seniorBatchIndex;

          try {
            const zip = new JSZip();
            const usedNames = new Set();

            for (let i = 0; i < seniorBatchList.length; i++) {
              const item = seniorBatchList[i];
              if (btnBatchPdfLabel) btnBatchPdfLabel.textContent = `Memproses PDF ${i + 1}/${seniorBatchList.length}...`;
              applySeniorBatchItem(i);
              await new Promise((r) => setTimeout(r, 30));

              const exportClone = await buildCleanPdfClone(showMakrabLampiran);
              const pdfBlob = await html2pdf()
                .set(getPdfOptions())
                .from(exportClone)
                .outputPdf('blob');

              let fname = getSeniorBatchFilename(item, i, 'pdf');
              if (usedNames.has(fname)) {
                fname = fname.replace(/\.pdf$/, `_${i + 1}.pdf`);
              }
              usedNames.add(fname);
              zip.file(fname, pdfBlob);
            }

            if (btnBatchPdfLabel) btnBatchPdfLabel.textContent = 'Mengemas .ZIP...';
            const zipBlob = await zip.generateAsync({ type: 'blob' });
            const url = URL.createObjectURL(zipBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `PDF_Surat_Undangan_${activeLetterType === 'kongres' ? 'Kongres' : 'Makrab'}_Senior_${seniorBatchList.length}_Surat.zip`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            showToast(`Berhasil mengunduh ${seniorBatchList.length} file PDF dalam .ZIP!`);
          } catch (err) {
            console.error(err);
            showToast('Gagal memproses ekspor PDF massal.');
          } finally {
            applySeniorBatchItem(prevIdx);
            if (btnBatchPdfLabel) btnBatchPdfLabel.textContent = 'Unduh Semua PDF (.ZIP)';
            btnBatchPdfZip.disabled = false;
          }
        });
      }

      // Ekspor ke PDF menggunakan html2pdf.js (kloning terisolasi agar tidak bergeser/terpotong)
      document.getElementById('btn-download-pdf').addEventListener('click', async () => {
        try {
          if (typeof html2pdf === 'undefined') {
            showToast('Library PDF belum termuat, gunakan Cetak langsung.');
            return;
          }

          const includeLampiran = isInvitationType(activeLetterType) && showMakrabLampiran;
          const exportClone = await buildCleanPdfClone(includeLampiran);

          html2pdf()
            .set(getPdfOptions(getExportFileName('pdf')))
            .from(exportClone)
            .save()
            .then(() => {
              showToast('File PDF berhasil diunduh.');
            })
            .catch((err) => {
              console.error(err);
              showToast('Gagal membuat PDF.');
            });
        } catch (err) {
          console.error(err);
          showToast('Terjadi kesalahan saat ekspor PDF.');
        }
      });

      document.getElementById('btn-copy-text').addEventListener('click', () => {
        try {
          const activeBody =
            activeLetterType === 'kejuaraan'
              ? document.getElementById('body-kejuaraan')
              : isInvitationType(activeLetterType)
              ? document.getElementById('body-makrab')
              : document.getElementById('body-aktif');

          const textParts = [
            `${KOP_STATIC.kopTop}\n${KOP_STATIC.kopMain}\n${KOP_STATIC.kopUniv}\n${KOP_STATIC.kopAddress}\n`,
            activeBody ? activeBody.innerText.trim() : '',
          ];
          if (isInvitationType(activeLetterType)) {
            textParts.push(`\nKetua Pelaksana: ${state.makrabKetuaNama} (${state.makrabKetuaNim})`);
            textParts.push(`Sekretaris Pelaksana: ${state.makrabSekreNama} (${state.makrabSekreNim})`);
            textParts.push(`Mengetahui, ${state.ttd1Jabatan}: ${state.ttd1Nama} (${state.ttd1Nim})`);
          } else {
            textParts.push(`\n${state.ttd1Jabatan}: ${state.ttd1Nama} (${state.ttd1Nim})`);
            textParts.push(`${state.ttd2Jabatan}: ${state.ttd2Nama} (${state.ttd2Nim})`);
            if (activeLetterType === 'kejuaraan') {
              textParts.push(`${state.ttd3Jabatan}: ${state.ttd3Nama}`);
            }
          }

          const textarea = document.createElement('textarea');
          textarea.value = textParts.join('\n');
          textarea.style.position = 'fixed';
          textarea.style.opacity = '0';
          document.body.appendChild(textarea);
          textarea.select();
          document.execCommand('copy');
          document.body.removeChild(textarea);
          showToast('Teks surat berhasil disalin ke clipboard.');
        } catch (err) {
          console.error(err);
          showToast('Gagal menyalin teks.');
        }
      });

      document.getElementById('btn-print').addEventListener('click', () => {
        window.print();
      });

      // Sinkronisasi Dark Mode dengan key yang sama seperti Dashboard Sekretaris
      function applyTheme(isDark) {
        const html = document.documentElement;
        const icon = document.getElementById('theme-icon');
        const label = document.getElementById('theme-label');
        html.classList.toggle('dark', isDark);
        html.classList.toggle('light', !isDark);
        if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        if (label) label.textContent = isDark ? 'Light Mode' : 'Dark Mode';
      }

      const themeToggleBtn = document.getElementById('themeToggle');
      if (themeToggleBtn) {
        try {
          const saved = localStorage.getItem(THEME_KEY);
          applyTheme(saved === 'dark');
        } catch (err) {
          console.warn(err);
        }
        themeToggleBtn.addEventListener('click', () => {
          const isDark = !document.documentElement.classList.contains('dark');
          applyTheme(isDark);
          try {
            localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
          } catch (err) {
            console.warn(err);
          }
        });
      }

      window.addEventListener('load', () => {
        loadSavedStaticAssets();
        syncAktifWatermark();
        hydrateInitialValues();
        setLetterType('kejuaraan');
        setRecipient('danang');
        setMakrabRecipient('gatot');
        updatePaperScale();
      });
    })();
  </script>
</body>
</html>