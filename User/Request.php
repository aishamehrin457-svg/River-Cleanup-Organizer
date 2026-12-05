<?php
include('../Assets/Connection/Connection.php');

include("Head.php");
if(isset($_POST['btnsub']))
{
	$content=$_POST['txtarea'];
	$district=$_POST['seldis'];
	$place=$_POST['selplace'];
	$location=$_POST['selloc'];
	$insQry="insert into tbl_request(request_content,location_id,user_id) values('".$content."','".$location."','".$_SESSION['uid']."')";  
	if($con->query($insQry))
	{
		echo "<div class='alert alert-success'>Request submitted successfully!</div>";
	}
	else
	{
		echo "<div class='alert alert-danger'>Failed to submit request!</div>";
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Request</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="../Assets/JQ/jQuery.js"></script>
</head>

<body>
<div class="container mt-5">
  <a href="HomePage.php" class="btn btn-primary mb-3">Home</a>
  <div class="card">
    <div class="card-header">
      <h3>Submit Request</h3>
    </div>
    <div class="card-body">
      <form id="form1" name="form1" method="post" action="">
        <div class="mb-3">
          <label for="txtarea" class="form-label">Content</label>
          <textarea name="txtarea" id="txtarea" class="form-control" rows="5" required></textarea>
        </div>
        <div class="mb-3">
          <label for="seldis" class="form-label">District</label>
          <select name="seldis" id="seldis" class="form-select" onchange="getPlace(this.value)" required>
            <option value="">-- Select --</option>
            <?php
            $selQry = "select * from tbl_district";
            $result = $con->query($selQry);
            while ($data = $result->fetch_assoc()) {
            ?>
              <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="selplace" class="form-label">Place</label>
          <select name="selplace" id="selplace" class="form-select" onchange="getLocation(this.value)" required>
            <option value="">-- Select --</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="selloc" class="form-label">Location</label>
          <select name="selloc" id="selloc" class="form-select" required>
            <option value="">-- Select --</option>
          </select>
        </div>
        <div class="text-center">
          <button type="submit" name="btnsub" id="btnsub" class="btn btn-success">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS (optional for interactivity) -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script> -->
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {
        $("#selplace").html(result);
      }
    });
  }

  function getLocation(pid) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxLocation.php?lid=" + pid,
      success: function (result) {
        $("#selloc").html(result);
      }
    });
  }
</script>
</body>
</html>
<?php
include("Foot.php");
?>
