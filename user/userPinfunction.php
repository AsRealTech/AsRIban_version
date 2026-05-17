<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = $row['acct_email'];
$account_id =$row['id'];
$accountbilling = trim($row['billing_code']);


if (isset($_POST['type']) && $_POST['type'] === 'wire_transfer'){
    
    $amount = inputValidation($_POST['amount']);
    $acct_name = inputValidation($_POST['acct_name']);
    $bank_name = inputValidation($_POST['bank_name']);
    $acct_number = inputValidation($_POST['acct_number']);
    $acct_country = inputValidation($_POST['acct_country']);
    $acct_swift = inputValidation($_POST['acct_swift']);
    $acct_routing = inputValidation($_POST['acct_routing']);
    $acct_type = inputValidation($_POST['acct_type']);
    $acct_remarks = inputValidation($_POST['acct_remarks']);

    // if(!preg_match('/^[0-9]+$/',$acct_number)){
    //     toast_alert('error','Invalid Account Number');
    //     exit();
    // }
    // if(!preg_match('/^[A-Z0-9]{8,11}$/',$acct_swift)){
    //     toast_alert('error','Invalid Swift Code');
    //     exit();
    // }



    $acct_amount = $row['acct_balance'];


    if($amount < 10){
         toast_alert('error', 'Invalid amount entered');
    }else if($amount > $acct_amount){
        toast_alert("error","Insufficient Balance");
    }else {
            
            $trans_id =  bin2hex(random_bytes(16));
            $trans_opt =  random_int(100000,999999);

            $sql = "INSERT INTO temp_trans (amount,trans_id,acct_id,bank_name,acct_name_id,acct_number,acct_type,acct_country,acct_swift,acct_routing,acct_remarks,trans_otp) VALUES(:amount,:trans_id,:acct_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_country,:acct_swift,:acct_routing,:acct_remarks,:trans_otp)";
            $tranfered = $conn->prepare($sql);
            $tranfered->execute([
                'amount' => $amount,
                'trans_id'=>$trans_id,
                'acct_id' => $account_id,
                'bank_name' => $bank_name,
                'acct_name' => $acct_name,
                'acct_number' => $acct_number,
                'acct_type' => $acct_type,
                'acct_country' => $acct_country,
                'acct_swift' => $acct_swift,
                'acct_routing' => $acct_routing,
                'acct_remarks' => $acct_remarks,
                'trans_otp'=>$trans_opt
            ]);

            if ($tranfered) {
                $_SESSION['temp_trans_id'] = $trans_id;
                
                $acct_otp = random_int(100000,999999);

                $sql =  "UPDATE users SET acct_otp=:acct_otp WHERE id=:id";
                $stmt = $conn->prepare($sql);
                $ff = $stmt->execute([
                'acct_otp'=>$acct_otp,
                    'id'=>$account_id
                ]);

                if ($ff) {

                    if($accountbilling === '0') {

                        $code = $acct_otp;
                        
                        $APP_NAME = $pageTitle;

                        // $number = $resultCode['acct_phone'];
                        
                        $messageText = "Dear ".$resultCode['firstname']. " You just made a Transaction of ".$currency."".$amount." in Your ".$APP_NAME." Account  Kindly make use of this ".$code."  to complete your Transaction Thanks ";
                        
                        // $sendSms->sendSmsCode($number,$messageText);
                    
                        $message = $sendMail->pinRequest($currency, $amount, $fullName, $code, $APP_NAME);
                        $subject = "[OTP CODE] - $APP_NAME";
                        
                        $mgsnt = $email_message->send_mail($email, $message, $subject);

                    
                        $_SESSION['wire_transfer'] = $code;
                        header("Location:./pin.php");
                        exit();
                    }else{

                        $_SESSION['wire_transfer'] = $user_id;
                        header("Location:./cot.php");
                        exit();
                    }
                }
            }

        }
        

    }



    if (isset($_POST['cot_submit'])){
        $cotCode = trim($_POST['cot_code']);
        $acct_cot = trim($row['acct_cot']);

        if($cotCode === $acct_cot){
            $_SESSION['wire_transfer'] = $user_id;
            header("Location:./tax.php");
            exit();
        }else{
            notify_alert('Invalid COT Code','danger','3000','Close');
        }
    }

    if (isset($_POST['tax_submit'])){
        $taxCode = trim($_POST['tax_code']);
        $acct_tax = trim($row['acct_tax']);

        if($taxCode === $acct_tax){
            $_SESSION['wire_transfer'] = $user_id;
            header("Location:./imf-code.php");
            exit();
        }else{
            notify_alert('Invalid TAX Code','danger','3000','Close');
        }
    }


    if (isset($_POST['imf_submit'])){
        $imf_code = trim($_POST['imf_code']);
        $imf = trim($row['acct_imf']);
        $amount = $temp_trans['amount'];

        if($imf_code === $imf){
            $sql3 = "SELECT * FROM users WHERE id=:id";
            $stmt = $conn->prepare($sql3);
            $stmt->execute([
                'id' => $account_id
            ]);
            $resultCode = $stmt->fetch(PDO::FETCH_ASSOC);
            $code = $resultCode['acct_otp'];
            
            // $number = $resultCode['acct_phone'];
            $message = "Dear ".$resultCode['firstname']. " Your verification code is ". $code;
                            
            // $data = twilioController::sendSmsCode($number,$message);

            $APP_NAME = $pageTitle;
            $message = $sendMail->pinRequest($currency, $amount, $fullName, $code, $APP_NAME);
            $subject = "[OTP CODE] - $APP_NAME";
            $email_message->send_mail($email, $message, $subject);

            $_SESSION['wire_transfer'] = $user_id;
            header("Location:./pin.php");
            exit();
        }else{
            notify_alert('Invalid IMF Code','danger','3000','Close');
        }
    }

    if(isset($_POST['submit-pin'])){
        $pin = inputValidation($_POST['pin']);
        $oldPin = inputValidation($row['acct_otp']);
        $acct_amount = inputValidation($row['acct_balance']);
        $account_id = inputValidation($_POST['account_id']);

        $trans_id = $_SESSION['temp_trans_id'];

        $sql = "SELECT * FROM temp_trans WHERE trans_id=:trans_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'trans_id' => $trans_id
        ]);

        $temp_trans = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$temp_trans){
            toast_alert('error','Transaction not found');
            exit();
        }

        $amount = $temp_trans['amount'];
        $bank_name = $temp_trans['bank_name'];
        $acct_name = $temp_trans['acct_name_id'];
        $acct_number = $temp_trans['acct_number'];
        $acct_type = $temp_trans['acct_type'];
        $acct_country = $temp_trans['acct_country'];
        $acct_swift = $temp_trans['acct_swift'];
        $acct_routing = $temp_trans['acct_routing'];
        $acct_remarks = $temp_trans['acct_remarks'];


        if($pin !== $oldPin){
            toast_alert('error','Incorrect OTP CODE');
        }else if($amount > $acct_amount){
            toast_alert('error','Insufficient Balance');
        }else {

        try{


            // $tBalance = ($transferLimit - $amount);
            $aBalance = ($acct_amount - $amount);

            $conn->beginTransaction();

            $sql = "UPDATE users SET acct_balance=:acct_balance WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'acct_balance' => $aBalance,
                'id' => $account_id
            ]);

        if ($stmt) {

            $refrence_id =  bin2hex(random_bytes(16));
            $sql = "INSERT INTO wire_transfer (amount,acct_id,refrence_id,bank_name,acct_name,acct_number,acct_type,acct_country,acct_swift,acct_routing,acct_remarks) VALUES(:amount,:acct_id,:refrence_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_country,:acct_swift,:acct_routing,:acct_remarks)";
            $tranfered = $conn->prepare($sql);
            $tranfered->execute([
                'amount' => $amount,
                'acct_id' => $account_id,
                'refrence_id'=>$refrence_id,
                'bank_name' => $bank_name,
                'acct_name' => $acct_name,
                'acct_number' => $acct_number,
                'acct_type' => $acct_type,
                'acct_country' => $acct_country,
                'acct_swift' => $acct_swift,
                'acct_routing' => $acct_routing,
                'acct_remarks' => $acct_remarks
            ]);

            $conn->commit();

            if ($tranfered) {
           
                $_SESSION['wire_transfer'] = $refrence_id;
                // $_SESSION['wire-transfer'] = $refrence_id;
                header("Location:./success.php");
                exit();
            } else {
                toast_alert("error", "Sorry Error Occured Contact Support");
            }

        }


        }catch(Exception $e){
            $conn->rollBack();
            toast_alert('error','Transfer Failed');
        }


    }



}





