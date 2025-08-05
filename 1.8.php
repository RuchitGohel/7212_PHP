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
if (isset($_POST['submit'])) 
{
    $input = $_POST['array'];  
    $array = explode(',', $input); 

    echo "Array values are:<br>";
    foreach ($array as $value) 
    {
        echo $value . "<br>";
    }
}
?>
</center>
</body>
</hmtl>