<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

if (isset($_POST['btn_save'])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];
    
    $sel = "select * from tbl_volunteer where volunteer_id='" . $_SESSION["vid"] . "'";
    $row = $con->query($sel);
    $data = $row->fetch_assoc();
    $dbPassword = $data["volunteer_password"];
    
    if ($dbPassword == $currentPassword) {
        if ($newPassword == $rePassword) {
            $up = "update tbl_volunteer set volunteer_password='" . $newPassword . "' where volunteer_id='" . $_SESSION["vid"] . "'";
            if ($con->query($up)) {
                echo "<script>alert('Password Updated Successfully');</script>";
            }
        } else {
            echo "<script>alert('Password Mismatch');</script>";
        }
    } else {
        echo "<script>alert('Incorrect Current Password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Change Password</h2>
    <div class="card shadow-lg">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_password" class="form-label">Current Password</label>
                    <input type="password" name="txt_password" id="txt_password" class="form-control" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="txt_newpassword" class="form-label">New Password</label>
                    <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-control" required pattern="[0-9a-zA-Z!@#$%^&*]{8,}" 
                           title="Minimum 8 characters including letters, numbers, and special characters">
                </div>
                <div class="mb-3">
                    <label for="txt_repassword" class="form-label">Re-Enter New Password</label>
                    <input type="password" name="txt_repassword" id="txt_repassword" class="form-control" required pattern="[0-9a-zA-Z!@#$%^&*]{8,}" 
                           title="Minimum 8 characters including letters, numbers, and special characters">
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_save" id="btn_save" class="btn btn-primary">Save</button>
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
