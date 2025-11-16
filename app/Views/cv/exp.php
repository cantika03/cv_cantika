<?= view('cv/partials/navbar'); ?>

<h1>Pengalaman</h1>
<?php foreach($pengalaman as $exp): ?>
    <p><?= $exp['nama_pengalaman'] ?> - <?= $exp['peran'] ?> (<?= $exp['tahun_mulai'] ?> - <?= $exp['tahun_selesai'] ?>)</p>
    <p><?= $exp['deskripsi'] ?></p>
<?php endforeach; ?>
