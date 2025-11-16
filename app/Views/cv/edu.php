<?= view('cv/partials/navbar'); ?>

<h1>Pendidikan</h1>
<?php foreach($pendidikan as $p): ?>
    <p><?= $p['sekolah'] ?> - <?= $p['jurusan'] ?> (<?= $p['tahun_mulai'] ?> - <?= $p['tahun_selesai'] ?>)</p>
<?php endforeach; ?>
