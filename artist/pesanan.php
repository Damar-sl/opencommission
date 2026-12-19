<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-pengumuman&id="+id);
  }
}
</script>

<?php
$tcari=$_POST['tcari'];
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Kotak Pesanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kotak Pesanan</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Daftar Pesanan</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        aria-label="Collapse card"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        aria-label="Remove card"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td>Filter tahap</td>
                        <td><select name="tcari" class="form-control">
                          <option value="">Semua</option>
                          <option value="pending">pending</option>
                          <option value="diterima">diterima</option>
                          <option value="sketsa">sketsa</option>
                          <option value="menunggu_persetujuan">menunggu_persetujuan</option>
                          <option value="warna">warna</option>
                          <option value="selesai">selesai</option>
                          <option value="ditolak">ditolak</option>
                        </select></td><td>
                          <input type="submit" name="ccari" value="Filter">
                        </td></tr>
                    </table>
                    </form>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Pemesan</th><th>Jenis</th><th>Teknik</th><th>Deskripsi</th><th>Kontak</th><th>Tahap</th><th>Bayar</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->sql("select pesanan.*, jenis_commission.nama as jenis, users.user as pemesan from pesanan join jenis_commission on jenis_commission.id=pesanan.id_jenis join users on users.id=pesanan.id_user order by pesanan.id desc");
                    }else{
                      $data=$db->sql("select pesanan.*, jenis_commission.nama as jenis, users.user as pemesan from pesanan join jenis_commission on jenis_commission.id=pesanan.id_jenis join users on users.id=pesanan.id_user where pesanan.tahap='$tcari' order by pesanan.id desc");
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                       echo"<tr><td>$n</td><td>$d[pemesan]</td><td>$d[jenis]</td><td>$d[teknik]</td><td>$d[deskripsi]</td><td>$d[kontak]</td><td>$d[tahap]</td><td>$d[status_bayar]</td><td>
                      <a href='./?page=proses-pesanan&id=$d[id]' class='btn btn-warning'>Proses</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='8' align='center'>Belum ada pesanan.</td></tr>";
                    }
                    ?>
                  </table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>