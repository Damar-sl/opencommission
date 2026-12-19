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
                <h1 class="mb-0 fs-3">Antrean Commission</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Antrean</li>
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
                    <h3 class="card-title">Pesanan yang sedang diantre</h3>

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
                    

                    <table class='table table-striped table-hover'>
                    <tr><th>Urutan</th><th>Jenis</th><th>Tahap</th><th>Keterangan</th></tr>
                    <?php
                    $data=$db->sql("select pesanan.id, pesanan.id_user, pesanan.tahap, jenis_commission.nama from pesanan join jenis_commission on jenis_commission.id=pesanan.id_jenis where pesanan.tahap not in ('selesai','ditolak') order by pesanan.id");
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $ket="-";
                      if($d['id_user']==$_SESSION['id_user']){
                        $ket="<span class='badge text-bg-warning'>Pesanan Anda</span>";
                      }
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$d[tahap]</td><td>$ket</td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='4' align='center'>Tidak ada antrean saat ini.</td></tr>";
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