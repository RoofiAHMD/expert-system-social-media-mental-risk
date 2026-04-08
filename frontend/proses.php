<?php
$backend_url = 'http://backend:5000/diagnose';

$payload = array(
    'use_hours'         => floatval($_POST['use_hours']),
    'sleep_disturb'     => $_POST['sleep_disturb'] == '1',
    'fomo'              => intval($_POST['fomo']),
    'comparison'        => intval($_POST['comparison']),
    'exposure_negative' => $_POST['exposure_negative'] == '1',
    'mood_low'          => $_POST['mood_low'] == '1'
);

$ch = curl_init($backend_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo "<p>Gagal menghubungi backend: $err</p>";
    exit;
}

$data = json_decode($response, true);

// Tentukan kelas CSS badge berdasarkan level risiko
function riskClass($risk) {
    $r = strtolower($risk ?? '');
    if (strpos($r, 'rendah') !== false || strpos($r, 'low') !== false)  return 'low';
    if (strpos($r, 'sedang') !== false || strpos($r, 'medium') !== false) return 'medium';
    return 'high';
}

// Hitung persentase skor (score_total maks 3.0)
function scorePercent($score) {
    return min(100, round((floatval($score) / 3.0) * 100));
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil Diagnosa – MindCheck</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- Theme Toggle -->
  <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Ganti tema">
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
    <svg class="icon-moon" viewBox="0 0 24 24">
      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
    </svg>
  </button>

  <div class="page-wrapper">

    <!-- Header -->
    <header class="site-header">
      <div class="logo-icon">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="white">
          <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
      </div>
      <div class="brand-name">MindCheck</div>
      <div class="brand-sub">Sistem Pakar Kesehatan Mental Remaja</div>
    </header>

    <!-- Card Hasil -->
    <div class="card">

      <?php if ($data && isset($data['result'])): ?>
        <?php
          $result  = $data['result'];
          $rClass  = riskClass($result['risk']);
          $pct     = scorePercent($result['score_total']);
        ?>

        <!-- Result Header -->
        <div class="result-header">
          <div>
            <span class="result-title">
              <span>Hasil Asesmen</span>
              <?= htmlspecialchars($result['risk']) ?>
            </span>
          </div>
          <span class="risk-badge <?= $rClass ?>">
            <span class="dot"></span>
            <?= htmlspecialchars($result['risk']) ?>
          </span>
        </div>

        <!-- Score Bar -->
        <div class="score-bar-wrap">
          <div class="score-bar-label">
            <span>Skor Total</span>
            <span><?= htmlspecialchars($result['score_total']) ?> / 3.0</span>
          </div>
          <div class="score-bar-track">
            <div class="score-bar-fill" id="scoreBar" style="width:0%"></div>
          </div>
        </div>

        <!-- Reason -->
        <div class="reason-block">
          <strong>Analisis:</strong><br>
          <?= nl2br(htmlspecialchars($result['reason'])) ?>
        </div>

        <!-- Recommendations -->
        <div class="section-label">Rekomendasi</div>
        <ul class="reco-list">
          <?php foreach ($result['recommendation'] as $rec): ?>
            <li>
              <span class="reco-icon">
                <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
              </span>
              <?= htmlspecialchars($rec) ?>
            </li>
          <?php endforeach; ?>
        </ul>

        <!-- Chart -->
        <div class="chart-section">
          <p class="section-title">Kontribusi per Faktor Risiko</p>
          <canvas id="chart" height="220"></canvas>
        </div>

        <script>
          // Chart
          const ctx = document.getElementById('chart');
          const labels     = <?= json_encode(array_keys($result['factor_scores'])) ?>;
          const dataValues = <?= json_encode(array_values($result['factor_scores'])) ?>;
          const reasons    = <?= json_encode(explode(';', $result['reason'])) ?>;

          const isDarkMode = () => document.documentElement.getAttribute('data-theme') === 'dark';

          const barColors = dataValues.map(v => {
            if (v >= 2.5) return 'rgba(224,123,106,0.75)';
            if (v >= 1.5) return 'rgba(224,183,106,0.75)';
            return 'rgba(77,189,189,0.75)';
          });

          const getTickColor  = () => isDarkMode() ? '#5a8888' : '#3d5252';
          const getGridColor  = () => isDarkMode() ? 'rgba(30,64,64,0.6)' : 'rgba(212,230,230,0.4)';
          const getTipBg      = () => isDarkMode() ? '#0d1f1f' : '#1e2d2d';

          const chart = new Chart(ctx, {
            type: 'bar',
            data: {
              labels: labels,
              datasets: [{
                label: 'Skor per Faktor',
                data: dataValues,
                backgroundColor: barColors,
                borderColor: barColors.map(c => c.replace('0.75', '1')),
                borderWidth: 1.5,
                borderRadius: 6,
              }]
            },
            options: {
              animation: { duration: 1200, easing: 'easeOutQuart' },
              responsive: true,
              scales: {
                x: {
                  grid: { display: false },
                  ticks: {
                    font: { family: 'Nunito', size: 11 },
                    color: getTickColor(),
                    callback: function(val, i) {
                      const lbl = this.getLabelForValue(val);
                      return lbl.length > 14 ? lbl.match(/.{1,14}(\s|$)/g) : lbl;
                    }
                  }
                },
                y: {
                  beginAtZero: true,
                  max: 3,
                  grid: { color: getGridColor() },
                  ticks: { font: { family: 'Nunito', size: 11 }, color: getTickColor() },
                  title: { display: true, text: 'Skor (0–3)', color: getTickColor(), font: { family: 'Nunito', size: 11 } }
                }
              },
              plugins: {
                legend: { display: false },
                title: { display: false },
                tooltip: {
                  backgroundColor: getTipBg(),
                  titleFont: { family: 'Nunito', weight: '700', size: 13 },
                  bodyFont: { family: 'Nunito', size: 12 },
                  padding: 12,
                  cornerRadius: 8,
                  callbacks: {
                    label: function(ctx) {
                      const reason = reasons[ctx.dataIndex] ? reasons[ctx.dataIndex].trim() : '—';
                      return [`Skor: ${ctx.formattedValue}`, `${reason}`];
                    }
                  }
                }
              }
            }
          });

          // ─── Theme toggle ───
          const html  = document.documentElement;
          const btn   = document.getElementById('themeToggle');
          const saved = localStorage.getItem('mindcheck-theme');
          if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.setAttribute('data-theme', 'dark');
          }
          btn.addEventListener('click', () => {
            const isDark = html.getAttribute('data-theme') === 'dark';
            html.setAttribute('data-theme', isDark ? 'light' : 'dark');
            localStorage.setItem('mindcheck-theme', isDark ? 'light' : 'dark');
          });

          // ─── Animate score bar ───
          setTimeout(() => {
            document.getElementById('scoreBar').style.width = '<?= $pct ?>%';
          }, 300);
        </script>

      <?php else: ?>
        <p style="color:#b0392a; text-align:center; padding: 20px 0;">
          Terjadi kesalahan – data hasil tidak ditemukan.
        </p>
      <?php endif; ?>

      <a href="index.php" class="back-link">
        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali ke Form Asesmen
      </a>
    </div>

    <footer class="site-footer">
      © 2025 MindCheck · Sistem Pakar Kesehatan Mental Remaja
    </footer>

  </div>
</body>
</html>