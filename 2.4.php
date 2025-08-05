<html>
<head>
    <title>String Functions</title>
</head>
<body>
<?php

    echo "<h3> strlen </h3>";
    echo "Hello<br>";
    echo "String Length:".strlen("Hello");
    echo "<hr>";
    
    echo "<h3> strpos </h3>"; 
    echo strpos ("Hello! I'm studying in Marwadi University.<br>","in");
    echo "<hr>";

    echo "<h3> str_word_count </h3>";
    echo "String: Hello! How are you?<br>";
    echo "Word Count:";
    echo str_word_count ("Hello! How are you?<br>");
    echo "<hr>";

    echo "<h3> strrev </h3>";
    echo "Hello<br>";
    echo strrev ("Hello");
    echo "<hr>";

    echo "<h3> str_to_upper & str_to_lower </h3>";
    echo strtolower("Hello! How are you?<br>");
    echo strtoupper("Hello! How are you?<br>");
    echo "<hr>";
    echo "<h3> Other Functions </h3>";
    echo "<hr>";

    echo "<h3> ucfirst </h3>";
    $string = "hello";
    echo "<br>".(ucfirst($string));
    echo "<hr>";    

    echo "<h3> lcfirst </h3>";
    $string = "Hello";
    echo "<br>".(lcfirst($string));
    echo "<hr>";  

    echo "<h3> ucwords </h3>";
    $string = "hello. hi. how are you?";
    echo "Original String: ".$string;
    echo "<br>Updated String: ".(ucwords($string));
    echo "<hr>";  

    echo "<h3> substr_replace </h3>";
    $string = "Hello. Hi.";
    $substr = substr_replace ($string,"How are you?",7);
    echo "Original String:".$string;
    echo "<br>Updated String: ".$substr;
    echo "<hr>";  

    echo "<h3> str_replace </h3>";
    $string = "Students of BCA";
    echo "Original String:".$string;
    echo "<br>Updated String: ";
    echo str_replace ("BCA","MCA","$string");
    echo "<hr>";

    echo "<h3> strstr </h3>";
    $string = "Students of BCA";
    echo "Original String:".$string;
    echo "<br>Updated String: ";
    echo str_replace ("BCA","MCA","$string");
    echo "<hr>";

?>
</body>
</html>