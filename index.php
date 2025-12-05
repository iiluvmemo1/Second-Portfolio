<?php
session_start();
include ("connection.php");

//Getting input value
if (isset($_POST['submit']))
{ 
	$username = mysqli_real_escape_string($conn, $_POST['username']);
	$password = mysqli_real_escape_string($conn, $_POST['password']);
	$UserType = mysqli_real_escape_string($conn, $_POST['UserType']);

	$sql =  "SELECT * FROM faculty_data WHERE username = '$username' AND pass = '$password' AND role =  '$UserType'" ;
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);
	$count = mysqli_num_rows($result);
	if($count == 1)
	{
		$_SESSION['Faculty_data']=array
		(
			'username'=>$row['username'],
			'pass'=>$row['password'],
			'role'=>$row['UserType']
		);
		$role=$_SESSION['Faculty_data']['UserType'];
		//Redirecting User Based on Role
	  switch($UserType)
	  {
	   case 'Admin':
	   header('location:admin.php');
	   break;
	   case 'Teacher':
	   header('location:Teacher.php');
	   break;
	  
      }	
  }
  else
   {
	 
	echo "<script>alert('Username, Password and Usertype is  incorrect')</script>";

   }

}


		
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="/ESHA_System/css/style.css">
	

	<title>Login Form </title>
</head>
<body >
	<div class="container">
		
				
		<form action="<?= $_SERVER['PHP_SELF']?>" method="POST" class="login-email">
			<p class="login-text" style="font-size: 2rem; font-weight: 800;">Login</p>
			<div class="input-group">
				<input type="text" placeholder="Username" name="username" value="" required>
			</div>
			<div class="input-group">
				<input type="password" placeholder="Password" name="password" value="" required>
			</div>
			<div class = "form-check-label" style = margin-left: 90px; margin-bottom: 25px; >
				<label for = "UserType"> &nbsp; I'm a :</label>
				<input type="radio"  name="UserType" value="Admin" 
				class ="form-check-label" required> &nbsp;Admin |
				<input type="radio"  name="UserType" value="Teacher" 
				class ="form-check-label" required> &nbsp;Teacher 
			</div>

			<div class="input-group" action="">						
				<button name="submit" class="btn">Login</button>	
			
		</form>
	</div>
</body>
</html>


