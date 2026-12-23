<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/header.php
 * Deskripsi: Header Templating Modular PHP (Top Bar & Sticky Navbar)
 * ==============================================================================
 */

require_once __DIR__ . '/config.php';
?>
<!-- STICKY HEADER & NAVBAR (TRIPLE LOGO ASLI JABAR - DSDA - UPTD) -->
<header class="sticky top-0 z-40 glass-header shadow-sm transition-all">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      
      <!-- Logo Branding Triple Asli (Tanpa Latar Belakang) -->
      <a href="#beranda" onclick="switchPublicView('beranda'); return false;" class="flex items-center gap-3.5 group">
        <div class="flex items-center gap-3">
          <!-- Logo Pemprov Jawa Barat -->
          <img src="assets/images/logo-jabar.png" alt="Logo Provinsi Jawa Barat" class="h-11 w-auto object-contain group-hover:scale-105 transition-transform" />
          
          <!-- Logo Dinas SDA Jawa Barat -->
          <img src="assets/images/logo-dsda.png" alt="Logo Dinas Sumber Daya Air" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform" />
          
          <!-- Logo UPTD PSDA Ciliwung Cisadane -->
          <img src="assets/images/logo-psda.png" alt="Logo UPTD PSDA WS Ciliwung Cisadane" class="h-11 w-auto object-contain group-hover:scale-105 transition-transform" />
        </div>
      </a>

      <!-- Desktop Navigation: Multi-View Switching (Halaman Terpisah) -->
      <nav class="hidden lg:flex lg:ml-auto items-center gap-1 bg-slate-100/90 p-1.5 rounded-2xl border border-slate-200 shadow-inner relative">
        <button type="button" onclick="closeNavDropdowns(); switchPublicView('beranda')" data-view-target="beranda" class="nav-link active-nav px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Beranda
        </button>

        <!-- Dropdown Tentang -->
        <div class="relative nav-dropdown-wrap" data-dropdown-wrap>
          <button type="button" onclick="toggleNavDropdown('navDropdownTentang')" data-view-target="profil" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all flex items-center gap-1" aria-haspopup="true" aria-expanded="false">
            <span>Tentang</span>
            <i class="ph-bold ph-caret-down text-[11px]"></i>
          </button>
          <div id="navDropdownTentang" class="nav-dropdown-menu hidden absolute left-0 top-full mt-2 w-72 bg-white rounded-2xl border border-slate-200 shadow-xl p-2 z-50 space-y-1">
            <button type="button" onclick="closeNavDropdowns(); navigatePublicSection('profil', 'profilTentangSection')" class="w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-sky-50 text-xs font-bold text-slate-700 hover:text-jabar-navy transition-colors flex items-center gap-2.5">
              <i class="ph-bold ph-buildings text-sky-600 text-base shrink-0"></i>
              <span>Profil PSDA WS Ciliwung-Cisadane</span>
            </button>
            <button type="button" onclick="closeNavDropdowns(); navigatePublicSection('profil', 'profilVisiMisiSection')" class="w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-sky-50 text-xs font-bold text-slate-700 hover:text-jabar-navy transition-colors flex items-center gap-2.5">
              <i class="ph-bold ph-eye text-amber-600 text-base shrink-0"></i>
              <span>Visi &amp; Misi</span>
            </button>
            <button type="button" onclick="closeNavDropdowns(); navigatePublicSection('profil', 'profilStrukturSection')" class="w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-sky-50 text-xs font-bold text-slate-700 hover:text-jabar-navy transition-colors flex items-center gap-2.5">
              <i class="ph-bold ph-users-three text-emerald-600 text-base shrink-0"></i>
              <span>Struktur Organisasi</span>
            </button>
          </div>
        </div>

        <!-- Dropdown Layanan -->
        <div class="relative nav-dropdown-wrap" data-dropdown-wrap>
          <button type="button" onclick="toggleNavDropdown('navDropdownLayanan')" data-view-target="layanan,tma" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all flex items-center gap-1" aria-haspopup="true" aria-expanded="false">
            <span>Layanan</span>
            <i class="ph-bold ph-caret-down text-[11px]"></i>
          </button>
          <div id="navDropdownLayanan" class="nav-dropdown-menu hidden absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl border border-slate-200 shadow-xl p-2 z-50 space-y-1">
            <button type="button" onclick="closeNavDropdowns(); switchPublicView('layanan')" class="w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-sky-50 text-xs font-bold text-slate-700 hover:text-jabar-navy transition-colors flex items-center gap-2.5">
              <i class="ph-bold ph-paper-plane-tilt text-sky-600 text-base shrink-0"></i>
              <span>Layanan Pengajuan</span>
            </button>
            <button type="button" onclick="closeNavDropdowns(); switchPublicView('tma')" class="w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-sky-50 text-xs font-bold text-slate-700 hover:text-jabar-navy transition-colors flex items-center gap-2.5">
              <i class="ph-bold ph-map-trifold text-emerald-600 text-base shrink-0"></i>
              <span>Data TMA, PCH &amp; Data Aset WS PSDA Ciliwung-Cisadane</span>
            </button>
          </div>
        </div>

        <button type="button" onclick="closeNavDropdowns(); switchPublicView('berita')" data-view-target="berita" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Publikasi
        </button>
      </nav>

      <!-- Right Side: Mobile Toggle (Header CMS Button Sesuai Permintaan Disembunyikan) -->
      <div class="flex items-center gap-2 lg:hidden">
        <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors" onclick="toggleMobileNav()" aria-label="Toggle Menu">
          <i class="ph-bold ph-list text-2xl" id="mobileMenuIcon"></i>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Dropdown Navigation Menu -->
  <div id="mobileNavMenu" class="hidden lg:hidden bg-white border-b border-slate-200 px-6 py-4 space-y-2 shadow-xl">
    <button type="button" onclick="switchPublicView('beranda'); toggleMobileNav();" data-view-target="beranda" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100">Beranda</button>

    <details class="border-b border-slate-100 pb-1">
      <summary class="py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 cursor-pointer flex items-center justify-between list-none">
        <span>Tentang</span>
        <i class="ph-bold ph-caret-down text-xs"></i>
      </summary>
      <div class="pl-3 pb-2 space-y-1">
        <button type="button" onclick="navigatePublicSection('profil', 'profilTentangSection'); toggleMobileNav();" class="block w-full text-left py-1.5 text-xs font-semibold text-slate-600 hover:text-sky-600">Profil PSDA WS Ciliwung-Cisadane</button>
        <button type="button" onclick="navigatePublicSection('profil', 'profilVisiMisiSection'); toggleMobileNav();" class="block w-full text-left py-1.5 text-xs font-semibold text-slate-600 hover:text-sky-600">Visi &amp; Misi</button>
        <button type="button" onclick="navigatePublicSection('profil', 'profilStrukturSection'); toggleMobileNav();" class="block w-full text-left py-1.5 text-xs font-semibold text-slate-600 hover:text-sky-600">Struktur Organisasi</button>
      </div>
    </details>

    <details class="border-b border-slate-100 pb-1">
      <summary class="py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 cursor-pointer flex items-center justify-between list-none">
        <span>Layanan</span>
        <i class="ph-bold ph-caret-down text-xs"></i>
      </summary>
      <div class="pl-3 pb-2 space-y-1">
        <button type="button" onclick="switchPublicView('layanan'); toggleMobileNav();" class="block w-full text-left py-1.5 text-xs font-semibold text-slate-600 hover:text-sky-600">Layanan Pengajuan</button>
        <button type="button" onclick="switchPublicView('tma'); toggleMobileNav();" class="block w-full text-left py-1.5 text-xs font-semibold text-slate-600 hover:text-sky-600">Data TMA, PCH &amp; Data Aset WS PSDA Ciliwung-Cisadane</button>
      </div>
    </details>

    <button type="button" onclick="switchPublicView('berita'); toggleMobileNav();" data-view-target="berita" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600">Publikasi</button>
  </div>
</header>
