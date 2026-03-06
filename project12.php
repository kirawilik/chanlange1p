<?php
$age=17;
if($age<12){
    $price=20;
    echo"price for kids est :".$price."DH";}
elseif($age>=12 || $age<=18){
    $price= 40;
    echo "price is".$price."DH";
}elseif($age>60){
    $price= 30;
    echo "price is".$price."DH";

}  else{
    $price= 60;
    echo "price is :".$price."DH";

} 

?>
