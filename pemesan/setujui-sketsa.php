<?php

$id=$_GET['id'];

if(!empty($id)){
  $db->save("pesanan",['tahap'=>'warna'],['id'=>$id,'id_user'=>$_SESSION['id_user'],'tahap'=>'menunggu_persetujuan']);
  echo"<script>window.location.assign('./?page=pesanan-saya');</script>";
}

?>
