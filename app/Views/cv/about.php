<?= view('cv/partials/navbar'); ?>

<h1>Tentang Saya</h1>
<p><?= $biodata['deskripsi'] ?? ''; ?></p>
<p>Email: <?= $biodata['email'] ?? ''; ?></p>
<p>Telepon: <?= $biodata['telepon'] ?? ''; ?></p>
<p>Alamat: <?= $biodata['alamat'] ?? ''; ?></p>
