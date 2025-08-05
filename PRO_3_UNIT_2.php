<!--
2.3 
-->

<?php
	$student = array("Name" => "Ruchit", "Age" => 20, "Course" => "BCA");
	
	echo "Array change key case";
	echo "<br>/";
	print_r(array_change_key_case($student, CASE_LOWER));
	print_r(array_change_key_case($student, CASE_UPPER));
	echo "<hr/>";
	
	
	echo "Array Chunks";
	echo "<br>/";
	$months = array("Jan", "Feb", "March", "April", "May", "June", "July", "August");
	$chunks = array_chunk($months, 4);
	print_r($chunks);
	echo "<hr/>";
	
	
	
	echo "Array count values";
	echo "<br>/";
	$colors = array("red", "blue", "green", "blue", "red");
	print_r(array_count_values($colors));
	echo "<hr/>";
	
	
	echo "Array pop";
	echo "<br>/";
	$fruits = array("Apple", "Banana", "Orange", "Pineapple");
	array_pop($fruits);
	print_r($fruits);
	echo "<hr/>";
	
	
	echo "Array push";
	echo "<br>/";
	$fruits = array("Apple", "Banana", "Orange");
	array_push($fruits, "Tangerine", "Pineapple");
	print_r($fruits);
	echo "<hr/>";
	
	
	echo "Array unshift";
	echo "<br>/";
	$nums = array(2, 3, 4);
	array_unshift($nums, 1);
	print_r($nums);
	echo "<hr/>";
	
	
	echo "Array shift";
	echo "<br>/";
	$nums = array(1, 2, 3, 4);
	array_shift($nums);
	print_r($nums);
	echo "<hr/>";
?>