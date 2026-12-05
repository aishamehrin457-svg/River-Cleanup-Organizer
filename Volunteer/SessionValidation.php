<?php
session_start();
if($_SESSION['vid']==""){
    header('location:../Guest/Login.php');
}
?>