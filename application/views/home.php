<?php
  $this->load->view('template/header');
  $this->load->view('template/topmenu');
  $this->load->view('template/sidemenu');

  $jam = (int) date('H');
  if ($jam >= 5 && $jam < 11) {
      $salam = 'Selamat Pagi';
  } elseif ($jam >= 11 && $jam < 15) {
      $salam = 'Selamat Siang';
  } elseif ($jam >= 15 && $jam < 18) {
      $salam = 'Selamat Sore';
  } else {
      $salam = 'Selamat Malam';
  }

  $namaPengguna = $this->session->userdata('namapengguna');
  $aksesLabel   = $this->session->userdata('akseslevel2') ?: 'Administrator';
  $namaUpt      = $this->session->userdata('namaupt');
  $level        = $this->session->userdata('akseslevel');

  $totalSekolah = max((int) ($summary['jumlahsekolah'] ?? 0), 0);
  $sekolahAktifTrx = (int) ($summary['sekolah_aktif_transaksi'] ?? 0);
  $persenPartisipasi = ($totalSekolah > 0) ? round(($sekolahAktifTrx / $totalSekolah) * 100, 1) : 0;

  if (!function_exists('format_ringkas_rp')) {
      function format_ringkas_rp($nilai) {
          $nilai = (float) $nilai;
          if ($nilai >= 1000000000) {
              return 'Rp ' . number_format($nilai / 1000000000, 2, ',', '.') . ' M';
          } elseif ($nilai >= 1000000) {
              return 'Rp ' . number_format($nilai / 1000000, 2, ',', '.') . ' Jt';
          }
          return 'Rp ' . number_format($nilai, 0, ',', '.');
      }
  }

  if (!function_exists('badge_aktivitas')) {
      function badge_aktivitas($namafunction, $namatabel) {
          $fn = strtolower((string) $namafunction);
          if (strpos($fn, 'login') !== false) {
              return array('badge-soft-info', 'fa-sign-in-alt', 'Login Sistem');
          } elseif (strpos($fn, 'logout') !== false) {
              return array('badge-soft-secondary', 'fa-sign-out-alt', 'Logout');
          } elseif (strpos($fn, 'hapus') !== false || strpos($fn, 'delete') !== false) {
              return array('badge-soft-danger', 'fa-trash-alt', ucfirst($namafunction));
          } elseif (strpos($fn, 'update') !== false || strpos($fn, 'edit') !== false) {
              return array('badge-soft-warning', 'fa-edit', ucfirst($namafunction));
          } elseif (strpos($fn, 'simpan') !== false || strpos($fn, 'insert') !== false) {
              return array('badge-soft-success', 'fa-plus-circle', ucfirst($namafunction));
          }
          return array('badge-soft-primary', 'fa-bolt', $namafunction ?: $namatabel);
      }
  }
?>

