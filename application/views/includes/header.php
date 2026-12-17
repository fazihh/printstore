<!doctype html>

<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<!-- Mirrored from themesbrand.com/velzon/html/default/dashboard-projects.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Oct 2022 05:42:27 GMT -->

<head>
<?php $this->load->view('includes/csrf_meta'); ?>


    <meta charset="utf-8" />

    <title>MAX TOOLS UAE</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta content="Max Germany" name="description" />

    <meta content="Max Germany" name="author" />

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

<!--Bank css-->
	<link rel="stylesheet" href="<?=base_url();?>assets/bank-css/branch.css">
	
<!--	DATATABLE-->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/dataTable/css/dataTables.bootstrap.min.css"/>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css"/>
</head>



<body>



    <!-- Begin page -->

    <div id="layout-wrapper">



        <header id="page-topbar">

    <div class="layout-width">

        <div class="navbar-header">

            <div class="d-flex">

                <!-- LOGO -->

                <div class="navbar-brand-box horizontal-logo">

                    <a href="#" class="logo logo-dark">

                        <span class="logo-sm">

                            <img src="<?php echo base_url(); ?>assets/images/logo/favicon.png" alt="" height="22">

                        </span>

                        <span class="logo-lg">

                            <img src="<?php echo base_url(); ?>assets/images/logo/favicon.png" alt="" height="17">

                        </span>

                    </a>



                    <a href="#" class="logo logo-light">

                        <span class="logo-sm">

                            <img src="<?php echo base_url(); ?>assets/images/logo/favicon.png" alt="" height="22">

                        </span>

                        <span class="logo-lg">

                            <img src="<?php echo base_url(); ?>assets/images/logo/favicon.png" alt="" height="17">

                        </span>

                    </a>

                </div>



                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"

                    id="topnav-hamburger-icon">

                    <span class="hamburger-icon">

                        <span></span>

                        <span></span>

                        <span></span>

                    </span>

                </button>



                <!-- App Search-->

            

            </div>



            <div class="d-flex align-items-center">



                <div class="dropdown d-md-none topbar-head-dropdown header-item">

                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"

                        id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"

                        aria-expanded="false">

                        <i class="bx bx-search fs-22"></i>

                    </button>

                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"

                        aria-labelledby="page-header-search-dropdown">

                        <form class="p-3">

                            <div class="form-group m-0">

                                <div class="input-group">

                                    <input type="text" class="form-control" placeholder="Search ..."

                                        aria-label="Recipient's username">

                                    <button class="btn btn-primary" type="submit"><i

                                            class="mdi mdi-magnify"></i></button>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>



                



                <div class="ms-1 header-item d-none d-sm-flex">

                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"

                        data-toggle="fullscreen">

                        <i class='bx bx-fullscreen fs-22'></i>

                    </button>

                </div>



                <div class="ms-1 header-item d-none d-sm-flex">

                    <button type="button"

                        class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">

                        <i class='bx bx-moon fs-22'></i>

                    </button>

                </div>



            



                <div class="dropdown ms-sm-3 header-item topbar-user">

                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"

                        aria-haspopup="true" aria-expanded="false">

                        <span class="d-flex align-items-center">

                            <img class="rounded-circle header-profile-user" src="<?php echo base_url(); ?>assets/images/users/avathar.jpg"

                                alt="Header Avatar">

                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">Admin</span>
								<!--<span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text" style="color:white"><php-->
								<!--	echo $this->session->user_name;-->
								<!--	?></span>-->
                                <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">MAX TOOLS UAE</span>

                            </span>

                        </span>

                    </button>

                    <div class="dropdown-menu dropdown-menu-end">
                        
                        <a class="dropdown-item" href="<?php echo base_url(); ?>committee/viewProfile/<?php echo base64_encode($this->session->user_id); ?>"><i
                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                        class="align-middle">Profile</span></a>
                        
                        <a class="dropdown-item" href="<?php echo base_url(); ?>Admin/logout"><i

                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span

                        class="align-middle" data-key="t-logout">Logout</span></a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>