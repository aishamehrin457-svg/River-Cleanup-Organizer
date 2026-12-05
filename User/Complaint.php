<?php
include('../Assets/Connection/Connection.php');

include("Head.php");

$title = "";
$content = "";
$eid = 0;

if (isset($_POST['btn_sub'])) {
    $title = $_POST['txttitle'];
    $content = $_POST['txtcon'];

    if ($eid == 0) {
        $insQry = "insert into tbl_complaint(complaint_title, complaint_content, user_id) values('" . $title . "','" . $content . "','" . $_SESSION['uid'] . "')";
        if ($con->query($insQry)) {
            echo "<script>alert('Complaint submitted successfully');</script>";
        } else {
            echo "<script>alert('Failed to submit complaint');</script>";
        }
    }
}

if (isset($_GET['eid'])) {
    $selQryOne = "select * from tbl_complaint where complaint_id = " . $_GET['eid'];
    $resultOne = $con->query($selQryOne);
    $dataOne = $resultOne->fetch_assoc();
    $title = $dataOne['complaint_title'];
    $content = $dataOne['complaint_content'];
    $eid = $dataOne['complaint_id'];
}

if (isset($_GET['did'])) {
    $delQry = "delete from tbl_complaint where complaint_id = " . $_GET['did'];
    if ($con->query($delQry)) {
        header("location:Complaint.php");
    } else {
        echo "<script>alert('Failed to delete complaint');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="text-center">Submit Complaint</h3>
        </div>
        <div class="card-body">
            <form method="post" action="Complaint.php">
                <div class="mb-3">
                    <label for="txttitle" class="form-label">Title</label>
                    <input type="text" name="txttitle" id="txttitle" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="txtcon" class="form-label">Content</label>
                    <textarea name="txtcon" id="txtcon" class="form-control" rows="3" required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_sub" class="btn btn-success">Submit</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-5">
        <h3 class="text-center">Complaints</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>SI No</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Reply</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "select * from tbl_complaint";
                $result = $con->query($selQry);
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['complaint_title']; ?></td>
                        <td><?php echo $data['complaint_content']; ?></td>
                        <td><?php echo $data['complaint_reply'] ?: 'Pending'; ?></td>
                        <td>
                            <a href="Complaint.php?did=<?php echo $data['complaint_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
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
