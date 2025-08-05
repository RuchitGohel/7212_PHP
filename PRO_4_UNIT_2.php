<!--
2.4 demonstrate the use of the following
	string functions
-->

<!DOCTYPE html>
<html>
<body>
	<?php
		echo "UCFIRST()";
		echo "<br/>";
		$string = "hello";
		print_r(ucfirst($string));
		echo "<hr>";
		echo "<br/>";
		
		echo "LCFIRST()";
		echo "<br/>";
		$string = "hello";
		print_r(lcfirst($string));
		echo "<hr>";
		echo "<br/>";
		
		echo "UCWORDS()";
		echo "<br/>";
		$string = "hello hola";
		print_r(ucwords($string));
		echo "<hr>";
		echo "<br/>";
		
		echo "STRLEN()";
		echo "<br/>";
		$string = "Hello Hallo";
		echo "String length:" .strlen($string);
		echo "<hr>";
		echo "<br/>";
		
		echo "STR_WORD_COUNT()";
		echo "<br/>";
		echo "str_word_count". str_word_count("Hello Hello Hello");
		echo "<hr>";
		echo "<br/>";
		
		echo "STRREV()";
		echo "<br/>";
		echo "strrev" . strrev("Lohlg");
		echo "<hr>";
		echo "<br/>";
		
		echo "SUBSTR_REPLACE()";
		echo "<br/>";
		$string = "Hello Hello ";
		$substring = substr_replace($string, "Hi", 7);
		echo "<hr>";
		echo "<br/>";
		
		echo "STR_REPLACE()";
		echo "<br/>";
		echo "str_replace" . str_replace("MCA", "BCA", "Students of MCA");
		echo "<hr>";
		echo "<br/>";
		
		echo "STRTOLOWER() & STRTOUPPER()";
		echo "<br/>";
		echo "strlower" . strtolower("Hello");
		echo "<br/>";
		echo "strlower" . strtoupper("Hello");
		echo "<br/>";
		echo "<hr/>";
		
		echo "STRSTR()";
		echo "<br/>";
		$string = "Hello, hi";
		if(strstr($string, "hi")){
			echo "'hi' is inside the string.";
		}
		else{
			echo "'hi' is not inside the string.";
		}
		echo "<br/>";
		echo "<hr/>";
		
		echo "strtok()";
		echo "<br/>";
		$string = "Hello world";
		$token = strtok($string, ',');
		while($token != False){
			echo "$token <br/>";
			$token = strtok(",");
		}
		echo "<br/>";
		echo "<hr/>";
		
		echo "STRPOS()";
		echo "<br/>";
		$string = "Hello hello Ryuk.";
		print_r(strpos($string, "Ryuk"));
		echo "<hr/>";
		
	?>
</body>
</html>