<?php
$height = $_POST["input1"];
$weight = $_POST["input2"];

if ($height > 0) {
    $bmi = $weight / ($height * $height);
    echo "<h3>BMI = " . round($bmi, 2) . "</h3>";
} else {
    echo "<h3>Height must be greater than 0</h3>";
}

echo "<a href='input_box.php'>Back</a>";
