// 11. Print prime numbers between 1 and 50
<?php
echo "Prime numbers between 1 and 50: ";
for ($num = 2; $num <= 50; $num++) {
    $isPrime = true;
    for ($j = 2; $j <= sqrt($num); $j++) {
        if ($num % $j == 0) {
            $isPrime = false;
            break;
        }
    }
    if ($isPrime) echo "$num ";
}
echo "<br>";