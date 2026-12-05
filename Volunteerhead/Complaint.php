<?php
include('../Assets/Connection/Connection.php');

include("Head.php");
$title = "";
$content = "";
if (isset($_POST['btn_sub'])) {
    $title = $_POST['txttitle'];
    $content = $_POST['txtcontent'];

    $insQry = "insert into tbl_complaint(complaint_title,complaint_content,vh_id) values('" . $title . "','" . $content . "','" . $_SESSION['vhid'] . "')";
    if ($con->query($insQry)) {
        echo "Inserted";
    } else {
        echo "Failed";
    }
}

if (isset($_GET['eid'])) {
    $selQryOne = "select * from tbl_complaint where complaint_id = " . $_GET['eid'];
    $resultOne = $con->query($selQryOne);
    $dataOne = $resultOne->fetch_assoc();
    $title = $dataOne['complaint_title'];
    $content = $dataOne['complaint_content'];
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
        <h2 class="text-center mb-4">Complaint Management</h2>

        <form method="post">
            <div class="card p-4">
                <h4 class="card-title">Submit a Complaint</h4>
                <div class="mb-3">
                    <label for="txttitle" class="form-label">Title</label>
                    <input type="text" class="form-control" name="txttitle" id="txttitle" value="<?php echo $title; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="txtcontent" class="form-label">Content</label>
                    <textarea class="form-control" name="txtcontent" id="txtcontent" rows="3" required><?php echo $content; ?></textarea>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" name="btn_sub" class="btn btn-primary me-2">Submit</button>
                    <button type="reset" class="btn btn-warning">Cancel</button>
                </div>
            </div>
        </form>

        <h4 class="mt-5">Complaints List</h4>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Reply</th>
                    <th>Actions</th>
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
                    <td><?php echo $data['complaint_reply'] ?? 'Not Replied'; ?></td>
                    <td>
                        <a href="complaint.php?did=<?php echo $data['complaint_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        <a href="complaint.php?eid=<?php echo $data['complaint_id']; ?>" class="btn btn-success btn-sm">Edit</a>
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

