<?php
include('../Assets/Connection/Connection.php');

include("Head.php");


if (isset($_GET['did'])) {
    $selQry = "select * from tbl_participant where event_id = '" . $_GET['did'] . "' and volunteer_id = '" . $_SESSION['vid'] . "'";
    $resultQry = $con->query($selQry);
    if ($resultQry->num_rows > 0) {
        ?>
        <script>
            alert("Already exists");
            window.location = "Participants.php?did=<?php echo $_GET['did'] ?>";
        </script>
        <?php
    } else {
        $insQry = "insert into tbl_participant (event_id,volunteer_id) values('" . $_GET['did'] . "','" . $_SESSION['vid'] . "')";
        if ($con->query($insQry)) {
            ?>
            <script>
                alert("Added Successfully");
                window.location = "Participants.php?did=<?php echo $_GET['did'] ?>";
            </script>
            <?php
        } else {
            echo "Failed to add participant.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Applications</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container my-5">
    <h2 class="text-center mb-4">Available Events</h2>
    <form id="form1" name="form1" method="post" action="">
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center">
                <thead class="table-success">
                <tr>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Details</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $selQry = "select * from tbl_addevent a 
                           inner join tbl_request r on a.request_id = r.request_id 
                           inner join tbl_volunteerhead vh on vh.vh_id = a.vh_id 
                           where vh.district_id = '" . $_SESSION['vDisId'] . "' and a.event_status = '1'";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $data['event_name']; ?></td>
                        <td><?php echo $data['event_date']; ?></td>
                        <td><?php echo $data['event_details']; ?></td>
                        <td><?php echo $data['event_address']; ?></td>
                        <td>
                            <a href="ViewEvent.php?did=<?php echo $data['event_id']; ?>" class="btn btn-primary btn-sm">Apply</a>
                            <a href="AddExperience.php?hid=<?php echo $data['event_id']; ?>" class="btn btn-secondary btn-sm">Add Experience</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
include("Foot.php");
?>

