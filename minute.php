<?php
$i1 = $_POST["input1"];
$i2 = $_POST["input2"];

$result = $i1*60 + $i2;

echo "<h3>Total = $result min</h3>";
echo "<a href='input_box.php'>Back</a>";