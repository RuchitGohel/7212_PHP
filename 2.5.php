<html>
    <head>
        <title> Program 2.5 </title>
    </head>
    <body>
    <?php
        //$value=12345;
        $value="12345";

        echo "Original Value: $value <br>";
        echo "Original Type: ".gettype($value)."<br><br>";
        
        settype($value,"integer");
        echo "Value after settype to integer: $value <br>";
        echo "Datatype after settype: ".gettype($value)."<br><br>";

        settype($value,"boolean");
        echo "Value after settype to boolean: $value <br>";
        echo "Datatype after settype: ".gettype($value)."<br><br>";

    ?>
    </body>
</html>