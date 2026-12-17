<!doctype html>

<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">





<!-- Mirrored from themesbrand.com/velzon/html/default/auth-signin-basic.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Oct 2022 05:43:11 GMT -->

<head>
<?php $this->load->view('includes/csrf_meta'); ?>



    <meta charset="utf-8" />

    <title>PRINTSTORE | Admin Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta content="Printstore Photo & Printing Studio - Admin Panel" name="description" />

    <meta content="Printstore Qatar" name="author" />

    <!-- App favicon -->

    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/logo/10-logo-dark.png">



    <!-- Layout config Js -->

    <script src="<?php echo base_url(); ?>assets/js/layout.js"></script>

    <!-- Bootstrap Css -->

    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

    <!-- Icons Css -->

    <link href="<?php echo base_url(); ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    <!-- App Css-->

    <link href="<?php echo base_url(); ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />

    <!-- custom Css-->

    <link href="<?php echo base_url(); ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />



</head>



<body>



    <div class="auth-page-wrapper pt-5">

        <!-- auth page bg -->

        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">

            <div class="bg-overlay"></div>



            <div class="shape">

                <svg  version="1.1"  viewBox="0 0 1440 120">

                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>

                </svg>

            </div>

        </div>



        <!-- auth page content -->

        <div class="auth-page-content">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12">

                        

                    </div>

                </div>

                <!-- end row -->



                <div class="row justify-content-center">

                    <div class="col-md-8 col-lg-6 col-xl-5">

                        <div class="card mt-4">

                            <div class="card-body p-4">

                                <div class="text-center mt-2">

                                    <h5 class="text-primary">Welcome Back Admin!</h5>

                                    <p class="text-muted">Sign in to continue.</p>

                                </div>

								

								

                                <?php if($this->session->flashdata('error')){?> 

                                 <div class="alert alert-icon alert-error alert-bg alert-inline show-code-action" id="mydiv"><?php echo $this->session->flashdata('error'); ?></div>

								<?php } ?>

								

								

								

                                <div class="p-2 mt-4">

                                    <form id="adminLoginForm"  action="<?php echo base_url(); ?>login/verifyUser" method="post">



                                        <div class="mb-3">

                                            <label for="useremail" class="form-label">Email/PhoneNo</label>

                                            <input type="text" class="form-control" id="useremail" name="useremail" required>

                                        </div>



                                        <div class="mb-3">



                                            <label class="form-label" for="password-input">Password</label>

                                            <div class="position-relative auth-pass-inputgroup mb-3">

                                                <input type="password" class="form-control pe-5 password-input" name="password" id="passwordinput" required>

                                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>

                                            </div>

                                        </div>



                                        <div class="form-check">

                                        </div>

                                        <div class="mt-4">

                                            <button class="btn btn-success w-100" type="submit">Sign In</button>

                                        </div>

                                        <div class="mt-4 text-center">

                                            <div class="signin-other-title">

                                                <h5 class="fs-13 mb-4 title"></h5>

                                            </div>

                                           

                                        </div>

                                    </form>

                                </div>

                            </div>

                            <!-- end card body -->

                        </div>

                        <!-- end card -->



                        <div class="mt-4 text-center">

                            <p class="mb-0"> </p>

                        </div>



                    </div>

                </div>

                <!-- end row -->

            </div>

            <!-- end container -->

        </div>

        <!-- end auth page content -->



        <!-- footer -->

        <footer class="footer">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="text-center">

                            <p class="mb-0 text-muted">&copy;

                                <script>document.write(new Date().getFullYear())</script>MAX TOOLS UAE<i class="mdi mdi-heart text-danger"></i> by Nyxtry

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </footer>

        <!-- end Footer -->

    </div>

    <!-- end auth-page-wrapper -->



    <!-- JAVASCRIPT -->

    <script src="<?php echo base_url(); ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/simplebar/simplebar.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/node-waves/waves.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/feather-icons/feather.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/pages/plugins/lord-icon-2.1.0.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/plugins.js"></script>



    <!-- particles js -->

    <script src="<?php echo base_url(); ?>assets/libs/particles.js/particles.js"></script>

    <!-- particles app js -->

    <script src="<?php echo base_url(); ?>assets/js/pages/particles.app.js"></script>

    <!-- password-addon init -->

    <script src="<?php echo base_url(); ?>adminstyle/assets/js/pages/password-addon.init.js"></script>

	<script src="<?php echo base_url(); ?>assets/vendor/jquery/jquery.min.js"></script>

	<script src="<?php echo base_url(); ?>assets/borewell/jquery-validation/dist/jquery.validate.js"></script>

	<script src="<?php echo base_url(); ?>assets/borewell/js/login.js"></script>

	

	

</body>

</html>