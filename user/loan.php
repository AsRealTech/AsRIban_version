<?php
$pageName = "Loan";
include_once("layouts/headerprofile.php");
$acct_id = userDetails('id');




if(isset($_POST['loan-submit'])){
    $amount = $_POST['amount'];
    $loan_remarks = $_POST['loan_remarks'];
    $reference_id = uniqid();
    
   if(empty($amount)){
       notify_alert('Amount Required','info','3000','Close');
   }elseif($amount <= 0){
        notify_alert('Invalid Amount','info','3000','Close');
    }elseif(empty($loan_remarks)){
        notify_alert('Loan Description Required !','info','3000','Close');
    }else {

        $sql2 = "INSERT INTO loan (loan_reference_id,acct_id,amount,loan_remarks) VALUES (:loan_reference_id,:acct_id,:amount,:loan_remarks)";
        $stmt = $conn->prepare($sql2);
        $stmt->execute([
            'loan_reference_id' => $reference_id,
            'acct_id' => $acct_id,
            'amount' => $amount,
            'loan_remarks' => $loan_remarks
        ]);

        if (true) {
            toast_alert('success', 'Your Loan have been submitted, Kindly wait for Approval', 'Success');
        } else {
            toast_alert('error', 'Sorry An Error occurred, Try Again !');
        }
    }
}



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
                                    <?php
                                    if($acct_stat === 'active'){
                                    ?>
                                    <h3 class="text-center">Loan/Mortages Application</h3>
                                    <form method="POST" >
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Amount</label>
                                                    <div class="input-group ">
                                                        <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><svg
                                                            xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="feather feather-dollar-sign"><line x1="12" y1="1"x2="12"y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></span>
                                                        </div>
                                                        <input type="number" class="form-control" name="amount" value="<?= $_POST['amount']?>" placeholder="Amount" aria-label="notification" aria-describedby="basic-addon1" >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Receiver (Customer Care)</label>
                                                    <div class="input-group ">
                                                        <input type="text" class="form-control" name=""  placeholder="Customer Service" aria-label="notification" aria-describedby="basic-addon1" value="" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Naration/Purpose</label>
                                                    <div class="input-group ">
                                                        <textarea class="form-control mb-4" rows="3" id="textarea-copy" placeholder="Loan Description" name="loan_remarks" ><?=$_POST['loan_remarks']?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <button class="btn btn-primary mb-2 mr-2" name="loan-submit" ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <?php
                                }else{
                                ?>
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
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php
            include_once("layouts/footer.php");
            ?>
