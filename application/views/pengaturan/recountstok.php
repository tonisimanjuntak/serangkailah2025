<?php
$this->load->view('template/header');
$this->load->view('template/topmenu');
$this->load->view('template/sidemenu');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Pengaturan | Reccount Stok</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo (site_url()) ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo (site_url('pengaturan/migrasibarang')) ?>">Pengaturan</a></li>
            <li class="breadcrumb-item active" id="lblactive">Reccount Stok</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-outline card-primary" id="cardcontent">
            <div class="card-header">
              <h5 class="card-title font-weight-bold"><i class="fas fa-tools mr-2"></i> Tools Penyesuaian Stok Barang</h5>
              <div class="card-tools">
                <span class="badge badge-primary px-3 py-2 text-md">Tahun Anggaran: <?php echo $tahunanggaran; ?></span>
              </div>
            </div>
            <div class="card-body">

              <div class="alert alert-info alert-dismissable mb-4">
                <h5><i class="icon fas fa-info-circle"></i> Informasi</h5>
                Halaman ini menyediakan tools untuk penyesuaian, verifikasi, dan sinkronisasi data riwayat stok barang.
              </div>

              <div class="row">
                <!-- Tool 1: Hitung Ulang Riwayat Stok -->
                <div class="col-lg-7 col-md-12 mb-4">
                  <div class="card card-outline card-warning h-100 shadow-sm">
                    <div class="card-header bg-light">
                      <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-history text-warning mr-2"></i> Hitung Ulang Riwayat Stok
                      </h5>
                    </div>
                    <div class="card-body">
                      <p class="text-muted">
                        Fungsi ini digunakan untuk menghitung ulang seluruh log mutasi pada tabel <code>riwayatstokbarang</code> berdasarkan transaksi yang ada pada <strong>Tahun Anggaran <?php echo $tahunanggaran; ?></strong>.
                      </p>

                      <div class="callout callout-warning mb-3">
                        <h6 class="font-weight-bold text-warning"><i class="fas fa-exclamation-triangle mr-1"></i> Perhatian:</h6>
                        <ul class="mb-1 pl-3 text-sm">
                          <li>Semua data pada tabel <code>riwayatstokbarang</code> untuk <strong>Tahun Anggaran <?php echo $tahunanggaran; ?></strong> akan dihapus terlebih dahulu.</li>
                          <li>Sistem akan membaca kembali seluruh transaksi (Saldo Awal, Penerimaan Barang, dan Pemakaian Barang) secara kronologis.</li>
                          <li>Running balance (stok sebelum dan sesudah) dihitung ulang dan disimpan kembali ke tabel riwayat.</li>
                          <li>Pastikan tidak ada transaksi yang sedang diinput oleh pengguna lain saat proses berlangsung.</li>
                        </ul>
                      </div>

                      <div class="bg-light p-3 rounded mb-3 border">
                        <div class="d-flex justify-content-between align-items-center">
                          <span><i class="fas fa-database text-secondary mr-2"></i>Jumlah Riwayat Stok Saat Ini:</span>
                          <span class="badge badge-secondary px-3 py-2 text-sm" id="lblTotalRiwayat">
                            <?php echo number_format($total_riwayat, 0, ',', '.'); ?> baris
                          </span>
                        </div>
                      </div>

                      <div class="mt-4">
                        <button type="button" id="btnHitungUlang" class="btn btn-warning btn-lg font-weight-bold text-dark">
                          <i class="fas fa-calculator mr-2"></i> Hitung Ulang Riwayat Stok
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Tool 2: Placeholder Tools Lainnya -->
                <div class="col-lg-5 col-md-12 mb-4">
                  <div class="card card-outline card-secondary h-100 shadow-sm">
                    <div class="card-header bg-light">
                      <h5 class="card-title font-weight-bold text-secondary mb-0">
                        <i class="fas fa-sliders-h mr-2"></i> Tools Penyesuaian Lainnya
                      </h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                      <div class="mb-3">
                        <i class="fas fa-cogs fa-3x text-muted"></i>
                      </div>
                      <h6 class="font-weight-bold text-muted">Fitur Penyesuaian Tambahan</h6>
                      <p class="text-muted text-sm mb-0">
                        Wadah untuk tools penyesuaian stok lainnya (sinkronisasi fisik, koreksi opname, dll.) akan ditambahkan di sini sesuai kebutuhan.
                      </p>
                    </div>
                  </div>
                </div>
              </div>

            </div> <!-- /.card-body -->
          </div> <!-- /.card -->
        </div>
      </div> <!-- /.row -->
    </div> <!-- /.container-fluid -->
  </section> <!-- /.content -->
</div> <!-- /.content-wrapper -->

<?php $this->load->view('template/footer') ?>

<script type="text/javascript">
  var tahunanggaran = "<?php echo $tahunanggaran; ?>";

  $(document).ready(function() {
    $('#btnHitungUlang').click(function(e) {
      e.preventDefault();

      swal({
        title: "Konfirmasi Hitung Ulang?",
        text: "Semua isi tabel riwayat stok untuk Tahun Anggaran " + tahunanggaran + " akan dihapus dan dihitung ulang dari seluruh transaksi. Anda yakin ingin melanjutkan?",
        icon: "warning",
        buttons: {
          cancel: "Batal",
          catch: {
            text: "Ya, Lanjutkan!",
            value: "lanjutkan",
          },
        },
        dangerMode: true,
      })
      .then((value) => {
        if (value == "lanjutkan") {
          var $btn = $('#btnHitungUlang');
          $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Sedang Memproses...');

          $.ajax({
            url: '<?php echo site_url("pengaturan/hitung_ulang_riwayat_stok") ?>',
            type: 'POST',
            dataType: 'json',
          })
          .done(function(res) {
            if (res && res.success) {
              swal({
                title: "Berhasil!",
                text: res.message,
                icon: "success",
              }).then(function() {
                location.reload();
              });
            } else {
              var errMsg = (res && res.message) ? res.message : "Gagal memproses hitung ulang riwayat stok.";
              swal("Gagal!", errMsg, "error");
              $btn.prop('disabled', false).html('<i class="fas fa-calculator mr-2"></i> Hitung Ulang Riwayat Stok');
            }
          })
          .fail(function(xhr, status, error) {
            swal("Error!", "Terjadi kesalahan sistem saat memproses data (" + error + ").", "error");
            $btn.prop('disabled', false).html('<i class="fas fa-calculator mr-2"></i> Hitung Ulang Riwayat Stok');
          });
        }
      });
    });
  });
</script>
