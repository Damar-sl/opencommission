<?php

$id=$_GET['id'];
$jenis=$db->get("jenis_commission",['id'=>$id]);
$pakai=$db->sql("select count(*) as jml from pesanan where id_jenis='$id' and tahap not in ('selesai','ditolak')");
$penuh=false;
if($pakai[0]['jml']>=$jenis['batas_slot'] || $jenis['status']=='tutup'){
  $penuh=true;
$tteknik=$_POST['tteknik'];

}

if($_POST['csimpan'] && !$penuh && !($_POST['tteknik']=='tradisional' && trim($_POST['talamat'])=='')){
  $db->insert("pesanan",[
  'id_user'=>$_SESSION['id_user'],
  'id_jenis'=>$id,
  'deskripsi'=>$_POST['tdeskripsi'],
  'tautan_referensi'=>$_POST['treferensi'],
  'kontak'=>$_POST['tkontak'],
   'teknik'=>in_array($_POST['tteknik'],['tradisional','digital']) ? $_POST['tteknik'] : 'digital',
    'alamat'=>($_POST['tteknik']=='tradisional') ? trim($_POST['talamat']) : ''

  ]);

  echo "<script>window.location.assign('./?page=pesanan-saya');</script>";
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
                <h1 class="mb-0 fs-3">Form Pesanan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Pesanan</li>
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
                    <h3 class="card-title">Form Pesanan</h3>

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
                        <tr><td>Jenis</td><td><?=$jenis['nama']?> (Rp <?=$jenis['harga']?>)</td></tr>
                        <tr><td colspan="2"><?php if($penuh){echo "<span class='text-danger'>Maaf, slot jenis ini sedang penuh atau ditutup.</span>";} ?></td></tr>
                        <tr><td>Deskripsi karakter</td><td>
                          <textarea class="form-control" name="tdeskripsi" required></textarea>
                        </td></tr>
                        <tr><td>Tautan referensi</td><td>
                          <input type="text" name="treferensi" class="form-control">
                        </td></tr>
                        <tr><td>Teknik gambar</td><td>
                          <select name="tteknik" class="form-control" required>
                            <option value="digital">Digital</option>
                            <option value="tradisional">Tradisional</option>
                          </select>
                        </td></tr>
                        <tr id="baris-alamat" style="display:none"><td>Alamat rumah</td><td>
                        <textarea class="form-control" name="talamat" id="talamat" placeholder="Alamat lengkap untuk pengiriman karya"></textarea>
                        </td></tr>
                        <tr><td>Kontak (WhatsApp)</td><td>
                          <input type="text" name="tkontak" class="form-control" required>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                        </td></tr>
                      </table>
                    </form>
                    <script>
                    const pilih = document.querySelector('[name=tteknik]');
                    function cekTeknik() {
                      const trad = pilih.value === 'tradisional';
                      document.getElementById('baris-alamat').style.display = trad ? '' : 'none';
                      document.getElementById('talamat').required = trad;
                    }
                    pilih.addEventListener('change', cekTeknik);
                    cekTeknik();
                  </script>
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