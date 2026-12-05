
<?php
include('../Assets/Connection/Connection.php');
include("Head.php");

$district = "";
$place = "";

if (isset($_POST['btnsub'])) {
    $district = $_POST['seldis'];
    $place = $_POST['txtplace'];
    $insQry = "INSERT INTO tbl_place(district_id, place_name) VALUES('$district', '$place')";

    if ($con->query($insQry)) {
        echo "<script>alert('Place inserted successfully');</script>";
    } else {
        echo "<script>alert('Failed to insert place');</script>";
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id = " . $_GET['did'];
    if ($con->query($delQry)) {
        header("location:Place.php");
    } else {
        echo "<script>alert('Failed to delete place');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Places</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Manage Places</h2>

    <!-- Form Section -->
    <form method="post" action="" class="border p-4 rounded bg-light">
        <div class="mb-3">
            <label for="seldis" class="form-label">District</label>
            <select name="seldis" id="seldis" class="form-select" required>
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
            <label for="txtplace" class="form-label">Place</label>
            <input type="text" name="txtplace" id="txtplace" class="form-control" required>
        </div>
        <div class="text-center">
            <button type="submit" name="btnsub" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <!-- Table Section -->
    <div class="mt-5">
        <h3 class="text-center mb-4">Places List</h3>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Place</th>
                    <th>District</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['place_name']; ?></td>
                    <td><?php echo $data['district_name']; ?></td>
                    <td>
                        <a href="Place.php?did=<?php echo $data['place_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this place?')">Delete</a>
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
