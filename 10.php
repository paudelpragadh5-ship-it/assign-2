// 10. Print numbers 1–20 but skip even numbers
<?php
echo "Odd numbers from 1 to 20: ";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) continue;
    echo "$i ";
}
echo "<br>";
