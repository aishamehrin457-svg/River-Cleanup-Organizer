<?php
$largest='';
$smallest='';
if(isset($_POST["btnfind"]))
{  
   $number1 =$_POST["txtNo1"];
   $number2 =$_POST["txtNo2"];
   $number3 =$_POST["txtNo3"];
   
   
	if($number1>$number2)
	{
		if($number1 > $number3)
		{
			
			$largest = $number1;
		}
		else
		{
			$largest = $number3;
		}
	}
	else
	{
		
		if($number2 > $number3){
		
			$largest = $number2;
		}
		
		else
		{
			$largest = $number3;
			
			}
	}
  
   if($number1 < $number2)
	{
		if($number1 < $number3)
		{
			
			$smallest = $number1;
		}
		else
		{
			$smallest = $number3;
		}
	}
	else
	{
		
		if($number2 < $number3){
		
			$smallest = $number2;
		}
		
		else
		{
			$smallest = $number3;
			
			}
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
  <table width="200" border="1">
    <tr>
      <td>No1</td>
      <td><label for="txtNo1"></label>
      <input type="text" name="txtNo1" id="txtNo1" /></td>
    </tr>
    <tr>
      <td>No2</td>
      <td><label for="txtNo2"></label>
      <input type="text" name="txtNo2" id="txtNo2" /></td>
    </tr>
    <tr>
      <td>No3</td>
      <td><label for="txtNo3"></label>
      <input type="text" name="txtNo3" id="txtNo3" /></td>
    </tr>
    <tr>
      <td align="center" colspan="2"><input type="submit" name="btnfind" id="btnfind" value="Find" /></td>
    </tr>
    <tr>
      <td>Largest</td>
      <td><?php echo $largest ?></td>
    </tr>
    <tr>
      <td>Smallest</td>
      <td><?php echo $smallest ?></td>
    </tr>
  </table>
</form>
</body>
</html>
