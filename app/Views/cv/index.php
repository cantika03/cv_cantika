<?php
$conn = mysqli_connect("localhost","root","","cv_cantika");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());

$page = $_GET['page'] ?? 'home';

$biodata = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM biodata LIMIT 1"));

$pendidikan = [];
$result = mysqli_query($conn,"SELECT * FROM pendidikan ORDER BY tahun_mulai ASC");
while($row = mysqli_fetch_assoc($result)) $pendidikan[] = $row;

$pengalaman = [];
$result = mysqli_query($conn,"SELECT * FROM pengalaman ORDER BY tahun_mulai ASC");
while($row = mysqli_fetch_assoc($result)) $pengalaman[] = $row;

$skills = [];
$result = mysqli_query($conn,"SELECT * FROM keahlian");
while($row = mysqli_fetch_assoc($result)) $skills[] = $row;

function levelToPercent($level){
    switch(strtolower($level)){
        case 'beginner': return 30;
        case 'intermediate': return 60;
        case 'advanced': return 85;
        default: return 50;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CV Cantika</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
    --primary-color: #ff6fa9;
    --text-color: #ffffff;
    --bg-gradient: linear-gradient(270deg, #ff6fa9, #fbbc05, #34a853, #4285f4);
}

/* BODY & BACKGROUND */
body {
    font-family: 'Poppins', sans-serif;
    margin:0;
    padding:0;
    background: var(--bg-gradient);
    background-size: 400% 400%;
    animation: gradientMove 20s ease infinite;
    color: var(--text-color);
}
body::before {
    content:"";
    position:fixed;
    top:0; left:0; right:0; bottom:0;
    background: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events:none;
    z-index:0;
}
@keyframes gradientMove {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* HEADER */
.header {
    padding:60px 20px;
    text-align:center;
    border-radius:0 0 50px 50px;
    backdrop-filter: blur(8px);
    background: rgba(0,0,0,0.25);
    margin-bottom: 20px;
}
.profile-img {
    width:150px; height:150px;
    border-radius:50%;
    border:5px solid white;
    object-fit:cover;
}
.section-title {
    font-size:1.5rem;
    font-weight:600;
    margin-bottom:15px;
}

/* CARD */
.card-custom {
    border-radius:20px;
    background: rgba(255,255,255,0.2);
    padding:25px;
    margin-bottom:25px;
    backdrop-filter: blur(10px);
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    transition:0.3s ease;
    color:#fff;
}
.card-custom:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 30px rgba(0,0,0,0.25);
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.3)!important;
    z-index:2;
}
.nav-link {color:white !important;}
.navbar-brand {color:white !important;}
.dropdown-menu {background:rgba(255,255,255,0.95);}

/* BUTTON */
.btn-theme {
    background: var(--primary-color);
    color: var(--text-color);
    border:none;
    padding:8px 18px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    transition:.3s;
}
.btn-theme:hover {
    transform: scale(1.05);
    box-shadow:0 0 15px rgba(255,255,255,0.4);
}

/* SKILL BAR */
.skill-bar {background: rgba(255,255,255,0.2); border-radius:10px; height:12px; margin:5px 0;}
.skill-bar-fill {background: var(--primary-color); height:100%; border-radius:10px; text-align:right; padding-right:5px; font-size:10px; color:#fff; transition:1s;}

/* BERANDA */
.home-section {
    flex:1 1 300px;
    background: rgba(255,255,255,0.15);
    border-radius:20px;
    padding:20px;
    margin:10px;
    position:relative;
    transition:.3s;
}
.home-section:hover {
    transform: translateY(-5px) rotate(-1deg);
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}
.home-icon {display:inline-block; width:8px; height:8px; background: var(--primary-color); border-radius:50%; margin-right:6px;}

/* CONTACT ICONS */
.contact-icons a {
    font-size:1.5rem;
    margin-right:15px;
    color:white;
    transition:0.3s;
}
.contact-icons a:hover {
    transform:scale(1.2);
    color: var(--primary-color);
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">Cantika.CV</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCV"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navCV">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="index.php?page=home">Beranda</a></li>
<li class="nav-item"><a class="nav-link" href="index.php?page=about">Tentang</a></li>
<li class="nav-item"><a class="nav-link" href="index.php?page=edu">Pendidikan</a></li>
<li class="nav-item"><a class="nav-link" href="index.php?page=exp">Pengalaman</a></li>
<li class="nav-item"><a class="nav-link" href="index.php?page=skills">Skills</a></li>
<li class="nav-item dropdown ms-3">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Tema</a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#" data-color="#ff6fa9" data-text="#ffffff">Merah Muda</a></li>
        <li><a class="dropdown-item" href="#" data-color="#34a853" data-text="#ffffff">Hijau</a></li>
        <li><a class="dropdown-item" href="#" data-color="#4285f4" data-text="#ffffff">Biru</a></li>
        <li><a class="dropdown-item" href="#" data-color="#fbbc05" data-text="#000000">Kuning</a></li>
    </ul>
</li>
</ul>
</div></div></nav>

<!-- HEADER -->
<?php if($page=='home'): ?>
<div class="header">
<img src="<?= 'uploads/'.$biodata['foto']; ?>" class="profile-img">
<h2 class="mt-3 mb-0"><?= $biodata['nama']; ?> </h2>
<p class="text-light"><?= $biodata['posisi']; ?> </p>
<div class="contact-icons mt-3">
    <a href="https://github.com/cantika03" target="_blank"><i class="bi bi-github"></i></a>
    <a href="https://www.instagram.com/its_tikaaa03" target="_blank"><i class="bi bi-instagram"></i></a>
    <a href="https://wa.me/6289538632598" target="_blank"><i class="bi bi-whatsapp"></i></a>
</div>
</div>
<?php endif; ?>

<div class="container mt-4">
<?php if($page=='home'): ?>
<div class="d-flex flex-wrap justify-content-center">
    <!-- Tentang -->
    <div class="home-section">
        <div class="section-title">Tentang Saya</div>
        <p><span class="home-icon"></span> <?= substr($biodata['deskripsi'],0,150).'...'; ?></p>
        <a href="index.php?page=about" class="btn-theme mt-2">Selengkapnya</a>
    </div>
    <!-- Pendidikan -->
    <div class="home-section">
        <div class="section-title">Pendidikan</div>
        <?php $i=0; foreach($pendidikan as $p){ if($i++>=2) break; ?>
            <p><span class="home-icon"></span>🎓 <strong><?= $p['sekolah']; ?></strong> — <?= $p['jurusan']; ?> <small class="text-muted">(<?= $p['tahun_mulai'].'-'.$p['tahun_selesai']; ?>)</small></p>
        <?php } ?>
        <a href="index.php?page=edu" class="btn-theme mt-2">Selengkapnya</a>
    </div>
    <!-- Pengalaman -->
    <div class="home-section">
        <div class="section-title">Pengalaman</div>
        <?php $i=0; foreach($pengalaman as $exp){ if($i++>=2) break; ?>
            <p><span class="home-icon"></span><strong><?= $exp['nama_pengalaman']; ?></strong> — <?= $exp['peran']; ?> <small class="text-muted">(<?= $exp['tahun_mulai'].'-'.$exp['tahun_selesai']; ?>)</small></p>
        <?php } ?>
        <a href="index.php?page=exp" class="btn-theme mt-2">Selengkapnya</a>
    </div>
    <!-- Skills -->
    <div class="home-section">
        <div class="section-title">Skills</div>
        <?php foreach($skills as $s){ ?>
            <div><span class="home-icon"></span>⚡ <?= $s['skill']; ?></div>
            <div class="skill-bar"><div class="skill-bar-fill" data-percent="<?= levelToPercent($s['level']); ?>%"><?= levelToPercent($s['level']); ?>%</div></div>
        <?php } ?>
        <a href="index.php?page=skills" class="btn-theme mt-2">Selengkapnya</a>
    </div>
</div>

<?php else: ?>
    <a href="index.php?page=home" class="btn-theme mb-3">Kembali ke Beranda</a>
    <div class="card-custom">
    <?php
        if($page=='about'){
            echo '<div class="section-title">Tentang Saya</div><p>'.$biodata['deskripsi'].'</p><p><strong>Email:</strong> '.$biodata['email'].'</p><p><strong>No. Telepon:</strong> '.$biodata['telepon'].'</p><p><strong>Alamat:</strong> '.$biodata['alamat'].'</p>';
        } elseif($page=='edu'){
            echo '<div class="section-title">Pendidikan</div>';
            foreach($pendidikan as $p){
                echo '🎓 <strong>'.$p['sekolah'].'</strong><br>'.$p['jurusan'].'<br><small class="text-muted">'.$p['tahun_mulai'].'-'.$p['tahun_selesai'].'</small><div class="divider"></div>';
            }
        } elseif($page=='exp'){
            echo '<div class="section-title">Pengalaman</div>';
            foreach($pengalaman as $exp){
                echo ' <strong>'.$exp['nama_pengalaman'].'</strong><br>'.$exp['peran'].'<br><small class="text-muted">'.$exp['tahun_mulai'].'-'.$exp['tahun_selesai'].'</small><p>'.$exp['deskripsi'].'</p><div class="divider"></div>';
            }
        } elseif($page=='skills'){
            echo '<div class="section-title">Skills</div>';
            foreach($skills as $s){
                echo '⚡ <strong>'.$s['skill'].'</strong>
                <div class="skill-bar">
                    <div class="skill-bar-fill" data-percent="'.levelToPercent($s['level']).'%">'.levelToPercent($s['level']).'%</div>
                </div>';
            }
        }
    ?>
    </div>
<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Theme
let savedTheme = localStorage.getItem('theme') || '#ff6fa9';
let savedText = localStorage.getItem('textColor') || '#ffffff';
document.documentElement.style.setProperty('--primary-color', savedTheme);
document.documentElement.style.setProperty('--text-color', savedText);

document.querySelectorAll('.dropdown-item').forEach(item=>{
    item.addEventListener('click', e=>{
        e.preventDefault();
        let color = item.getAttribute('data-color');
        let textColor = item.getAttribute('data-text');
        document.documentElement.style.setProperty('--primary-color', color);
        document.documentElement.style.setProperty('--text-color', textColor);
        localStorage.setItem('theme', color);
        localStorage.setItem('textColor', textColor);
    });
});

// Animate skill bar
document.querySelectorAll('.skill-bar-fill').forEach(el=>{
    setTimeout(()=>{ el.style.width = el.getAttribute('data-percent'); }, 300);
});
</script>
</body>
</html>
