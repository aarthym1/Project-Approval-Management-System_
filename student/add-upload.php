<?php
include_once 'head.php';
include_once '../api/classes/UploadCategory.php';
$uc = new UploadCategory($conn);
$ucArr = $uc->viewAllCategories();
?>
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
                            <li class="breadcrumb-item"><a href="#!"><i class="fa fa-cloud-upload-alt"></i> Uploads</a> </li>
                            <li class="breadcrumb-item"><a href="#">Add Upload</a> </li>
                        </ul>
                    </div>
                </div>
                <!-- end page title -->
                <!-- start row -->
                <div class="alert alert-info alert-dismissible fade show d-nones" role="alert">
                    For every category, you can only upload once. If you wish to replace the current upload consider
                    <strong><a href="view-uploads.php" class="text-underline">editing</a></strong>. PS. you cannot edit if the deadline has passed.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <h4 class="card-title">Upload</h4>
                                    </div>
                                    <div class="col-6">
                                        <i class="fa fa-info-circle text-info float-r fs-20"></i>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>

                                <form class="add-upload-form" enctype="multipart/form-data">
                                    <div class="form-group form-row">
                                        <div class="col-sm-12">
                                            <label for="u-cat">Upload Category:</label>
                                            <select id="u-cat" name="category" class="wide" required>
                                                <option value="" disabled selected >--Select Category--</option>
                                                <?php
                                                foreach ($ucArr as $cat){
                                                    $remainingDays =  (strtotime($cat['deadline']) - strtotime(date('Y-m-d')) )/60/60/24;
                                                    if ($remainingDays  < 0){
                                                        continue;
                                                    }
                                                    ?>
                                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group form-row">
                                        <div class="col-sm-12">
                                            <div class="dropzone" id="single-file-upload">
                                                <div class="fallback">
                                                    <input name="file" type="file" class="form-control" />
                                                </div>
                                            </div>
                                            <small class="text-muted">Maximum file size: 50MB. Accepted formats: PDF, Word, Excel, PowerPoint, Images, Videos, Archives, and more.</small>
                                        </div>
                                    </div>


                                    <div class="text-center my-5">
                                        <button type="submit" class="btn btn-primary p-t-8 p-b-8 p-l-20 p-r-20">
                                            Upload <i class="fa fa-save"></i>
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

<!-- JAVASCRIPT -->
<?php include_once 'js.php'; ?>
<script type="text/javascript" src="../assets/libs/jquery-nice-select/js/jquery.nice-select.min.js"></script>
<script type="text/javascript" src="../assets/libs/bootstrap-validator/js/bootstrapValidator.min.js"></script>
<script type="text/javascript" src="../assets/libs/dropzone/dropzone.min.js"></script>
<script type="text/javascript" src="assets/js/app.js"></script>
</body>

</html>
<script type="text/javascript">
    Dropzone.options.singleFileUpload = {
        paramName: "file", // The name that will be used to transfer the file
        url: 'test-upload.php',
        maxFilesize: 50, // MB
        maxFiles: 1,
        autoProcessQueue: false,
        acceptedFiles: '.pdf,.doc,.docx,.odt,.rtf,.txt,.xls,.xlsx,.csv,.ppt,.pptx,.zip,.rar,.7z,.tar,.gz,.mp4,.avi,.mov,.mkv,.jpg,.jpeg,.png,.gif,.mp3,.wav,.flv,.wmv,.webm,.json,.xml,.sql',
        // Language Strings
        dictFileTooBig: "File is too big ({{filesize}}mb). Max allowed file size is {{maxFilesize}}mb",
        dictInvalidFileType: "Invalid File Type",
        dictCancelUpload: "Cancel",
        dictResponseError: "Server responded with {{statusCode}} code.",
        dictFallbackMessage: "hello",
        init: function () {
            let self = this;

            $('.add-upload-form').on('submit',function (e) {
                e.preventDefault();
                
                // Validate category selection
                if (!$('select#u-cat').val() || $('select#u-cat').val() === '') {
                    toastr.error('Please select an upload category before uploading','Sorry!', {
                        showMethod: "slideDown",
                        hideMethod: "fadeOut"
                    })
                    return false;
                }
                
                if (self.files[0] == null){
                    toastr.error(`Please Select a file to upload of less than ${self.options.maxFilesize}MB`,'Sorry!', {
                        showMethod: "slideDown",
                        hideMethod: "fadeOut"
                    })
                }else{
                    self.processQueue();
                }
            })
            this.on('sending', function (file, xhr, formData) {
                let student = '<?= $_SESSION['username'] ?>';
                let category = $('select#u-cat').val();
                console.log('Sending upload:', {student: student, category: category, file: file.name});
                formData.append('student', student)
                formData.append('category', category)
            })
            this.on("success", function(file,successMsg) {
                console.log('Success response:', successMsg)
                let success = 'File uploaded successfully';
                try{
                    if (typeof successMsg === 'string') {
                        successMsg = JSON.parse(successMsg);
                    }
                    if (successMsg.success && successMsg.success.message) {
                        success = successMsg.success.message;
                    }
                    this.removeAllFiles();
                }catch (e) {
                    console.log('Error parsing success:', e)
                }
                toastr.success(success,'Great!', {
                    showMethod: "slideDown",
                    hideMethod: "fadeOut",
                    onHidden: function () {
                        location.reload();
                    }
                })
            });


            this.on("error", function(file,err) {
                console.log('Error object:', err)
                let error = 'Upload failed. Please try again.';
                file.status = Dropzone.QUEUED
                
                // Try different ways to get the error message
                try{
                    if (typeof err === 'string') {
                        error = err;
                    } else if (typeof err === 'object') {
                        // Dropzone error
                        if (err.message) {
                            error = err.message;
                        }
                        // Server JSON response 
                        else if (err.response) {
                            let resp = JSON.parse(err.response);
                            if (resp.error && resp.error.message) {
                                error = resp.error.message;
                            }
                        }
                    }
                }catch (e) {
                    console.log('Error parsing error:', e)
                }
                
                $(file.previewElement).find('.dz-error-message').text(error);
                toastr.error(error, 'Upload Failed', {
                    showMethod: "slideDown",
                    hideMethod: "fadeOut"
                })
            });


            this.on("addedfile", function() {
                if (this.files[1]!=null){
                    this.removeFile(this.files[0]);
                }
            });
        }

    };
    $(document).ready(function() {
        $('select').niceSelect();

        $('.add-category-form').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields:{
                'category_name' : {
                    message: 'The name is not valid',
                    validators: {
                        notEmpty: {
                            message: 'The name of the upload is required and cannot be empty e.g. Chapter 1 '
                        },
                        stringLength: {
                            min: 5,
                            max: 40,
                            message: 'The name must be more than 5 and less than 40 characters long'
                        },
                        regexp: {
                            regexp: /^[a-zA-Z0-9-_\s]+$/,
                            message: 'The name can only consist of alphabetical, numbers, underscores and hyphen'
                        }
                    }
                },
                'description' : {
                    message: 'The description is not valid',
                    validators: {
                        notEmpty: {
                            message: 'The description is required and cannot be empty'
                        }
                    }
                },
                'period' : {
                    message: 'The dates are not valid',
                    validators: {
                        notEmpty: {
                            message: 'The duration is required and cannot be empty'
                        }
                    }
                }

            },
            onSuccess: function (e) {
                $form = $(e.target);
                let formData = {}
                $form.serializeArray().map((v)=> formData[v.name] = v.value)
                formData['startDate'] = startDate;
                formData['endDate'] = endDate;

                $.post('../api/upload-category/',{...formData},(data)=>{
                    toastr.success(data.success.message, "Bravoo!", {
                        showMethod: "slideDown",
                        hideMethod: "fadeOut"
                    });
                }).fail((data)=>{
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
                });


                $form
                    .bootstrapValidator('disableSubmitButtons', false)
                    .bootstrapValidator('resetForm', true);
            }
        })
            .on('status.field.bv', function(e, data) {
                data.bv.disableSubmitButtons(false);
            });
    });
</script>
