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
                <h1 class="mb-0 fs-3">Katalog Commission</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Katalog</li>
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
                    <h3 class="card-title">Daftar Jenis Commission</h3>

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
                      <tr><td><input type="text" name="tcari" class="form-control" value="<?=$tcari?>"></td><td>
                          <input type="submit" name="ccari" value="Cari">
                        </td></tr>
                    </table>
                    </form>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Harga</th><th>Estimasi</th><th>Slot</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->getWhere("jenis_commission",['status'=>'buka']);
                    }else{
                      $data=$db->sql("select * from jenis_commission where status='buka' and nama like '%$tcari%'");
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $pakai=$db->sql("select count(*) as jml from pesanan where id_jenis='$d[id]' and tahap not in ('selesai','ditolak')");
                      $terpakai=$pakai[0]['jml'];
                      $tombol="<a href='./?page=pesan&id=$d[id]' class='btn btn-primary'>Pesan</a>";
                      if($terpakai>=$d['batas_slot']){
                        $tombol="<span class='badge text-bg-danger'>Penuh</span>";
                      }
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$d[deskripsi]</td><td>Rp $d[harga]</td><td>$d[estimasi_hari] hari</td><td>$terpakai / $d[batas_slot]</td><td>$tombol</td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='7' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
                    }else{
                      if(!empty($tcari)){
                      echo "<tr><td colspan='7' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>$tcari</font></td></tr>";
                      }else{
                        echo "<tr><td colspan='7' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
                      }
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