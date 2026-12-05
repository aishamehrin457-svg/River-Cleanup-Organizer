<?php
include('../Assets/Connection/Connection.php');

include("Head.php");
$sel="select * from tbl_user where user_id='". $_SESSION['uid']."'";
$row=$con->query($sel);
$data=$row->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Profile</title>
<!-- Bootstrap CSS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
</head>

<body>
<div class="container mt-4">
  <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
  <div class="card">
    <div class="card-header">
      <h3>User Profile</h3>
    </div>
    <div class="card-body">
      <table class="table table-bordered">
        <tr>
          <th>Name</th>
          <td><?php echo $data['user_name']?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?php echo $data['user_email']?></td>
        </tr>
        <tr>
          <th>Password</th>
          <td><?php echo $data['user_password']?></td>
        </tr>
        <tr>
          <th>Contact</th>
          <td><?php echo $data['user_contact']?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td><?php echo $data['user_address']?></td>
        </tr>
        <tr>
          <th>Gender</th>
          <td><?php echo $data['user_gender']?></td>
        </tr>
      </table>
      <div class="d-flex justify-content-between mt-3">
        <a href="EditProfile.php" class="btn btn-warning">Edit Profile</a>
        <a href="ChangePassword.php" class="btn btn-danger">Change Password</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS (optional for interactivity) -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>
<?php
include("Foot.php");
?>
