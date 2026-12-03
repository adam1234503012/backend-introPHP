<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>PHP Basics</title>
</head>
<body>

    <h2><u>functies in PHP</u></h2>

    <?php
    $voornaam_1 = 'Adam';
    $tussenvoegsel_1 = '';
    $achternaam_1 = 'Elmrini';

    echo "<p>Mijn naam is $voornaam_1 $tussenvoegsel_1 $achternaam_1</p>";

    $voornaam_2 = 'hamid';
    $tussenvoegsel_2 = '';
    $achternaam_2 = 'vadervalszak';

    echo "<p>Mijn naam is $voornaam_2 $tussenvoegsel_2 $achternaam_2</p>";

    /**
     * Dit kan beter met een functie
     */




    function volledigeNaam()
{
    return "<p>Mijn naam is Adam Elmrini</p>";
}

echo volledigeNaam();

    ?>

</body>
</html>