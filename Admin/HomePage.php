<?php 
ob_start();
include("Head.php");

?>
<?php
include('../Assets/Connection/Connection.php');

if(isset($_GET['acid']))
{
    $delQry="UPDATE tbl_volunteer SET volunteer_status='1' WHERE volunteer_id=".$_GET['acid'];
    if($con->query($delQry))
    {
        header("location:VolunteerList.php");
    }
    else
    {
        echo "error";
    }
}


if(isset($_GET['rejid']))
{
    $delQry="UPDATE tbl_volunteer SET volunteer_status='2' WHERE volunteer_id=".$_GET['rejid'];
    if($con->query($delQry))
    {
        header("location:VolunteerList.php");
    }
    else
    {
        echo "error";
    }
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Volunteer Verification</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <a href="HomePage.php" class="btn btn-primary mt-4">Home</a>
        <h2 class="text-center my-4">Volunteer Verification</h2>

        <!-- Pending Volunteers Table -->
        <h2 class="text-center my-4">Pending List</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>SLNO</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Photo</th>
                    <th>Proof</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Criteria and Skills</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i=0;
                $selQry="SELECT * FROM tbl_volunteer vh INNER JOIN tbl_place p ON vh.place_id=p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE volunteer_status='0'";
                $result=$con->query($selQry);
                while($data=$result->fetch_assoc())
                {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['volunteer_name']?></td>
                    <td><?php echo $data['volunteer_gender']?></td>
                    <td><?php echo $data['volunteer_dob']?></td>
                    <td><?php echo $data['volunteer_email']?></td>
                    <td><?php echo $data['volunteer_contact']?></td>
                    <td><?php echo $data['volunteer_address']?></td>
                    <td><img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']?>" width="75" height="75" /></td>
                    <td><img src="../Assets/Files/Volunteer/Proof/<?php echo $data['volunteer_proof']?>" width="75" height="75" /></td>
                    <td><?php echo $data['district_name']?></td>
                    <td><?php echo $data['place_name']?></td>
                    <td><?php echo $data['volunteer_cs']?></td>
                    <td>
                        <a href="VolunteerList.php?acid=<?php echo $data['volunteer_id']?>" class="btn btn-success btn-sm">Accept</a>
                        <a href="volunteer.php?rejid=<?php echo $data['volunteer_id']?>" class="btn btn-danger btn-sm">Reject</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <!-- Accepted Volunteers Table -->
        <h2 class="text-center my-4">Accepted List</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>SLNO</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Photo</th>
                    <th>Proof</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Criteria and Skills</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i=0;
                $selQry="SELECT * FROM tbl_volunteer vh INNER JOIN tbl_place p ON vh.place_id=p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE volunteer_status='1'";
                $result=$con->query($selQry);
                while($data=$result->fetch_assoc())
                {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['volunteer_name']?></td>
                    <td><?php echo $data['volunteer_gender']?></td>
                    <td><?php echo $data['volunteer_dob']?></td>
                    <td><?php echo $data['volunteer_email']?></td>
                    <td><?php echo $data['volunteer_contact']?></td>
                    <td><?php echo $data['volunteer_address']?></td>
                    <td><img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']?>" width="75" height="75" /></td>
                    <td><img src="../Assets/Files/Volunteer/Proof/<?php echo $data['volunteer_proof']?>" width="75" height="75" /></td>
                    <td><?php echo $data['district_name']?></td>
                    <td><?php echo $data['place_name']?></td>
                    <td><?php echo $data['volunteer_cs']?></td>
                    <td><a href="VolunteerList.php?rejid=<?php echo $data['volunteer_id']?>" class="btn btn-danger btn-sm">Reject</a></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <!-- Rejected Volunteers Table -->
        <h2 class="text-center my-4">Rejected List</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>SLNO</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Photo</th>
                    <th>Proof</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Criteria and Skills</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i=0;
                $selQry="SELECT * FROM tbl_volunteer vh INNER JOIN tbl_place p ON vh.place_id=p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE volunteer_status='2'";
                $result=$con->query($selQry);
                while($data=$result->fetch_assoc())
                {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['volunteer_name']?></td>
                    <td><?php echo $data['volunteer_gender']?></td>
                    <td><?php echo $data['volunteer_dob']?></td>
                    <td><?php echo $data['volunteer_email']?></td>
                    <td><?php echo $data['volunteer_contact']?></td>
                    <td><?php echo $data['volunteer_address']?></td>
                    <td><img src="../Assets/Files/Volunteer/Photo/<?php echo $data['volunteer_photo']?>" width="75" height="75" /></td>
                    <td><img src="../Assets/Files/Volunteer/Proof/<?php echo $data['volunteer_proof']?>" width="75" height="75" /></td>
                    <td><?php echo $data['district_name']?></td>
                    <td><?php echo $data['place_name']?></td>
                    <td><?php echo $data['volunteer_cs']?></td>
                    <td><a href="VolunteerList.php?acid=<?php echo $data['volunteer_id']?>" class="btn btn-success btn-sm">Accept</a></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
  
</body>
</html>
<?php   
ob_end_flush();
include("Foot.php");
?>
