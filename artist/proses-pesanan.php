<?php

$id=$_GET['id'];
$data=$db->get("pesanan",['id'=>$id]);

if($_POST['csimpan']){
  $db->save("pesanan",[
  'tahap'=>$_POST['ttahap'],
  'status_bayar'=>$_POST['tbayar']
  ],['id'=>$id]);

  echo "<script>window.location.assign('./?page=pesanan');</script>";
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Proses Pesanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Proses Pesanan</li>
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
                    <h3 class="card-title">Proses Pesanan</h3>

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
                        <tr><td>Deskripsi</td><td><?=$data['deskripsi']?></td></tr>
                        <tr><td>Tautan referensi</td><td><?=$data['tautan_referensi']?></td></tr>
                        <tr><td>Teknik gambar</td><td><?=$data['teknik']?></td></tr>
                        <?php if($data['teknik']=='tradisional'){ ?>
                        <tr><td>Alamat rumah</td><td><?=htmlspecialchars($data['alamat'])?></td></tr>
                        <?php } ?>
                        <tr><td>Kontak</td><td><?=$data['kontak']?></td></tr>
                        <tr><td>Bukti bayar</td><td><?=$data['bukti_bayar']?></td></tr>
                        <tr><td>Tahap</td><td>
                          <select name="ttahap" class="form-control">
                          <?php
                          $daftar=['pending','diterima','sketsa','menunggu_persetujuan','warna','selesai','ditolak'];
                          foreach ($daftar as $t) {
                            $sel='';
                            if($data['tahap']==$t){$sel='selected';}
                            echo "<option value='$t' $sel>$t</option>";
                          }
                          ?>
                          </select>
                        </td></tr>
                        <tr><td>Status bayar</td><td>
                          <select name="tbayar" class="form-control">
                          <?php
                          $daftar=['belum','menunggu_verifikasi','lunas'];
                          foreach ($daftar as $t) {
                            $sel='';
                            if($data['status_bayar']==$t){$sel='selected';}
                            echo "<option value='$t' $sel>$t</option>";
                          }
                          ?>
                          </select>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                        </td></tr>
                      </table>
                    </form>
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