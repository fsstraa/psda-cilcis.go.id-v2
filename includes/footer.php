<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/footer.php
 * Deskripsi: Footer Templating Modular PHP dengan Logo Gembok Diskret Admin CMS
 * ==============================================================================
 */
?>
<footer id="kontakFooterSection" class="bg-jabar-dark text-slate-300 text-xs pt-14 pb-8 border-t border-slate-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Kolom Kiri: Identitas Lembaga & Informasi Kontak Resmi -->
      <div class="lg:col-span-5 space-y-6">
        <div class="space-y-3">
          <div class="flex items-center gap-3">
            <img src="assets/images/logo-jabar.png" alt="Logo Jawa Barat" class="h-9 w-auto object-contain" />
            <img src="assets/images/logo-dsda.png" alt="Logo DSDA Jawa Barat" class="h-8 w-auto object-contain drop-shadow-[0_0_6px_rgba(255,255,255,0.75)]" />
            <img src="assets/images/logo-psda.png" alt="Logo UPTD PSDA CILCIS" class="h-9 w-auto object-contain drop-shadow-[0_0_6px_rgba(255,255,255,0.85)]" />
          </div>
          <div>
            <p class="font-black text-base text-white">UPTD PSDA WS Ciliwung - Cisadane</p>
            <p class="text-[11px] font-semibold text-jabar-gold">Dinas Sumber Daya Air Provinsi Jawa Barat</p>
          </div>
          <p class="text-slate-400 text-xs leading-relaxed">
            Unit pelaksana teknis operasional pengelolaan, konservasi, pendayagunaan, dan pengendalian daya rusak air wilayah sungai Ciliwung-Cisadane.
          </p>
        </div>

        <div class="rounded-2xl bg-slate-900/60 border border-slate-800 p-5 space-y-3.5">
          <p class="text-white font-bold text-xs tracking-wider uppercase border-b border-slate-800 pb-2.5">Kontak &amp; Informasi Kantor Resmi</p>

          <div class="space-y-2.5 text-xs">
            <a id="kontakAlamatLink" href="https://www.google.com/maps/place/6%C2%B036'0.8%22S+106%C2%B047'28.7%22E/@-6.600227,106.791299,165a,35y,352h,55t/data=!3m1!1e3" target="_blank" rel="noopener noreferrer" class="flex items-start gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-800/70 transition-colors group">
              <div class="w-8 h-8 rounded-lg bg-sky-500/15 text-sky-400 flex items-center justify-center text-base shrink-0 mt-0.5">
                <i class="ph-bold ph-map-pin"></i>
              </div>
              <div class="flex-1">
                <p class="text-slate-400 text-[10px] uppercase font-semibold">Alamat Gedung Kantor</p>
                <p id="kontakAlamat" class="font-semibold text-slate-200 group-hover:text-jabar-gold transition-colors leading-relaxed">Jl. Paledang No. 35, Bogor, Jawa Barat 16122</p>
              </div>
            </a>

            <a id="kontakTeleponLink" href="tel:+622518355254" class="flex items-start gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-800/70 transition-colors group">
              <div class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center text-base shrink-0 mt-0.5">
                <i class="ph-bold ph-phone-call"></i>
              </div>
              <div class="flex-1">
                <p class="text-slate-400 text-[10px] uppercase font-semibold">Telepon Kantor</p>
                <p id="kontakTelepon" class="font-semibold text-slate-200 group-hover:text-emerald-400 transition-colors">(0251) 8355254</p>
              </div>
            </a>

            <a id="kontakEmailLink" href="mailto:dissda@jabarprov.go.id" class="flex items-start gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-800/70 transition-colors group">
              <div class="w-8 h-8 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center text-base shrink-0 mt-0.5">
                <i class="ph-bold ph-envelope"></i>
              </div>
              <div class="flex-1">
                <p class="text-slate-400 text-[10px] uppercase font-semibold">Email Resmi</p>
                <p id="kontakEmail" class="font-semibold text-slate-200 group-hover:text-sky-400 transition-colors">dissda@jabarprov.go.id</p>
              </div>
            </a>

            <div class="flex items-start gap-3 p-2 -mx-2">
              <div class="w-8 h-8 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center text-base shrink-0 mt-0.5">
                <i class="ph-bold ph-clock"></i>
              </div>
              <div>
                <p class="text-slate-400 text-[10px] uppercase font-semibold">Jam Pelayanan</p>
                <p id="kontakJamKerja" class="font-semibold text-slate-200">Senin - Jumat 07:30 - 16:00 WIB</p>
              </div>
            </div>

            <a id="kontakInstagramLink" href="https://instagram.com/uptdpsdacilcis" target="_blank" rel="noopener noreferrer" class="flex items-start gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-800/70 transition-colors group">
              <div class="w-8 h-8 rounded-lg bg-pink-500/15 text-pink-400 flex items-center justify-center text-base shrink-0 mt-0.5">
                <i class="ph-bold ph-instagram-logo"></i>
              </div>
              <div class="flex-1">
                <p class="text-slate-400 text-[10px] uppercase font-semibold">Media Sosial</p>
                <p id="kontakInstagram" class="font-semibold text-slate-200 group-hover:text-pink-400 transition-colors">@uptdpsdacilcis</p>
              </div>
            </a>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Peta Lokasi Gedung Kantor (Satelit & Google Maps) -->
      <div class="lg:col-span-7">
        <div class="rounded-2xl bg-slate-900/60 border border-slate-800 p-4 space-y-3">
          <div class="flex items-start justify-between gap-3 flex-wrap">
            <div>
              <h3 class="text-sm font-black text-white">Peta Lokasi Gedung Kantor</h3>
              <p id="kontakKoordinatText" class="text-[11px] text-slate-400">Koordinat: 6°36'0.8"S 106°47'28.7"E (-6.600227, 106.791299)</p>
            </div>
            <div class="flex items-center gap-3">
              <a id="kontakDirectionsLink" href="https://www.google.com/maps/dir/?api=1&destination=-6.600227,106.791299" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1">
                <span>Rute</span>
                <i class="ph-bold ph-navigation-arrow"></i>
              </a>
              <a id="kontakMaps3DLink" href="https://www.google.com/maps/place/6%C2%B036'0.8%22S+106%C2%B047'28.7%22E/@-6.600227,106.791299,165a,35y,352h,55t/data=!3m1!1e3" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-jabar-gold hover:text-amber-300 flex items-center gap-1">
                <span>Buka Google Maps</span>
                <i class="ph-bold ph-arrow-square-out"></i>
              </a>
            </div>
          </div>

          <div class="relative h-[210px] sm:h-[230px] w-full rounded-xl overflow-hidden border border-slate-700 bg-slate-900 shadow-inner">
            <div id="officeMap3DCanvas" class="w-full h-full"></div>
            <iframe id="officeMapGmapsIframe" class="hidden w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Google Maps Lokasi Kantor UPTD PSDA"></iframe>

            <div class="absolute bottom-2.5 left-2.5 z-10 flex gap-1 bg-white p-1 rounded-lg shadow-md border border-slate-200">
              <button type="button" id="mapModeBtn-3d-satelit" onclick="setOfficeMapMode('3d-satelit')" class="map-mode-btn active">Satelit</button>
              <button type="button" id="mapModeBtn-gmaps" onclick="setOfficeMapMode('gmaps')" class="map-mode-btn">Google Maps</button>
            </div>
          </div>

          <div class="flex items-center justify-end gap-3 text-[11px] text-slate-400">
            <button type="button" onclick="copyOfficeCoordinates()" class="font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1">
              <i class="ph-bold ph-copy"></i><span>Salin koordinat</span>
            </button>
          </div>
        </div>
      </div>

    </div>

    <!-- Copyright Bar dengan Logo Gembok Diskret di Bawah -->
    <div class="relative pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-center gap-3 text-[11px] text-slate-500 text-center">
      <p class="sm:px-10">&copy; 2026 UPTD PSDA Wilayah Sungai Ciliwung - Cisadane. Dinas Sumber Daya Air Provinsi Jawa Barat.</p>
      
      <div class="sm:absolute sm:right-0 flex items-center gap-3">
        <!-- Logo Gembok Admin CMS Diskret di Bawah Sesuai Permintaan -->
        <a href="admin.php" class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:text-jabar-gold hover:bg-slate-800 transition-all opacity-40 hover:opacity-100" title="Akses Admin CMS" aria-label="Akses Admin CMS">
          <i class="ph-bold ph-lock-key text-sm"></i>
        </a>
      </div>
    </div>

  </div>
</footer>
