<?php
$this->load->view("template/header");
$this->load->view("template/topmenu");
$this->load->view("template/sidemenu");

$jam = (int) date('H');
if ($jam >= 4 && $jam < 11) {
  $salam = 'Selamat Pagi';
} elseif ($jam >= 11 && $jam < 15) {
  $salam = 'Selamat Siang';
} elseif ($jam >= 15 && $jam < 18) {
  $salam = 'Selamat Sore';
} else {
  $salam = 'Selamat Malam';
}

$nama_pengguna = $this->session->userdata('namapengguna') ? $this->session->userdata('namapengguna') : 'Pengurus Barang';
$nama_sekolah = (!empty($sekolah) && !empty($sekolah->namaruangan))
  ? $sekolah->namaruangan
  : ($this->session->userdata('namaruangan') ? $this->session->userdata('namaruangan') : 'Sekolah');
$nama_upt = (!empty($sekolah) && !empty($sekolah->namaupt))
  ? $sekolah->namaupt
  : ($this->session->userdata('namaupt') ? $this->session->userdata('namaupt') : '-');
$alamat_sekolah = (!empty($sekolah) && !empty($sekolah->alamat)) ? $sekolah->alamat : '';
$notelp_sekolah = (!empty($sekolah) && !empty($sekolah->notelp)) ? $sekolah->notelp : '-';

$summary = isset($summary) ? $summary : array(
  'jml_saldoawal' => 0, 'nilai_saldoawal' => 0,
  'jml_pembelian' => 0, 'nilai_pembelian' => 0,
  'jml_pemakaian' => 0, 'nilai_pemakaian' => 0, 'qty_pemakaian' => 0,
  'total_unit_sisa' => 0, 'nilai_sisa_stok' => 0,
  'total_jenis_barang' => 0, 'jenis_barang_tersedia' => 0,
  'has_ttd_ks' => false, 'has_ttd_pb' => false
);

$total_nilai_stok_table = 0;
if (!empty($rsStok)) {
  foreach ($rsStok as $item) {
    $total_nilai_stok_table += (float) $item->nilai_sisa;
  }
}
?>

