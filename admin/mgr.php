<?php

include_once("./layout/header.php");

$mgr = accountManager();

$fullName = $row['firstname']." ".$row['lastname'];

if(isset($_POST['upload_picture'])){
    if (isset($_FILES['image'])) {
        $file = $_FILES['image'];
        $name = $file['name'];

        $path = pathinfo($name, PATHINFO_EXTENSION);

        $allowed = array('jpg', 'png', 'jpeg');


        $folder = "../assets/profile/";
        $n = $row['firstname'].$name;

        $destination = $folder . $n;
    }
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $sql = "UPDATE admin SET image=:image WHERE id ='1'";
        $stmt = $conn->prepare($sql);

        $result = $stmt->execute([
            'image'=>$n,
        ]);

        if($result){
            toast_alert("success","Your Image Uploaded Successfully", "Thanks!");
        }else{
            echo "invalid";
        }


    }
}

if(isset($_POST['mgrProfile'])){
    $manager_name = $_POST['manager_name'];
    $manager_email = $_POST['manager_email'];
    $manager_address = $_POST['manager_address'];
    $admin_id = 1;
    $sql = "UPDATE account_manager SET manager_name=:manager_name, manager_email=:manager_email, manager_address=:manager_address WHERE id=:admin_id";
    $stmt = $conn->prepare($sql);
    $result = $stmt->execute([
        'manager_name'=>$manager_name,
        'manager_email'=>$manager_email,
        'manager_address'=>$manager_address,
        'admin_id'=>$admin_id
    ]);

    if($result){
        toast_alert('success','Account updated successfully','Approved');
    }else{
        toast_alert('error','Sorry something went wrong');
    }

}

?>
<!--  BEGIN CONTENT AREA  -->
<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <div class="account-settings-container layout-top-spacing">

            <div class="account-content">
                <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                            <form id="general-info" class="section general-info" enctype="multipart/form-data" method="POST">

                                <div class="info">
                                    <h6 class="">Account Manager Information</h6>
                                    <div class="row">
                                        <div class="col-lg-11 mx-auto">
                                            <div class="row">
                                                <div class="col-xl-2 col-lg-12 col-md-4 text-center">
                                                    <div class="upload mt-4 pr-md-4">
                                                        <center>
                                                            <input type="file" id="input-file-max-fs" class="dropify" data-default-file="../assets/profile/accoun1.jpg" name="image" data-max-file-size="2M" />
                                                        </center>
                                                        <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i> Upload Picture</p>
                                                        <div class="form-group text-center" >
                                                            <button class="btn btn-primary " name="upload_picture">Save</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                            <form method="POST">
                                                <div class="col-xl-12 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                    <div class="form">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="fullName">Full Name</label>
                                                                    <input type="text" class="form-control mb-4"  placeholder="Full Name" value="<?= $mgr['manager_name'];?>" name="manager_name" />
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="">Email</label>
                                                                    <input type="email" class="form-control mb-4" value="<?= $mgr['manager_email'];?>" name="email">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="manager_address">Manager address or phone</label>
                                                                    <input type="text" class="form-control mb-4"  placeholder="manager_address" value="<?= $mgr['manager_address'];?>" name="manager_address" />
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="">Email</label>
                                                                    <input type="email" disabled class="form-control mb-4" value="<?= $mgr['manager_email'];?>" name="">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <button class="btn btn-primary text-center" name="mgrProfile">Update</button>
                                                        </div>







                                                    </div>
                                                </div>
                            </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>


                    </div>
                </div>
            </div>
<?php
include_once("./layout/footer.php");
?>
