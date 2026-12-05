<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$sel = "SELECT * FROM tbl_volunteerhead v INNER JOIN tbl_district d ON v.district_id = d.district_id";
$row = $con->query($sel);
$result = $row->fetch_assoc();
$_SESSION['districtid'] = $result['district_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">User Requests</h2>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">District</th>
                    <th scope="col">Place</th>
                    <th scope="col">Location</th>
                    <th scope="col">Content</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_request r 
                           INNER JOIN tbl_user u ON r.user_id = u.user_id 
                           INNER JOIN tbl_location l ON r.location_id = l.location_id 
                           INNER JOIN tbl_place p ON l.place_id = p.place_id 
                           INNER JOIN tbl_district d ON p.district_id = d.district_id 
                           INNER JOIN tbl_volunteerhead v 
                           WHERE v.district_id = '" . $_SESSION['districtid'] . "'";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>
                        <td><?php echo $data['user_name']; ?></td>
                        <td><?php echo $data['user_email']; ?></td>
                        <td><?php echo $data['district_name']; ?></td>
                        <td><?php echo $data['place_name']; ?></td>
                        <td><?php echo $data['location_name']; ?></td>
                        <td><?php echo $data['request_content']; ?></td>
                        <td>
                            <a href="AddEvent.php?did=<?php echo $data['request_id']; ?>" class="btn btn-primary btn-sm">Add Event</a>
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
