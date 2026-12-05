<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$selQry = "select * from tbl_volunteer where volunteer_id='" . $_SESSION['vid'] . "'";
$row = $con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $contact = $_POST['txtcontact'];
    $address = $_POST['txtaddress'];
    $gender = $_POST['radio'];

    $upQry = "update tbl_volunteer set 
                volunteer_name='$name',
                volunteer_email='$email',
                volunteer_contact='$contact',
                volunteer_address='$address',
                volunteer_gender='$gender' 
              where volunteer_id='" . $_SESSION['vid'] . "'";

    if ($con->query($upQry)) {
        echo "<div class='alert alert-success text-center'>Profile updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Profile update failed!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Volunteer Profile</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
  <a href="HomePage.php" class="btn btn-primary mb-4">Home</a>
  <div class="card">
    <div class="card-header">
      <h3>Edit Profile</h3>
    </div>
    <div class="card-body">
      <form id="form1" name="form1" method="post" action="">
        <div class="mb-3">
          <label for="txtname" class="form-label">Name</label>
          <input 
            type="text" 
            name="txtname" 
            id="txtname" 
            class="form-control" 
            pattern="^[A-Z]+[a-zA-Z]*$" 
            title="Name allows only alphabets, spaces, and must start with a capital letter" 
            value="<?php echo $data['volunteer_name']; ?>" 
            required>
        </div>
        <div class="mb-3">
          <label for="txtemail" class="form-label">Email</label>
          <input 
            type="email" 
            name="txtemail" 
            id="txtemail" 
            class="form-control" 
            value="<?php echo $data['volunteer_email']; ?>" 
            required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input 
            type="password" 
            name="password" 
            id="password" 
            class="form-control" 
            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
            title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" 
            value="<?php echo $data['volunteer_password']; ?>" 
            required>
        </div>
        <div class="mb-3">
          <label for="txtcontact" class="form-label">Contact</label>
          <input 
            type="text" 
            name="txtcontact" 
            id="txtcontact" 
            class="form-control" 
            value="<?php echo $data['volunteer_contact']; ?>" 
            required>
        </div>
        <div class="mb-3">
          <label for="txtaddress" class="form-label">Address</label>
          <textarea 
            name="txtaddress" 
            id="txtaddress" 
            class="form-control" 
            rows="3" 
            required><?php echo $data['volunteer_address']; ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Gender</label><br>
          <div class="form-check form-check-inline">
            <input 
              type="radio" 
              name="radio" 
              id="btngen" 
              value="Male" 
              class="form-check-input" 
              <?php echo ($data['volunteer_gender'] == 'Male') ? 'checked' : ''; ?>>
            <label for="btngen" class="form-check-label">Male</label>
          </div>
          <div class="form-check form-check-inline">
            <input 
              type="radio" 
              name="radio" 
              id="btngen2" 
              value="Female" 
              class="form-check-input" 
              <?php echo ($data['volunteer_gender'] == 'Female') ? 'checked' : ''; ?>>
            <label for="btngen2" class="form-check-label">Female</label>
          </div>
          <div class="form-check form-check-inline">
            <input 
              type="radio" 
              name="radio" 
              id="btngen3" 
              value="Others" 
              class="form-check-input" 
              <?php echo ($data['volunteer_gender'] == 'Others') ? 'checked' : ''; ?>>
            <label for="btngen3" class="form-check-label">Others</label>
          </div>
        </div>
        <div class="d-flex justify-content-center">
          <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success me-2">Submit</button>
          <button type="reset" name="btn_cancel" id="btn_cancel" class="btn btn-danger">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
