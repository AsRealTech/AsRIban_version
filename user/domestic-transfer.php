<?php
$pageName = "Domestic Transfer";
include_once("layouts/headerprofile.php");
require_once("./userPinfunction.php");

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
                                    <h3 class="text-center">Domestic Transfer</h3>
                                    <form method="POST"  enctype="multipart/form-data">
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
                                                        <input  type="number" min="1" step="0.01" class="form-control" name="amount" value="<?= $_POST['amount']?>" placeholder="Amount" aria-label="notification" aria-describedby="basic-addon1" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Beneficiary Account Name</label>
                                                    <div class="input-group ">
                                                        <input type="text" class="form-control" name="acct_name"  placeholder="Beneficiary Account Name" aria-label="notification" aria-describedby="basic-addon1" value="<?= $_POST['acct_name']?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Bank Name</label>
                                                    <div class="input-group ">
                                                        <input type="text" class="form-control" name="bank_name"  placeholder="Bank Name" value="<?= $_POST['bank_name']?>" aria-label="notification" aria-describedby="basic-addon1" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Beneficiary Account No</label>
                                                    <div class="input-group ">
                                                        <input type="number" class="form-control" name="acct_number"  placeholder="Beneficiary Account Name" aria-label="notification" aria-describedby="basic-addon1" value="<?= $_POST['acct_number']?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="row">
                                            <div class="col-md-6">

                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Select Account Type</label>
                                                    <div class="input-group">
                                                        <select name="acct_type" class='selectpicker' data-width='100%' required>
                                                            <option value="">Select Account Type</option>
                                                            <option value="Savings">Savings Account</option>
                                                            <option value="Current">Current Account</option>
                                                            <option value="Checking">Checking Account</option>
                                                            <option value="Fixed Deposit">Fixed Deposit</option>
                                                            <option value="Non Resident">Non Resident Account</option>
                                                            <option value="Online Banking">Online Banking</option>
                                                            <option value="Domicilary Account">Domicilary Account</option>
                                                            <option value="Joint Account">Joint Account</option>                                                        </select>

                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-4 mt-4">
                                                    <label for="">Naration/Purpose</label>
                                                    <div class="input-group ">
                                                        <textarea class="form-control mb-4" rows="3" id="textarea-copy" placeholder="Fund Description" name="acct_remarks"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <button class="btn btn-primary mb-2 mr-2" name="domestic-transfer" ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> Transfer</button>
                                            </div>
                                        </div>
                                    </form>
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
      Your account is suspended for violating our community guidelines. We previously sent you an email explaining “why” and how to appeal. If you have questions, <a href="mailto:contact@nordivant.com">get in touch with us</a>.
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
            </div>

            <?php
            include_once("layouts/footer.php");
            ?>