<style>
  .school-hero {
    background: linear-gradient(135deg, #1E3A8A 0%, #1d4ed8 50%, #0f766e 100%);
    border-radius: 14px;
    color: #ffffff;
    padding: 24px 26px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.25);
    margin-bottom: 20px;
  }
  .school-hero::after {
    content: "";
    position: absolute;
    right: -40px;
    top: -50px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    pointer-events: none;
  }
  .school-hero::before {
    content: "";
    position: absolute;
    right: 90px;
    bottom: -80px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
    pointer-events: none;
  }
  .school-hero-pill {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    font-size: 0.78rem;
    font-weight: 600;
    color: #ffffff;
    margin-right: 6px;
    margin-bottom: 6px;
  }
  .school-hero-pill.status-open {
    background: rgba(16, 185, 129, 0.25);
    border-color: rgba(110, 231, 183, 0.5);
  }
  .school-hero-pill.status-locked {
    background: rgba(239, 68, 68, 0.28);
    border-color: rgba(252, 165, 165, 0.55);
  }
  .school-quick-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 16px;
    position: relative;
    z-index: 2;
  }
  .school-quick-btn {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.14);
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.22);
    font-size: 0.82rem;
    font-weight: 600;
    transition: all 0.2s ease;
    text-decoration: none !important;
  }
  .school-quick-btn:hover {
    background: #ffffff;
    color: #1E3A8A !important;
    transform: translateY(-1px);
  }
  .school-quick-btn.disabled-action {
    opacity: 0.65;
    background: rgba(15, 23, 42, 0.28);
  }
  .dash-kpi-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 18px 20px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
  }
  .dash-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
  }
  .dash-kpi-accent {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
  }
  .dash-kpi-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
  }
  .dash-kpi-label {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 4px;
  }
  .dash-kpi-value {
    font-size: 1.28rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
  }
  .dash-kpi-sub {
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px dashed #e2e8f0;
  }
  .dash-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    margin-bottom: 20px;
    overflow: hidden;
  }
  .dash-card-header {
    padding: 14px 18px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
  }
  .dash-card-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .dash-card-body {
    padding: 18px;
  }
  .table.dash-table thead th {
    background-color: #f8fafc !important;
    color: #475569 !important;
    border-top: none !important;
    border-bottom: 2px solid #e2e8f0 !important;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    font-weight: 700;
    padding: 10px 12px;
  }
  .table.dash-table td {
    vertical-align: middle;
    padding: 10px 12px;
    font-size: 0.85rem;
    border-color: #f1f5f9;
  }
  .checklist-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #f1f5f9;
    background: #f8fafc;
    margin-bottom: 8px;
  }
  .checklist-item:last-child {
    margin-bottom: 0;
  }
  .checklist-icon {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    font-size: 0.85rem;
  }
  .alert-batas {
    border-radius: 10px;
    border: none;
    border-left: 5px solid;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
  }
  .badge-soft-success {
    background: #dcfce7;
    color: #166534;
    font-weight: 600;
  }
  .badge-soft-warning {
    background: #fef3c7;
    color: #92400e;
    font-weight: 600;
  }
  .badge-soft-danger {
    background: #fee2e2;
    color: #991b1b;
    font-weight: 600;
  }
  .badge-soft-info {
    background: #dbeafe;
    color: #1e40af;
    font-weight: 600;
  }
  .badge-soft-teal {
    background: #ccfbf1;
    color: #115e59;
    font-weight: 600;
  }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <section class="content pt-3 pb-4">
    <div class="container-fluid">

      <!-- Hero Welcome Banner -->
      <div class="school-hero">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <div class="mb-2">
              <span class="school-hero-pill">
                <i class="far fa-calendar-alt mr-1"></i> Tahun Anggaran <?= htmlspecialchars($tahunanggaran) ?>
              </span>
              <span class="school-hero-pill">
                <i class="far fa-clock mr-1"></i> <?= hari(date('Y-m-d')) . ', ' . tglindonesialengkap(date('Y-m-d')) ?>
              </span>
              <?php if ($is_batas_terlewati) : ?>
                <span class="school-hero-pill status-locked">
                  <i class="fas fa-lock mr-1"></i> Input Transaksi Terkunci
                </span>
              <?php else : ?>
                <span class="school-hero-pill status-open">
                  <i class="fas fa-lock-open mr-1"></i> Input Transaksi Terbuka
                </span>
              <?php endif; ?>
            </div>
            <h3 class="font-weight-bold mb-1" style="letter-spacing:-0.01em;">
              <?= $salam ?>, <?= htmlspecialchars($nama_pengguna) ?>!
            </h3>
            <p class="mb-0" style="opacity:0.92; font-size:0.95rem;">
              <i class="fas fa-school mr-1"></i> <strong><?= htmlspecialchars($nama_sekolah) ?></strong>
              &nbsp;&middot;&nbsp; <?= htmlspecialchars($nama_upt) ?>
              <?php if (!empty($alamat_sekolah)) : ?>
                <br><small style="opacity:0.82;"><i class="fas fa-map-marker-alt mr-1"></i> <?= htmlspecialchars($alamat_sekolah) ?></small>
              <?php endif; ?>
            </p>
          </div>
          <div class="col-lg-4 text-lg-right mt-3 mt-lg-0" style="position:relative; z-index:2;">
            <div class="d-inline-block text-left p-3 rounded" style="background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.18); min-width:220px;">
              <div style="font-size:0.74rem; text-transform:uppercase; letter-spacing:0.05em; opacity:0.85;">Total Nilai Persediaan Saat Ini</div>
              <div style="font-size:1.35rem; font-weight:800;">Rp <?= numberformat_indonesia($summary['nilai_sisa_stok']) ?></div>
              <div style="font-size:0.78rem; opacity:0.9;">
                <?= number_format($summary['total_unit_sisa'], 0, ',', '.') ?> unit pada <?= (int) $summary['jenis_barang_tersedia'] ?> jenis barang aktif
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="school-quick-actions">
          <a href="<?= site_url('saldoawal') ?>" class="school-quick-btn">
            <i class="fas fa-box-open mr-2"></i> Saldo Awal
          </a>
          <a href="<?= site_url($is_batas_terlewati ? 'pembelianbarang' : 'pembelianbarang/tambah') ?>" class="school-quick-btn <?= $is_batas_terlewati ? 'disabled-action' : '' ?>">
            <i class="fas fa-cart-plus mr-2"></i> <?= $is_batas_terlewati ? 'Lihat Pembelian' : 'Input Pembelian' ?>
          </a>
          <a href="<?= site_url($is_batas_terlewati ? 'pemakaianbarang' : 'pemakaianbarang/tambah') ?>" class="school-quick-btn <?= $is_batas_terlewati ? 'disabled-action' : '' ?>">
            <i class="fas fa-dolly mr-2"></i> <?= $is_batas_terlewati ? 'Lihat Pemakaian' : 'Input Pemakaian' ?>
          </a>
          <a href="<?= site_url('kartustok') ?>" class="school-quick-btn">
            <i class="fas fa-clipboard-list mr-2"></i> Kartu Persediaan
          </a>
          <a href="<?= site_url('laporan/daftarmutasipersediaan') ?>" class="school-quick-btn">
            <i class="fas fa-exchange-alt mr-2"></i> Daftar Mutasi
          </a>
          <a href="<?= site_url('laporan/bapersediaan') ?>" class="school-quick-btn">
            <i class="fas fa-file-signature mr-2"></i> BA Persediaan
          </a>
          <a href="<?= site_url('penandatangan') ?>" class="school-quick-btn">
            <i class="fas fa-user-check mr-2"></i> Penandatangan
          </a>
        </div>
      </div>

      <!-- Notifikasi Batas Waktu & Flashdata -->
      <?php
      $pesan = $this->session->flashdata('pesan');
      if ($pesan) {
        echo $pesan;
      }

      $tglsekarang = date('Y-m-d');
      if ($rsPerruangan->num_rows() > 0) {
        $rowBatas = $rsPerruangan->row();
        if (!empty($rowBatas->tglbataswaktu) && $rowBatas->tglbataswaktu != '0000-00-00') {
          if (strtotime($tglsekarang) == strtotime($rowBatas->tglbataswaktu)) {
            echo '<div class="alert alert-warning alert-batas"><i class="fas fa-exclamation-triangle mr-2"></i><strong>Perhatian!</strong> Hari ini adalah batas waktu terakhir penginputan transaksi sekolah Anda (<strong>' . tglindonesialengkap($rowBatas->tglbataswaktu) . '</strong>). Segera selesaikan penginputan penerimaan &amp; pemakaian barang.</div>';
          } elseif (strtotime($tglsekarang) > strtotime($rowBatas->tglbataswaktu)) {
            echo '<div class="alert alert-danger alert-batas"><i class="fas fa-ban mr-2"></i><strong>Batas Waktu Terlewati!</strong> Batas waktu penginputan khusus sekolah Anda berakhir pada <strong>' . tglindonesialengkap($rowBatas->tglbataswaktu) . '</strong> (' . berapawaktuyanglalu($rowBatas->tglbataswaktu) . '). Hubungi Administrator jika memerlukan pembukaan akses sementara.</div>';
          } else {
            echo '<div class="alert alert-info alert-batas"><i class="fas fa-info-circle mr-2"></i><strong>Jadwal Batas Waktu Input Khusus:</strong> Penginputan data penerimaan &amp; pemakaian barang dibuka sampai <strong>' . tglindonesialengkap($rowBatas->tglbataswaktu) . '</strong> (' . sisawaktu($rowBatas->tglbataswaktu) . ').</div>';
          }
        }
      } else {
        if (!empty($rowpengaturan) && !empty($rowpengaturan->tglbataswaktu) && $rowpengaturan->tglbataswaktu != '0000-00-00') {
          if (strtotime($tglsekarang) == strtotime($rowpengaturan->tglbataswaktu)) {
            echo '<div class="alert alert-warning alert-batas"><i class="fas fa-exclamation-triangle mr-2"></i><strong>Perhatian!</strong> Hari ini adalah batas waktu terakhir penginputan transaksi (<strong>' . tglindonesialengkap($rowpengaturan->tglbataswaktu) . '</strong>).</div>';
          } elseif (strtotime($tglsekarang) > strtotime($rowpengaturan->tglbataswaktu)) {
            echo '<div class="alert alert-danger alert-batas"><i class="fas fa-ban mr-2"></i><strong>Batas Waktu Terlewati!</strong> Batas waktu penginputan berakhir pada <strong>' . tglindonesialengkap($rowpengaturan->tglbataswaktu) . '</strong> (' . berapawaktuyanglalu($rowpengaturan->tglbataswaktu) . ').</div>';
          } else {
            echo '<div class="alert alert-info alert-batas"><i class="fas fa-info-circle mr-2"></i><strong>Jadwal Batas Waktu Input:</strong> Penginputan data penerimaan &amp; pemakaian barang dibuka sampai <strong>' . tglindonesialengkap($rowpengaturan->tglbataswaktu) . '</strong> (' . sisawaktu($rowpengaturan->tglbataswaktu) . ').</div>';
          }
        }
      }
      ?>

      <!-- KPI Summary Cards -->
      <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
          <div class="dash-kpi-card">
            <div class="dash-kpi-accent" style="background:#3b82f6;"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="dash-kpi-label">Saldo Awal Tahun</div>
                <div class="dash-kpi-value">Rp <?= numberformat_indonesia($summary['nilai_saldoawal']) ?></div>
              </div>
              <div class="dash-kpi-icon" style="background:#eff6ff; color:#2563eb;">
                <i class="fas fa-archive"></i>
              </div>
            </div>
            <div class="dash-kpi-sub">
              <i class="fas fa-file-alt mr-1 text-primary"></i> <?= (int) $summary['jml_saldoawal'] ?> dokumen saldo awal tercatat
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="dash-kpi-card">
            <div class="dash-kpi-accent" style="background:#10b981;"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="dash-kpi-label">Total Pembelian</div>
                <div class="dash-kpi-value">Rp <?= numberformat_indonesia($summary['nilai_pembelian']) ?></div>
              </div>
              <div class="dash-kpi-icon" style="background:#ecfdf5; color:#059669;">
                <i class="fas fa-shopping-bag"></i>
              </div>
            </div>
            <div class="dash-kpi-sub">
              <i class="fas fa-arrow-down mr-1 text-success"></i> <?= (int) $summary['jml_pembelian'] ?> transaksi penerimaan tahun <?= htmlspecialchars($tahunanggaran) ?>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="dash-kpi-card">
            <div class="dash-kpi-accent" style="background:#f59e0b;"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="dash-kpi-label">Total Pemakaian</div>
                <div class="dash-kpi-value">Rp <?= numberformat_indonesia($summary['nilai_pemakaian']) ?></div>
              </div>
              <div class="dash-kpi-icon" style="background:#fffbeb; color:#d97706;">
                <i class="fas fa-people-carry"></i>
              </div>
            </div>
            <div class="dash-kpi-sub">
              <i class="fas fa-arrow-up mr-1 text-warning"></i> <?= (int) $summary['jml_pemakaian'] ?> transaksi &middot; <?= number_format($summary['qty_pemakaian'], 0, ',', '.') ?> unit keluar
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="dash-kpi-card">
            <div class="dash-kpi-accent" style="background:#0f766e;"></div>
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="dash-kpi-label">Nilai Sisa Stok</div>
                <div class="dash-kpi-value text-teal" style="color:#0f766e;">Rp <?= numberformat_indonesia($summary['nilai_sisa_stok']) ?></div>
              </div>
              <div class="dash-kpi-icon" style="background:#f0fdfa; color:#0f766e;">
                <i class="fas fa-cubes"></i>
              </div>
            </div>
            <div class="dash-kpi-sub">
              <i class="fas fa-check-circle mr-1" style="color:#0f766e;"></i> <?= number_format($summary['total_unit_sisa'], 0, ',', '.') ?> unit &middot; <?= (int) $summary['jenis_barang_tersedia'] ?>/<?= (int) $summary['total_jenis_barang'] ?> jenis barang tersedia
            </div>
          </div>
        </div>
      </div>

      <!-- Charts Row -->
      <div class="row">
        <div class="col-lg-8">
          <div class="dash-card">
            <div class="dash-card-header">
              <h5 class="dash-card-title">
                <i class="fas fa-chart-bar text-primary"></i> Tren Bulanan Pembelian vs Pemakaian (TA <?= htmlspecialchars($tahunanggaran) ?>)
              </h5>
              <span class="badge badge-soft-info px-2 py-1">Nilai dalam Rupiah (Rp)</span>
            </div>
            <div class="dash-card-body">
              <div style="position:relative; height:290px;">
                <canvas id="chartTrenSekolah"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="dash-card">
            <div class="dash-card-header">
              <h5 class="dash-card-title">
                <i class="fas fa-chart-pie" style="color:#0f766e;"></i> Sisa Stok per Kelompok
              </h5>
              <span class="badge badge-soft-teal px-2 py-1">Metode FIFO</span>
            </div>
            <div class="dash-card-body">
              <?php if (!empty($kelompok_chart['labels']) && array_sum($kelompok_chart['nilai_sisa']) > 0) : ?>
                <div style="position:relative; height:290px;">
                  <canvas id="chartKelompokSekolah"></canvas>
                </div>
              <?php else : ?>
                <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height:290px;">
                  <i class="fas fa-box-open fa-3x mb-2" style="opacity:0.3;"></i>
                  <div class="font-weight-bold">Belum ada sisa stok aktif</div>
                  <small>Komposisi akan tampil setelah ada saldo awal/pembelian.</small>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Administration Checklist & Recent Transactions -->
      <div class="row">
        <div class="col-lg-5">
          <div class="dash-card">
            <div class="dash-card-header">
              <h5 class="dash-card-title">
                <i class="fas fa-clipboard-check text-success"></i> Kesiapan Administrasi Sekolah
              </h5>
              <a href="<?= site_url('ruangan') ?>" class="btn btn-xs btn-outline-primary">
                <i class="fas fa-school mr-1"></i> Profil Sekolah
              </a>
            </div>
            <div class="dash-card-body">
              <div class="checklist-item">
                <div class="d-flex align-items-center">
                  <span class="checklist-icon <?= $summary['jml_saldoawal'] > 0 ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                    <i class="fas <?= $summary['jml_saldoawal'] > 0 ? 'fa-check' : 'fa-exclamation' ?>"></i>
                  </span>
                  <div>
                    <div class="font-weight-bold text-dark" style="font-size:0.86rem;">Pencatatan Saldo Awal</div>
                    <small class="text-muted"><?= (int) $summary['jml_saldoawal'] ?> transaksi saldo awal tahun <?= htmlspecialchars($tahunanggaran) ?></small>
                  </div>
                </div>
                <a href="<?= site_url('saldoawal') ?>" class="badge <?= $summary['jml_saldoawal'] > 0 ? 'badge-soft-success' : 'badge-soft-warning' ?> px-2 py-1">
                  <?= $summary['jml_saldoawal'] > 0 ? 'Lengkap' : 'Cek Data' ?>
                </a>
              </div>

              <div class="checklist-item">
                <div class="d-flex align-items-center">
                  <span class="checklist-icon <?= $summary['has_ttd_ks'] ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                    <i class="fas <?= $summary['has_ttd_ks'] ? 'fa-user-tie' : 'fa-user-times' ?>"></i>
                  </span>
                  <div>
                    <div class="font-weight-bold text-dark" style="font-size:0.86rem;">TTD Kepala Sekolah</div>
                    <small class="text-muted">Diperlukan untuk cetak laporan &amp; BA Persediaan</small>
                  </div>
                </div>
                <a href="<?= site_url('penandatangan') ?>" class="badge <?= $summary['has_ttd_ks'] ? 'badge-soft-success' : 'badge-soft-danger' ?> px-2 py-1">
                  <?= $summary['has_ttd_ks'] ? 'Terisi' : 'Belum Diisi' ?>
                </a>
              </div>

              <div class="checklist-item">
                <div class="d-flex align-items-center">
                  <span class="checklist-icon <?= $summary['has_ttd_pb'] ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                    <i class="fas <?= $summary['has_ttd_pb'] ? 'fa-user-check' : 'fa-user-times' ?>"></i>
                  </span>
                  <div>
                    <div class="font-weight-bold text-dark" style="font-size:0.86rem;">TTD Pengurus Barang</div>
                    <small class="text-muted">Diperlukan untuk pengesahan dokumen mutasi</small>
                  </div>
                </div>
                <a href="<?= site_url('penandatangan') ?>" class="badge <?= $summary['has_ttd_pb'] ? 'badge-soft-success' : 'badge-soft-danger' ?> px-2 py-1">
                  <?= $summary['has_ttd_pb'] ? 'Terisi' : 'Belum Diisi' ?>
                </a>
              </div>

              <div class="checklist-item">
                <div class="d-flex align-items-center">
                  <span class="checklist-icon <?= !$is_batas_terlewati ? 'badge-soft-info' : 'badge-soft-danger' ?>">
                    <i class="fas <?= !$is_batas_terlewati ? 'fa-unlock-alt' : 'fa-lock' ?>"></i>
                  </span>
                  <div>
                    <div class="font-weight-bold text-dark" style="font-size:0.86rem;">Status Akses Input</div>
                    <small class="text-muted">Kontrol periode input oleh Dinas/Admin</small>
                  </div>
                </div>
                <span class="badge <?= !$is_batas_terlewati ? 'badge-soft-info' : 'badge-soft-danger' ?> px-2 py-1">
                  <?= !$is_batas_terlewati ? 'Dibuka' : 'Terkunci' ?>
                </span>
              </div>

              <div class="mt-3 p-2 rounded" style="background:#f8fafc; border:1px dashed #cbd5e1; font-size:0.8rem;">
                <div class="d-flex justify-content-between text-muted">
                  <span><i class="fas fa-building mr-1"></i> UPT: <strong><?= htmlspecialchars($nama_upt) ?></strong></span>
                  <span><i class="fas fa-phone mr-1"></i> <?= htmlspecialchars($notelp_sekolah) ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="dash-card">
            <div class="dash-card-header">
              <h5 class="dash-card-title">
                <i class="fas fa-history text-info"></i> 6 Transaksi Terakhir Sekolah
              </h5>
              <div>
                <a href="<?= site_url('pembelianbarang') ?>" class="btn btn-xs btn-outline-success mr-1">Pembelian</a>
                <a href="<?= site_url('pemakaianbarang') ?>" class="btn btn-xs btn-outline-warning">Pemakaian</a>
              </div>
            </div>
            <div class="dash-card-body p-0">
              <div class="table-responsive">
                <table class="table dash-table table-hover mb-0">
                  <thead>
                    <tr>
                      <th>Jenis</th>
                      <th>Nomor &amp; Uraian</th>
                      <th>Tanggal</th>
                      <th class="text-right">Nilai</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($recent_trx)) : ?>
                      <?php foreach ($recent_trx as $trx) : ?>
                        <?php
                        $badge_cls = 'badge-soft-info';
                        if ($trx->jenis == 'Penerimaan') {
                          $badge_cls = 'badge-soft-success';
                        } elseif ($trx->jenis == 'Pemakaian') {
                          $badge_cls = 'badge-soft-warning';
                        }
                        ?>
                        <tr>
                          <td>
                            <span class="badge <?= $badge_cls ?> px-2 py-1"><?= htmlspecialchars($trx->jenis) ?></span>
                          </td>
                          <td>
                            <div class="font-weight-bold text-dark"><?= htmlspecialchars($trx->nomor) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($trx->uraian ? $trx->uraian : '-') ?></small>
                          </td>
                          <td class="text-nowrap"><?= tgldmy($trx->tanggal) ?></td>
                          <td class="text-right font-weight-bold text-nowrap">
                            Rp <?= numberformat_indonesia($trx->nilai) ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else : ?>
                      <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                          <i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                          Belum ada transaksi tercatat pada Tahun Anggaran <?= htmlspecialchars($tahunanggaran) ?>.
                        </td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Inventory Table -->
      <div class="row">
        <div class="col-12">
          <div class="dash-card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title">
                  <i class="fas fa-boxes text-primary"></i> Daftar Persediaan Barang Habis Pakai (TA <?= htmlspecialchars($tahunanggaran) ?>)
                </h5>
                <small class="text-muted">Ringkasan saldo awal, penerimaan, pengeluaran, dan nilai sisa stok FIFO per jenis barang</small>
              </div>
              <div class="d-flex align-items-center" style="gap:8px;">
                <select id="filterStatusStok" class="form-control form-control-sm" style="width:auto; min-width:170px;">
                  <option value="all">Semua Status Stok</option>
                  <option value="ready">Stok Tersedia (&gt; 0)</option>
                  <option value="empty">Stok Habis (= 0)</option>
                </select>
                <a href="<?= site_url('laporan/laporanstokfifo') ?>" class="btn btn-sm btn-primary">
                  <i class="fas fa-print mr-1"></i> Laporan FIFO
                </a>
              </div>
            </div>
            <div class="dash-card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped w-100" id="table">
                  <thead>
                    <tr>
                      <th style="width: 4%; text-align: center;">No</th>
                      <th style="width: 28%;">Nama Barang &amp; Kelompok</th>
                      <th style="width: 9%; text-align: right;">Saldo Awal</th>
                      <th style="width: 9%; text-align: right;">Masuk</th>
                      <th style="width: 9%; text-align: right;">Keluar</th>
                      <th style="width: 10%; text-align: right;">Sisa Stok</th>
                      <th style="width: 8%; text-align: center;">Satuan</th>
                      <th style="width: 11%; text-align: right;">Harga Rata-rata</th>
                      <th style="width: 12%; text-align: right;">Nilai Sisa Stok</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($rsStok)) : ?>
                      <?php $no = 1; foreach ($rsStok as $row) : ?>
                        <?php
                        $sisa = (float) $row->sisa_stok;
                        $stok_state = $sisa > 0 ? 'ready' : 'empty';
                        ?>
                        <tr data-stok="<?= $stok_state ?>">
                          <td class="text-center"><?= $no++ ?></td>
                          <td>
                            <div class="font-weight-bold text-dark"><?= htmlspecialchars($row->namabarang) ?></div>
                            <small class="text-muted">
                              <code><?= htmlspecialchars($row->kdbarang) ?></code> &middot; <?= htmlspecialchars($row->namakelompok) ?>
                            </small>
                          </td>
                          <td class="text-right"><?= number_format((float) $row->qty_saldoawal, 0, ',', '.') ?></td>
                          <td class="text-right text-success font-weight-bold"><?= number_format((float) $row->qty_pembelian, 0, ',', '.') ?></td>
                          <td class="text-right text-warning font-weight-bold"><?= number_format((float) $row->qty_pemakaian, 0, ',', '.') ?></td>
                          <td class="text-right">
                            <?php if ($sisa > 0) : ?>
                              <span class="badge badge-soft-teal px-2 py-1" style="font-size:0.82rem;">
                                <?= number_format($sisa, 0, ',', '.') ?>
                              </span>
                            <?php else : ?>
                              <span class="badge badge-soft-danger px-2 py-1" style="font-size:0.82rem;">0</span>
                            <?php endif; ?>
                          </td>
                          <td class="text-center"><?= htmlspecialchars($row->satuan) ?></td>
                          <td class="text-right">Rp <?= numberformat_indonesia($row->harga_rata) ?></td>
                          <td class="text-right font-weight-bold">Rp <?= numberformat_indonesia($row->nilai_sisa) ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                  <tfoot>
                    <tr style="background:#f8fafc; font-weight:700;">
                      <th colspan="8" class="text-right">Total Nilai Sisa Persediaan (TA <?= htmlspecialchars($tahunanggaran) ?>)</th>
                      <th class="text-right text-primary">Rp <?= numberformat_indonesia($total_nilai_stok_table) ?></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

