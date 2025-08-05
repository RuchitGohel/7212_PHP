<html>
<body>
<center>
<form method="post">
    Enter 1 to print weekdays!
    <br>
    Enter 2 to print months!
    <br>
    Enter 3 to print laptop details!
    <br><br>
    <input type="text" name="nm">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"]=="POST")
{
    $nm=$_POST['nm'];

function days() 
{
$days = array("Monday" => "1", "Tuesday" => "2", "Wednesday" => "3", "Thursday" => "4", "Friday" => "5", "Saturday" => "6", "Sunday" => "7");
   
foreach ($days as $d => $no) 
    {
        echo "$d: $no";
        echo "<br>";
    } 
}

echo "<br>";

function months()
{
$months = array("January" => "31", "February" => "28", "March" => "31", "April" => "30", "May" => "31", "June" => "30",
            "July" => "31", "August" => "31", "September" => "30", "October" => "31", "November" => "30", "December" => "31");

foreach ($months as $m => $n) 
    {
        echo "$m: $n";
        echo "<br>";
    }                
}

function laptop()
{
$laptop = array 
(
    array("Apple", "MacBook Pro", "95,000"),
    array("Lenovo","Ideapad", "45,000")
);
echo "<br>";
 
        echo $laptop[0][0]." ".$laptop[0][1]." ".$laptop[0][2]. "<br>";
        echo $laptop[1][0]." ".$laptop[1][1]." ".$laptop[1][2]. "<br>";
}

switch($nm)
    {
        case 1:
            days();
            break;
        case 2:
            months();
            break;
        case 3:
            laptop();
            break;
        default:
            echo "1 thi 3 vachej value nakho!";
        
    }
}
?>
</body>
</center>
</html>