// 4. Print month name given its number
<?php
$monthNumber = 4;
$months = ["January", "February", "March", "April", "May", "June", "July",
           "August", "September", "October", "November", "December"];
if ($monthNumber >= 1 && $monthNumber <= 12) {
    echo "Month: " . $months[$monthNumber - 1] . "<br>";
} else {
    echo "Invalid month number.<br>";
}
