<?php

$email = $row['acct_email'];
$account_id =$row['id'];
$accountbilling = trim($row['billing_code']);

if (isset($_POST['action']) || $_POST['action'] === 'wire_transfer'){
    
    $amount = inputValidation($_POST['amount']);
    $acct_name = inputValidation($_POST['acct_name']);
    $bank_name = inputValidation($_POST['bank_name']);
    $acct_number = inputValidation($_POST['acct_number']);
    $acct_country = inputValidation($_POST['acct_country']);
    $acct_swift = inputValidation($_POST['acct_swift']);
    $acct_routing = inputValidation($_POST['acct_routing']);
    $acct_type = inputValidation($_POST['acct_type']);
    $acct_remarks = inputValidation($_POST['acct_remarks']);



    $acct_amount = $row['acct_balance'];


    if($amount <= 0){
         toast_alert('error', 'Invalid amount entered');
        }else if($amount > $acct_amount){
            toast_alert("error","Insufficient Balance");
        }else {
            $limit_balance = $row['acct_limit'];
            $transferLimit = $row['limit_remain'];
            
            $trans_id = uniqid();
            $trans_opt = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

            $sql = "INSERT INTO temp_trans (amount,trans_id,acct_id,bank_name,acct_name_id,acct_number,acct_type,acct_country,acct_swift,acct_routing,acct_remarks,trans_otp) VALUES(:amount,:trans_id,:acct_id,:bank_name,:acct_name,:acct_number,:acct_type,:acct_country,:acct_swift,:acct_routing,:acct_remarks,:trans_otp)";
            $tranfered = $conn->prepare($sql);
            $trs = $tranfered->execute([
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

                if ($trs) {
                    $acct_otp = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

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

                        session_start();
                        $_SESSION['wire_transfer'] = $code;
                        header("Location:./pin.php");

                        }else{

                            session_start();
                            $_SESSION['wire_transfer'] = $user_id;
                            header("Location:./cot.php");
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

            if(true){
                $_SESSION['wire_transfer'] = $user_id;
                header("Location:./pin.php");
            }else{
                notify_alert('Invalid IMF Code','danger','3000','Close');
            }
        }
    }

    if(isset($_POST['submit-pin'])){
        $pin = inputValidation($_POST['pin']);
        $oldPin = inputValidation($row['acct_otp']);
        $acct_amount = inputValidation($row['acct_balance']);
        $account_id = inputValidation($_POST['account_id']);
        $amount = inputValidation($_POST['amount']);
        $bank_name = inputValidation($_POST['bank_name']);
        $acct_name = inputValidation($_POST['acct_name']);
        $acct_number = inputValidation($_POST['acct_number']);
        $acct_type = inputValidation($_POST['acct_type']);
        $acct_country = inputValidation($_POST['acct_country']);
        $acct_swift = inputValidation($_POST['acct_swift']);
        $acct_routing = inputValidation($_POST['acct_routing']);
        $acct_remarks = inputValidation($_POST['acct_remarks']);

        $limit_balance = $row['acct_limit'];
        $transferLimit = $row['limit_remain'];

        if($pin !== $oldPin){
            toast_alert('error','Incorrect OTP CODE');
        }else if($acct_amount < 0){
            toast_alert('error','Insufficient Balance');
        }else {

            $tBalance = ($transferLimit - $amount);
            $aBalance = ($acct_amount - $amount);


            $sql = "UPDATE users SET limit_remain=:limit_remain,acct_balance=:acct_balance WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'limit_remain' => $tBalance,
                'acct_balance' => $aBalance,
                'id' => $account_id
            ]);

        if (true) {
            $refrence_id = uniqid();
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

            if (true) {
                session_start();
                $_SESSION['wire_transfer'] = $refrence_id;
                header("Location:./success.php");

            } else {
                toast_alert("error", "Sorry Error Occured Contact Support");
            }

        }
    }



}


