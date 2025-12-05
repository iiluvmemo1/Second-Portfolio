<?php
session_start();
		include "connection.php";
    	include('includes/header.php');	
		include('includes/topbar.php');
		include('includes/sidebar.php');
?>



<!-- Begin Page Content -->
<div class="container-fluid" style ="margin-left: 275px; margin-top: 100px;" >


<!-- Content Row -->
<div class="row">

  <!-- Total Teacher User -->
  <div class="col-xl-3 col-md-6 mb-4">
	<div class="card border-left-success shadow h-100 py-2">
	  <div class="card-body">
		<div class="row no-gutters align-items-center">
		  <div class="col mr-2">
			<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Registered</div>
			<div class="h5 mb-0 font-weight-bold text-gray-800">

			 <!-- Code here from database -->
				<h1>Teachers</h1>

			</div>
		  </div>
		</div>
	  </div>
	</div>
  </div>

  <!-- Students Total -->
  <div class="col-xl-3 col-md-6 mb-4">
	<div class="card border-left-info shadow h-100 py-2">
	  <div class="card-body">
		<div class="row no-gutters align-items-center">
		  <div class="col mr-2">
			<div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Registered</div>
			<div class="row no-gutters align-items-center">
			  <div class="col-auto">
				<div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
				<h1>Students</h1>
				</div>
			  </div>
			  
			</div>
		  </div>
		 
		</div>
	  </div>
	</div>
  </div>

  <!-- Total Users -->
  <div class="col-xl-3 col-md-6 mb-4">
	<div class="card border-left-warning shadow h-100 py-2">
	  <div class="card-body">
		<div class="row no-gutters align-items-center">
		  <div class="col mr-2">
			<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Users</div>
			<div class="h5 mb-0 font-weight-bold text-gray-800">Total</div>
		  </div>
		  
		</div>
	  </div>
	</div>
  </div>
</div>

<!-- Content Row -->


		
				
		


<?php

include('includes/footer.php');
?>