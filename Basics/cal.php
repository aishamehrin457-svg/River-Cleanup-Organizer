<?php
$result='';
if(isset($_POST["btnadd"]))
{
	$number1 = $_POST["txtno1"];
	$number2 = $_POST["txtno2"];
	
	$result = $number1 + $number2;
	
}


if(isset($_POST["btnsub"]))
{
	$number1 = $_POST["txtno1"];
	$number2 = $_POST["txtno2"];
	
	$result = $number1 - $number2;
	
}

if(isset($_POST["btnmul"]))
{
	$number1 = $_POST["txtno1"];
	$number2 = $_POST["txtno2"];
	$result = $number1 * $number2;
}

if(isset($_POST["btndiv"]))
{
	$number1 =$_POST["txtno1"];
	$number2 =$_POST["txtno2"];
	$result =$number1 / $number2;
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
  <table width="200" border="1">
    <tr>
      <td>No1</td>
      <td><label for="txtno1"></label>
      <input type="text" name="txtno1" id="txtno1" /></td>
    </tr>
    <tr>
      <td>No2</td>
      <td><label for="txtno2"></label>
      <input type="text" name="txtno2" id="txtno2" /></td>
    </tr>
    <tr>
      <td align="center" colspan="2">
      <input type="submit" name="btnadd" id="btnadd" value="+" />
      <input type="submit" name="btnsub" id="btnsub" value="-" />
      <input type="submit" name="btnmul" id="btnmul" value="*" />
      <input type="submit" name="btndiv" id="btndiv" value="/" />
      </td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result?></td>
    </tr>
  </table>
</form>
</body>
</html>