<?php
$p=$_GET['page'];

switch ($p) {
	case 'katalog': require_once 'katalog.php'; break;
	case 'antrean': require_once 'antrean.php'; break;
	case 'pesan': require_once 'form-pesanan.php'; break;
	case 'pesanan-saya': require_once 'pesanan-saya.php'; break;
	case 'bayar': require_once 'bayar.php'; break;
	case 'setujui-sketsa': require_once 'setujui-sketsa.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}
