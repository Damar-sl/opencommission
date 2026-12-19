<?php
$p=$_GET['page'];

switch ($p) {
	case 'jenis-commission': require_once 'jenis-commission.php'; break;
	case 'tambah-jenis-commission': require_once 'form-jenis-commission.php'; break;

	case 'edit-jenis-commission':
		require_once 'form-jenis-commission.php';
		break;

	case 'hapus-jenis-commission':
		require_once 'del-jenis-commission.php';
		break;

	case 'pesanan': require_once 'pesanan.php'; break;
	case 'proses-pesanan': require_once 'proses-pesanan.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}
