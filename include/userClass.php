<?php

include 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__.'/../mailer/Exception.php';
require __DIR__.'/../mailer/PHPMailer.php';
require __DIR__.'/../mailer/SMTP.php';

require_once('config.php');

$APP_NAME = WEB_NAME;
$APP_URL = WEB_URL;
$BANK_PHONE = 'VIPHONE';



class USER{

    private $conn;

    public function add_transaction($data){

        $amount = $data['amount'];

        $acct_id = $data['acct_id'];

        $image = $data['image'];

        $wallet_address = $data['wallet_address'];

        $crypto_id = $data['crypto_id'];



        $this->conn->prepare("INSERT INTO deposit (amount,user_id,image,wallet_address,crypto_id)VALUES('$amount','$acct_id','$image','$wallet_address','$crypto_id') ");



        return $this->conn->lastInsertId();

    }

}



//MESSAGE & EMAIL CONFIGURATION FOR USERS

class message{

    public function loginerrorMsg($type,$msg){

        return '<script type="text/javascript">



$(document).ready(function(){



  swal({

    type: "error",

    title: "Oops...",

    text: "Invalid Username / Password",

    padding: "2em"

  })

});



</script>';

    }



    //PASSWORD ERROR

    public function passworderrorMsg(){

        return '<script type="text/javascript">



$(document).ready(function(){



  swal({

    type: "error",

    title: "Oops...",

    text: "Invalid Username / Password",

    padding: "2em"

  })

});



</script>';

    }



    //DEPOSIT MESSAGE

    public function depositMsg(){

        return '<script type="text/javascript">

$(document).ready(function(){

     swal({

      title: "Thanks!",

      text: "Your Deposit is been Processed",

      type: "success",

      padding: "2em"

    })

});

</script>';

    }



    //EMAIL CONFIGURATION



    public function send_mail($email, $message, $subject) {

        $mail = new PHPMailer();

        //SMTP Settings (use default cpanel email account)

        $mail->isSMTP();

        
        $mail->Host = "localhost"; //
       /* 
        $mail->Host = "mail.Nordivant.com"; //
        $mail->SMTPAuth = true;

        $mail->Username = "contact@Nordivant.com"; 

        $mail->Password = 'E.Ut%^y_]O$*I^8%'; 
        $mail->SMTPSecure = "ssl"; // tls
        $mail->Port = 465;  */

        $mail->Port = 2525; // 587



        //Email Settings

        $mail->isHTML(true);

        $mail->setFrom('info@Nordivant.com','Nordivant Bank'); // Email address/ Bank bane shown to reciever

        $mail->addAddress($email);

       // $mail->AddReplyTo("info@Nordivant.com", "Nordivant Bank"); // Email address/ Bank bane shown to reciever

        $mail->Subject = $subject;

        $mail->MsgHTML($message);

        $mail->Send();



    }

}





//TITLE NAME

class pageTitle{

    public $dashboard = 'Dashboard';

    public function getDashboard(){

        return $this->dashboard;

    }

}



class emailMessage{

    public function depositMsg($currency,$amount,$crypto_name,$fullName,$trans_id,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#FFA73B' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #111111; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; letter-spacing: 4px; line-height: 48px;'>

                            <img src='./assets/settings/logo.png' width='125' height='120' style='display: block; border: 0px;' />

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName You just made a Deposit of $currency$amount in Your Account </p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Amount</td>

                                    <td bgcolor='#ffffff' align='' >$currency $amount</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Transaction ID</td>

                                    <td bgcolor='#ffffff' align='' >$trans_id</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Payment Method</td>

                                    <td bgcolor='#ffffff' align='' >$crypto_name</td>

                                </tr>



                                <tr>

                                    <td bgcolor='#ffffff' align='' >Status</td>

                                    <td bgcolor='#ffffff' align='' >Processing</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";



    }

