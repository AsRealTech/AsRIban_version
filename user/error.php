<?php
$pageName = "404";
include("../include/vendor/autoload.php");
include_once("layouts/header.php");


//$email = $row['acct_email'];
//
//if(isset($_POST['deposit'])) {
//    $amount = $_POST['amount'];
//    $crypto_name = $_POST['crypto_name'];
//    $wallet_address = $_POST['wallet_address'];
//    $acct_id = userDetails('id');
//
//    if (isset($_FILES['image'])) {
//        $file = $_FILES['image'];
//        $name = $file['name'];
//
//        $path = pathinfo($name, PATHINFO_EXTENSION);
//
//        $allowed = array('jpg', 'png', 'jpeg');
//
//
//        $folder = "../assets/deposit/";
//        $n = time() . $name;
//
//        $destination = $folder . $n;
//    }
//    if (move_uploaded_file($file['tmp_name'], $destination)) {
//        if($acct_stat === 'hold'){
//            toast_alert('error','Account on Hold Contact Support for more info');
//        }elseif($amount < 0){
//            toast_alert('error','Invalid amount entered');
//        }elseif($amount < $trans_limit_min){
//            toast_alert('error','Amount Less than Deposit Limit');
//        }elseif($amount > $trans_limit_max){
//            toast_alert('error','Amount greater than than Deposit Limit');
//        }else {
//            $reference_id = uniqid();
//            $deposited = "INSERT INTO deposit (amount,user_id,wallet_address,crypto_id,image,refrence_id)VALUES(:amount,:user_id,:wallet_address,:crypto_id,:image,:refrence_id)";
//            $stmt = $conn->prepare($deposited);
//
//            $stmt->execute([
//                'amount' => $amount,
//                'user_id' => $acct_id,
//                'wallet_address' => $wallet_address,
//                'crypto_id' => $crypto_name,
//                'image' => $n,
//                'refrence_id'=>$reference_id
//
//            ]);
//            if(true) {
//                $sql = "SELECT d.*, c.crypto_name FROM deposit d INNER JOIN crypto_currency c ON d.crypto_id = c.id WHERE d.user_id =:acct_id ORDER BY d.d_id DESC LIMIT 1";
//                $stmt = $conn->prepare($sql);
//                $stmt->execute([
//                    'acct_id'=>$acct_id
//                ]);
//
//                $result = $stmt->fetch(PDO::FETCH_ASSOC);
//                $trans_id = $result['refrence_id'];
//                $crypto_name = $result['crypto_name'];
//
//
//                $APP_NAME = $pageTitle;
//                $message = $sendMail->depositMsg($currency, $amount, $crypto_name, $fullName,$trans_id, $APP_NAME);
//                $subject = "[DEPOSIT] - $APP_NAME";
//                $email_message->send_mail($email, $message, $subject);
//
//                if (true) {
//                    toast_alert("success", "Your Deposit is been on Process", "Thanks!");
//
//                } else {
//                    toast_alert("error", "Sorry Something Went Wrong !");
//                }
//            }
//        }
//
//
//    }
//}

?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">
            <div class="col-md-8 offset-md-2">
                <div class="card component-card">
                    <div class="card-body">
                        <div class="user-profile">

                                
                                    <div class="row">
                                        <div class="col-md-12">
                                            <style>
   /* html, body {
      margin: 0;
      padding: 0;
      height: 100%;
    } */
    body {
      /* Semi-transparent overlay */
      background: rgba(0, 0, 0, 0.5);
      /* Flex container to push card to bottom */
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      font-family: sans-serif;
    }
    .card {
    
      margin-top: 50%;
      background: #fff;
      /* Full width on mobile */
      width: 100%;
      /* Internal padding */
      padding: 6px;
      /* Round top corners: top-left and top-right */
      border-radius: 20px;
      /* Slight shadow for depth */
      box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
    }
    .card h1 {
      font-size: 30px;
      font-weight: bold;
      margin: 0 0 10px 0;
    }
    .card p {
      font-size: 16px;
      line-height: 1.5;
      margin: 0 0 20px 0;
    }
    .card a {
      color: #007BFF;
      text-decoration: none;
    }
    .card button {
      width: 100%;
      padding: 15px;
      font-size: 16px;
      color: white;
      background-color: #f44336; /* Red button */
      border: none;
      border-radius: 8px;
    }
  </style>


  <div class="cad">
    <h1>Your account has been suspended</h1>
    <p>
      Your account is suspended for violating our community guidelines. We previously sent you an email explaining “why” and how to appeal. If you have questions, <a href="mailto:zenithiqwave@gmail.com">get in touch with us</a>.
    </p>
    <button><a href="dashboard.php"> Got it!</a></button>
  </div>
                                            
                                        </div>
                                    </div>
                                    
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>


<?php
include_once('layouts/footer.php')
?>
