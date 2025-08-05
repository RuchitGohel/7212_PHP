<html>
    <body>
        <?php
            echo "while loop";
            $n=15;
            while ($n <= 20)
            {
                echo "$n";
                echo "<br>";
                $n++;
            }
            echo "do...while loop";
            $n=15;
            do
            {
                echo "$n";
                echo "<br>";
                $n++;
            }
            while ($n <= 20);
?>
    </body>
</html>