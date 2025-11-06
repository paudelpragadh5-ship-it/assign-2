// 8. Calculate factorial using do...while
<?php
$num = 5;
$fact = 1;
$i = 1;
do {
    $fact *= $i;
    $i++;
} while ($i <= $num);
echo "Factorial of $num is $fact<br>";