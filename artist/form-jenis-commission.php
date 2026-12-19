<?php

$id=$_GET['id'];
if(!empty($id)){
  $data=$db->get("jenis_commission",['id'=>$id]);
}

if($_POST['csimpan']){
  $tnama=$_POST['tnama'];
  $tdeskripsi=$_POST['tdeskripsi'];
  $tharga=$_POST['tharga'];
  $testimasi=$_POST['testimasi'];
  $tbatas=$_POST['tbatas'];
  $tstatus=$_POST['tstatus'];
  
  if(empty($id)){
    $db->insert("jenis_commission",[
    'nama'=>$tnama,
    'deskripsi'=>$tdeskripsi,
    'harga'=>$tharga,
    'estimasi_hari'=>$testimasi,
    'batas_slot'=>$tbatas,
    'status'=>$tstatus,
    'teknik_gambar' =>$tteknik
    ]);
  }else{
    $db->save("jenis_commission",[
    'nama'=>$tnama,
    'deskripsi'=>$tdeskripsi,
    'harga'=>$tharga,
    'estimasi_hari'=>$testimasi,
    'batas_slot'=>$tbatas,
    'status'=>$tstatus,
    ],['id'=>$id]);
  }

  echo "<script>window.location.assign('./?page=jenis-commission');</script>";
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
                <h1 class="mb-0 fs-3">Form Jenis Commission</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Jenis Commission</li>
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
                    <h3 class="card-title">Form Jenis Commission</h3>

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
                        <tr><td>Nama Jenis</td><td>
          <input type="text" name="tnama" class="form-control" required value="<?=$data['nama']?>">
                        </td></tr>
                        <tr><td>Deskripsi</td><td>
                          <textarea class="form-control" name="tdeskripsi" required><?=$data['deskripsi'];?></textarea>
                        </td></tr>
                        <tr><td>Harga (Rp)</td><td>
          <input type="number" name="tharga" class="form-control" required value="<?=$data['harga']?>">
                        </td></tr>
                        <tr><td>Estimasi (hari)</td><td>
          <input type="number" name="testimasi" class="form-control" required value="<?=$data['estimasi_hari']?>">
                        </td></tr>
                        <tr><td>Batas Slot</td><td>
          <input type="number" name="tbatas" class="form-control" required value="<?=$data['batas_slot']?>">
                        </td></tr>
                        <tr><td>Status</td><td>
                          <select name="tstatus" class="form-control">
                            <option value="buka" <?php if($data['status']=='buka'){echo 'selected';} ?>>Buka</option>
                            <option value="tutup" <?php if($data['status']=='tutup'){echo 'selected';} ?>>Tutup</option>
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