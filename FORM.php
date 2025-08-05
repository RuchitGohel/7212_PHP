<!DOCTYPE html>
<html>
<head>
	<title>Registration form</title>
	<style>
		table{
			border: 3px solid blue;
			cellspacing: 3;
			cellpadding: 4;
		}
	</style>
</head>
	<body>
		<center>
			<form method = "post">
			<h2>Student form</h2>
				ID(for update/delete) :&nbsp;&nbsp;<input type="text" name="idnetity" placeholder="5" id="identity" required/>
				<br/><br/>
				Name : &nbsp;&nbsp;<input type="text" name="unm" id="unm" required/>
				<br/><br/>
				e-mail : &nbsp;&nbsp;<input type="email" name="email" id="email" required/>
				<br/><br/>
				<input type="submit" value="Insert" name="insert">&nbsp;&nbsp;
				<input type="submit" value="Update" name="update">&nbsp;&nbsp;
				<input type="submit" value="Delete" name="delete">&nbsp;&nbsp;
				<br/><br/>
				<h2>Student Records</h2>
				<br/><br/>
				<table>
				<tr>
					<th>ID</th>
					<th>Name</th>
					<th>Email</th>
				</tr>
				</table>
			</form>
			<?php
				//database connection
				$conn = mysqli_connect("localhost", "root", "", "form_test");
				
				//Insert
				if(isset($_POST['insert'])){
					$name = $_POST['unm'];
					$email = $_POST['email'];
					
					if(!empty($name) && !empty($email)){
						$sql = "INSERT INTO stud_test (Name, e-mail) VALUES ('$name', '$email')";
						mysqli_query($conn, $sql);
						echo '<script>alert("Record inserted")</script>';
					}
					else{
						echo '<script>alert("Name and email are required for Insert")</script>';
					}
				}
			/*	if($_SERVER["REQUEST_METHOD"] == 'POST')
				{
					$name_inp= $_POST["unm"];
					$surname = $_POST["surname"];
					$city = $_POST["city"];
					$email = $_POST["email"];
					$mno = $_POST["mno"];
					
					echo "Name:" . $name_inp . "<br/>";
					echo "Surname:" . $surname . "<br/>";
					echo "City:" . $city . "<br/>";
					echo "e-mail:" . $email . "<br/>";
					echo "Mobile:" . $mno . "<br/>";
				}	*/			
			?>
		</center>
	</body>
</html>