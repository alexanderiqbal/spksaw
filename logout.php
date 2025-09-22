<?php
error_reporting(0);
session_start();
session_destroy();

echo "<script>alert('Anda telah keluar');
window.location='login.php'</script>";
