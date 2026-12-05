
<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$selQry = "SELECT * FROM tbl_volunteerhead WHERE vh_id='" . $_SESSION['vhid'] . "'";
$row = $con->query($selQry);
$data = $row->fetch_assoc();

if (isset($_POST['btn_sub'])) {
    $name = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $password = $_POST['txtnum'];
    $contact = $_POST['txtnum'];
    $address = $_POST['txtaddress'];

    $upQry = "UPDATE tbl_volunteerhead SET vh_name='$name', vh_email='$email', vh_password='$password', vh_contact='$contact', vh_address='$address' WHERE vh_id='" . $_SESSION['vhid'] . "'";
    if ($con->query($upQry)) {
        echo "<script>alert('Profile updated successfully!');</script>";
    } else {
        echo "<script>alert('Profile update failed!');</script>";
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
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h3>Update Profile</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="txtname" class="form-label">Name</label>
                            <input type="text" name="txtname" id="txtname" class="form-control" 
                                   pattern="^[A-Z]+[a-zA-Z ]*$" 
                                   title="Name allows only alphabets, spaces, and must start with a capital letter" 
                                   required value="<?php echo $data['vh_name']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="txtemail" class="form-label">Email</label>
                            <input type="email" name="txtemail" id="txtemail" class="form-control" 
                                   required value="<?php echo $data['vh_email']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="txtnum" class="form-label">Password</label>
                            <input type="password" name="txtnum" id="txtnum" class="form-control" 
                                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                                   title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters" 
                                   required value="<?php echo $data['vh_password']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="txtnum" class="form-label">Contact</label>
                            <input type="text" name="txtnum" id="txtnum" class="form-control" 
                                   pattern="[7-9]{1}[0-9]{9}" 
                                   title="Phone number must start with 7-9 and have 10 digits" 
                                   required value="<?php echo $data['vh_contact']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="txtaddress" class="form-label">Address</label>
                            <textarea name="txtaddress" id="txtaddress" class="form-control" rows="3" required><?php echo $data['vh_address']; ?></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="btn_sub" class="btn btn-primary">Submit</button>
                            <button type="reset" name="btn_cancel" class="btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php include("Foot.php"); ?>
