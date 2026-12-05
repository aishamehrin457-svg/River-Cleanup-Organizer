<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

if (isset($_GET['did'])) {
    $selQry1 = "select * from tbl_participant where event_id = '" . $_GET['did'] . "' and volunteer_id = '" . $_SESSION['vid'] . "'";
    $result1 = $con->query($selQry1);
    if (!$result1->fetch_assoc()) {
        $insQry = "insert into tbl_participant(event_id,volunteer_id) values ('" . $_GET['did'] . "','" . $_SESSION['vid'] . "')";
        if (!$con->query($insQry)) {
            echo "Failed to insert participant data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container my-5">
    <h2 class="text-center mb-4">Event Details</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="table-primary">
            <tr>
                <th>Event Name</th>
                <th>Assign Date</th>
                <th>Event Address</th>
                <th>Event Details</th>
                <th>Request Content</th>
                <th>District</th>
                <th>Place</th>
                <th>Location</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $selQry = "select * from tbl_addevent e 
                inner join tbl_request r on r.request_id = e.request_id 
                inner join tbl_location l on l.location_id = r.location_id 
                inner join tbl_place pl on pl.place_id = l.place_id 
                inner join tbl_district d on d.district_id = pl.district_id 
                where e.event_id = '" . $_GET['did'] . "'";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $data['event_name']; ?></td>
                    <td><?php echo $data['event_date']; ?></td>
                    <td><?php echo $data['event_address']; ?></td>
                    <td><?php echo $data['event_details']; ?></td>
                    <td><?php echo $data['request_content']; ?></td>
                    <td><?php echo $data['district_name']; ?></td>
                    <td><?php echo $data['place_name']; ?></td>
                    <td><?php echo $data['location_name']; ?></td>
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
