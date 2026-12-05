<?php
include('../Assets/Connection/Connection.php');
include("Head.php");

$district = "";
$eid = 0;

if(isset($_POST['btnsub'])) {
    $district = $_POST['txtdis'];
    $eid = $_POST['txtid'];

    if($eid == 0) {
        $insQry = "INSERT INTO tbl_district (district_name) VALUES ('$district')";
        if($con->query($insQry)) {
            header("location:District.php");
        } else {
            echo "<script>alert('Error while inserting');</script>";
        }
    } else {
        $upQry = "UPDATE tbl_district SET district_name = '$district' WHERE district_id = $eid";
        if($con->query($upQry)) {
            header("location:District.php");
        } else {
            echo "<script>alert('Error while updating');</script>";
        }
    }
}

if(isset($_GET['eid'])) {
    $selQryOne = "SELECT * FROM tbl_district WHERE district_id = ".$_GET['eid'];
    $resultOne = $con->query($selQryOne);
    $dataOne = $resultOne->fetch_assoc();
    $district = $dataOne['district_name'];
    $eid = $dataOne['district_id'];
}

if(isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id = ".$_GET['did'];
    if($con->query($delQry)) {
        header("location:District.php");
    } else {
        echo "<script>alert('Error while deleting');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>District</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Manage District</h2>
    <form method="post" action="" class="border p-4 rounded bg-light">
        <input type="hidden" name="txtid" value="<?php echo $eid ?>" />
        <div class="mb-3">
            <label for="txtdis" class="form-label">District Name</label>
            <input type="text" name="txtdis" id="txtdis" value="<?php echo $district ?>" class="form-control" required>
        </div>
        <div class="text-center">
            <button type="submit" name="btnsub" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <div class="mt-5">
        <h3 class="text-center mb-4">District List</h3>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>District Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_district";
                $result = $con->query($selQry);
                while($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['district_name']; ?></td>
                    <td>
                        <a href="District.php?eid=<?php echo $data['district_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="District.php?did=<?php echo $data['district_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this district?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Foot.php");
?>
