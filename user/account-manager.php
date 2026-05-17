<?php
//session_start();
$pageName = "Account Manager";
include_once("layouts/headerprofile.php");
//require_once("../include/config.php");
//require_once("../include/userFunction.php");
//require_once('../include/userClass.php');
$acct_id = userDetails('id');



if (!$_SESSION['acct_no']) {
    header("location:../login.php");
    die;
}

$mgr = accountManager();




?>

<!--  BEGIN CONTENT AREA  -->
<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div class="account-settings-container layout-top-spacing">

            <div class="account-content">
                <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                            <form id="general-info" class="section general-info">

                                <div class="info">
                                    <h6 class="">Personal Account Manager</h6>
                                    <div class="row">
                                        <div class="col-lg-11 mx-auto">
                                            <div class="row">
                                                <div class="col-xl-2 col-lg-12 col-md-4 text-center">
                                                    <div class="uplod mt-4 pr-md-4">
                                                       <center>
                                                           <!--img class="dropify" src="./assets/profile/accoun1.jpg" name="mgr_image" data-max-file-size="2M" / disabled-->
                                                           
                                                           <img src="../assets/profile/accoun1.jpg" style="width:100px; height:100px;"><?php /* $row['mgr_image']; */ ?>
                                                       </center>
                                                        <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i>Account Manager</p>
                                                       
                                                    </div>
                                                </div>
                                                <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                    <div class="form">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="fullName">Account Manager </label>
                                                                    
                                                                    <h5>Morris H. Lucas</h5>
                                                                    <!--<h5><?= $mgr['manager_name'] ?></h5>-->
                                                                    
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="profession">Account Manager Contact</label>
                                                                     
                                                                      <h5> Simplex Connect
                                                                        <!--<?= $mgr['manager_address'] ?> &nbsp; -->
                                                                      <a href="https://smp15.simplex.im/a#GMi42qnl1MBdEGzQZE_1sipy-Za0AuDF7hpO50SID7s" target="_blank" style="z-index:999999;background-color: #25D366;font-size:7px; color: white; padding: 10px 8px; border: none; border-radius: 8px;"> Chat 
                                                                      <!--<a href="https://wa.me/<?= $mgr['manager_address'] ?> " target="_blank" style="z-index:999999;background-color: #25D366;font-size:7px; color: white; padding: 10px 4px; border: none; border-radius: 8px;">    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="Chat on WhatsApp" width="25" /> Chat -->
</a>
                                                                      </h5>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="fullName">Account Manager Email</label>
                                                                    <h5>morislucasa@gmail.com</h5>
                                                                    <!--<h5><?= $mgr['manager_email'] ?></h5>-->
                                                                    
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="profession">Account Creation</label>
                                                                    
                                                                     <h5>2017-08-27 15:41:41</h5>
                                                                     <!--<h5><?= $row['createdAt'] ?></h5>-->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="fullName">Account Type</label>
                                                                    <h5><?= $row['acct_type'] ?></h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="profession">Account Balance Limit</label>
                                                                    <h5> <?php echo $currency?> <?= $row['acct_limit'] ?></h5>
                                                                </div>
                                                            </div>
                                                        </div>




                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                   

                   
                    

                    </div>
            </div>
            </div>




<?php
include_once("layouts/footer.php");
?>
