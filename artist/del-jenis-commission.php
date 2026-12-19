<?php

$id=$_GET['id'];

if(!empty($id)){

	$db->del("jenis_commission",['id'=>$id]);
	echo"<script>window.location.assign('./?page=jenis-commission');</script>";
}

?>