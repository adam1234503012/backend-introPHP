<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP BASICS</title>
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
   <h2>controler structuur</h2> 

   <?php
    $getal = 12;

    if($getal < 12) {
        echo"<p> het getal $getal is kleiner dan 12.</p>";
    }
        elseif($getal > 12){echo"<p> het getal $getal is groter dan 12.</p>";
    }
      else {
        echo"<p>het getal is gelijk aan 12</p>";
    }

     $dagdeel = "ochtend";//<--//middag //avond //nacht

     if($dagdeel == "ochtend"){
        echo"<p>goeden morgen</p>";
    }
        elseif($dagdeel == "middag"){
            echo"<p>goedenmiddag</P>";
    }
        elseif($dagdeel == "avond"){
            echo "<p>goedenavond</p> ";
    }
    elseif($dagdeel =="nacht")
        echo "<p>ik wens je een fijne nacht</p>;";

    else{
        echo "<p>u hebt de vekeerde dag deel opgegeven, probeer het opnieuw.</p>";
    }
     
    $userrole = 'admin' ;

    switch($userrole) {
        case 'admin' ;
        echo"<p>welkom terug op de admin homepage!</p>";
        break;
        case 'klant' :
            echo"<p>welkom terug op de klant homepage...</p>";
            break;
        case 'moderator' :
            echo"<p>welkom terug op de moderator homepage...</p>";
            break;
        case 'hacker' :
            echo"<p>welkom terug op de hacker homepage...</p>";
            break;
        case 'superuser' :
            echo"<p>welkom terug op de klant homepage...</p>";
         break;
        default:
        echo"<p>deze gebruikersrol is niet bekent in het systeem!</P>";
    }

$diplomachecker = 'vmbokader' ; //vwo, havo, vmbokader, vmbo gemengd, vmbo basis

switch($diplomachecker) {

case'vmbo tl' :
echo"<p>ik heb vmbo tl gehaald!</P>";
break;
case'VWO' :
echo"<p>ik heb VWO gehaald!</p>";
break;
case'havo' :
echo"<p>ik heb havo gehaald!</p>";
break;
case'vmbokader' :
echo"<p>ik heb vmbokader gehaald!</p>";
break;
case'vmbo gemengd' :
echo"<p>ik heb Vmbo gemengd gehaald!</p>";
break;
case'vmbo basisi' :
echo"<p>ik heb Vmbo basis gehaald!</p>";
break;
default:
echo"<p> je hebt niet de juiste diploma gekregen of je heb het niet gemaakt</p>";
};

$dag = 'maandag' ;//maandag, dinsdag, woensdag, donderdag, vrijdag, zaterdag, zondag
 

$boodschap = match($dag){
    'maandag' => '<p>de week is begonnen, het is maandag</P>',
    'dinsdag' => '<p>het is disndag</p>',
    'woensdag' => '<p>het is woendsfag</p>',
    'donderdag' => '<p>het is donderdag</p>',
    'vrijdag' => '<p> het is vrijdag</p>',
    'zaterdag' => '<p>het is zaterdag</p>',
    'zondag' => '<p>de week is afgelopen, het is zondag</p>',
    default => '<p>onbekende dag controleer je invoer</p>;',

 
};

echo $boodschap

$cijfer = 6;
rapportcijfer = match ($cijfer) {
    1 => 'onvoldoende',
    2 => 'onvoldoende',
    3 => 'onvoldoende',
    4 => 'onvoldoende',
    5 => 'voldoende',
    6 => 'voldoende',
    7 => 'goed',
    8 => 'goed',
    9 => 'uitstekend',
    10 =>'uitstekend',
   

    default => '<P>ongeldeig cijfer</p>'
     
}

echo $rapportcijfer;




?>
</body>
</html>