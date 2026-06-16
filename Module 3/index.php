<?php
    //echo "Hello World!";
    $num = 10;
    if($num <= 10){
        echo "$num is less than 10";
    }
?>
<br>
<?php
    $neg_check = 0;
    if($neg_check < 0) {
        echo "This number is a negative number";
    } elseif($neg_check = 0) {
        echo "This number is a neutral number";
    } else {
        echo "This number is a positive number";
    }
?>
<br>
<?php
    $age = 15;
    switch ($age) {
        case($age >= 0 && $age < 18):
            echo "You are a minor <br>";
            break;
        case($age >= 0 && $age < 18):
            echo "You are an young adult <br>";
            break;
        case($age >= 0 && $age < 18):
            echo "You are an adult <br>";
            break;
        default:
            echo "Invalid age input!<br>";
    }

    //Loops
    $x = 1;

    // while($x<10){
    //     echo "The number is $x. <br>";
    //     $x++;
    // }

    do{
        echo "The number is $x. <br>";
        $x++;
    }while($x<=5);


    for($i=0;$i<10;$i++){
        echo "<strong>The number with for-loop is: $i.</strong><br>";
    }
    $ds = "World Cup 2026";
    $length = strlen($ds);

    for($i=0;$i<$length;$i++) {
        echo $ds[$i]."<br>";
    }

    $cars = array("BMW", "VW", "Audi", "Tesla");

    $nr_elem = count($cars);
    for($i=0;$i<$nr_elem;$i++) {
        echo $cars[$i]."<br>";
    }
?>