<?php
include('../Assets/Connection/Connection.php');

include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">My Events</h2>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-striped">
                <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Date</th>
                    <th scope="col">Details</th>
                    <th scope="col">Address</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_addevent WHERE vh_id = '" . $_SESSION['vhid'] . "'";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>
                        <td><?php echo $data['event_name']; ?></td>
                        <td><?php echo $data['event_date']; ?></td>
                        <td><?php echo $data['event_details']; ?></td>
                        <td><?php echo $data['event_address']; ?></td>
                        <td>
                            <a href="Gallery.php?did=<?php echo $data['event_id']; ?>" 
                               class="btn btn-sm btn-primary">Add Photo</a>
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
