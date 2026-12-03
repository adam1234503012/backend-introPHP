<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>Document</title>
</head>
<body>
    <h2>data typen in PHP</h2>

  <?php

    // String variabele
    $naam = 'Adam';
    $hobby = 'Voetbal';

    echo "<p>Mijn naam is $naam</p>";
    echo "<p>Mijn hobby is $hobby</p>";

    // Integer variabele
    $leeftijd = 17;

    echo "<p>Mijn leeftijd is $leeftijd jaar</p>";

    // Float
    $prijs = 6767.67;

    echo "<p>Ik heb €$prijs gewonnen in de loterij</p>";

    // Boolean variabele
    $ikBenMiljonair = false;

    echo "Ben ik miljonair over 30 jaar? Antwoord: JA $ikBenMiljonair";



    //hieronder staat een samengestelde datatype
    //indexed-array
    $snoep = [
        'Mars',
        'Snicker',
        'Milky Way',
        'Nuts',
        'Lion',
        'Twix',
        'KitKat',
        'Bounty',
        'Galaxy'
    ];
    echo "<p>==========================</p>";
    echo "<h3>Mijn snoep lijst</h3>";
    echo "<p>==========================</p>";
    echo "<p>Op de eerste plaats van de snoeplijst staat: $snoep[0]</p>";
    echo "<p>Op de laatste plaats van de snoeplijst staat: $snoep[8]</p>";


    //hier beginnen met je game-array
    $games = [
    'rocket league',
    'valorant',
    'minecraft',
    'roblox',
    'call of duty',
    ];
    echo "<p>===================================</p>";
    echo "<h3>mijn favoriete games</h3>";
    echo "<p>===================================</p>";
    echo "<p>1. $games[0]</p>";
    echo "<p>2. $games[1]</p>";
    echo "<p>3. $games[2]</p>";
    echo "<p>4. $games[3]</p>";
    echo "<p>5. $games[4]</p>";

   //dit is een associatief array
    $persoonsgegevens = [
    'voornaam' => 'Adam',
    'achternaam' => 'Elmrini',
    'straatnaam' => 'hamidstation',
    'huisnummer' => 67,
    'postcode' => '6767AZ',
    'woonplaats' => 'Utrecht'

    ];

   
    echo "<p>===================================</p>";
    echo "<h3>MIjn Personeel gegevens</h3>";
    echo "<p>===================================</p>";
    echo "<p>MIjn naam is: {$persoonsgegevens['voornaam']} {$persoonsgegevens['achternaam']}</p>";
    echo "<p>Ik woon in: {$persoonsgegevens['straatnaam']} {$persoonsgegevens['huisnummer']}</p>";
    echo "<p>MIjn postcode is {$persoonsgegevens['postcode']}</p>";
    echo "<p>MIjn woonplaats is {$persoonsgegevens['woonplaats']}</p>";

    //dit is een associatief array
    $autoos = [
      'Lamborghini' => 450,
      'koenigseggs' => 434,
      'buggati' => 467,
      'Tung Tung Sahur' => 6767,
      'Koenigsegg Jesko' => 531
     ];

    
    echo "<p>===============================</p>";
    echo "<h3>Top 5 snelste autos ter wereld</h3>";
    echo "<p>===============================</p>";
    echo "<p>1. Tung Tung Sahur => {$autoos['Tung Tung Sahur']} km/u</p>";
    echo "<p>2. Koenigsegg Jesko => {$autoos['Koenigsegg Jesko']} km/u</p>";
    echo "<p>3. buggati => {$autoos['buggati']} km/u</p>";
    echo "<p>4. Lamborghini => {$autoos['Lamborghini']} km/u</p>";
    echo "<p>5. koenigseggs => {$autoos['koenigseggs']} km/u</p>";

    //dit is een associatief array
    $sneakers = [
     'tung tung sneaker' => 6767,
     'subway surfer boots' => 500,
     'spongebob schoenen' => 400,
     'diamond boots' => '4 diamonds',
     'netherite boots' => '4 netherite',
     'speed coil' => '100 robux',
     'tribe shoes' => '10 sticks',
     'lighting mcqueen crocs' => 326
    ];

     echo "<p>==============================</p>";
     echo "<h3>top 8 schoenen</h3>";
     echo "<p>===============================</p>";
     echo "<p>1. tung tung sneaker => {$sneakers['tung tung sneaker']} euro</p>";
     echo "<p>2. subway surfer boots => {$sneakers['subway surfer boots']} euro</p>";
     echo "<p>3. spongebob schoenen => {$sneakers['spongebob schoenen']} euro</p>";
     echo "<p>4. diamond boots => {$sneakers['diamond boots']} </p>";
     echo "<p>5. netherite boots => {$sneakers['netherite boots']} </p>";
     echo "<p>6. speed coil => {$sneakers['speed coil']} </p>";
     echo "<p>7. tribe shoes => {$sneakers['tribe shoes']} </p>";
     echo "<p>8. lighting mcqueen crocs => {$sneakers['lighting mcqueen crocs']} euro</p>";

    
     

     
     
 


    




  ?>
</body>
</html>