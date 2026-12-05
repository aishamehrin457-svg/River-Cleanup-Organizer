`<?php
include('../Assets/Connection/Connection.php');
session_start();
if (isset($_POST['btn_sub'])) {
    $email = $_POST['txtemail'];
    $password = $_POST['txtpwd'];

    $selAdmin = "select * from tbl_admin where admin_email = '".$email."' and admin_password = '".$password."'";
    $resAdmin = $con->query($selAdmin);
	
	$selVolunteerhead = "select * from tbl_volunteerhead where vh_email = '".$email."' and vh_password = '".$password."'";
    $resVolunteerhead = $con->query($selVolunteerhead);
	
	$selVolunteer = "select * from tbl_volunteer v inner join tbl_place p on p.place_id = v.place_id where volunteer_email = '$email' and volunteer_password = '$password'";
    $resVolunteer = $con->query($selVolunteer);
	
	 $selUser = "select * from tbl_user where user_email = '$email' and user_password = '$password'";
    $resUser = $con->query($selUser);

    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        header("location:../Admin/HomePage.php");
    }

    

   else if ($dataVolunteerhead = $resVolunteerhead->fetch_assoc()) 
   {
        $_SESSION['vhid'] = $dataVolunteerhead['vh_id'];
        header("location:../Volunteerhead/HomePage.php");
    }

    

   else if ($dataVolunteer = $resVolunteer->fetch_assoc()) {
        $selVolunteerOne = "select * from tbl_volunteer where volunteer_status = 0 and volunteer_id = '" . $dataVolunteer['volunteer_id'] . "'";
        $resVolunteerOne = $con->query($selVolunteerOne);

        if ($dataVolunteerOne = $resVolunteerOne->fetch_assoc()) {
            echo "<script>alert('Waiting For Approval');</script>";
        }

        $selVolunteerTwo = "select * from tbl_volunteer v inner join tbl_place p on p.place_id = v.place_id where v.volunteer_status = 1 and v.volunteer_id = '" . $dataVolunteer['volunteer_id'] . "'";
        $resVolunteerTwo = $con->query($selVolunteerTwo);

        if ($dataVolunteerTwo = $resVolunteerTwo->fetch_assoc()) {
            $_SESSION['vid'] = $dataVolunteerTwo['volunteer_id'];
            $_SESSION['vDisId'] = $dataVolunteerTwo['district_id'];
            header("location:../Volunteer/HomePage.php");
        }

        $selVolunteerThree = "select * from tbl_volunteer where volunteer_status = 2 and volunteer_id = '" . $dataVolunteer['volunteer_id'] . "'";
        $resVolunteerThree = $con->query($selVolunteerThree);

        if ($dataVolunteerThree = $resVolunteerThree->fetch_assoc()) {
            echo "<script>alert('Your request has been rejected');</script>";
        }
    }

   

   else if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser['user_id'];
        $_SESSION['uname'] = $dataUser['user_name'];
        header("location:../User/HomePage.php");
    }
    else{
        echo "<script>alert('Incorrect Password');</script>";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HI8f5M+g5fYdE3Ygihpvs6Roj2ApA2ms30m1Qm/Qd+" crossorigin="anonymous">
    <!-- Custom CSS -->
    <style>
        /* Background Image Setup */
        :root {
            --background-image: url('../Assets/Templates/Main/images/river.jpg'); /* Update with your folder image path */
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), var(--background-image) no-repeat center center fixed;
            background-size: cover;
            font-family: 'Arial', sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 600px;
            background-color: rgba(30, 30, 30, 0.6); /* Adjust transparency (0.6 is semi-transparent) */
            border: none;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.7);
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.2); /* Transparent input fields */
            border: 1px solid #555;
            color: #fff;
            font-size: 1.2rem;
            padding: 15px;
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.3);
            color: #fff;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            padding: 15px 30px;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        .text-muted {
            color: #aaa !important;
            font-size: 1rem;
        }

        .form-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #aaa;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            padding-left: 50px;
        }

        .links a {
            color: #007bff;
            text-decoration: none;
            font-size: 1.1rem;
            margin: 0 10px;
        }

        .links a:hover {
            color: white;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <form method="post" action="">
        <div class="card text-light">
            <h2 class="text-center mb-4">Welcome Back!</h2>
            <p class="text-center text-muted mb-5">Login to access your account</p>
            <!-- Email Input -->
            <div class="input-group">
                <span class="form-icon">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" class="form-control" name="txtemail" id="txtemail" placeholder="Email Address" required>
            </div>
            <!-- Password Input -->
            <div class="input-group">
                <span class="form-icon">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" class="form-control" name="txtpwd" id="txtpwd" placeholder="Password" required>
            </div>
            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" name="btn_sub" class="btn btn-primary">Login</button>
            </div>
            <!-- Links -->
            <div class="text-center mt-4 links">
                <a href="Volunteer.php">New Volunteer</a> | <a href="User.php">New User</a>
            </div>
        </div>
    </form>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+ivfE+Qv4kVSVV2INe+eFw5y4wX8+" crossorigin="anonymous"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</body>

</html>





