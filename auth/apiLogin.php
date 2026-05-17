<?php
session_start();
ob_start();
require_once (dirname( __DIR__) . '/auth/session.php');
require_once(dirname( __DIR__) . "/include/userClass.php");
require_once(dirname( __DIR__) . "/include/loginFunction.php");

header('Content-Type: application/json');

$sql = "SELECT * FROM settings WHERE id ='1'";
$stmt = $conn->prepare($sql);
$stmt->execute();

$page = $stmt->fetch(PDO::FETCH_ASSOC);

$title = $page['url_name'];

$pageTitle = $title;
$BANK_PHONE = $page['url_tel'];

$title = new pageTitle();
$email_message = new message();
$sendMail = new emailMessage();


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
    if(empty($_POST['acct_no']) || empty($_POST['acct_password'])){
        echo json_encode(['status'=>'error','message'=>"All fields are required"]);
        exit;
        }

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
        echo json_encode(["status" => "error", "message" => "Invalid login details"]);
        exit;

    }else{
        $validPassword = password_verify($acct_password, $user['acct_password']);

        if ($validPassword === false){
           echo json_encode(["status"=>"error", "message"=>"Invalid login details"]);
           exit;
           }else{
               
               if($user['acct_status'] === 'pending'){
                  echo json_encode(["status"=>"error", "message"=> "Account is not Active, Kindly contact support to activate your account"]);
                  exit;
                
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
                    
                     
                   $_SESSION['login'] =  $resultCode['acct_no'];
                    echo json_encode(["status"=>"success", "message" => "Login successful"]);
                    exit;
                }
            }

        }
    }


}
?>
