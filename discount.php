<?php

$price = 1000;
$day = "Monday";   // change this

$day = strtolower($day);

switch ($day) {
    case "saturday":
    case "sunday":
      case "friday":
        $discount = 40;
        break;

    default:
        $discount = 10;
}

$amount = ($price * $discount) / 100;
$final = $price - $amount;

echo "Day: $day <br>";
echo "Price: ₦$price <br>";
echo "Discount: $discount% <br>";
echo "Final Price: ₦$final";

?>