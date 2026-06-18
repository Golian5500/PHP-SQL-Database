<?php
    // phpinfo();
    function nl(int $n = 1) {
        if ($n) {
            for ($i=0;$i<$n;$i++) {
                echo "<br>";
            }
        } else {
            echo "<br>";
        }
    }
    $x = 10.3232;
    echo gettype($x); //double
    nl();
    echo "Version of PHP: ".phpversion();

    function sum() {
        echo "<br> Sum of two numbers: ";
        echo 120 + 30;
    }
    sum();
    function maximum($x,$y) {
        if ($x<$y) {
            return $y;
        } else {
            return $x;
        }
    }
    $greatest = maximum(-50, 30);
    echo "<br>The maximum number is: $greatest<br>";

    function even_or_odd($number) {
        if ($number % 2 == 0) {
            return "Even";
        } else {
            return "Odd";
        }
    }
    echo even_or_odd(77);
?>