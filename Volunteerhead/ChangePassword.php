<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

if (isset($_POST['btn_save'])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];
    
    $sel = "SELECT * FROM tbl_volunteerhead WHERE vh_id='" . $_SESSION["vid"] . "'";
    $row = $con->query($sel);

    $data = $row->fetch_assoc();
    $dbPassword = $data["vh_password"];

    if ($dbPassword == $currentPassword) {
        if ($newPassword == $rePassword) {
            $up = "UPDATE tbl_volunteerhead SET vh_password='" . $newPassword . "' WHERE vh_id='" . $_SESSION["vid"] . "'";
            if ($con->query($up)) {
                echo "<script>alert('Password updated successfully!');</script>";
            }
        } else {
            echo "<script>alert('Password mismatch!');</script>";
        }
    } else {
        echo "<script>alert('Incorrect current password!');</script>";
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
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h3>Change Password</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="txt_password" class="form-label">Current Password</label>
                            <input type="password" name="txt_password" id="txt_password" class="form-control" 
                                   required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="txt_newpassword" class="form-label">New Password</label>
                            <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-control" 
                                   required autocomplete="off" pattern="[0-9a-zA-Z!@#$%^&*]{8,}">
                            <small class="form-text text-muted">Must be at least 8 characters, including letters, numbers, and symbols.</small>
                        </div>
                        <div class="mb-3">
                            <label for="txt_repassword" class="form-label">Re-enter New Password</label>
                            <input type="password" name="txt_repassword" id="txt_repassword" class="form-control" 
                                   required autocomplete="off" pattern="[0-9a-zA-Z!@#$%^&*]{8,}">
                        </div>
                        <div class="text-center">
                            <button type="submit" name="btn_save" class="btn btn-primary">Save</button>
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
