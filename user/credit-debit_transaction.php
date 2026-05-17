<?php
$pageName = "Credit Debit Transaction";
include_once("layouts/headerprofile.php");
$acct_id = userDetails('id');



if (!$_SESSION['acct_no']) {
    header("location:../login.php");
    die;
}

?>
    <div id="content" class="main-content">
    <div class="layout-px-spacing">
    <div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <table id="default-ordering" class="table table-hover" style="width:100%">

                <thead>
                <tr>
                    <th>S/N</th>
                    <th>AMOUNT</th>
                    <th>TYPE</th>
                    <th>SENDER / RECEIVER</th>
                    <th>DESCRIPTION</th>
                    <th>CREATED AT</th>
                    <th>TIME CREATED</th>
                    <th>STATUS</th>
                </tr>
                </thead>
                    <tbody>
                        <?php
                            $acct_id = $row['id'];
                            $result = getUserTransactions($acct_id);

                            if($result > 0){
                                foreach($result as $trans){
                        ?>
                        <tr>
                            <td><?=$trans['trans_id'];?></td>
                            <td>
                                <div class="td-content">
                                    <span class="pricing">
                                        <?= $currency . number_format($trans['amount']) ?>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="td-content">
                                    <?= transType($trans['trans_type']) ?>
                                </div>
                            </td>

                            <td>
                                <div class="td-content">
                                    <?= $trans['sender_name'] ?>
                                </div>
                            </td>

                            <td>
                                <div class="td-content">
                                    <?= $trans['description'] ?>
                                </div>
                            </td>

                            <td>
                                <div class="td-content">
                                    <?= $trans['created_at'] ?>
                                </div>
                            </td>

                            <td>
                                <div class="td-content">
                                    <?= $trans['time_created'] ?>
                                </div>
                            </td>

                            <td>
                                <div class="td-content">
                                    <?= transStatux($trans['trans_status']) ?>
                                </div>
                            </td>
                        </tr>
                        <?php
                                }

                            } else {
                        ?>
                            <tr>
                                <td colspan="8">
                                    <div class="td-content text-center">
                                        <span class="badge outline-badge-danger shadow-none">
                                            No transactions yet.
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                <tfoot>
                <tr>
                    <th>S/N</th>
                    <th>AMOUNT</th>
                    <th>TYPE</th>
                    <th>SENDER / RECEIVER</th>
                    <th>DESCRIPTION</th>
                    <th>CREATED AT</th>
                    <th>TIME CREATED</th>
                    <th>STATUS</th>
                </tr>
                </tfoot>
            </table>
            
            <div class="d-print-none">
                                    <div class="float-end">
                                        <a href="javascript:window.print()"
                                            class="btn btn-success waves-effect waves-light me-1"><i
                                                class="fa fa-print"></i> Print Statement</a>
                                    </div>
                                </div>
        </div>
    </div>


<?php
include_once("layouts/footer.php");
?>