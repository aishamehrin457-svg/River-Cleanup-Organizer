<?php
include('../Assets/Connection/Connection.php'); // Assuming Connection.php exists

session_start();
include("Head.php");

if (isset($_GET['did'])) {
    $upQry = "UPDATE tbl_addevent SET event_status = 1 WHERE event_id = " . $_GET['did'];
    if ($con->query($upQry)) {
      ?>
      <script>
                  window.location='ViewEvent.php';
                  </script>
              <?php
    } else {
        echo "Update failed: " . $con->error; // Display error message from the database
    }
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body>
  <h1 align="center">View Events</h1>
<form id="form1" name="form1" method="post" action="">
<table class="table table-bordered table-hover text-center">
<thead class="table-dark">
    <tr>
      <td width="33">Name</td>
      <td width="33">Date</td>
      <td width="33">Details</td>
      <td width="33">Address</td>
      <td width="216">Action</td>
    </tr>
</thead>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_addevent"; // Using backticks for table and column names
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
            <a href="ViewEvent.php?did=<?php echo $data['event_id']; ?>">Show</a>
          </td>
        </tr>
    
    <?php
 
}
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>