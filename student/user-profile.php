<?php
include_once 'head.php';
include_once '../api/classes/Project.php'; ?>
<link rel="stylesheet" type="text/css" href="../assets/libs/jquery-nice-select/css/nice-select.css">
<link rel="stylesheet" type="text/css" href="../assets/libs/bootstrap-validator/css/bootstrapValidator.css">
<link rel="stylesheet" type="text/css" href="../assets/libs/dropzone/dropzone.min.css">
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
                                        <label><strong>Registration Number:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['reg_no'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Full Name:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['full_name'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Email:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['email'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Phone Number:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['phone_no'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Course:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['course'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>Department:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['department'] ?></p>
                                    </div>

                                    <div class="form-group">
                                        <label><strong>School:</strong></label>
                                        <p class="form-control-plaintext"><?= $studentDetails['school'] ?></p>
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
                <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" class="custom-control-input theme-choice" id="light-mode-switch" checked />
                <label class="custom-control-label" for="light-mode-switch">Light Mode</label>
            </div>
            <div class="mb-2">
                <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" class="custom-control-input theme-choice" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.css" />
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
<script type="text/javascript" src="../assets/libs/bootstrap-validator/js/bootstrapValidator.min.js"></script>
<script type="text/javascript" src="../assets/libs/dropzone/dropzone.min.js"></script>
<script type="text/javascript" src="assets/js/app.js"></script>
<?php include_once 'footer.php'; ?>
</body>
</html>

