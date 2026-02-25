<!DOCTYPE html>
<html lang="en">
<head>
    <title>Basic Question Practice</title>
</head>
<body><hr>
<center>
    <h1>----------------- Basic Questions Practice -----------------------</h1><hr></center>
    <?php
    $num=15; echo "<hr>";
    if($num%2 ==0)  echo $num." is an Even Number!";
    else echo $num." is an Odd Number !";
    ?>

<!-- Exemple of Data type in PHP -->
    
    <?php 
// -------- Variable Declaration & Values Assigning -----------
        $age = 20; // Integer
        $price = 99.50; // Floot
        $name = "Amit"; // String
        $isStudent = true; // Boolean
        $colors = array("Red","Blue","Green"); // Array
        $empty = Null;  // Null
// --------- Display Output -----------
        echo "<hr>";
        echo "Age : " . $age."<br>";
        echo "Price : " . $price . "<br>";
        echo "Name : " . $name . "<br>";
        echo "isStudent : " . $isStudent . "<br>";
        echo "Colors : ";
        echo $colors[0]." ".$colors[1]." ".$colors[2]."<hr>";
        echo "Empty Value : ";
        var_dump($empty);
    ?>
<!-- Qu.04 Write the php code to test a button click event -->
    <form method="POST">
        <input type="submit" name="btn" value="click Me">
    </form>
    <?php
        if (isset($_POST['btn'])) {
            echo "Button click event is tested!";
        }
    ?>
</body>
</html>