    public function domTrans($currency, $amount, $fullName,$refrence_id,$bank_name,$acct_name,$acct_number,$trans_status,$trans_type,$created_at,$availableBalance,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

      

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName You just made a Transaction of $currency$amount from your Account </p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Amount</td>

                                    <td bgcolor='#ffffff' align='' >$currency$amount</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Transfer Method</td>

                                    <td bgcolor='#ffffff' align='' >$trans_type</td>

                                </tr>



                                <tr>

                                    <td bgcolor='#ffffff' align='' >Transaction ID</td>

                                    <td bgcolor='#ffffff' align='' >$refrence_id</td>

                                </tr>

                                

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Bank Name</td>

                                    <td bgcolor='#ffffff' align='' >$bank_name</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Account Name</td>

                                    <td bgcolor='#ffffff' align='' >$acct_name</td>

                                </tr>

                                  <tr>

                                    <td bgcolor='#ffffff' align='' >Account Number</td>

                                    <td bgcolor='#ffffff' align='' >$acct_number</td>

                                </tr>

                                 <tr>

                                    <td bgcolor='#ffffff' align='' >Date</td>

                                    <td bgcolor='#ffffff' align='' >$created_at</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Available Balance</td>

                                    <td bgcolor='#ffffff' align='' >$currency$availableBalance</td>

                                </tr>

                                 <tr>

                                    <td bgcolor='#ffffff' align='' >Transaction Status</td>

                                    <td bgcolor='#ffffff' align='' >$trans_status</td>

                                </tr>

                            </table>

                        </td>

                    </tr> 

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }

    

    

public function LoginMsg($full_name, $device, $ipAddress, $nowDate, $APP_NAME)
    {
        global $APP_URL, $BANK_PHONE;
        return "<!DOCTYPE html>

            <html>



                <head>

                    <title></title>

                    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

                    <meta name='viewport' content='width=device-width, initial-scale=1'>

                    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

                    <style type='text/css'>

                        @media screen {

                            @font-face {

                                font-family: 'Lato';

                                font-style: normal;

                                font-weight: 400;

                                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

                            }



                            @font-face {

                                font-family: 'Lato';

                                font-style: normal;

                                font-weight: 700;

                                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

                            }



                            @font-face {

                                font-family: 'Lato';

                                font-style: italic;

                                font-weight: 400;

                                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

                            }



                            @font-face {

                                font-family: 'Lato';

                                font-style: italic;

                                font-weight: 700;

                                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

                            }

                        }



                        /* CLIENT-SPECIFIC STYLES */

                        body,

                        table,

                        td,

                        a {

                            -webkit-text-size-adjust: 100%;

                            -ms-text-size-adjust: 100%;

                        }



                        table,

                        td {

                            mso-table-lspace: 0pt;

                            mso-table-rspace: 0pt;

                        }



                        img {

                            -ms-interpolation-mode: bicubic;

                        }



                        /* RESET STYLES */

                        img {

                            border: 0;

                            height: auto;

                            line-height: 100%;

                            outline: none;

                            text-decoration: none;

                        }



                        table {

                            border-collapse: collapse !important;

                        }



                        body {

                            height: 100% !important;

                            margin: 0 !important;

                            padding: 0 !important;

                            width: 100% !important;

                        }



                        /* iOS BLUE LINKS */

                        a[x-apple-data-detectors] {

                            color: inherit !important;

                            text-decoration: none !important;

                            font-size: inherit !important;

                            font-family: inherit !important;

                            font-weight: inherit !important;

                            line-height: inherit !important;

                        }



                        /* MOBILE STYLES */

                        @media screen and (max-width:600px) {

                            h1 {

                                font-size: 32px !important;

                                line-height: 32px !important;

                            }

                        }



                        /* ANDROID CENTER FIX */

                        div[style*='margin: 16px 0;'] {

                            margin: 0 !important;

                        }

                    </style>

                </head>



                <body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

                    <!-- HIDDEN PREHEADER TEXT -->

                    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

                        <!-- LOGO -->

                        <tr>

                            <td bgcolor='#FFA73B' align='center'>

                                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                                    <tr>

                                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                                    </tr>

                                </table>

                            </td>

                        </tr>

                        <tr>

                            <td bgcolor='#FFA73B' align='center' style='padding: 0px 10px 0px 10px;'>

                                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                                    <tr>

                                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #111111; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; letter-spacing: 4px; line-height: 48px;'>

                                            <h1 style='font-size: 48px; font-weight: 400; margin: 2;'>Login Notification</h1>  </td>

                                    </tr>

                                </table>

                            </td>

                        </tr>

                        <tr>

                            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                                    <tr>

                                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                                            <p style='margin: 0;'>Hello, customer </p><br>

                                            <p style='margin: 0;'>we notice you just login your account from an unautorized browser.</p><br>



                                    



                                        </td>

                                    </tr>

                                    <tr>

                                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                                <tr>

                                                    <td bgcolor='#ffffff' align='' >Device</td>

                                                    <td bgcolor='#ffffff' align='' >$device</td>

                                                </tr>

                                                

                                                <tr>

                                                    <td bgcolor='#ffffff' align='' >IP Address</td>

                                                    <td bgcolor='#ffffff' align='' >$ipAddress</td>

                                                </tr>

                                                

                                                

                                                <tr>

                                                    <td bgcolor='#ffffff' align='' >Date</td>

                                                    <td bgcolor='#ffffff' align='' >$nowDate</td>

                                                </tr>



                                            

                                            </table>

                                        </td>

                                    </tr> <!-- COPY -->

                            

                                

                                    <tr>

                                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                                            <p style='margin: 0;'>For more detailed information about any of our products or services, please refer to our website, <a href='$APP_URL'>$APP_URL</a>, or visit any of our convenient locations. You may contact us by phone at $BANK_PHONE.</p>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                                            <p style='margin: 0;'>Respectfully,<br>$APP_NAME</p>

                                        </td>

                                    </tr>

                                </table>

                            </td>

                        </tr>

                        <tr>

                            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                                    <tr>

                                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                                        </td>

                                    </tr>

                                </table>

                            </td>

                        </tr>

                        <tr>

                            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                                    <tr>

                                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                                        </td>

                                    </tr>

                                </table>

                            </td>

                        </tr>

                    </table>

                </body>



            </html>";



    }





