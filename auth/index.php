<?php
session_start();
require_once(dirname( __DIR__) . "/include/loginFunction.php");

if(@$_SESSION['acct_no']){
    header("Location: ". WEB_URL ."/user/dashboard.php");
}

if(@!$_SESSION['acct_no']){
    header("Location: ". WEB_URL ."/auth/login.php");
}

  
      if(isset($_SESSION["name"]))  
      {  
           if((time() - $_SESSION['last_login_timestamp']) > 60) // 900 = 15 * 60  
           {  
               header("Location: ". WEB_URL ."/auth/logout.php");
           }  
           else  
           {  
                $_SESSION['last_login_timestamp'] = time();  
                echo "<h1 align='center'>".$_SESSION["name"]."</h1>";  
                echo '<h1 align="center">'.$_SESSION['last_login_timestamp'].'</h1>';  
                echo "<p align='center'><a href='" . WEB_URL . "/auth/logout.php'>Logout</a></p>";  
           }  
      }  
      else  
      {  
    header("Location: ". WEB_URL ."/auth/login.php");
      }  