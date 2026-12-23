    <!-- VIEW 1: BERANDA UTAMA (Hero Slider 2s + Particle + Quick Highlights)    -->
    <!-- ======================================================================= -->
    <section id="view-beranda" class="view-panel active">
      
      <!-- Hero Banner dengan Slider Foto 2 Detik & Partikel Air -->
      <div class="relative min-h-[580px] sm:min-h-[640px] bg-jabar-dark text-white overflow-hidden flex flex-col justify-between">
        <canvas id="particleCanvas"></canvas>
        <div id="heroSliderContainer" class="absolute inset-0 w-full h-full z-0"></div>

        <div class="absolute inset-0 bg-gradient-to-t from-jabar-dark via-jabar-dark/70 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-jabar-dark via-jabar-dark/60 to-transparent z-10 pointer-events-none"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 pb-16 w-full">
          <div class="max-w-4xl space-y-5">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-jabar-gold/40 text-jabar-gold text-xs font-bold shadow-lg">
              <i class="ph-fill ph-seal-check text-sm text-jabar-gold"></i>
              <span id="heroBadge"><?php echo htmlspecialchars($hero['badge']); ?></span>
            </div>

            <?php
              $taglineLines = preg_split('/\r\n|\r|\n/', trim((string)($hero['tagline'] ?? '')));
              $heroMainTitle = $taglineLines[0] ?? 'UPTD PSDA W.S CILIWUNG CISADANE';
              $heroSubTitle = $taglineLines[1] ?? '';
            ?>
            <h1 id="heroTagline" class="text-white space-y-2">
              <span id="heroMainTitle" class="block text-2xl sm:text-3xl lg:text-[2.5rem] font-bold tracking-[0.03em] leading-tight uppercase"><?php echo htmlspecialchars($heroMainTitle); ?></span>
              <span id="heroSubTitle" class="block text-base sm:text-xl lg:text-2xl font-medium text-slate-200 tracking-wide leading-snug<?php echo $heroSubTitle === '' ? ' hidden' : ''; ?>"><?php echo htmlspecialchars($heroSubTitle); ?></span>
            </h1>

            <p id="heroDeskripsi" class="text-slate-300 text-sm sm:text-base lg:text-lg font-normal leading-relaxed max-w-2xl">
              <?php echo htmlspecialchars($hero['deskripsi']); ?>
            </p>
          </div>
        </div>

        <div id="heroSlideIndicators" class="absolute bottom-20 left-4 sm:left-8 z-20 flex items-center gap-1.5"></div>

        <!-- Wave Effect SVG -->
        <div class="wave-container z-20">
          <svg class="wave-svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
              <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="wave-animation">
              <use xlink:href="#gentle-wave" x="48" y="0" />
              <use xlink:href="#gentle-wave" x="48" y="3" />
              <use xlink:href="#gentle-wave" x="48" y="5" />
              <use xlink:href="#gentle-wave" x="48" y="7" />
            </g>
          </svg>
        </div>
      </div>

      <!-- Highlight Berita Terkini di Beranda -->
      <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div>
            <div class="flex items-center justify-between mb-6">
              <div>
                <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Informasi Terkini</span>
                <h3 class="text-xl font-black text-jabar-navy mt-1">Kabar & Publikasi PSDA</h3>
              </div>
              <button onclick="switchPublicView('berita')" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                <span>Lihat Semua Berita</span>
                <i class="ph-bold ph-arrow-right"></i>
              </button>
            </div>
            
            <div id="berandaBeritaGrid" class="grid grid-cols-1 md:grid-cols-3 gap-6"></div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================================================= -->
