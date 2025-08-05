<!DOCTYPE html>
<html>
	<head>
		<title>3.1</title>
	</head>
	<body>
		<form method="post">
			<input type="textbox" name="cookie">
			<input type="submit"><br/><br/>
			
		</form>
		
		<?php
			if($_SERVER["REQUEST_METHOD"] == "POST"){
				$cookie = $_POST["cookie"];
				setcookie("cookie", "$cookie", time()+600, "/");
				header("Location: msg.html");
				if(isset($_COOKIE['cookie']) == "$cookie"){
					echo "<p>Cookie has been already set containing same value.</p>";
				}
				else{
					echo "<p>Cookie has been successfully set!</p>";
				}
			}
		?>
	</body>
</html>