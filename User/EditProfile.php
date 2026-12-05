<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$selQry = "select * from tbl_user where user_id='" . $_SESSION['uid'] . "'";
$row = $con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_sub'])) {
    $name = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $contact = $_POST['txtcontact'];
    $address = $_POST['txtadr'];
    $gender = $_POST['radio'];
    $upQry = "update tbl_user set user_name='$name', user_email='$email', user_contact='$contact', user_address='$address', user_gender='$gender' where user_id='" . $_SESSION['uid'] . "'";
    if ($con->query($upQry)) {
        echo "<script>alert('Profile updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update profile');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Update Profile</h2>
    <div class="card shadow">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txtname" class="form-label">Name</label>
                    <input type="text" name="txtname" id="txtname" class="form-control" required 
                        pattern="^[A-Z][a-zA-Z ]*$" title="Name allows only alphabets, spaces, and the first letter must be capital" 
                        value="<?php echo $data['user_name']; ?>">
                </div>
                <div class="mb-3">
                    <label for="txtemail" class="form-label">Email</label>
                    <input type="email" name="txtemail" id="txtemail" class="form-control" required value="<?php echo $data['user_email']; ?>">
                </div>
                <div class="mb-3">
                    <label for="txtpwd" class="form-label">Password</label>
                    <input type="password" name="txtpwd" id="txtpwd" class="form-control" required 
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                        title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
                        value="<?php echo $data['user_password']; ?>">
                </div>
                <div class="mb-3">
                    <label for="txtcontact" class="form-label">Contact</label>
                    <input type="text" name="txtcontact" id="txtcontact" class="form-control" required value="<?php echo $data['user_contact']; ?>">
                </div>
                <div class="mb-3">
                    <label for="txtadr" class="form-label">Address</label>
                    <textarea name="txtadr" id="txtadr" class="form-control" rows="3" required><?php echo $data['user_address']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gender</label><br>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="radio" id="btngen" class="form-check-input" value="Male" <?php echo $data['user_gender'] == 'Male' ? 'checked' : ''; ?>>
                        <label for="btngen" class="form-check-label">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="radio" id="btngen2" class="form-check-input" value="Female" <?php echo $data['user_gender'] == 'Female' ? 'checked' : ''; ?>>
                        <label for="btngen2" class="form-check-label">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="radio" id="btngen3" class="form-check-input" value="Others" <?php echo $data['user_gender'] == 'Others' ? 'checked' : ''; ?>>
                        <label for="btngen3" class="form-check-label">Others</label>
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_sub" class="btn btn-success">Submit</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
