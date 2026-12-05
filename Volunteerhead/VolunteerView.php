<?php
include('../Assets/Connection/Connection.php');
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteers List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Volunteers List</h2>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Address</th>
                    <th scope="col">Photo</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_volunteer";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>
                        <td><?php echo $data['volunteer_name']; ?></td>
                        <td><?php echo $data['volunteer_email']; ?></td>
                        <td><?php echo $data['volunteer_address']; ?></td>
                        <td>
                            <img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']; ?>" alt="Volunteer Photo" class="img-thumbnail" style="width: 100px; height: 100px;">
                        </td>
                        <td>
                            <!-- <a href="EditVolunteer.php?id=<?php echo $data['volunteer_id']; ?>" class="btn btn-warning btn-sm">Edit</a> -->
                            <a href="DeleteVolunteer.php?id=<?php echo $data['volunteer_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>
