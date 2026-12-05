<?php
include('../Assets/Connection/Connection.php');
include("Head.php");

$name = $email = $contact = $password = $address = $district = $photo = "";

if (isset($_POST['btn_sub'])) {
    $name = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $contact = $_POST['txtnum'];
    $password = $_POST['txtpwd'];
    $address = $_POST['txtaddress'];
    $district = $_POST['sel_dis'];
    
    $photo = $_FILES['filephoto']['name'];
    $tempPhoto = $_FILES['filephoto']['tmp_name'];
    move_uploaded_file($tempPhoto, "../Assets/Files/Volunteerhead/Photo/" . $photo);
    
    $sel = "SELECT * FROM tbl_volunteerhead WHERE vh_email='$email'";
    $resOne = $con->query($sel);
    if ($dataOne = $resOne->fetch_assoc()) {
        echo "<script>alert('Email Already Exists');</script>";
    } else {
        $insQry = "INSERT INTO tbl_volunteerhead(vh_name, vh_email, vh_contact, vh_password, vh_address, district_id, vh_photo) 
                   VALUES ('$name', '$email', '$contact', '$password', '$address', '$district', '$photo')";
        if ($con->query($insQry)) {
            echo "<script>alert('Record inserted successfully!');</script>";
        } else {
            echo "<script>alert('Error inserting record');</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_volunteerhead WHERE vh_id =" . $_GET['did'];
    if ($con->query($delQry)) {
        header("location:Volunteerhead.php");
    } else {
        echo "<script>alert('Error deleting record');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Head</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
    <h2 class="text-center">Volunteer Head Registration</h2>
    
    <!-- Registration Form -->
    <form action="" method="post" enctype="multipart/form-data" class="shadow p-4 rounded">
        <div class="mb-3">
            <label for="txtname" class="form-label">Name</label>
            <input type="text" name="txtname" id="txtname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="txtemail" class="form-label">Email</label>
            <input type="email" name="txtemail" id="txtemail" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="txtnum" class="form-label">Contact</label>
            <input type="text" name="txtnum" id="txtnum" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="txtpwd" class="form-label">Password</label>
            <input type="password" name="txtpwd" id="txtpwd" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="txtaddress" class="form-label">Address</label>
            <textarea name="txtaddress" id="txtaddress" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="sel_dis" class="form-label">District</label>
            <select name="sel_dis" id="sel_dis" class="form-select" required>
                <option value="">-- Select --</option>
                <?php
                $selQry = "SELECT * FROM tbl_district";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    echo "<option value='{$data['district_id']}'>{$data['district_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="filephoto" class="form-label">Photo</label>
            <input type="file" name="filephoto" id="filephoto" class="form-control" required>
        </div>
        <div class="text-center">
            <button type="submit" name="btn_sub" class="btn btn-success">Submit</button>
            <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
    </form>
    
    <!-- Volunteer Head List -->
    <h2 class="text-center mt-5">Volunteer Head List</h2>
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>SL No</th>
                <th>District</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_volunteerhead vh INNER JOIN tbl_district d ON vh.district_id = d.district_id";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                $i++;
                echo "<tr>
                        <td>$i</td>
                        <td>{$data['district_name']}</td>
                        <td>{$data['vh_name']}</td>
                        <td>{$data['vh_email']}</td>
                        <td>{$data['vh_contact']}</td>
                        <td>{$data['vh_address']}</td>
                        <td><img src='../Assets/Files/Volunteerhead/Photo/{$data['vh_photo']}' width='75' height='75' class='img-thumbnail'></td>
                        <td><a href='Volunteerhead.php?did={$data['vh_id']}' class='btn btn-danger btn-sm'>Delete</a></td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