    public function wireTransfer($currency,$amount,$crypto_name,$fullName,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName You just made a Deposit of $currency$amount in Your Account </p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Amount</td>

                                    <td bgcolor='#ffffff' align='' >$currency $amount</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Payment Method</td>

                                    <td bgcolor='#ffffff' align='' >$crypto_name</td>

                                </tr>



                                <tr>

                                    <td bgcolor='#ffffff' align='' >Status</td>

                                    <td bgcolor='#ffffff' align='' >Processing</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }

    public function debitTransaction($currency,$amount,$crypto_name,$fullName,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

     

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName You just made a Deposit of $currency$amount in Your Account </p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Amount</td>

                                    <td bgcolor='#ffffff' align='' >$currency $amount</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Payment Method</td>

                                    <td bgcolor='#ffffff' align='' >$crypto_name</td>

                                </tr>



                                <tr>

                                    <td bgcolor='#ffffff' align='' >Status</td>

                                    <td bgcolor='#ffffff' align='' >Processing</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }

    public function creditTransaction($currency,$amount,$crypto_name,$fullName,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName You just made a Deposit of $currency$amount in Your Account </p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Amount</td>

                                    <td bgcolor='#ffffff' align='' >$currency $amount</td>

                                </tr>

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Payment Method</td>

                                    <td bgcolor='#ffffff' align='' >$crypto_name</td>

                                </tr>



                                <tr>

                                    <td bgcolor='#ffffff' align='' >Status</td>

                                    <td bgcolor='#ffffff' align='' >Processing</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }

