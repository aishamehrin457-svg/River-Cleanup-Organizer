<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

if (isset($_POST['btn_save'])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];
    
    $sel = "select * from tbl_user where user_id='" . $_SESSION["uid"] . "'";
    $row = $con->query($sel);
    $data = $row->fetch_assoc();

    $dbPassword = $data["user_password"];
    
    if ($dbPassword == $currentPassword) {
        if ($newPassword == $rePassword) {
            $up = "update tbl_user set user_password='" . $newPassword . "' where user_id='" . $_SESSION["uid"] . "'";
            if ($con->query($up)) {
                echo "<script>alert('Password Updated Successfully');</script>";
            }
        } else {
            echo "<script>alert('New Password and Confirm Password do not match');</script>";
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
    <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h3>Change Password</h3>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_password" class="form-label">Current Password</label>
                    <input type="password" class="form-control" name="txt_password" id="txt_password" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="txt_newpassword" class="form-label">New Password</label>
                    <input type="password" class="form-control" name="txt_newpassword" id="txt_newpassword" required autocomplete="off" pattern="[0-9a-zA-Z!@#$%^&*]{8,}" title="Password must be at least 8 characters long and can include letters, numbers, and special characters">
                </div>
                <div class="mb-3">
                    <label for="txt_repassword" class="form-label">Re-enter New Password</label>
                    <input type="password" class="form-control" name="txt_repassword" id="txt_repassword" required autocomplete="off" pattern="[0-9a-zA-Z!@#$%^&*]{8,}">
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_save" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
