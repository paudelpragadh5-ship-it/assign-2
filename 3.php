<?php
$marks = 85;
if ($marks >= 90 && $marks <= 100) {
    echo "Grade: A<br>";
} elseif ($marks >= 75) {
    echo "Grade: B<br>";
} elseif ($marks >= 60) {
    echo "Grade: C<br>";
} elseif ($marks >= 40) {
    echo "Grade: D<br>";
} else {
    echo "Grade: Fail<br>";
}