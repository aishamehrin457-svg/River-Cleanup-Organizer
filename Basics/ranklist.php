<?php
$Fname="";
$Lname="";
$fullName="";
$gender="";
$dept="";
$m1="";
$m2="";
$m3="";
$total="";
$per="";
$grade="";
if(isset($_POST["btnsub"]))
{
	$Fname = $_POST["txtfname"];
	$Lname = $_POST["txtlname"];
	$gender= $_POST["radio"];
	$dept = $_POST["sel"];
	$m1 = $_POST["txtm1"];
	$m2 = $_POST["txtm2"];
	$m3 = $_POST["txtm3"];
	
	$fullName = $Fname.$Lname;
	$total = $m1 + $m2 + $m3;
	$per = ($total/300)*100; 
	
	
	if($per >= 90)
	{
		$grade = "A+";
		
		}
		
		else if($per <= 80) 
		{
			
			$grade = "A";
			}
			
			
			else if($per <= 70) 
		{
			
			$grade = "C";
			}
			
			else if($per <= 60) 
		{
			
			$grade = "D";
			}
			
			else if($per <= 50) 
		{
			
			$grade = "Failed";
			}
			
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="372" border="1">
    <tr>
      <td width="167">First Name</td>
      <td width="189"><label for="txtfname"></label>
      <input type="text" name="txtfname" id="txtfname" /></td>
    </tr>
    <tr>
      <td>Last Name</td>
      <td><label for="txtlname"></label>
      <input type="text" name="txtlname" id="txtlname" /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="radio" id="rbtnmale" value="Male" />Male
      <label for="rbtnmale">
        <input type="radio" name="radio" id="rbtnfemale" value="Female" />Female
      </label></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><label for="sel"></label>
        <select name="sel" id="sel">
        <option value="BCA">----SELECT----</option>
        <option value="BCA">BCA</option>
        <option value="BBA">BBA</option>
        <option value="PSYCOLOGY">PSYCOLOGY</option>
        <option value="BSC">BSC</option>
      </select></td>
    </tr>
    <tr>
      <td>M1</td>
      <td><label for="txtm1"></label>
      <input type="text" name="txtm1" id="txtm1" /></td>
    </tr>
    <tr>
      <td>M2</td>
      <td><label for="txtm2"></label>
      <input type="text" name="txtm2" id="txtm2" /></td>
    </tr>
    <tr>
      <td>M3</td>
      <td><label for="txtm3"></label>
      <input type="text" name="txtm3" id="txtm3" /></td>
    </tr>
    <tr>
      <td align="center" colspan="2"><input type="submit" name="btnsub" id="btnsub" value="Submit" /></td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo "$fullName" ?></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><?php echo "$gender" ?></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><?php echo "$dept" ?></td>
    </tr>
    <tr>
      <td>Total</td>
      <td><?php echo "$total" ?></td>
    </tr>
    <tr>
      <td>Percentage</td>
      <td><?php echo "$per" ?></td>
    </tr>
    <tr>
      <td>Grade</td>
      <td><?php echo "$grade" ?></td>
    </tr>
  </table>
</form>
</body>
</html>