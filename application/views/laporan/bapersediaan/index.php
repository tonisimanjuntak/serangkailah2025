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
            <h1 class="m-0 text-dark">Laporan BA Persediaan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo(site_url()) ?>">Home</a></li>
              <li class="breadcrumb-item active">Laporan BA Persediaan</li>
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
          <div class="col-md-2"></div>
          <div class="col-md-8">
            <div class="card" id="cardcontent">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <?php
                      $pesan = $this->session->flashdata('pesan');
                      if (!empty($pesan)) {
                        echo $pesan;
                      }
                    ?>
                  </div>

                  <div class="col-md-12 mt-3 text-gray">
                    <h4>FILTER LAPORAN <small class="text-muted float-right" style="font-size: 14px;">Tahun Anggaran: <strong><?php echo htmlspecialchars($this->session->userdata('tahunanggaran'), ENT_QUOTES, 'UTF-8'); ?></strong></small></h4><hr>
                  </div>

                  <div class="col-md-12">
                    <div class="form-group row">
                      <label for="tglpersediaan" class="col-form-label col-md-3">Tanggal Persediaan</label>
                      <div class="col-md-9">
                        <input type="date" id="tglpersediaan" name="tglpersediaan" class="form-control" value="<?php echo($tglpersediaan) ?>">
                      </div>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="form-group row">
                      <label for="kdruangan" class="col-form-label col-md-3">Nama Sekolah</label>
                      <div class="col-md-9">
                        <select name="kdruangan" id="kdruangan" class="form-control js-example-basic-single">
                          <?php
                            $akseslevel = $this->session->userdata('akseslevel');
                            if ($akseslevel == '1') {
                              $rsruangan = $this->App->query('ruangan', 'where kdruangan="'.$this->db->escape_str($this->session->userdata('kdruangan')).'"', 'order by namaruangan');
                              foreach ($rsruangan->result() as $rowruangan) {
                                echo '<option value="'.htmlspecialchars($rowruangan->kdruangan, ENT_QUOTES, 'UTF-8').'" selected="selected">'.htmlspecialchars($rowruangan->namaruangan, ENT_QUOTES, 'UTF-8').'</option>';
                              }
                            } else {
                              echo '<option value="">Pilih sekolah...</option>';
                              if ($akseslevel == '2') {
                                $rsruangan = $this->App->query('ruangan', 'where statusaktif="1" and kdupt="'.$this->db->escape_str($this->session->userdata('kdupt')).'"', 'order by namaruangan');
                              } else {
                                $rsruangan = $this->App->query('ruangan', 'where statusaktif="1"', 'order by namaruangan');
                              }
                              foreach ($rsruangan->result() as $rowruangan) {
                                echo '<option value="'.htmlspecialchars($rowruangan->kdruangan, ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($rowruangan->namaruangan, ENT_QUOTES, 'UTF-8').'</option>';
                              }
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-12"><hr>
                    <button class="btn btn-info float-right ml-2" id="cetak"><i class="fa fa-print"></i> Cetak</button>
                    <button class="btn btn-success float-right" id="excel"><i class="fa fa-file-excel"></i> Download Excel</button>
                  </div>

                </div> <!-- /.row -->
              </div> <!-- ./card-body -->
            </div> <!-- /.card -->
          </div> <!-- /.col -->
        </div> <!-- /.row -->

      </div> <!--/. container-fluid -->
    </section> <!-- /.content -->
  </div> <!-- /.content-wrapper -->

<?php $this->load->view('template/footer') ?>

<script type="text/javascript">
  $(document).ready(function() {
    $('.js-example-basic-single').select2();
  });

  function bukaLaporan(jenislaporan) {
    var tglpersediaan = $('#tglpersediaan').val();
    var kdruangan     = $('#kdruangan').val();

    if (tglpersediaan == '') {
      swal("Tanggal Persediaan", "Tanggal persediaan tidak boleh kosong!", "warning");
      return false;
    }

    if (kdruangan == '' || kdruangan == null) {
      swal("Nama Sekolah", "Nama sekolah belum dipilih!", "warning");
      return false;
    }

    window.open("<?php echo site_url('laporan/bapersediaan_cetak/') ?>" + jenislaporan + "/" + tglpersediaan + "/" + kdruangan + "/Berita Acara Persediaan");
  }

  $('#cetak').click(function(e) {
    bukaLaporan('cetak');
  });

  $('#excel').click(function(e) {
    bukaLaporan('excel');
  });
</script>

</body>
</html>
