<?php
include('../Assets/Connection/Connection.php');
include("Head.php");



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="text-center mb-4">
        <a href="HomePage.php" class="btn btn-primary">Home</a>
    </div>
    <h2 class="text-center">User List</h2>
    
    <!-- User Table -->
    <table class="table table-bordered table-hover text-center mt-4">
        <thead class="table-dark">
            <tr>
                <th>SL No</th>
                <th>District</th>
                <th>Place</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_user vh 
                       INNER JOIN tbl_place p ON vh.place_id = p.place_id 
                       INNER JOIN tbl_district d ON p.district_id = d.district_id";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                $i++;
                echo "<tr>
                        <td>{$i}</td>
                        <td>{$data['district_name']}</td>
                        <td>{$data['place_name']}</td>
                        <td>{$data['user_name']}</td>
                        <td>{$data['user_gender']}</td>
                        <td>{$data['user_email']}</td>
                        <td>{$data['user_contact']}</td>
                        <td>{$data['user_address']}</td>
                        <td><button class='btn btn-sm btn-danger'>Delete</button></td>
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