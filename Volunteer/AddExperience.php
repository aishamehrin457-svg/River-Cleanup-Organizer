<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$content = "";
if (isset($_POST['btn_sub'])) {
    $content = $_POST['txtcont'];
    $insQry = "insert into tbl_experience(experience_content, event_id, volunteer_id) values('" . $content . "', '" . $_GET['hid'] . "','" . $_SESSION['vid'] . "')";
    if ($con->query($insQry)) {
        echo "<script>alert('Experience added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add experience');</script>";
    }
}

if (isset($_GET['did'])) {
    $delQry = "delete from tbl_experience where experience_id='" . $_GET['did'] . "'";
    if ($con->query($delQry)) {
        echo "<script>window.location='AddExperience.php?hid=" . $_GET['hid'] . "';</script>";
    } else {
        echo "<script>alert('Error deleting experience');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Experience</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Add Your Experience</h2>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txtcont" class="form-label">Experience Content</label>
                    <textarea name="txtcont" id="txtcont" class="form-control" rows="5" required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_sub" id="btn_sub" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <h3 class="text-center mb-4">Existing Experiences</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th scope="col">SL NO</th>
                    <th scope="col">Event</th>
                    <th scope="col">Content</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "select * from tbl_experience p inner join tbl_addevent e on p.event_id=e.event_id";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['event_name']; ?></td>
                        <td><?php echo $data['experience_content']; ?></td>
                        <td>
                            <a href="AddExperience.php?did=<?php echo $data['experience_id']; ?>&hid=<?php echo $_GET['hid']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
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
