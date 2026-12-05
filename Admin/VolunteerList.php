<?php
include('../Assets/Connection/Connection.php');
include("Head.php");

if (isset($_GET['acid'])) {
    $delQry = "UPDATE tbl_volunteer SET volunteer_status='1' WHERE volunteer_id=" . $_GET['acid'];
    if ($con->query($delQry)) {
        ?>
        <script>
        window.location='VolunteerList.php';
        </script>
    <?php
    } else {
        echo "<script>alert('Error updating status');</script>";
    }
}

if (isset($_GET['rejid'])) {
    $delQry = "UPDATE tbl_volunteer SET volunteer_status='2' WHERE volunteer_id=" . $_GET['rejid'];
    if ($con->query($delQry)) {
        ?>
        <script>
        window.location='VolunteerList.php';
        </script>
    <?php
    } else {
        echo "<script>alert('Error updating status');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
    <h2 class="text-center">Volunteer Verification</h2>

    <!-- Pending Volunteers -->
    <h3 class="text-center mt-4">Pending Volunteers</h3>
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>SL No</th>
                <th>Name</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Photo</th>
                <th>Proof</th>
                <th>District</th>
                <th>Place</th>
                <th>Criteria and Skills</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_volunteer vh 
                        INNER JOIN tbl_place p ON vh.place_id = p.place_id 
                        INNER JOIN tbl_district d ON p.district_id = d.district_id 
                        WHERE volunteer_status='0'";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['volunteer_name']; ?></td>
                <td><?php echo $data['volunteer_gender']; ?></td>
                <td><?php echo $data['volunteer_dob']; ?></td>
                <td><?php echo $data['volunteer_email']; ?></td>
                <td><?php echo $data['volunteer_contact']; ?></td>
                <td><?php echo $data['volunteer_address']; ?></td>
                <td><img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                <td><img src="../Assets/Files/Volunteer/Proof/<?php echo $data['volunteer_proof']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                <td><?php echo $data['district_name']; ?></td>
                <td><?php echo $data['place_name']; ?></td>
                <td><?php echo $data['volunteer_cs']; ?></td>
                <td>
                    <a href="VolunteerList.php?acid=<?php echo $data['volunteer_id']; ?>" class="btn btn-success btn-sm">Accept</a>
                    <a href="VolunteerList.php?rejid=<?php echo $data['volunteer_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Accepted Volunteers -->
    <h3 class="text-center mt-4">Accepted Volunteers</h3>
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>SL No</th>
                <th>Name</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Photo</th>
                <th>Proof</th>
                <th>District</th>
                <th>Place</th>
                <th>Criteria and Skills</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_volunteer vh 
                        INNER JOIN tbl_place p ON vh.place_id = p.place_id 
                        INNER JOIN tbl_district d ON p.district_id = d.district_id 
                        WHERE volunteer_status='1'";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['volunteer_name']; ?></td>
                <td><?php echo $data['volunteer_gender']; ?></td>
                <td><?php echo $data['volunteer_dob']; ?></td>
                <td><?php echo $data['volunteer_email']; ?></td>
                <td><?php echo $data['volunteer_contact']; ?></td>
                <td><?php echo $data['volunteer_address']; ?></td>
                <td><img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                <td><img src="../Assets/Files/Volunteer/Proof/<?php echo $data['volunteer_proof']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                <td><?php echo $data['district_name']; ?></td>
                <td><?php echo $data['place_name']; ?></td>
                <td><?php echo $data['volunteer_cs']; ?></td>
                <td>
                    <a href="VolunteerList.php?rejid=<?php echo $data['volunteer_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Rejected Volunteers -->
    <h3 class="text-center mt-4">Rejected Volunteers</h3>
    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>SL No</th>
                <th>Name</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Photo</th>
                <th>Proof</th>
                <th>District</th>
                <th>Place</th>
                <th>Criteria and Skills</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_volunteer vh 
                        INNER JOIN tbl_place p ON vh.place_id = p.place_id 
                        INNER JOIN tbl_district d ON p.district_id = d.district_id 
                        WHERE volunteer_status='2'";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['volunteer_name']; ?></td>
                <td><?php echo $data['volunteer_gender']; ?></td>
                <td><?php echo $data['volunteer_dob']; ?></td>
                <td><?php echo $data['volunteer_email']; ?></td>
                <td><?php echo $data['volunteer_contact']; ?></td>
                <td><?php echo $data['volunteer_address']; ?></td>
                <td><img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                <td><img src="../Assets/Files/Volunteer/Proof/<?php echo $data['volunteer_proof']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                <td><?php echo $data['district_name']; ?></td>
                <td><?php echo $data['place_name']; ?></td>
                <td><?php echo $data['volunteer_cs']; ?></td>
                <td>
                    <a href="VolunteerList.php?acid=<?php echo $data['volunteer_id']; ?>" class="btn btn-success btn-sm">Accept</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
