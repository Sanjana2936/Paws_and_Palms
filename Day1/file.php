<?php
$HOSTNAME='wp.kongu.edu';
$USERNAME='24csee05';
$PASSWORD='24csee05';
$DATABASE='24csee05';
$con=mysqli_connect($HOSTNAME,$USERNAME,$PASSWORD,$DATABASE);
if($con){
   //echo "Connection Succesful";
}
else{
    die(mysqli_error($con));
}
?>