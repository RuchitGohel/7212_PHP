<?php
	setcookie("vegetable", "artichoke", time()+600, "/");
	if(isset($COOKIE['vegetable'])){
		echo "Hello again! You have chosen:".$_COOKIE['vegetable'];
	}
	else{
		echo "<p>Hello, you. This may be your first visit.</p>"
	}
?>