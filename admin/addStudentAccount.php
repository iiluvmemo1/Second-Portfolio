<?php
session_start();
include ("../connection.php");

//Getting input value
if (isset($_POST['submit']))
{ 
	
	$username = mysqli_real_escape_string($conn, $_POST['username']);
	$password = mysqli_real_escape_string($conn, $_POST['password']);
	$firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
	$lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
	$birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
	$ContactNum = mysqli_real_escape_string($conn, $_POST['ContactNum']);
	$address = mysqli_real_escape_string($conn, $_POST['address']);
	$course = mysqli_real_escape_string($conn, $_POST['course']);
	$Gender = mysqli_real_escape_string($conn, $_POST['Gender']);
	$guardian = mysqli_real_escape_string($conn, $_POST['guardian']);
	$contactNums = mysqli_real_escape_string($conn, $_POST['contactNums']);
	$email = mysqli_real_escape_string($conn, $_POST['email']);

	$sql = "SELECT * FROM student_data WHERE email = '$email'";
	$result = mysqli_query($conn, $sql);

	if(!$result->num_rows > 0)
	{
		$sql =  "INSERT INTO  student_data (Username, Pass, Fname, Lname, Birthdate, ContactNum,Address, Course, Gender, Guardian, ContactNums, Email )
		VALUES ('$username', '$password', '$firstname', '$lastname', '$birthday', '$ContactNum', '$address', '$course','$Gender', '$guardian', '$contactNums', '$email')";  
		$result = mysqli_query($conn, $sql);
		if($result)
		{
			echo"<script>alert('Wow! Account Registration Completed.')</script>";
		}
		else
		{
			echo"<script>alert('Woops! Something Wrong Went.')</script>";
		}
	
	}
	else
	{
		echo "<script>alert('Woops! Email Already Exists.')</script>";
	}

}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="../style.css">

	<title>Register Form</title>
</head>
<body>

	<div class="container" style="width: 500px;">
	
		<form action="" method="POST" class="login-email">
			
            <p class="login-text" style="font-size: 2rem; font-weight: 800;">Register</p>
			
            <div class="input-group" style="height: 25px;">
				<input type="text" placeholder="Username" name="username" value="" required>
			</div>
			
			<div class="input-group" style="height: 25px;">
				<input type="password" placeholder="Password" name="password" value=""  required>
            </div>           

            <div class="input-group" style="height: 25px;">
				<input type="text" placeholder="Firstname" name="firstname" value="" required>
			</div>

            <div class="input-group" style="height: 25px;">
				<input type="text" placeholder="Lastname" name="lastname" value="" required>
			</div>

            <div class="input-group" style="height: 25px;">
				<input type="date" placeholder="Birthday" name="birthday" value="" required
				min="1990-01-01" max="2021-12-01">
			</div>

            <div class="input-group" style="height: 25px;">
				<input type="number" placeholder="Contact Number" name="ContactNum" value="" required>
			</div>

            <div class="input-group" style="height: 25px;">
				<input type="text" placeholder="Address" name="address" value="" required>
			</div>  
            
			<div class="input-group" style="height: 25px;">
				<input type="text" placeholder="Course" name="course" value="" required>
			</div>

			<div class="form-check" style="padding: 2px; margin-left: 20px;">           

				<label class="input-group" >Gender</label>

				<input style="margin-left: 90px;" 
				name = "Gender" type="radio" Value = "Male"  required>
				<label  >Male</label>    

				<input style="margin-left: 100px;" 
				name ="Gender" type="radio" Value = "Female" required>
				<label >Female</label>
			</div>

			<div class="input-group" style="height: 25px;">
				<input type="text" placeholder="Guardian's name" name="guardian" value="" required >
			</div>

			<div class="input-group" style="height: 25px;">
				<input type="number" placeholder="Contact Number" name="contactNums" value="" required>
			</div>
			
            <div class="input-group" style="height: 25px;">
				<input type="email" placeholder="Email" name="email" value="" required>
			</div>
			<div class="input-group" style="height: 25px;">  
				<button name="submit" class="btn">Register</button>
			</div>
       	
		</form>
	</div>
</body>
</html>