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
        $insQry = "insert into tbl_complaint(complaint_title,complaint_content,volunteer_id) values('" . $title . "','" . $content . "','" . $_SESSION['vid'] . "')";
        if ($con->query($insQry)) {
            echo "Inserted";
        } else {
            echo "Failed";
        }
    } else {
        $upQry = "update tbl_complaint set complaint_title = '$title' , complaint_content = '$content' where complaint_id = " . $eid;
        if ($con->query($upQry)) {
            echo "Updated";
        } else {
            echo "Failed";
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
        header("location:complaint.php");
    } else {
        echo "Failed";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <a href="HomePage.php" class="btn btn-secondary mb-3">Home</a>
        <form method="post" action="Complaint.php">
            <div class="card p-4">
                <h4 class="card-title">Submit Complaint</h4>
                <div class="mb-3">
                    <label for="txttitle" class="form-label">Title</label>
                    <input type="text" class="form-control" name="txttitle" id="txttitle" value="<?php echo $title; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="txtcon" class="form-label">Content</label>
                    <textarea class="form-control" name="txtcon" id="txtcon" rows="3" required><?php echo $content; ?></textarea>
                </div>
                <button type="submit" name="btn_sub" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-warning">Cancel</button>
            </div>
        </form>

        <h4 class="mt-5">Complaint List</h4>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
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
                    <td>
                        <?php
                        if ($data['complaint_status'] == 1) {
                            echo $data['complaint_reply'];
                        } else {
                            echo "Not Replied";
                        }
                        ?>
                    </td>
                    <td>
                        <a href="Complaint.php?did=<?php echo $data['complaint_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        <a href="Complaint.php?eid=<?php echo $data['complaint_id']; ?>" class="btn btn-success btn-sm">Edit</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include("Foot.php"); ?>
