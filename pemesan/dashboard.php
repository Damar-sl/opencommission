<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang di Motley</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
                    <h3 class="card-title">Ringkasan Pesanan Saya</h3>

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
                    <?php
                    $saya=$db->countWhere("pesanan",['id_user'=>$_SESSION['id_user']]);
                    $berjalan=$db->sql("select count(*) as jml from pesanan where id_user='$_SESSION[id_user]' and tahap not in ('selesai','ditolak')");
                    $antrean=$db->sql("select count(*) as jml from pesanan where tahap not in ('selesai','ditolak')");
                    ?>
                    <table class='table table-striped'>
                      <tr><td>Total pesanan saya</td><td><?=$saya?></td></tr>
                      <tr><td>Pesanan saya yang sedang berjalan</td><td><?=$berjalan[0]['jml']?></td></tr>
                      <tr><td>Antrean aktif saat ini (semua pemesan)</td><td><?=$antrean[0]['jml']?></td></tr>
                    </table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer">
                    <a href="./?page=katalog" class="btn btn-primary">Lihat Katalog</a>
                    <a href="./?page=pesanan-saya" class="btn btn-success">Pesanan Saya</a>
                  </div>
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