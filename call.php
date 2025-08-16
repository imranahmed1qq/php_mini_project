<?php
include "callll.php";

$a=$_POST['a'];
$b=$_POST['b'];
$call =$_POST['call'];

$obj=new caller($a,$b,$call);
echo"  ";
echo $obj->calculate();
?>