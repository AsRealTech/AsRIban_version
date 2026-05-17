</div>

</div>
<div class="footer-wrapper">
    <div class="footer-section f-section-1">
        <p class="">Copyright © <?php echo date("Y") . " " . $pageTitle; ?>, All rights reserved.</p>
    </div>
    <div class="footer-section f-section-2">
        <p class=""><?php echo $pageTitle ?> </p>
    </div>
</div>
</div>
<!--  END CONTENT AREA  -->


</div>
</div>
<!-- END MAIN CONTAINER -->

<!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
<!--<script src="../assets/js/libs/jquery-3.1.1.min.js"></script>-->
<script src="../bootstrap/js/popper.min.js"></script>
<script src="../bootstrap/js/bootstrap.min.js"></script>
<script src="../plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../plugins/bootstrap-select/bootstrap-select.min.js"></script>
<script src="../plugins/file-upload/file-upload-with-preview.min.js"></script>
<script src="../assets/js/app.js"></script>
<script src="../assets/js/users/account-settings.js"></script>
<script src="../plugins/dropify/dropify.min.js"></script>
<script src="../plugins/blockui/jquery.blockUI.min.js"></script>

<script>
    $(document).ready(function() {
        App.init();
    });
</script>
<script src="../assets/js/custom.js"></script>
<script>
    var data = <?= @json_encode($data); ?>;
    // console.log(data);
    function crypto_type(id){
        for(var i =0; i < data.length; i++){
            if(id == data[i].id){
                $("#wallet_address").val(data[i].wallet_address);
            }
        }
    }
    var firstUpload = new FileUploadWithPreview('myFirstImage')
</script>
<!-- END GLOBAL MANDATORY SCRIPTS -->


<!-- BEGIN PAGE LEVEL SCRIPTS -->
<script src="../plugins/table/datatable/datatables.js"></script>
<script>
    $('#default-ordering').DataTable( {
        "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
            "<'table-responsive'tr>" +
            "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
        "oLanguage": {
            "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
            "sInfo": "Showing page _PAGE_ of _PAGES_",
            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
            "sSearchPlaceholder": "Search...",
            "sLengthMenu": "Results :  _MENU_",
        },
        //"order": [[ 3, "desc" ]],
        "stripeClasses": [],
        "lengthMenu": [7, 10, 20, 50],
        "pageLength": 7,
        drawCallback: function () { $('.dataTables_paginate > .pagination').addClass(' pagination-style-13 pagination-bordered'); }
    } );
</script>
<!-- END PAGE LEVEL SCRIPTS -->


<script>
    // Get the Toast button
    var toastButton = document.getElementById("toast-btn");
    // Get the Toast element
    var toastElement = document.getElementsByClassName("toast")[0];

    toastButton.onclick = function() {
        $('.toast').toast('show');
    }


</script>



<!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->

<script src="../plugins/apex/apexcharts.min.js"></script>
<script src="../assets/js/custom.js"></script>
<script src="../assets/js/dashboard/dash_1.js"></script>
<script src="../plugins/sweetalerts/sweetalert2.min.js"></script>
<script src="../plugins/sweetalerts/custom-sweetalert.js"></script>
<!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->

<script src="../plugins/notification/snackbar/snackbar.min.js"></script>
<script src="../assets/js/clipboard/clipboard.min.js"></script>
<script src="../assets/js/forms/custom-clipboard.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/imask/3.4.0/imask.min.js"></script>
<script src="../assets/js/card/card.js"></script>
<!-- END PAGE LEVEL PLUGINS -->

<!--  BEGIN CUSTOM SCRIPTS FILE  -->
<script src="../assets/js/components/notification/custom-snackbar.js"></script>

<script>

let splashmessage = [
'TRANSACTION CODE SUBMITTED',
'TRANSACTION IN PROGRESS...',
'ACCOUNT DETAILS VERIFIED...',
'TRANSFER DATA PROCESSING...',
'CONTACTING BENEFICIARY BANK...',
'INITIATING TRANSFER...',
'90% COMPLETED...',
'REDIRECTING...'
];

let i = 0;

function startWireTransferSplash() {
    const splash = document.getElementById("splashcontainer");
    const progressBar = document.getElementById("splashProgressBar");
    const stepList = document.getElementById("splashStepList");

    if (!splash) {
        return;
    }

    const splashSteps = [
        { label: 'TRANSACTION CODE SUBMITTED', percent: 10 },
        { label: 'TRANSACTION IN PROGRESS...', percent: 25 },
        { label: 'ACCOUNT DETAILS VERIFIED...', percent: 40 },
        { label: 'TRANSFER DATA PROCESSING...', percent: 55 },
        { label: 'CONTACTING BENEFICIARY BANK...', percent: 70 },
        { label: 'INITIATING TRANSFER...', percent: 85 },
        { label: '90% COMPLETED...', percent: 95 },
        { label: 'REDIRECTING...', percent: 100 }
    ];

    let currentStep = 0;

    function renderSteps() {
        if (!stepList) return;
        stepList.innerHTML = splashSteps.map((step, index) => {
            const active = index === currentStep ? 'fw-bold text-dark' : 'text-muted';
            const icon = index < currentStep ? '✔' : index === currentStep ? '➜' : '•';
            return `<div class="mb-2 ${active}"><span class="me-2">${icon}</span>${step.label}</div>`;
        }).join('');
    }

    function showStep() {
        const step = splashSteps[currentStep];
        splash.innerHTML = `<b><center>${step.label}</center></b>`;
        if (progressBar) {
            progressBar.style.width = `${step.percent}%`;
            progressBar.setAttribute('aria-valuenow', step.percent);
            progressBar.textContent = `${step.percent}%`;
        }
        renderSteps();
        currentStep += 1;
        if (currentStep < splashSteps.length) {
            setTimeout(showStep, 1800);
        }
    }

    showStep();
}

$(document).ready(function() {
    const wireForm = document.getElementById('wire_transfer_form');
    const modal = $('#thankyouModal');

    if (wireForm && modal.length) {
        wireForm.addEventListener('submit', function(event) {
            event.preventDefault();
            modal.modal({ backdrop: 'static', keyboard: false });
            startWireTransferSplash();
            setTimeout(() => {
                wireForm.submit();
            }, 1800 * 8 + 500);
        });
    }
});

</script>

<script>

    $("#transfer_form").submit(function(e){
        e.preventDefault();
        $.ajax({
            type : 'POST',
            data: $("#transfer_form").serialize(),
            url : "<?=$web_url.'/include/process-file.php'?>",
            dataType: 'JSON',
            success : function(response){
                if(response === "error_pin"){
                    swal({
                        type: "error",
                        title: "Opps!!",
                        text: "Incorrect OTP CODE",
                        padding: "2em"
                    });
                }else if(response === "balance"){
                    swal({
                        type: "error",
                        title: "Opps!!",
                        text: "Insufficient Balance",
                        padding: "2em"
                    });
                }else if(response === "success"){
                    $('#thankyouModal').modal({backdrop: 'static', keyboard: false})
                }
                // $("#thankyouModal").modal("show");


            }
        });
        return false;
    });
</script>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'it'}, 'google_translate_element');
} window.onload = googleTranslateElementInit;
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


<style>
    body{
        position: unset!important;
    }
  .VIpgJd-ZVi9od-ORHb-OEVmcd{
     display: none!important;
     border-bottom: none!important;
     z-index: 0;
 }
</style>

</body>
</html>