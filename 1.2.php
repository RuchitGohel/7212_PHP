<html>
    <body>
    <?php
        $num1 = 45;
        $num2 = 78;
        $num3 = 23;

        $maximum = max($num1, $num2, $num3);
        $minimum = min($num1, $num2, $num3);

        echo "Numbers: $num1, $num2, $num3";
        echo "<br>";
        echo "Maximum Number: $maximum";
        echo "<br>";
        echo "Minimum Number: $minimum";
    ?>
    </body>
</html>