    public function pinRequest($currency,$amount,$fullName,$code,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName You just made a Transaction of $currency$amount in Your Account  Kindly make use of this CODE to complete your Transaction Thanks</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Code</td>

                                    <td bgcolor='#ffffff' align='' >$code</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }



    public function otpRequest($fullName,$code,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName Kindly use this code to complete your login Thanks</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Code</td>

                                    <td bgcolor='#ffffff' align='' >$code</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }



    public function otpRequestLogin($fullName,$code,$APP_NAME){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Dear $fullName, A login attempt has been made in your account on $APP_NAME. Use this otp to confirm :</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>

                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >

                                <tr>

                                    <td bgcolor='#ffffff' align='' >Code</td>

                                    <td bgcolor='#ffffff' align='' >$code</td>

                                </tr>

                            </table>

                        </td>

                    </tr> <!-- COPY -->

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";

    }

    public function regMsgUser($fullName,$APP_NAME,$APP_URL){

        return "<!DOCTYPE html>

<html>



<head>

    <title></title>

    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />

    <meta name='viewport' content='width=device-width, initial-scale=1'>

    <meta http-equiv='X-UA-Compatible' content='IE=edge' />

    <style type='text/css'>

        @media screen {

            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 400;

                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: normal;

                font-weight: 700;

                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 400;

                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');

            }



            @font-face {

                font-family: 'Lato';

                font-style: italic;

                font-weight: 700;

                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');

            }

        }



        /* CLIENT-SPECIFIC STYLES */

        body,

        table,

        td,

        a {

            -webkit-text-size-adjust: 100%;

            -ms-text-size-adjust: 100%;

        }



        table,

        td {

            mso-table-lspace: 0pt;

            mso-table-rspace: 0pt;

        }



        img {

            -ms-interpolation-mode: bicubic;

        }



        /* RESET STYLES */

        img {

            border: 0;

            height: auto;

            line-height: 100%;

            outline: none;

            text-decoration: none;

        }



        table {

            border-collapse: collapse !important;

        }



        body {

            height: 100% !important;

            margin: 0 !important;

            padding: 0 !important;

            width: 100% !important;

        }



        /* iOS BLUE LINKS */

        a[x-apple-data-detectors] {

            color: inherit !important;

            text-decoration: none !important;

            font-size: inherit !important;

            font-family: inherit !important;

            font-weight: inherit !important;

            line-height: inherit !important;

        }



        /* MOBILE STYLES */

        @media screen and (max-width:600px) {

            h1 {

                font-size: 32px !important;

                line-height: 32px !important;

            }

        }



        /* ANDROID CENTER FIX */

        div[style*='margin: 16px 0;'] {

            margin: 0 !important;

        }

    </style>

</head>



<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>

    <!-- HIDDEN PREHEADER TEXT -->

    <table border='0' cellpadding='0' cellspacing='0' width='100%'>

        <!-- LOGO -->

        <tr>

            <td bgcolor='#FFA73B' align='center'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>

                    </tr>

                </table>

            </td>

        </tr>

        

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Hello, $fullName </p><br>

                            <p style='margin: 0;'>Thank you so much for allowing us to help you with your recent account opening. We are committed to providing our customers with the highest level of service and the most innovative banking products possible.</p>                           

                             <p style='margin: 0;'>We are very glad you choose us as your financial institution and hope you will take advantage of our wide variety of savings, investment and loan products, all designed to meet your specific needs. </p><br>

                             

                             <p style='margin: 0;'>

                             Your account is been Processed and we will get back to you once your account is been verified 

                             </p>



                    



                        </td>

                    </tr>

                   

              

                

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>For more detailed information about any of our products or services, please refer to our website, <a href='$APP_URL'>$APP_URL</a>, or visit any of our convenient locations.</p>

                        </td>

                    </tr>

                    <tr>

                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <p style='margin: 0;'>Respectfully,<br>$APP_NAME</p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>

                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>

                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

        <tr>

            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>

                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>

                    <tr>

                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>

                           

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>";



    }





}





