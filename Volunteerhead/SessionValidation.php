<?php
session_start();
if($_SESSION['vhid']==""){
    header('location:../Guest/Login.php');
}
?>