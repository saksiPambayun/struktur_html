//null coalescing operator (??)
<?php
$nama = $_GET['nama'] ?? 'guest';
echo "halo $nama";
?>