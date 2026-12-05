<?php
include('../Assets/Connection/Connection.php');
include("Head.php");

if (isset($_POST['btnsub'])) {
    $district = $_POST['seldis'];
    $place = $_POST['selplace'];
    $location = $_POST['txtloc'];
    $insQry = "INSERT INTO tbl_location(place_id, location_name) VALUES('$place', '$location')";

    if ($con->query($insQry)) {
        echo "<script>alert('Location added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add location');</script>";
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_location WHERE location_id = " . $_GET['did'];
    if ($con->query($delQry)) {
        header("location:Location.php");
    } else {
        echo "<script>alert('Failed to delete location');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Locations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Manage Locations</h2>

    <!-- Form Section -->
    <form method="post" action="" class="border p-4 rounded bg-light">
        <div class="mb-3">
            <label for="seldis" class="form-label">District</label>
            <select name="seldis" id="seldis" class="form-select" onchange="getPlace(this.value)" required>
                <option value="">--Select--</option>
                <?php
                $selQry = "SELECT * FROM tbl_district";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                ?>
                <option value="<?php echo $data['district_id']; ?>"><?php echo $data['district_name']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="selplace" class="form-label">Place</label>
            <select name="selplace" id="selplace" class="form-select" required>
                <option value="">--Select--</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="txtloc" class="form-label">Location</label>
            <input type="text" name="txtloc" id="txtloc" class="form-control" required>
        </div>
        <div class="text-center">
            <button type="submit" name="btnsub" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <!-- Table Section -->
    <div class="mt-5">
        <h3 class="text-center mb-4">Locations List</h3>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_location l 
                           INNER JOIN tbl_place p ON p.place_id = l.place_id 
                           INNER JOIN tbl_district d ON d.district_id = p.district_id";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['district_name']; ?></td>
                    <td><?php echo $data['place_name']; ?></td>
                    <td><?php echo $data['location_name']; ?></td>
                    <td>
                        <a href="Location.php?did=<?php echo $data['location_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this location?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getPlace(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
            success: function (result) {
                $("#selplace").html(result);
            }
        });
    }
</script>
</body>
</html>

<?php include("Foot.php"); ?>
