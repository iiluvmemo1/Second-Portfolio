<?php
session_start();
    include ("../connection.php");
    
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="/ESHA_System/css/sb-admin-2.css">
	

<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Admin Profile</h6>
        </div>

        <div class="card-header py-3">
        </div>
        <button type="button" class="input-group">Add Account</button>
        <div class="card-body">
            <div class="table-responsive">
            <?php
                $query = "SELECT * FROM faculty_data";
                $query_run = mysqli_query($conn, $query);
            ?>
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                        <th> UserID </th>
                        <th> Usertype </th>
                        <th> Username </th>
                        <th> Password </th>
                        <th> Firstname </th>
                        <th> Lastname </th>
                        <th> Birthday </th>
                        <th> Contact Number </th>
                        <th> Advisory </th>
                        <th> Gender </th>
                        <th> Email </th>
                        <th> EDIT </th>
                        <th> DELETE </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(mysqli_num_rows($query_run) > 0)        
                        {
                            while($row = mysqli_fetch_assoc($query_run))
                            {
                        ?>
                            <tr>
                                <td><?php  echo $row['id']; ?></td>
                                <td><?php  echo $row['role']; ?></td>
                                <td><?php  echo $row['username']; ?></td>
                                <td><?php  echo $row['pass']; ?></td>
                                <td><?php  echo $row['Fname']; ?></td>
                                <td><?php  echo $row['Lname']; ?></td>
                                <td><?php  echo $row['Birthdate']; ?></td>
                                <td><?php  echo $row['ContactNum']; ?></td>
                                <td><?php  echo $row['Advisory']; ?></td>
                                <td><?php  echo $row['Gender']; ?></td>
                                <td><?php  echo $row['Email']; ?></td>
                                <td>
                                    <form action="register_edit.php" method="post">
                                        <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="edit_btn" class="btn btn-success"> EDIT</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="code.php" method="post">
                                        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_btn" class="btn btn-danger"> DELETE</button>
                                    </form>
                                </td>
                            </tr>
                        <?php
                            } 
                        }
                        else {
                            echo "No Record Found";
                        }
                        ?>
                    </tbody>
                </table>
                

            </div>
        </div>
    </div>

</div>
</html>
 </head>