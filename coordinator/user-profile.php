<?php
include_once 'head.php'; ?>
<style type="text/css">
    .form-control {
        height: 42px;
        border-radius: 5px;
        box-shadow: none;
        font-family: sans-serif;
    }
</style>

<body data-sidebar="dark" onload="preloader()">
<!-- preloader -->
<div class="la-anim-1"></div>
<!-- Begin page -->
<div id="layout-wrapper">
    <?php include_once 'header.php'; ?>
    <!-- ========== Left Sidebar Start ========== -->
    <?php include_once 'sidebar.php'; ?>
    <!-- Left Sidebar End -->
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row align-items-center">
                    <div class="col-sm-12 p-t-15">
                        <ul class=" breadcrumb breadcrumb-title float-right bg-transparent">
                            <li class="breadcrumb-item">
                                <a href="index.php"><i class="mdi mdi-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a> </li>
                            <li class="breadcrumb-item"><a href="#">Profile</a> </li>
                        </ul>
                    </div>
                </div>
                <!-- end page title -->
                <!-- start row -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-topline-purple">
                            <div class="card-body">
                                <h4 class="card-title text-center">Profile Information</h4>
                                <div class="dropdown-divider"></div>
                                <form>
                                    <div class="form-group">
                                        <label><strong>Employee Id:</strong></label>
                                        <p class="form-control-plaintext"><?= $lecDetails['emp_id'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Full Name:</strong></label>
                                        <p class="form-control-plaintext"><?= $lecDetails['full_name'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Email:</strong></label>
                                        <p class="form-control-plaintext"><?= $lecDetails['email'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Phone No:</strong></label>
                                        <p class="form-control-plaintext"><?= $lecDetails['phone_no'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Expertise:</strong></label>
                                        <p class="form-control-plaintext"><?= $lecDetails['expertise'] ?></p>
                                    </div>

                                    <div class="text-right my-3">
                                        <button class="btn btn-light border p-t-8 p-b-8 p-l-20 p-r-20" id="edit-btn">
                                            Edit <i class="fa fa-edit"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!--  end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <?php include_once 'footer.php'; ?>
    </div>
    <!-- end main content-->
</div>
<!-- END layout-wrapper -->
<!-- Right Sidebar -->
<div class="right-bar">
    <div data-simplebar class="h-100">
        <div class="rightbar-title px-3 py-4">
            <a href="javascript:void(0);" class="right-bar-toggle float-right">
                <i class="mdi mdi-close noti-icon"></i>
            </a>
            <h5 class="m-0">Settings</h5>
        </div>
        <!-- Settings -->
        <hr class="mt-0" />
        <h6 class="text-center">Choose Layouts</h6>
        <div class="p-4">
            <div class="mb-2">
                <img src="../assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" class="custom-control-input theme-choice" id="light-mode-switch" checked />
                <label class="custom-control-label" for="light-mode-switch">Light Mode</label>
            </div>
            <div class="mb-2">
                <img src="../assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" class="custom-control-input theme-choice" id="dark-mode-switch" data-bsStyle="../assets/css/bootstrap-dark.min.css" data-appStyle="../assets/css/app-dark.min.css" />
                <label class="custom-control-label" for="dark-mode-switch">Dark Mode</label>
            </div>
        </div>
    </div>
</div> <!-- end slimscroll-menu-->
</div>
<!-- /Right-bar -->
<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>
<!-- JAVASCRIPT -->
<?php include_once 'js.php'; ?>
<script src="assets/js/app.js" type="text/javascript"></script>
<script>
    $(document).ready(function () {

        $('ul#side-menu').find('li:not(.menu-title)').first().addClass('mm-active').children('a').addClass('active');

        $('.add-student-form').on('submit', function(event) {
            event.preventDefault();
        });

        $('.add-lecturer-form').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields:{
                'empid' : {
                    validators: {
                        notEmpty: {
                            message: 'The registration number is required and cannot be empty'
                        },
                        stringLength: {
                            min: 3,
                            message: 'Please provide an employee id of 3 or more characters'
                        }
                    }
                },
                'phone':{
                    validators:{
                        notEmpty: {
                            message: 'The phone number is required and cannot be empty'
                        },
                        regexp: {
                            regexp: /^(0|\+?254)7(\d){8}$/,
                            message: 'Please provide a valid phone number'
                        }
                    }
                },
                'name' : {
                    message: 'The name is not valid',
                    validators: {
                        notEmpty: {
                            message: 'The full name is required and cannot be empty'
                        },
                        stringLength: {
                            min: 5,
                            max: 40,
                            message: 'The full name must be more than 5 and less than 40 characters long'
                        },
                        regexp: {
                            regexp: /^[a-zA-Z]+\s+[a-zA-Z\s]+$/,
                            message: 'The name can only consist of alphabetical and atlest two names'
                        }
                    }
                },
                'email' : {
                    message: 'The email is not valid',
                    validators: {
                        notEmpty: {
                            message: 'The email is required and cannot be empty'
                        },
                        regexp: {
                            regexp: /^([a-z0-9_\-\.])+\@([a-z0-9_\-\.])+\.([a-z]{2,4})$/i,
                            message: 'Please provide a valid email address'
                        }
                    }
                },
                'expertise' : {
                    message: 'The expertise is not valid',
                    validators: {
                        notEmpty: {
                            message: 'The expertise is required and cannot be empty'
                        }
                    }
                }
            },
            onSuccess: function (e,data) {
                $form = $(e.target);

                let formData = {}
                $form.serializeArray().map((v)=> formData[v.name] = v.value)

                $.ajax({
                    url: '../api/lecturer/',
                    data: JSON.stringify({...formData}),
                    method: 'PATCH',
                    dataType: 'json',
                    processData: false,
                    contentType: 'application/merge-patch+json',
                    success: function (data) {
                        toastr.success(data.success.message, "Bravoo!", {
                            showMethod: "slideDown",
                            hideMethod: "fadeOut"
                        });
                    },
                    error: function (data) {
                        let message = 'Some unexpected error occurred';
                        try{
                            message = data['responseJSON']['error']['message'];
                        }catch (e) {
                            console.error(message)
                        }
                        toastr.error(message, "Ooops!", {
                            showMethod: "slideDown",
                            hideMethod: "fadeOut"
                        });
                    }
                });

                $form
                    .bootstrapValidator('disableSubmitButtons', false)
                    .bootstrapValidator('resetForm', true);
            }
        })
        .on('status.field.bv', function(e, data) {
            data.bv.disableSubmitButtons(false);
        });
    })
</script>
</body>
</html>

