<?= view('cv/partials/navbar'); ?>

<h1>Skills</h1>
<?php
function levelToPercent($level){
    switch(strtolower($level)){
        case 'beginner': return 30;
        case 'intermediate': return 60;
        case 'advanced': return 85;
        default: return 50;
    }
}
?>
<?php foreach($skills as $s): ?>
    <p><?= $s['skill'] ?> - <?= ucfirst($s['level']) ?> (<?= levelToPercent($s['level']) ?>%)</p>
<?php endforeach; ?>
