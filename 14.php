// 14. Display numbers 1–20 but skip even numbers using continue
<?php
echo "Numbers 1–20 (skipping even numbers): ";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) continue;
    echo "$i ";
}
echo "<br>";
?>