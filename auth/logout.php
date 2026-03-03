<?php
require_once __DIR__ . "/../config/koneksi.php";
session_destroy();
header("Location: login.php?pesan=Berhasil logout");
exit;
