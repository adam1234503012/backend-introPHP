<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>Loops</title>
</head>
<body>
    <h2>Loops in PHP</h2>

    <?php
    echo "<hr>";
        // for-loop
        echo "<h2><u>For-loop</u></h2>";
        for ($i = 1; $i < 11; $i++) {
            echo "<p>$i x 7 =" . $i*7 . "</p>";
        }
        echo "<hr>";


            for ($i=1; $i<=5; $i++) {
                echo "<p>". str_repeat("*",$i). "</p>";

            }
            echo "<hr>";

            echo "<h3>for each-loop</h3>";
            $dieren = [
             'paard',
             'kat', 
             'geit', 
             'hamster', 
             'cavia',
             'vis',
             'konijn',
             'hond',
             'gerbil',
             'wandelnde tak',];

             echo "<h4>Top 10 populairtse huidieren</h4>";
             echo "<ol>";
             foreach($dieren as $dier) {
             echo "<li>$dier</li>";

             }
             echo "</ol>";

             echo "<hr>";

             //maaak een snoeplijst

             $bars = [
             'mars',
             'kitkat', 
             'galaxy', 
             'milkyway', 
             'snickers',
             'twix',
             'bounty',
             'tungtungtungbar',
             ];

             echo "<h4>Top 8 populairtse chocolade bars</h4>";

             echo "<ol>";

             foreach($bars as $chocoladebars) {
             echo "<li>$chocoladebars</li>";

             }
        
             echo "</ol>";
              echo "<hr>";

             


             $leefstijden = [
                'siebe' => 32,
                'max' => 18,
                'michele' => 20,
             ];

             foreach($leefstijden as $naam => $leefstijd) {
             echo "<p>mijn naam is $naam en ik ben $leefstijd oud</p>";
                }

                $voetbalclubs = [
                    'Ajax' => 'Amsterdam',
                    'Feyenoord '=> 'Rotterdam',
                    'Sparta' => 'Rotterdam',
                    'Fc Utrecht' => 'Utrecht',
                    'cambuur' => 'Leeuwarden',
                    'NIC' => 'nijmegenen',
                    'NAC' => 'Breda',
                    ];

                   echo "<hr>";
                   echo"<h2>Voetbalclubs en de stad daarvan</h2>";
                 
                    foreach($voetbalclubs as $clubs => $stad) {
                        echo "<p> de voetbalclub $clubs komt uit $stad.";

                    }

        
# while loop associatief array
echo "<h2><u>While-loop</u></h2>";

$teller = 1;

while ($teller < 10) {
    echo "  $teller<br>";
    $teller++;

}
//hr staat voor horzintal rule en maakt een horizontale lijn op de scherm
$dieren = [
             'paard',
             'kat', 
             'geit', 
             'hamster', 
             'cavia',
             'vis',
             'konijn',
             'hond',
             'gerbil',
             'wandelnde tak',];

             echo "<hr>",
    $getal =0;         
     while($getal < 10) {
        echo"<p>$dieren[$getal]</p>";
        $getal++;

     }       

    echo"<hr>";
    echo "<h3>de do-whileloops worden minimaal 1keer uitgervoerd</h3>";

    $j = 0;
    do {
        echo"<p>ik wordt altijd een keer afgebeld op het scherm</P>";
        $j++;
    } while($j <= 5);

 
  

   $snacks = [
    'friet',
    'frikandel',
    'nasi',
    'kapsalon',
    'bami',
    'hamburger',
    'pizza'];

    echo"<hr>";
    echo "<h3>mijn lekkere snacks</h3>";
    
    $teller = 0;
    do { 
        
        echo"<p>" . $teller + 1 . ".  $snacks[$teller]</p>";
        $teller++;
   }while($teller < count($snacks));

   


            
                




         
        
        
    
    
    
    
    ?>

</body>
</html>
