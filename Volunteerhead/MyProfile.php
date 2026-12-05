<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$sel = "SELECT * FROM tbl_volunteerhead WHERE vh_id='" . $_SESSION['vhid'] . "'";
$row = $con->query($sel);
$data = $row->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Volunteer Profile</h2>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th>Name</th>
                    <td><?php echo $data['vh_name']; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo $data['vh_email']; ?></td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td><?php echo $data['vh_password']; ?></td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td><?php echo $data['vh_contact']; ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?php echo $data['vh_address']; ?></td>
                </tr>
            </table>
            <div class="d-flex justify-content-center mt-4">
                <a href="EditProfile.php" class="btn btn-primary me-2">Edit Profile</a>
                <a href="ChangePassword.php" class="btn btn-secondary">Change Password</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
