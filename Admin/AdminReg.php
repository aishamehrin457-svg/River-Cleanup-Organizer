<?php
include('../Assets/Connection/Connection.php');
include("Head.php");

$name = "";
$email = "";
$password = "";
$eid = 0;

if (isset($_POST['btnsub'])) {
    $name = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $password = $_POST['txtpwd'];
    $eid = $_POST['txtid'];

    if ($eid == 0) {
        $selQry = "select * from tbl_admin where admin_email='$email'";
        $result = $con->query($selQry);
        if ($result->num_rows > 0) {
            echo "<script>alert('Email Already Exists');</script>";
        } else {
            $insQry = "insert into tbl_admin(admin_name, admin_email, admin_password) values('$name','$email','$password')";
            if ($con->query($insQry)) {
                echo "<script>alert('Inserted Successfully');</script>";
            } else {
                echo "<script>alert('Insertion Failed');</script>";
            }
        }
    } else {
        $upQry = "update tbl_admin set admin_name='$name', admin_email='$email', admin_password='$password' where admin_id=$eid";
        if ($con->query($upQry)) {
            echo "<script>alert('Updated Successfully');</script>";
        } else {
            echo "<script>alert('Update Failed');</script>";
        }
    }
}

if (isset($_GET['eid'])) {
    $selQryOne = "select * from tbl_admin where admin_id=" . $_GET['eid'];
    $resultOne = $con->query($selQryOne);
    $dataOne = $resultOne->fetch_assoc();
    $name = $dataOne['admin_name'];
    $email = $dataOne['admin_email'];
    $password = $dataOne['admin_password'];
    $eid = $dataOne['admin_id'];
}

if (isset($_GET['did'])) {
    $delQry = "delete from tbl_admin where admin_id=" . $_GET['did'];
    if ($con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); location.href='AdminReg.php';</script>";
    } else {
        echo "<script>alert('Deletion Failed');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
    <form method="post" action="">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Admin Registration</h3>
            </div>
            <div class="card-body">
                <input type="hidden" name="txtid" value="<?php echo $eid; ?>">
                <div class="mb-3">
                    <label for="txtname" class="form-label">Name</label>
                    <input type="text" class="form-control" name="txtname" id="txtname" required value="<?php echo $name; ?>" pattern="^[A-Z][a-zA-Z ]*$" title="Name should start with a capital letter and contain only alphabets and spaces">
                </div>
                <div class="mb-3">
                    <label for="txtemail" class="form-label">Email</label>
                    <input type="email" class="form-control" name="txtemail" id="txtemail" required value="<?php echo $email; ?>">
                </div>
                <div class="mb-3">
                    <label for="txtpwd" class="form-label">Password</label>
                    <input type="password" class="form-control" name="txtpwd" id="txtpwd" required value="<?php echo $password; ?>">
                </div>
            </div>
            <div class="card-footer text-center">
                <button type="submit" name="btnsub" class="btn btn-success">Submit</button>
            </div>
        </div>
    </form>

    <div class="table-responsive mt-5">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>SL NO</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "select * from tbl_admin";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['admin_name']; ?></td>
                        <td><?php echo $data['admin_email']; ?></td>
                        <td>
                            <a href="AdminReg.php?eid=<?php echo $data['admin_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="AdminReg.php?did=<?php echo $data['admin_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
