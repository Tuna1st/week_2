<?php
$i1 = $_POST["input1"];
$i2 = $_POST["input2"];

$result = ($i1 + $i2)/2;

echo "<h3>Average = $result</h3>";
echo "<a href='input_box.php'>Back</a>";