<?php $this->load->view("template/footer"); ?>

<script type="text/javascript">
  $(document).ready(function() {
    function formatRupiahSingkat(val) {
      var num = Number(val) || 0;
      if (num >= 1000000000) {
        return 'Rp ' + (num / 1000000000).toFixed(1).replace('.', ',') + ' M';
      }
      if (num >= 1000000) {
        return 'Rp ' + (num / 1000000).toFixed(1).replace('.', ',') + ' Jt';
      }
      if (num >= 1000) {
        return 'Rp ' + (num / 1000).toFixed(0) + ' Rb';
      }
      return 'Rp ' + num;
    }

    function formatRupiahFull(val) {
      var num = Math.round(Number(val) || 0);
      return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Chart 1: Tren Bulanan Sekolah
    var ctxTren = document.getElementById('chartTrenSekolah');
    if (ctxTren && typeof Chart !== 'undefined') {
      new Chart(ctxTren.getContext('2d'), {
        type: 'bar',
        data: {
          labels: <?= json_encode($trend['labels']) ?>,
          datasets: [
            {
              label: 'Pembelian (Masuk)',
              data: <?= json_encode($trend['pembelian']) ?>,
              backgroundColor: 'rgba(16, 185, 129, 0.85)',
              borderColor: '#059669',
              borderWidth: 1,
              borderRadius: 4
            },
            {
              label: 'Pemakaian (Keluar)',
              data: <?= json_encode($trend['pemakaian']) ?>,
              backgroundColor: 'rgba(245, 158, 11, 0.85)',
              borderColor: '#d97706',
              borderWidth: 1,
              borderRadius: 4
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
              fontColor: '#475569'
            }
          },
          tooltips: {
            mode: 'index',
            intersect: false,
            callbacks: {
              label: function(tooltipItem, data) {
                var label = data.datasets[tooltipItem.datasetIndex].label || '';
                return label + ': ' + formatRupiahFull(tooltipItem.yLabel);
              }
            }
          },
          scales: {
            xAxes: [{
              gridLines: { display: false },
              ticks: { fontColor: '#64748b' }
            }],
            yAxes: [{
              ticks: {
                beginAtZero: true,
                fontColor: '#64748b',
                callback: function(value) {
                  return formatRupiahSingkat(value);
                }
              },
              gridLines: {
                color: '#f1f5f9',
                zeroLineColor: '#cbd5e1'
              }
            }]
          }
        }
      });
    }

    // Chart 2: Komposisi Nilai Sisa Stok per Kelompok
    var ctxKelompok = document.getElementById('chartKelompokSekolah');
    var kelompokLabels = <?= json_encode($kelompok_chart['labels']) ?>;
    var kelompokSisa = <?= json_encode($kelompok_chart['nilai_sisa']) ?>;
    if (ctxKelompok && typeof Chart !== 'undefined' && kelompokLabels.length > 0) {
      new Chart(ctxKelompok.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: kelompokLabels,
          datasets: [{
            data: kelompokSisa,
            backgroundColor: [
              '#1E3A8A', '#0f766e', '#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#64748b'
            ],
            borderWidth: 2,
            borderColor: '#ffffff'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutoutPercentage: 62,
          legend: {
            position: 'bottom',
            labels: {
              boxWidth: 11,
              fontSize: 11,
              fontColor: '#475569'
            }
          },
          tooltips: {
            callbacks: {
              label: function(tooltipItem, data) {
                var label = data.labels[tooltipItem.index] || '';
                var val = data.datasets[0].data[tooltipItem.index] || 0;
                return label + ': ' + formatRupiahFull(val);
              }
            }
          }
        }
      });
    }

    // Custom filter DataTables by stok status
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (settings.nTable.id !== 'table') {
        return true;
      }
      var filter = $('#filterStatusStok').val();
      if (filter === 'all') {
        return true;
      }
      var rowNode = settings.aoData[dataIndex].nTr;
      return $(rowNode).attr('data-stok') === filter;
    });

    var dtTable = $('#table').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
      order: [[8, 'desc']],
      language: {
        search: 'Cari Barang:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ barang',
        infoEmpty: 'Tidak ada data barang',
        zeroRecords: 'Barang tidak ditemukan',
        paginate: {
          first: 'Awal',
          last: 'Akhir',
          next: 'Berikutnya',
          previous: 'Sebelumnya'
        }
      }
    });

    $('#filterStatusStok').on('change', function() {
      dtTable.draw();
    });
  });
</script>
</body>
</html>
