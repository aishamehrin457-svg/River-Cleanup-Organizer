<?php
include('../Assets/Connection/Connection.php');
if (isset($_POST['btnsub'])) {
  $name = $_POST['txtname'];
  $email = $_POST['txtemail'];
  $contact = $_POST['txtcontact'];
  $address = $_POST['txtadr'];
  $password = $_POST['txtpwd'];

  $photo = $_FILES['flepho']['name'];
  $tempPhoto = $_FILES['flepho']['tmp_name'];
  move_uploaded_file($tempPhoto, "../Assets/Files/Volunteer/Photo/" . $photo);

  $proof = $_FILES['fleproo']['name'];
  $tempProof = $_FILES['fleproo']['tmp_name'];
  move_uploaded_file($tempProof, "../Assets/Files/Volunteer/Proof/" . $proof);



  $gender = $_POST['radio'];
  $date_of_birth = $_POST['txtdate'];
  $place = $_POST['sel_place'];
  $cs=$_POST['txtcri'];
  $sel = "select * from tbl_volunteer where volunteer_email='$email'";
  $resOne = $con->query(query: $sel);
  if ($dataOne = $resOne->fetch_assoc()) {
    ?>
    <script>
      alert("Email Already Exist");			
    </script>
    <?php
  } else {
    $newpwd = $_POST['txtpwd'];
    $repwd = $_POST['txtconf'];
    if ($newpwd != $repwd) {
      ?>
      <<script> alert("Not same password");</script>
        <?php
    } else {
      $insQry = "insert into tbl_volunteer(volunteer_name,volunteer_email,volunteer_contact,volunteer_address,volunteer_password,volunteer_photo,volunteer_proof,volunteer_gender,volunteer_dob,place_id,volunteer_cs) values('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $password . "','" . $photo . "','" . $proof . "','" . $gender . "','" . $date_of_birth . "','" . $place . "','".$cs."')";
      if ($con->query($insQry)) {
        echo "Inserted";
      } else {
        echo "error";
      }
    }
  }

}
?>

  <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
  <html xmlns="http://www.w3.org/1999/xhtml">

  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Volunteer Registration</title>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            max-width: 500px;
            margin: 20px auto;
            border-collapse: collapse;
            border-radius: 10px; /* Rounded corners */
            overflow: hidden; /* Ensures corners are rounded */
            background-color: #1e1e1e;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #444;
        }
        th {
            background-color: #2a2a2a;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            background-color: #333;
            color: #fff;
            border: 1px solid #555;
            border-radius: 5px; /* Rounded corners for inputs */
            padding: 8px;
            width: 95%; /* Adjust width to fit the table */
        }
        input[type="submit"],
        input[type="reset"] {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px; /* Rounded corners for buttons */
            padding: 10px 15px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover,
        input[type="reset"]:hover {
            background-color: #0056b3;
        }
        input[type="radio"] {
            margin: 0 5px;
        }
        td {
    text-align: center; /* Center text in table cells */
}

    </style>
  </head>

  <body>
  <a href="../index.php">Home</a>
    <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
      <table width="200" border="1">
        <tr>
          <td>Name</td>
          <td><label for="txtname"></label>
            <input required type="text" name="txtname"
              title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
              pattern="^[A-Z]+[a-zA-Z ]*$" id="txtname" />
          </td>
        </tr>
        <tr>
          <td>Email</td>
          <td><label for="txtemail"></label>
            <input type="email" required name="txtemail" id="txtemail" />
          </td>
        </tr>
        <tr>
          <td>Contact</td>
          <td><label for="txtcontact"></label>
            <input type="text" required name="txtcontact" pattern="[7-9]{1}[0-9]{9}"
              title="Phone number with 7-9 and remaing 9 digit with 0-9" id="txtcontact" />
          </td>
        </tr>
        <tr>
            <td>Address</td>
            <td>
                <textarea name="txtadr" required cols="22" rows="2" id="txtadr"></textarea>
            </td>
        </tr>
        <tr>
          <td>Password</td>
          <td><label for="txtpwd"></label>
            <input type="password" required name="txtpwd" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
              title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
              required name="txt_pass" id="txtpwd" />
          </td>
        </tr>
        <tr>
          <td>Confirm Password</td>
          <td><label for="txtconf"></label>
            <input type="password" required name="txtconf" id="txtconf" />
          </td>
        </tr>
        <tr>
          <td>Photo</td>
          <td><label for="flepho"></label>
            <input type="file" required name="flepho" id="flepho" />
          </td>
        </tr>
        <tr>
          <td>Proof</td>
          <td><label for="fleproo"></label>
            <input type="file" required name="fleproo" id="fleproo" />
          </td>
        </tr>
        <tr>
          <td>Gender</td>
          <td><input type="radio" required name="radio" id="btngen" value="Male" /> Male
            <label for="btngen">
              <input type="radio" name="radio" id="btngen2" value="Female" /> Female
              <input type="radio" name="radio" id="btngen3" value="Others" /> Others
            </label>
          </td>
        </tr>
        <tr>
          <td>Date of Birth</td>
          <td><label for="txtdate"></label>
            <input type="date" required name="txtdate" id="txtdate" />
          </td>
        </tr>
        <tr>
          <td>District</td>
          <td height="59"><label for="txtdis"></label>
            <label for="seldis"></label>
            <select name="seldis" required id="seldis" onChange="getPlace(this.value)">
              <option>--Select--</option>
              <?php
              $i = 0;
              $selQry = "select * from tbl_district";
              $result = $con->query($selQry);
              while ($data = $result->fetch_assoc()) {
                $i++

                  ?>
                <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
                <?php
              }
              ?>
            </select>
          </td>
        </tr>
        <tr>
          <td>Place</td>
          <td><label for="txtplace"></label>
            <select name="sel_place" required id="sel_place">
              <option>----Select----</option>
            </select>
          </td>
        </tr>
        <tr>
            <td>Criteria and Skills</td>
            <td>
                <textarea name="txtcri" required cols="22" rows="2" id="txtcri">(Eg-Criteria: above age 18,Skills:swimming)</textarea>
            </td>
        </tr>
        <tr>
          <td colspan="2" align="center"><input type="submit" name="btnsub" id="btnsub" value="Submit" />
            <input type="reset" name="btncancel" id="btncancel" value="cancel" />
          </td>
        </tr>
      </table>
    </form>
  </body>
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getPlace(did) {
      $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function (result) {

          $("#sel_place").html(result);
        }
      });
    }

  </script>

  </html>