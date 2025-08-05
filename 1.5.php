<html>
    <body>
        <?php
            echo "for loop";
            echo "<br>";
            for ($i=5; $i <= 10; $i++)
            {
                echo "$i";
                echo "<br>";
            }
            echo "<br>";
            echo "for each loop";
            echo "<br>";
            $numbers=array(5,6,7,8,9,10);
            foreach ($numbers as $n)
            {
                echo "$n";
                echo "<br>";
            }
?>
    </body>
</html>