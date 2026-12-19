<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard Admin</h1>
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
                    <h3 class="card-title">Ringkasan Pesanan</h3>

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
                    $pending=$db->countWhere("pesanan",['tahap'=>'pending']);
                    $verifikasi=$db->countWhere("pesanan",['status_bayar'=>'menunggu_verifikasi']);
                    $persetujuan=$db->countWhere("pesanan",['tahap'=>'menunggu_persetujuan']);
                    $selesai=$db->countWhere("pesanan",['tahap'=>'selesai']);
                    $aktif=$db->sql("select count(*) as jml from pesanan where tahap not in ('selesai','ditolak')");
                    ?>
                    <table class='table table-striped'>
                      <tr><td>Pesanan baru (pending)</td><td><?=$pending?></td></tr>
                      <tr><td>Bukti bayar menunggu verifikasi</td><td><?=$verifikasi?></td></tr>
                      <tr><td>Menunggu persetujuan sketsa pemesan</td><td><?=$persetujuan?></td></tr>
                      <tr><td>Pesanan sedang berjalan</td><td><?=$aktif[0]['jml']?></td></tr>
                      <tr><td>Pesanan selesai</td><td><?=$selesai?></td></tr>
                    </table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"><a href="./?page=pesanan" class="btn btn-primary">Buka Kotak Pesanan</a></div>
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