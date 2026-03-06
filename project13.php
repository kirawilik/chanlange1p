<?php

echo "--------------Challenge: The Debt Tracker---------------\n";

$ami_salflik = [
"ahmade"=>80,
"karim"=>60,
"hayat"=>100,
"lamyae"=>190,
"houda"=>30
];

foreach ($ami_salflik as $A => $value) {

    echo $A . " le prix  est : " . $value . " DH\n";
    

}
$sum_prix=0;
foreach ($ami_salflik as $A => $value) {
  
  $sum_prix+= $value;
 
}
echo"le prix total est :".$sum_prix."\n";

foreach ($ami_salflik as $A => $value) {
    if($value > 100){
        echo "La personne qui a donné plus de 100 DH est : " . $A . " (" . $value . " DH)\n";
    }
}


?>