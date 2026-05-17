<?php
session_start();
include_once(dirname( __DIR__) . "/layout/header.php");
require_once(dirname( __DIR__) . "/include/userClass.php");
require_once(dirname( __DIR__) . "/include/loginFunction.php");


if($_SESSION['acct_no']){
    header("Location:" . WEB_URL . "/user/dashboard.php");
}

  
 if(isset($_POST["sub"]))  
 {  
      $_SESSION["name"] = $_POST["name"];  
      $_SESSION['last_login_timestamp'] = time();  
      header("location:index.php");       
 }



if(isset($_POST['login'])  || $_SERVER['REQUEST_METHOD'] == 'POST'){
    $acct_no = inputValidation($_POST['acct_no']);
    $acct_password = inputValidation($_POST['acct_password']);



    $log = "SELECT * FROM users WHERE acct_email =:acct_no";
    $stmt = $conn->prepare($log);
    $stmt->execute([
        'acct_no'=>$acct_no
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $toast_alert;
    if($stmt->rowCount() === 0){
        // toast_alert("error","Invalid login details");
        // notify_alert('Invalid login details','danger','2000','Close');
        $toast_alert = "Invalid login details";

    }else{
        $validPassword = password_verify($acct_password, $user['acct_password']);

        if ($validPassword === false){
            // notify_alert('Invalid login details','danger','2000','Close');

            $toast_alert = "Invalid login details";
        }else{

            if($user['acct_status'] === 'pending'){
                // notify_alert('Account is not Active, Kindly contact support to activate your account','danger','3000','close');
                $toast_alert = "Account is not Active, Kindly contact support to activate your account";
                
            }else {

                $acct_otp = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

                $sql = "UPDATE users SET acct_otp=:acct_otp WHERE acct_email=:acct_no";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    'acct_otp' => $acct_otp,
                    'acct_no' => $acct_no
                ]);
                
                //IP LOGIN DETAILS
            
            $device = $_SERVER['HTTP_USER_AGENT'];
            $ipAddress = $_SERVER['REMOTE_ADDR'];
            $nowDate = date('Y-m-d H:i:s');
            $user_id = $user['id'];
          
            
            $stmt = $conn->prepare("INSERT INTO audit_logs (user_id,device,ipAddress,datenow) VALUES(:user_id,:device,:ipAddress,:datenow)");
            $stmt->execute([
                'user_id'=>$user_id,
                'device'=>$device,
                'ipAddress'=>$ipAddress,
                'datenow'=>$nowDate
                ]);

                if (true) {

                    $sql = "SELECT * FROM users WHERE acct_email=:acct_no";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        'acct_no' => $acct_no
                    ]);
                    $resultCode = $stmt->fetch(PDO::FETCH_ASSOC);
                    $code = $resultCode['acct_otp'];

                    // $APP_NAME = $pageTitle;
                    // $email = $resultCode['acct_email'];
                    // $fullName = $resultCode['firstname'] . " " . $resultCode['lastname'];

                    // $message = $sendMail->otpRequestLogin($fullName, $code, $APP_NAME);
                    // $subject = "[OTP CODE] - $APP_NAME";
                    // $email_message->send_mail($email, $message, $subject);
                   
                    if ($code) {
                        
                        $full_name = $user['firstname']. " ". $user['lastname'];
                        // $APP_URL = APP_URL;
                        $user_email = $user['acct_email'];
               
                        $message = $sendMail->LoginMsg($full_name, $device, $ipAddress, $nowDate, $APP_NAME);
                        
                        if($message){

                            $subject = "Login Notification". "-". $APP_NAME;
                            $email_message->send_mail($user_email, $message, $subject);
                        }
          
                    } 
                    
                    //  if (true) {
                     
                        $_SESSION['login'] =  $resultCode['acct_no'];
                          // $user['acct_no']; $resultCode['acct_otp']
                         header("Location:" . WEB_URL . "/auth/pin.php", true, 301);
                         exit;
                      
                    // }
                }
            }

        }
    }


}
?>

<div class="form-container outer" style="background-image: url(<?=WEB_URL;?>/public/images/bg-55.jpg);background-position: center;">
    <div class="form-form">
        <div class="form-form-wrap">
            <div class="form-container">
                <div class="form-content" style="background-color: rgba(255, 255, 255, .82);">
                            <div class="d-flex"><a href="/" class="btn btn-sm btn-default mb-2"> back to mainpage</a></div>

                    <h1 class="text-upper">ACCOUNT LOGIN</h1>
                  <center> <div id="google_translate_element" style="overflow: hidden;height:28px;border-radius: 0px;"></div></center>
                <small class="text-success"><i>  <?php if(isset($_GET["suc"])){echo $_GET["suc"];unset($_GET["suc"]);} ?></i></small>
                    <p class="">Log in to your account to continue.</p>
                    <?php if (!empty($toast_alert)): ?>
                        <div class="text-center text-info"><?= htmlspecialchars($toast_alert) ?></div>
                        <?php unset($toast_alert); ?>
                    <?php endif; ?>
                    

                 <!--   <img src="./assets/settings/<?=$page['image']?>" class="navbar-logo" alt="logo" width="20%"> -->

                    <form class="text-left" method="POST">
                        <div class="form">

                            <div id="username-field" class="field-wrapper input">
                                <label for="username">Account E-mail</label>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <input id="username" name="acct_no" type="email" class="form-control" placeholder="Email">
                            </div>

                            <div id="password-field" class="field-wrapper input mb-2">
                                <div class="d-flex justify-content-between">
                                    <label for="password">PASSWORD</label>
                                    <a href="/signup" class="forgot-pass-link d-none">Create New Account</a>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <input id="password" name="acct_password" type="password" class="form-control" placeholder="Password">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </div>
                            <div class="d-sm-flex justify-content-between">
                                <div class="field-wrapper">
                                    <button type="submit" class="btn btn-primary" name="login" value="">Log In</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php

include_once( dirname(__DIR__) . "/layout/footer.php");

?>

