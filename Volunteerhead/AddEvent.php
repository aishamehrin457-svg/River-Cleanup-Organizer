<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

if (isset($_POST['btnsub'])) {
    $name = $_POST['txtname'];
    $date = $_POST['txtdate'];
    $details = $_POST['txtdet'];
    $address = $_POST['txtadd'];

    $insQry = "INSERT INTO tbl_addevent (event_name, event_date, event_details, event_address, vh_id, request_id) 
               VALUES ('" . $name . "', '" . $date . "', '" . $details . "', '" . $address . "', '" . $_SESSION['vhid'] . "', '" . $_GET['did'] . "')";
    
    if ($con->query($insQry)) {
        echo "<script>alert('Event added successfully!');</script>";
    } else {
        echo "<script>alert('Failed to add event.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container my-5">
    <h2 class="text-center mb-4">Add Event</h2>

    <!-- Form for Adding Event -->
    <form id="form1" name="form1" method="post" action="">
        <div class="mb-3">
            <label for="txtname" class="form-label">Event Name</label>
            <input type="text" name="txtname" id="txtname" class="form-control" 
                   required title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" 
                   pattern="^[A-Z]+[a-zA-Z]*$">
        </div>

        <div class="mb-3">
            <label for="txtdate" class="form-label">Event Date</label>
            <input type="date" name="txtdate" id="txtdate" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="txtdet" class="form-label">Event Details</label>
            <textarea name="txtdet" id="txtdet" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="txtadd" class="form-label">Event Address</label>
            <textarea name="txtadd" id="txtadd" class="form-control" rows="3" required></textarea>
        </div>

        <div class="text-center">
            <button type="submit" name="btnsub" id="btnsub" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <!-- Display Event Table -->
    <h2 class="text-center my-5">Event List</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="table-success">
                <tr>
                    <th>SLNO</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Details</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_addevent";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['event_name']; ?></td>
                        <td><?php echo $data['event_date']; ?></td>
                        <td><?php echo $data['event_details']; ?></td>
                        <td><?php echo $data['event_address']; ?></td>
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
