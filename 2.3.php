<html>
<head>
    <title>Array Functions</title>
</head>
<body>
<?php

    echo "<h3> Array_change_key_case </h3>";
    $student = array ("Name" => "Raj", "Age" => 21, "Course" => "BCA");
    print_r(array_change_key_case($student,CASE_LOWER));
    print_r(array_change_key_case($student,CASE_UPPER));
    echo "<hr>";
    
    echo "<h3> Array_chunk </h3>"; 
    $months = array ("jan", "feb", "mar", "april", "may", "june", "july", "aug");
    $chunks = array_chunk($months,4);
    print_r($chunks);
    echo "<hr>";

    echo "<h3> Array_count_values </h3>";
    $colors = array ("red","blue","green","blue","red","white");
    print_r(array_count_values($colors));
    echo "<hr>";

    echo "<h3> Array_pop </h3>";
    $fruits = array ("Apple","Banana","Mango");
    array_pop($fruits);
    print_r($fruits);
    echo "<hr>";

    echo "<h3> Array_push </h3>";
    $fruits = array ("Apple","Banana");
    array_push($fruits,"Orange","Mango");
    print_r($fruits);
    echo "<hr>";

    echo "<h3> Array_unshift </h3>";
    $nums = array(2,3,4);
    array_unshift($nums,1);
    print_r($nums);
    echo "<hr>";

    echo "<h3> Array_shift </h3>";
    $nums = array (1,2,3,4);
    array_shift($nums);
    print_r($nums);
?>
</body>
</html>