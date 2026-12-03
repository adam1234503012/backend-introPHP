<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../img/favicon.ico" type="image/x-icon">
    <title>Klassen en objecten</title>
</head>
<body>
    <p><a href="../index.html">Terug naar PHP Basics</a></p>
    <h2>Klassen en objecten</h2>

    <?php
    require_once __DIR__ . '/../classes/Character.php';
    require_once __DIR__ . '/../classes/Rugzak.php';

    $marioArray = ['naam' => 'Mario', 'levens' => 3, 'munten' => 10];
    $peachArray = ['naam' => 'Peach', 'levens' => 4, 'munten' => 6];
    ?>

    <h3>Associatieve arrays</h3>
    <ul>
        <?php foreach ([$marioArray, $peachArray] as $character): ?>
            <li>De character <?= $character['naam'] ?> heeft <?= $character['levens'] ?> levens en <?= $character['munten'] ?> munten.</li>
        <?php endforeach; ?>
    </ul>

    <?php
    $mario = new Character();
    $mario->naam = 'Mario';
    $mario->setLevens(3);
    $mario->wijzigMunten(10);

    $peach = new Character();
    $peach->naam = 'Peach';
    $peach->setLevens(4);
    $peach->wijzigMunten(6);

    $luigi = new Character();
    $luigi->naam = 'Luigi';
    $luigi->setLevens(5);
    $luigi->wijzigMunten(2);

    $yoshi = new Character('Yoshi', 3, 5);
    $wario = new Character('Wario', 6, 12);

    $characters = [$mario, $peach, $luigi, $yoshi, $wario];
    ?>

    <h3>Character-objecten</h3>
    <ul>
        <?php foreach ($characters as $character): ?>
            <li><?= htmlspecialchars($character->beschrijf()) ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Opdracht 1 · Levens wijzigen</h3>
    <ul>
        <li>Luigi begint met <?= $luigi->getLevens() ?> levens.</li>
        <?php $luigi->wijzigLevens(2); ?>
        <li>Na 2 extra levens heeft Luigi <?= $luigi->getLevens() ?> levens.</li>
        <?php $luigi->wijzigLevens(-3); ?>
        <li>Na het verliezen van 3 levens heeft Luigi <?= $luigi->getLevens() ?> levens.</li>
    </ul>

    <h3>Opdracht 2 · Munten wijzigen</h3>
    <ul>
        <li>Luigi begint met <?= $luigi->getMunten() ?> munten.</li>
        <?php $luigi->wijzigMunten(5); ?>
        <li>Na het vinden van 5 munten heeft Luigi <?= $luigi->getMunten() ?> munten.</li>
        <?php $luigi->wijzigMunten(-3); ?>
        <li>Na het uitgeven van 3 munten heeft Luigi <?= $luigi->getMunten() ?> munten.</li>
    </ul>

    <h3>Opdracht 3 · De klasse Rugzak</h3>
    <?php
    $rugzak = new Rugzak('Luigi');
    $rugzak->stopErin('een kaart');
    $rugzak->stopErin('een sleutel');
    ?>
    <p><?= htmlspecialchars($rugzak->beschrijf()) ?></p>
    <p>Luigi haalt <?= htmlspecialchars($rugzak->haalEruit() ?? '') ?> uit de rugzak.</p>
    <p><?= htmlspecialchars($rugzak->beschrijf()) ?></p>
</body>
</html>
