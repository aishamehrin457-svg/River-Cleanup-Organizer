<?php
include('../Assets/Connection/Connection.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Gallery</title>
<!-- Include Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
  <h1 class="text-center mb-4">Gallery Posts</h1>
  <div class="row">
    <?php
    $selQry = "select * from tbl_gallery g inner join tbl_addevent e on e.event_id = g.event_id";
    $result = $con->query($selQry);
    while ($data = $result->fetch_assoc()) {
    ?>
    <div class="col-md-6 mb-4">
      <div class="card">
        <img src="../Assets/Files/Gallery/<?php echo $data['gallery_image']; ?>" class="card-img-top" alt="<?php echo $data['gallery_caption']; ?>" />
        <div class="card-body">
          <h5 class="card-title"><?php echo $data['gallery_caption']; ?></h5>
          <p class="card-text">Event: <?php echo $data['event_name']; ?></p>
        </div>
      </div>
    </div>
    <?php
    }
    ?>
  </div>
</div>

<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

