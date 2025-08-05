<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <form method="POST">
        <input name="username" type="text">
        <input type="submit">
    </form>
</head>
<body>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $user=$_POST["username"];
    setcookie("username", "$user", time() + 15, "/");
    if(isset($_COOKIE["username"])=="$user") {
        echo "<script> alert('Cookie is already set with value: " . $_COOKIE["username"]."')</script>";
    } else {
        echo "Cookie has been set!";
    }
}
?>


</body>
</html>