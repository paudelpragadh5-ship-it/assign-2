// 13. Read 10 numbers and stop input when negative number is entered
<?php
$numbers = [2, 5, 8, 9, -3, 6, 7, 10, 11, 12];
echo "Numbers until a negative number appears:<br>";
foreach ($numbers as $n) {
    if ($n < 0) break;
    echo "$n<br>";
}