<style>
  .dash-wrapper {
    font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }
  .dash-hero {
    background: linear-gradient(135deg, #0f2942 0%, #1e3a8a 58%, #0f766e 100%);
    border-radius: 16px;
    padding: 26px 28px;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(15, 41, 66, 0.22);
    margin-bottom: 22px;
  }
  .dash-hero::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -40px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(45, 212, 191, 0.26) 0%, rgba(45, 212, 191, 0) 70%);
    pointer-events: none;
  }
  .dash-hero::after {
    content: '';
    position: absolute;
    bottom: -80px;
    left: 25%;
    width: 300px;
    height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(59, 130, 246, 0) 70%);
    pointer-events: none;
  }
  .dash-hero-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #e2e8f0;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;
    margin-bottom: 10px;
  }
  .dash-hero-title {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 4px;
    letter-spacing: -0.3px;
  }
  .dash-hero-sub {
    color: rgba(226, 232, 240, 0.88);
    font-size: 14px;
    margin-bottom: 0;
  }
  .dash-hero-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: flex-end;
    align-items: center;
  }
  .hero-meta-pill {
    background: rgba(15, 23, 42, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 12px;
    padding: 9px 14px;
    text-align: left;
    min-width: 140px;
  }
  .hero-meta-pill .meta-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #94a3b8;
    display: block;
  }
  .hero-meta-pill .meta-val {
    font-size: 15px;
    font-weight: 700;
    color: #ffffff;
  }
  .quick-actions-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 18px;
    position: relative;
    z-index: 2;
  }
  .quick-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #ffffff !important;
    padding: 7px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.2s ease;
  }
  .quick-pill:hover {
    background: rgba(255, 255, 255, 0.24);
    transform: translateY(-1px);
  }

  /* KPI Cards */
  .kpi-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    padding: 18px 20px;
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
  }
  .kpi-card .kpi-top-line {
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
  }
  .kpi-icon-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .kpi-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 4px;
  }
  .kpi-value {
    font-size: 21px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    margin-bottom: 4px;
  }
  .kpi-sub {
    font-size: 12.5px;
    color: #64748b;
  }

  /* Mini stat cards */
  .mini-stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    height: 100%;
  }
  .mini-stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
  }

  /* Dashboard Panel Cards */
  .dash-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    margin-bottom: 20px;
    overflow: hidden;
  }
  .dash-card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    background: #ffffff;
  }
  .dash-card-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
  }
  .dash-card-subtitle {
    font-size: 12.5px;
    color: #64748b;
    margin: 2px 0 0 0;
  }
  .dash-card-body {
    padding: 18px 20px;
  }

  /* Custom Table overriding header.php navy header cleanly */
  .table.dash-table {
    margin-bottom: 0;
  }
  .table.dash-table thead th {
    background-color: #f8fafc !important;
    color: #475569 !important;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-top: none;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 10px 12px;
  }
  .table.dash-table tbody td {
    vertical-align: middle;
    font-size: 13px;
    color: #1e293b;
    padding: 10px 12px;
    border-color: #f1f5f9;
  }
  .table.dash-table tbody tr:nth-child(even) {
    background-color: #fcfdfe !important;
  }
  .table.dash-table tbody tr:hover {
    background-color: #f1f5f9 !important;
  }

  /* Soft Badges */
  .badge-soft-primary { background: #dbeafe; color: #1d4ed8; }
  .badge-soft-success { background: #dcfce7; color: #15803d; }
  .badge-soft-warning { background: #fef3c7; color: #b45309; }
  .badge-soft-danger  { background: #fee2e2; color: #b91c1c; }
  .badge-soft-info    { background: #e0f2fe; color: #0369a1; }
  .badge-soft-secondary { background: #f1f5f9; color: #475569; }
  .badge-pill-soft {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
  }

  /* Activity list */
  .activity-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px dashed #e2e8f0;
  }
  .activity-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }
  .activity-avatar {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }
  .kelompok-legend-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #f1f5f9;
    font-size: 12.5px;
  }
  .kelompok-legend-item:last-child { border-bottom: none; }
  .legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 3px;
    display: inline-block;
    margin-right: 8px;
    flex-shrink: 0;
  }

  @media (max-width: 767.98px) {
    .dash-hero { padding: 20px; }
    .dash-hero-title { font-size: 21px; }
    .dash-hero-meta { justify-content: flex-start; margin-top: 14px; }
  }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper dash-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header pb-2">
    <div class="container-fluid">
      <div class="row mb-1 align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo site_url('Home'); ?>">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <!-- Alerts: Batas Penginputan & Flashdata -->
      <div class="row">
        <div class="col-md-12">
          <?php
            if ($rsPerruangan->num_rows() > 0) {
                $rowPerruangan = $rsPerruangan->row();
                if (date('Y-m-d H:i', strtotime($rowPerruangan->tglruangan)) <= date('Y-m-d H:i')) {
                    $sisawaktu = berapawaktuyanglalu($rowPerruangan->tglruangan);
                    echo '
                      <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius:12px;">
                        <i class="fas fa-lock mr-2"></i>
                        <strong>Batas waktu penginputan transaksi telah berakhir ' . $sisawaktu . '!</strong>
                        <span class="d-block mt-1 text-sm">Anda tidak dapat melakukan input data transaksi lagi karena batas waktu penginputan data telah berakhir.</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      </div>';
                } else {
                    $sisawaktu = sisawaktu($rowPerruangan->tglruangan);
                    echo '
                      <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert" style="border-radius:12px;">
                        <i class="fas fa-hourglass-half mr-2"></i>
                        <strong>Batas waktu penginputan akan berakhir dalam ' . $sisawaktu . ' lagi!</strong>
                        <span class="d-block mt-1 text-sm">Silakan pastikan penginputan data selesai sebelum batas waktu berakhir.</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      </div>';
                }
            } elseif (!empty($rowpengaturan) && $rowpengaturan->aktifbataspenginputan) {
                if (date('Y-m-d H:i', strtotime($rowpengaturan->tglbataspenginputan)) <= date('Y-m-d H:i')) {
                    $sisawaktu = berapawaktuyanglalu($rowpengaturan->tglbataspenginputan);
                    echo '
                      <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius:12px;">
                        <i class="fas fa-lock mr-2"></i>
                        <strong>Batas waktu penginputan global telah berakhir ' . $sisawaktu . '!</strong>
                        <span class="d-block mt-1 text-sm">Penginputan transaksi sekolah saat ini terkunci sesuai pengaturan batas waktu global.</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      </div>';
                } else {
                    $sisawaktu = sisawaktu($rowpengaturan->tglbataspenginputan);
                    echo '
                      <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert" style="border-radius:12px;">
                        <i class="fas fa-clock mr-2"></i>
                        <strong>Batas waktu penginputan global berakhir dalam ' . $sisawaktu . ' lagi</strong> (s.d. ' . date('d M Y H:i', strtotime($rowpengaturan->tglbataspenginputan)) . ').
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      </div>';
                }
            }

            $pesan = $this->session->flashdata('pesan');
            if (!empty($pesan)) {
                echo $pesan;
            }
          ?>
        </div>
      </div>

      <!-- Hero Banner -->
      <div class="dash-hero">
        <div class="row align-items-center" style="position: relative; z-index: 2;">
          <div class="col-lg-7">
            <div class="dash-hero-badge">
              <i class="fas fa-shield-alt mr-2 text-info"></i>
              <?php echo htmlentities($aksesLabel); ?>
              <?php if ($level == '2' && !empty($namaUpt)) { echo ' &bull; ' . htmlentities($namaUpt); } ?>
            </div>
            <h2 class="dash-hero-title"><?php echo $salam; ?>, <?php echo htmlentities($namaPengguna); ?>!</h2>
            <p class="dash-hero-sub">
              Ringkasan pengelolaan barang habis pakai sekolah, pemantauan mutasi persediaan FIFO, dan aktivitas sistem Dinas Pendidikan.
            </p>
          </div>
          <div class="col-lg-5">
            <div class="dash-hero-meta">
              <div class="hero-meta-pill">
                <span class="meta-label"><i class="far fa-calendar-alt mr-1"></i> Tahun Anggaran</span>
                <span class="meta-val"><?php echo htmlentities($tahunanggaran); ?></span>
              </div>
              <div class="hero-meta-pill">
                <span class="meta-label"><i class="far fa-clock mr-1"></i> Hari Ini</span>
                <span class="meta-val"><?php echo hari(date('Y-m-d')) . ', ' . tglindonesia(date('Y-m-d')); ?></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions-bar">
          <?php if ($level == '9' || $level == '3') { ?>
            <a href="<?php echo site_url('ruangan'); ?>" class="quick-pill"><i class="fas fa-school"></i> Data Sekolah</a>
          <?php } ?>
          <?php if ($level == '9') { ?>
            <a href="<?php echo site_url('barang'); ?>" class="quick-pill"><i class="fas fa-boxes"></i> Master Barang</a>
            <a href="<?php echo site_url('pengguna'); ?>" class="quick-pill"><i class="fas fa-users-cog"></i> Pengguna</a>
          <?php } ?>
          <?php if ($level == '9' || $level == '3') { ?>
            <a href="<?php echo site_url('pengaturan/bataspenginputan'); ?>" class="quick-pill"><i class="fas fa-hourglass-end"></i> Batas Penginputan</a>
          <?php } ?>
          <?php if ($level == '9') { ?>
            <a href="<?php echo site_url('pengaturan/recountstok'); ?>" class="quick-pill"><i class="fas fa-sync-alt"></i> Reccount Stok</a>
          <?php } ?>
          <a href="<?php echo site_url('laporan/laporanstokfifo'); ?>" class="quick-pill"><i class="fas fa-layer-group"></i> Laporan Stok FIFO</a>
          <a href="<?php echo site_url('laporan/bapersediaan'); ?>" class="quick-pill"><i class="fas fa-file-signature"></i> Laporan BA Persediaan</a>
          <a href="<?php echo site_url('home/riwayataktifitas'); ?>" class="quick-pill"><i class="fas fa-history"></i> Log Aktivitas</a>
        </div>
      </div>

      <!-- Row 1: 4 Primary Financial / Inventory KPI Cards -->
      <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
          <div class="kpi-card">
            <div class="kpi-top-line" style="background: linear-gradient(90deg, #3b82f6, #6366f1);"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="kpi-label">Saldo Awal TA <?php echo htmlentities($tahunanggaran); ?></div>
                <div class="kpi-value" title="Rp <?php echo number_format($summary['nilai_saldoawal'], 0, ',', '.'); ?>">
                  <?php echo format_ringkas_rp($summary['nilai_saldoawal']); ?>
                </div>
                <div class="kpi-sub">
                  <span class="font-weight-bold text-primary"><?php echo number_format($summary['trx_saldoawal'], 0, ',', '.'); ?></span> dokumen saldo awal
                </div>
              </div>
              <div class="kpi-icon-box" style="background: #eff6ff; color: #2563eb;">
                <i class="fas fa-archive"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="kpi-card">
            <div class="kpi-top-line" style="background: linear-gradient(90deg, #10b981, #0d9488);"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="kpi-label">Total Pembelian Barang</div>
                <div class="kpi-value" title="Rp <?php echo number_format($summary['nilai_pembelian'], 0, ',', '.'); ?>">
                  <?php echo format_ringkas_rp($summary['nilai_pembelian']); ?>
                </div>
                <div class="kpi-sub">
                  <span class="font-weight-bold text-success"><?php echo number_format($summary['trx_pembelian'], 0, ',', '.'); ?></span> transaksi penerimaan
                </div>
              </div>
              <div class="kpi-icon-box" style="background: #ecfdf5; color: #059669;">
                <i class="fas fa-shopping-cart"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="kpi-card">
            <div class="kpi-top-line" style="background: linear-gradient(90deg, #f59e0b, #ea580c);"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="kpi-label">Total Pemakaian (FIFO)</div>
                <div class="kpi-value" title="Rp <?php echo number_format($summary['nilai_pemakaian'], 0, ',', '.'); ?>">
                  <?php echo format_ringkas_rp($summary['nilai_pemakaian']); ?>
                </div>
                <div class="kpi-sub">
                  <span class="font-weight-bold text-warning"><?php echo number_format($summary['trx_pemakaian'], 0, ',', '.'); ?></span> transaksi pengeluaran
                </div>
              </div>
              <div class="kpi-icon-box" style="background: #fffbeb; color: #d97706;">
                <i class="fas fa-dolly"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="kpi-card">
            <div class="kpi-top-line" style="background: linear-gradient(90deg, #06b6d4, #0284c7);"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="kpi-label">Nilai Sisa Stok Akhir</div>
                <div class="kpi-value" title="Rp <?php echo number_format($summary['nilai_sisa_stok'], 0, ',', '.'); ?>">
                  <?php echo format_ringkas_rp($summary['nilai_sisa_stok']); ?>
                </div>
                <div class="kpi-sub">
                  <span class="font-weight-bold text-info"><?php echo number_format($summary['total_unit_sisa'], 0, ',', '.'); ?></span> unit tersedia (<?php echo number_format($summary['jenis_barang_tersedia'], 0, ',', '.'); ?> jenis)
                </div>
              </div>
              <div class="kpi-icon-box" style="background: #ecfeff; color: #0891b2;">
                <i class="fas fa-cubes"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 2: Master Data & School Participation Stats -->
      <div class="row mb-2">
        <div class="col-lg-3 col-sm-6 mb-3">
          <div class="mini-stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div class="d-flex align-items-center">
                <div class="mini-stat-icon mr-3" style="background:#fee2e2; color:#dc2626;">
                  <i class="fas fa-school"></i>
                </div>
                <div>
                  <div class="text-xs font-weight-bold text-uppercase text-muted">Sekolah Aktif</div>
                  <div class="font-weight-bold text-dark" style="font-size:18px;"><?php echo number_format($jumlahsekolah, 0, ',', '.'); ?> <small class="text-muted">Sekolah</small></div>
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-between text-xs text-muted mb-1">
              <span>Sudah Input TA <?php echo htmlentities($tahunanggaran); ?></span>
              <span class="font-weight-bold text-dark"><?php echo $sekolahAktifTrx; ?> (<?php echo $persenPartisipasi; ?>%)</span>
            </div>
            <div class="progress" style="height: 6px; border-radius: 99px; background: #f1f5f9;">
              <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo min($persenPartisipasi, 100); ?>%; border-radius: 99px;"></div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-3">
          <div class="mini-stat-card d-flex align-items-center">
            <div class="mini-stat-icon mr-3" style="background:#e0f2fe; color:#0284c7;">
              <i class="fas fa-warehouse"></i>
            </div>
            <div>
              <div class="text-xs font-weight-bold text-uppercase text-muted">Unit Pelaksana (UPT)</div>
              <div class="font-weight-bold text-dark" style="font-size:18px;"><?php echo number_format($jumlahupt, 0, ',', '.'); ?> <small class="text-muted">UPT</small></div>
              <div class="text-xs text-muted">Kecamatan / Wilayah Kerja</div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-3">
          <div class="mini-stat-card d-flex align-items-center">
            <div class="mini-stat-icon mr-3" style="background:#dcfce7; color:#16a34a;">
              <i class="fas fa-users"></i>
            </div>
            <div>
              <div class="text-xs font-weight-bold text-uppercase text-muted">Pengguna Aktif</div>
              <div class="font-weight-bold text-dark" style="font-size:18px;"><?php echo number_format($jumlahpengguna, 0, ',', '.'); ?> <small class="text-muted">Akun</small></div>
              <div class="text-xs text-muted">Sekolah, UPT &amp; Dinas</div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-3">
          <div class="mini-stat-card d-flex align-items-center">
            <div class="mini-stat-icon mr-3" style="background:#f3e8ff; color:#7c3aed;">
              <i class="fas fa-box-open"></i>
            </div>
            <div>
              <div class="text-xs font-weight-bold text-uppercase text-muted">Katalog Master Barang</div>
              <div class="font-weight-bold text-dark" style="font-size:18px;"><?php echo number_format($summary['jumlahbarang'], 0, ',', '.'); ?> <small class="text-muted">Item</small></div>
              <div class="text-xs text-muted">
                Dispensasi batas waktu: <strong><?php echo number_format($summary['jumlah_batas_khusus'], 0, ',', '.'); ?></strong> sekolah
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 3: Charts -->
      <div class="row">
        <div class="col-lg-8">
          <div class="dash-card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title"><i class="fas fa-chart-bar text-primary mr-2"></i>Tren Bulanan Pembelian &amp; Pemakaian Barang</h5>
                <p class="dash-card-subtitle">Perbandingan nilai nominal penerimaan dan pengeluaran barang sepanjang Tahun Anggaran <?php echo htmlentities($tahunanggaran); ?></p>
              </div>
              <span class="badge-pill-soft badge-soft-primary">TA <?php echo htmlentities($tahunanggaran); ?></span>
            </div>
            <div class="dash-card-body">
              <div style="position: relative; height: 300px;">
                <canvas id="adminTrendChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="dash-card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title"><i class="fas fa-chart-pie text-info mr-2"></i>Komposisi Kelompok Barang</h5>
                <p class="dash-card-subtitle">Distribusi nilai perolehan TA <?php echo htmlentities($tahunanggaran); ?></p>
              </div>
            </div>
            <div class="dash-card-body">
              <?php if (!empty($kelompok_chart['labels'])) { ?>
                <div style="position: relative; height: 195px;" class="mb-3">
                  <canvas id="adminKelompokChart"></canvas>
                </div>
                <div id="kelompokLegend" style="max-height: 150px; overflow-y: auto;">
                  <?php
                    $palette = array('#1e3a8a', '#0d9488', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899', '#64748b');
                    $totalKel = array_sum($kelompok_chart['nilai_masuk']);
                    foreach ($kelompok_chart['labels'] as $i => $lbl) {
                        $val = $kelompok_chart['nilai_masuk'][$i];
                        $pct = ($totalKel > 0) ? round(($val / $totalKel) * 100, 1) : 0;
                        $clr = $palette[$i % count($palette)];
                        echo '
                          <div class="kelompok-legend-item">
                            <div class="d-flex align-items-center text-truncate pr-2" style="max-width: 68%;" title="' . htmlentities($lbl) . '">
                              <span class="legend-dot" style="background:' . $clr . ';"></span>
                              <span class="text-truncate">' . htmlentities($lbl) . '</span>
                            </div>
                            <div class="text-right font-weight-bold text-nowrap">
                              ' . $pct . '% <small class="text-muted font-weight-normal">(' . format_ringkas_rp($val) . ')</small>
                            </div>
                          </div>';
                    }
                  ?>
                </div>
              <?php } else { ?>
                <div class="text-center text-muted py-5">
                  <i class="fas fa-chart-pie fa-3x mb-2 text-light"></i>
                  <p class="mb-0">Belum ada data transaksi penerimaan pada Tahun Anggaran <?php echo htmlentities($tahunanggaran); ?>.</p>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 4: Top Sekolah & Kontrol Sistem + Aktivitas Terbaru -->
      <div class="row">
        <div class="col-lg-6">
          <div class="dash-card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title"><i class="fas fa-trophy text-warning mr-2"></i>Top Sekolah Berdasarkan Nilai Perolehan</h5>
                <p class="dash-card-subtitle">Sekolah dengan akumulasi saldo awal &amp; pembelian tertinggi TA <?php echo htmlentities($tahunanggaran); ?></p>
              </div>
              <a href="<?php echo site_url('laporan/daftarmutasipersediaan'); ?>" class="btn btn-xs btn-outline-primary font-weight-bold" style="border-radius:8px;">
                Lihat Mutasi <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
            <div class="dash-card-body p-0">
              <div class="table-responsive">
                <table class="table dash-table">
                  <thead>
                    <tr>
                      <th style="width: 7%; text-align: center;">#</th>
                      <th>Sekolah</th>
                      <th style="width: 14%; text-align: center;">Trx</th>
                      <th style="width: 28%; text-align: right;">Total Nilai</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($top_sekolah)) {
                        $rank = 1;
                        foreach ($top_sekolah as $sk) { ?>
                          <tr>
                            <td class="text-center">
                              <?php if ($rank <= 3) { ?>
                                <span class="badge badge-pill <?php echo ($rank == 1) ? 'badge-warning' : (($rank == 2) ? 'badge-secondary' : 'badge-info'); ?>"><?php echo $rank; ?></span>
                              <?php } else { ?>
                                <span class="text-muted font-weight-bold"><?php echo $rank; ?></span>
                              <?php } ?>
                            </td>
                            <td>
                              <div class="font-weight-bold text-dark"><?php echo htmlentities($sk->namaruangan); ?></div>
                              <small class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlentities($sk->namaupt); ?></small>
                            </td>
                            <td class="text-center">
                              <span class="badge-pill-soft badge-soft-primary"><?php echo (int) $sk->jml_transaksi; ?></span>
                            </td>
                            <td class="text-right font-weight-bold text-dark">
                              Rp <?php echo number_format($sk->total_nilai, 0, ',', '.'); ?>
                            </td>
                          </tr>
                    <?php $rank++; }
                    } else { ?>
                      <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi penerimaan pada Tahun Anggaran <?php echo htmlentities($tahunanggaran); ?>.</td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Status Kontrol Akses & Batas Waktu -->
          <?php if (!empty($rowpengaturan)) { ?>
          <div class="dash-card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title"><i class="fas fa-sliders-h text-secondary mr-2"></i>Status Kontrol Sistem</h5>
                <p class="dash-card-subtitle">Konfigurasi akses login dan batas waktu penginputan transaksi</p>
              </div>
              <?php if ($level == '9' || $level == '3') { ?>
                <a href="<?php echo site_url('pengaturan/bataspenginputan'); ?>" class="btn btn-xs btn-outline-secondary font-weight-bold" style="border-radius:8px;">
                  Pengaturan <i class="fas fa-cog ml-1"></i>
                </a>
              <?php } ?>
            </div>
            <div class="dash-card-body">
              <div class="row text-center">
                <div class="col-4 border-right">
                  <div class="text-xs text-muted text-uppercase font-weight-bold mb-1">Login Sekolah</div>
                  <?php if (!empty($rowpengaturan->sekolahbisalogin)) { ?>
                    <span class="badge-pill-soft badge-soft-success"><i class="fas fa-check-circle"></i> Diizinkan</span>
                  <?php } else { ?>
                    <span class="badge-pill-soft badge-soft-danger"><i class="fas fa-ban"></i> Ditutup</span>
                  <?php } ?>
                </div>
                <div class="col-4 border-right">
                  <div class="text-xs text-muted text-uppercase font-weight-bold mb-1">Login UPT</div>
                  <?php if (!empty($rowpengaturan->uptbisalogin)) { ?>
                    <span class="badge-pill-soft badge-soft-success"><i class="fas fa-check-circle"></i> Diizinkan</span>
                  <?php } else { ?>
                    <span class="badge-pill-soft badge-soft-danger"><i class="fas fa-ban"></i> Ditutup</span>
                  <?php } ?>
                </div>
                <div class="col-4">
                  <div class="text-xs text-muted text-uppercase font-weight-bold mb-1">Batas Waktu</div>
                  <?php if (!empty($rowpengaturan->aktifbataspenginputan)) { ?>
                    <span class="badge-pill-soft badge-soft-warning"><i class="fas fa-clock"></i> Aktif</span>
                    <div class="text-xs text-muted mt-1"><?php echo date('d/m/Y H:i', strtotime($rowpengaturan->tglbataspenginputan)); ?></div>
                  <?php } else { ?>
                    <span class="badge-pill-soft badge-soft-secondary"><i class="fas fa-infinity"></i> Bebas</span>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>

        <div class="col-lg-6">
          <div class="dash-card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title"><i class="fas fa-stream text-success mr-2"></i>Riwayat Aktivitas Terbaru</h5>
                <p class="dash-card-subtitle">Log aktivitas pengguna terkini dalam sistem</p>
              </div>
              <a href="<?php echo site_url('home/riwayataktifitas'); ?>" class="btn btn-xs btn-outline-primary font-weight-bold" style="border-radius:8px;">
                Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
            <div class="dash-card-body">
              <?php if (!empty($recent_activities)) { ?>
                <?php foreach ($recent_activities as $act) {
                    list($badgeCls, $iconCls, $labelAct) = badge_aktivitas($act->namafunction, $act->namatabel);
                ?>
                  <div class="activity-item">
                    <div class="activity-avatar <?php echo $badgeCls; ?>">
                      <i class="fas <?php echo $iconCls; ?>"></i>
                    </div>
                    <div class="flex-grow-1" style="min-width: 0;">
                      <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <span class="font-weight-bold text-dark" style="font-size: 13.5px;">
                          <?php echo htmlentities($act->namapengguna ?: 'Sistem'); ?>
                        </span>
                        <span class="text-xs text-muted">
                          <i class="far fa-clock mr-1"></i><?php echo since($act->inserted_date); ?>
                        </span>
                      </div>
                      <div class="mt-1 d-flex align-items-center flex-wrap" style="gap: 6px;">
                        <span class="badge-pill-soft <?php echo $badgeCls; ?>"><?php echo htmlentities($labelAct); ?></span>
                        <?php if (!empty($act->namatabel)) { ?>
                          <span class="text-xs text-muted">modul: <code><?php echo htmlentities($act->namatabel); ?></code></span>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              <?php } else { ?>
                <div class="text-center text-muted py-4">Belum ada riwayat aktivitas tercatat.</div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>

    </div><!--/. container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $this->load->view('template/footer'); ?>

<script>
  $(document).ready(function() {
    var formatRupiahCompact = function(value) {
      if (value >= 1000000000) {
        return 'Rp ' + (value / 1000000000).toFixed(1).replace('.', ',') + ' M';
      } else if (value >= 1000000) {
        return 'Rp ' + (value / 1000000).toFixed(1).replace('.', ',') + ' Jt';
      } else if (value >= 1000) {
        return 'Rp ' + (value / 1000).toFixed(0) + ' Rb';
      }
      return 'Rp ' + numberWithCommas(Math.round(value));
    };

    var trendCanvas = document.getElementById('adminTrendChart');
    if (trendCanvas) {
      var ctxTrend = trendCanvas.getContext('2d');
      new Chart(ctxTrend, {
        type: 'bar',
        data: {
          labels: <?php echo json_encode($trend['labels']); ?>,
          datasets: [
            {
              label: 'Pembelian / Penerimaan',
              backgroundColor: 'rgba(30, 58, 138, 0.85)',
              borderColor: '#1e3a8a',
              borderWidth: 1,
              data: <?php echo json_encode($trend['pembelian']); ?>
            },
            {
              label: 'Pemakaian (FIFO)',
              backgroundColor: 'rgba(13, 148, 136, 0.82)',
              borderColor: '#0d9488',
              borderWidth: 1,
              data: <?php echo json_encode($trend['pemakaian']); ?>
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: {
            position: 'top',
            labels: {
              boxWidth: 12,
              fontFamily: 'Source Sans Pro',
              fontSize: 13
            }
          },
          tooltips: {
            mode: 'index',
            intersect: false,
            callbacks: {
              label: function(tooltipItem, data) {
                var label = data.datasets[tooltipItem.datasetIndex].label || '';
                return label + ': Rp ' + numberWithCommas(Math.round(tooltipItem.yLabel));
              }
            }
          },
          scales: {
            xAxes: [{
              gridLines: { display: false }
            }],
            yAxes: [{
              ticks: {
                beginAtZero: true,
                callback: function(value) {
                  return formatRupiahCompact(value);
                }
              },
              gridLines: {
                color: '#f1f5f9'
              }
            }]
          }
        }
      });
    }

    var kelCanvas = document.getElementById('adminKelompokChart');
    if (kelCanvas) {
      var ctxKel = kelCanvas.getContext('2d');
      new Chart(ctxKel, {
        type: 'doughnut',
        data: {
          labels: <?php echo json_encode($kelompok_chart['labels']); ?>,
          datasets: [{
            data: <?php echo json_encode($kelompok_chart['nilai_masuk']); ?>,
            backgroundColor: ['#1e3a8a', '#0d9488', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899', '#64748b'],
            borderWidth: 2,
            borderColor: '#ffffff'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutoutPercentage: 64,
          legend: { display: false },
          tooltips: {
            callbacks: {
              label: function(tooltipItem, data) {
                var lbl = data.labels[tooltipItem.index] || '';
                var val = data.datasets[0].data[tooltipItem.index] || 0;
                return lbl + ': Rp ' + numberWithCommas(Math.round(val));
              }
            }
          }
        }
      });
    }
  });
</script>
</body>
</html>
