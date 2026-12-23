<?php
// Memastikan hanya admin yang dapat mengakses halaman ini
Auth::requireRole("admin");
?>

<h2>Halaman Pengelolaan Admin</h2>

<p>Selamat datang di halaman khusus Admin.</p>
<p>Hanya pengguna dengan role admin yang dapat membuka halaman ini.</p>
