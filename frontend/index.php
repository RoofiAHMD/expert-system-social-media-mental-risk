<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Pakar Kesehatan Mental Remaja</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Theme Toggle -->
  <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Ganti tema">
    <!-- Sun icon (shown in dark mode) -->
    <svg class="icon-sun" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="5"/>
      <line x1="12" y1="1" x2="12" y2="3"/>
      <line x1="12" y1="21" x2="12" y2="23"/>
      <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
      <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
      <line x1="1" y1="12" x2="3" y2="12"/>
      <line x1="21" y1="12" x2="23" y2="12"/>
      <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
      <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
    </svg>
    <!-- Moon icon (shown in light mode) -->
    <svg class="icon-moon" viewBox="0 0 24 24">
      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
    </svg>
  </button>

  <div class="page-wrapper">

    <!-- Header -->
    <header class="site-header">
      <div class="logo-icon">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
      </div>
      <div class="brand-name">MindCheck</div>
      <div class="brand-sub">Sistem Pakar Kesehatan Mental Remaja</div>
    </header>

    <!-- Card Form -->
    <div class="card">
      <h1 class="card-title">Asesmen Diri</h1>
      <p class="card-subtitle">Jawab 6 pertanyaan berikut dengan jujur untuk mendapatkan gambaran kesehatan mentalmu.</p>

      <div class="step-dots">
        <div class="step-dot active"></div>
        <div class="step-dot active"></div>
        <div class="step-dot active"></div>
        <div class="step-dot active"></div>
        <div class="step-dot active"></div>
        <div class="step-dot active"></div>
      </div>

      <form action="proses.php" method="post" id="diagForm">

        <div class="section-label">Kebiasaan Digital</div>

        <!-- Jam penggunaan -->
        <div class="form-group">
          <label for="use_hours">
            Jam penggunaan media sosial per hari
            <span class="label-hint">– masukkan angka, contoh: 3.5</span>
          </label>
          <input type="number" id="use_hours" name="use_hours" min="0" max="24" step="0.1" placeholder="Contoh: 4" required>
        </div>

        <!-- Gangguan tidur -->
        <div class="form-group">
          <label>Apakah mengalami gangguan tidur?</label>
          <div class="toggle-group">
            <div class="toggle-option">
              <input type="radio" name="sleep_disturb" id="sleep_no" value="0" checked>
              <label for="sleep_no">
                <span class="toggle-dot"></span> Tidak
              </label>
            </div>
            <div class="toggle-option yes">
              <input type="radio" name="sleep_disturb" id="sleep_yes" value="1">
              <label for="sleep_yes">
                <span class="toggle-dot"></span> Ya
              </label>
            </div>
          </div>
        </div>

        <div class="form-divider"></div>
        <div class="section-label">Kondisi Psikologis</div>

        <!-- FOMO -->
        <div class="form-group">
          <label for="fomo">
            Skor FOMO <span class="label-hint">– Fear of Missing Out (0 = tidak sama sekali, 10 = sangat parah)</span>
          </label>
          <div class="range-wrapper">
            <span class="range-value-badge" id="fomoBadge">5</span>
            <input type="number" id="fomo" name="fomo" min="0" max="10" value="5" required>
          </div>
        </div>

        <!-- Perbandingan Sosial -->
        <div class="form-group">
          <label for="comparison">
            Skor Perbandingan Sosial <span class="label-hint">– seberapa sering membandingkan diri dengan orang lain (0–10)</span>
          </label>
          <div class="range-wrapper">
            <span class="range-value-badge" id="compBadge">5</span>
            <input type="number" id="comparison" name="comparison" min="0" max="10" value="5" required>
          </div>
        </div>

        <div class="form-divider"></div>
        <div class="section-label">Pengalaman Sehari-hari</div>

        <!-- Konten negatif -->
        <div class="form-group">
          <label>Sering terpapar konten negatif di media sosial?</label>
          <div class="toggle-group">
            <div class="toggle-option">
              <input type="radio" name="exposure_negative" id="exp_no" value="0" checked>
              <label for="exp_no">
                <span class="toggle-dot"></span> Tidak
              </label>
            </div>
            <div class="toggle-option yes">
              <input type="radio" name="exposure_negative" id="exp_yes" value="1">
              <label for="exp_yes">
                <span class="toggle-dot"></span> Ya
              </label>
            </div>
          </div>
        </div>

        <!-- Mood rendah -->
        <div class="form-group">
          <label>Sering merasa mood rendah atau murung?</label>
          <div class="toggle-group">
            <div class="toggle-option">
              <input type="radio" name="mood_low" id="mood_no" value="0" checked>
              <label for="mood_no">
                <span class="toggle-dot"></span> Tidak
              </label>
            </div>
            <div class="toggle-option yes">
              <input type="radio" name="mood_low" id="mood_yes" value="1">
              <label for="mood_yes">
                <span class="toggle-dot"></span> Ya
              </label>
            </div>
          </div>
        </div>

        <button type="submit" class="btn-primary">
          <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
          Mulai Diagnosa
        </button>
      </form>

      <p class="disclaimer">
        Hasil asesmen ini bersifat informatif dan bukan pengganti diagnosis profesional.<br>
        Jika kamu membutuhkan bantuan, segera hubungi psikolog atau konselor terpercaya.
      </p>
    </div>

    <footer class="site-footer">
      © 2025 MindCheck · Sistem Pakar Kesehatan Mental Remaja
    </footer>

  </div>

  <script>
    // ─── Theme Toggle ───
    const html = document.documentElement;
    const btn  = document.getElementById('themeToggle');
    const saved = localStorage.getItem('mindcheck-theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      html.setAttribute('data-theme', 'dark');
    }
    btn.addEventListener('click', () => {
      const isDark = html.getAttribute('data-theme') === 'dark';
      html.setAttribute('data-theme', isDark ? 'light' : 'dark');
      localStorage.setItem('mindcheck-theme', isDark ? 'light' : 'dark');
    });

    // ─── Score badge ───
    function bindScoreBadge(inputId, badgeId) {
      const input = document.getElementById(inputId);
      const badge = document.getElementById(badgeId);
      if (!input || !badge) return;
      input.addEventListener('input', () => {
        badge.textContent = input.value !== '' ? input.value : '–';
      });
    }
    bindScoreBadge('fomo', 'fomoBadge');
    bindScoreBadge('comparison', 'compBadge');
  </script>
</body>
</html>