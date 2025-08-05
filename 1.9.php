<html>
<body>
<center>
<form method="post">
    Enter array values separated by commas:
    <br><br>
    <input type="text" name="array">
    <br><br>
    <input type="submit" name="submit" value="Print Array">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $input = $_POST['array'];  
    $array = explode(',' ,$input); 

    echo "Array values are:<br>";
    foreach ($array as $arrayvalue) 
    {
        echo $arrayvalue . "<br>";
    }
    
    echo "<br>Reversed array values are:<br>";
    $reversed = array_reverse($array);
    foreach ($reversed as $value) 
    {
        echo $value . "<br>";
    }
}
?>
</center>
</body>
</hmtl>