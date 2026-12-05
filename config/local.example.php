<?php
// Salin file ini menjadi config/local.php dan sesuaikan dengan konfigurasi lokal Anda.
$db_port = 3306;

// Mode pengembangan: set true agar tidak perlu login berulang selama development.
// Ubah menjadi false saat menguji alur login/register atau sebelum rilis produksi.
$dev_auto_login = true;
$dev_role = 'admin';
