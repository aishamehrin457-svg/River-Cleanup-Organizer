<?php
include('../Assets/Connection/Connection.php');

include("Head.php");
$sel = "select * from tbl_volunteer where volunteer_id='" . $_SESSION['vid'] . "'";
$row = $con->query($sel);
$data = $row->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Volunteer Profile</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
  <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
  <div class="card">
    <div class="card-header">
      <h3>Volunteer Profile</h3>
    </div>
    <div class="card-body">
      <table class="table table-bordered">
        <tr>
          <th>Name</th>
          <td><?php echo $data['volunteer_name'] ?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?php echo $data['volunteer_email'] ?></td>
        </tr>
        <tr>
          <th>Password</th>
          <td><?php echo $data['volunteer_password'] ?></td>
        </tr>
        <tr>
          <th>Contact</th>
          <td><?php echo $data['volunteer_contact'] ?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td><?php echo $data['volunteer_address'] ?></td>
        </tr>
        <tr>
          <th>Gender</th>
          <td><?php echo $data['volunteer_gender'] ?></td>
        </tr>
      </table>
      <div class="d-flex justify-content-between">
        <a href="EditProfile.php" class="btn btn-warning">Edit Profile</a>
        <a href="ChangePassword.php" class="btn btn-danger">Change Password</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS (optional for interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
