<?php
include('../Assets/Connection/Connection.php');
include("Head.php");
if (isset($_POST['btn_sub'])) {
    $caption = $_POST['txtcap'];
    $photo = $_FILES['fleima']['name'];
    $tempPhoto = $_FILES['fleima']['tmp_name'];
    move_uploaded_file($tempPhoto, "../Assets/Files/Gallery/" . $photo);

    $insQry = "INSERT INTO tbl_gallery(gallery_image, gallery_caption, event_id) VALUES('$photo', '$caption', '" . $_GET['did'] . "')";
    if ($con->query($insQry)) {
        echo "<div class='alert alert-success'>Image successfully added!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to add image.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Add Gallery Image</h2>
    <form action="" method="post" enctype="multipart/form-data" class="mb-4">
        <div class="mb-3">
            <label for="fleima" class="form-label">Image</label>
            <input type="file" name="fleima" id="fleima" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="txtcap" class="form-label">Caption</label>
            <input type="text" name="txtcap" id="txtcap" class="form-control" required>
        </div>
        <button type="submit" name="btn_sub" id="btn_sub" class="btn btn-primary w-100">Submit</button>
    </form>

    <h3 class="text-center">Gallery</h3>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>SLNo</th>
                <th>Image</th>
                <th>Caption</th>
                <th>Event</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_gallery g INNER JOIN tbl_addevent e ON e.event_id = g.event_id";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
                $i++;
            ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><img src="../Assets/Files/Gallery/<?php echo $data['gallery_image']; ?>" alt="Gallery Image" class="img-thumbnail" width="100"></td>
                    <td><?php echo $data['gallery_caption']; ?></td>
                    <td><?php echo $data['event_name']; ?></td>
                    <td>
                        <a href="Gallery.php?did=<?php echo $data['gallery_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php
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