if(isset($_POST['domestic-transfer'])){

    $amount = htmlspecialchars($_POST['amount'] ?? '');
    $acct_name = htmlspecialchars($_POST['acct_name'] ?? '');
    $bank_name = htmlspecialchars($_POST['bank_name'] ?? '');
    $acct_number = htmlspecialchars($_POST['acct_number'] ?? '');
    $acct_type = htmlspecialchars($_POST['acct_type'] ?? '');
    $acct_remarks = htmlspecialchars($_POST['acct_remarks'] ?? '');

    $acct_amount = $row['acct_balance'];
    $account_id =$row['id'];

    if($acct_stat === 'hold' ){
        toast_alert("error","Account on Hold Contact Support");
    }elseif($amount > $acct_amount){
        toast_alert("error","Insufficient Balance!");
    }else {
        $trans_id =  bin2hex(random_bytes(16));
        $trans_opt = random_int(100000,999999);
        $trans_type = "domestic transfer";

        if(!preg_match('/^[0-9]+$/',$acct_number)){
            toast_alert('error','Invalid Account Number');
            exit();
        }



        $sql = "INSERT INTO temp_trans (amount,trans_id,acct_id,bank_name,acct_name_id,acct_number,acct_type,acct_remarks,trans_otp,trans_type) VALUES(:amount,:trans_id,:acct_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_remarks,:trans_otp,:trans_type )";
        $tranfered = $conn->prepare($sql);
        $tranfered->execute([
            'amount' => $amount,
            'trans_id' => $trans_id,
            'acct_id' => $account_id,
            'bank_name' => $bank_name,
            'acct_name' => $acct_name,
            'acct_number' => $acct_number,
            'acct_type' => $acct_type,
            'acct_remarks' => $acct_remarks,
            'trans_otp' => $trans_opt,
            'trans_type' =>$trans_type
        ]);

        // if (true) {
//            $TRANS = uniqid('w', true);
            $trans_id = mt_rand(100000, 999999);
            $trans_opt = random_int(100000,999999);

            $sql = "UPDATE users SET acct_otp=:acct_otp WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $updated = $stmt->execute([
                'acct_otp' => $trans_opt,
                'id' => $account_id
            ]);

            if ($updated) {
                $sql = "SELECT * FROM users WHERE id=:id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    'id' => $account_id
                ]);

                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                $code = $result['acct_otp'];
                
                $number = $result['acct_phone'];
                 $message = "Dear ".$result['firstname']. "Your verify code is ". $code;
                        
                //  $data = twilioController::sendSmsCode($number,$message);

                $APP_NAME = $pageTitle;
                $message = $sendMail->pinRequest($currency, $amount, $fullName, $code, $APP_NAME);
                $subject = "[OTP CODE] - $APP_NAME";
                $email_message->send_mail($email, $message, $subject);

            }

            if ($updated) {
              
                $_SESSION['dom-transfer'] = $code;
                header("Location:./pin.php");
                exit();
            }
            

        // }
    }
}

