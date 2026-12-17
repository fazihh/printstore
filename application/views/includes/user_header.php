<!DOCTYPE html>
<html lang="en" class="">

<head>
<?php $this->load->view('includes/csrf_meta'); ?>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description"
    content="Printop is a clean and professional Printing HTML Template designed for print shops, custom printing businesses, and design agencies. Fully responsive, SEO-friendly, and easy to customize.">
  <meta name="keywords"
    content="print shop template, printing service website, custom printing HTML, print business template, packaging printing, large format printing, print design agency, printing company website">
  <meta name="robots" content="INDEX,FOLLOW">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Title -->
  <title><?= isset($meta_title) ? htmlspecialchars($meta_title) : "Printstore Qatar | Printing & Custom Design Services"; ?></title>
  <!-- Favicon -->
  <link rel="icon" href="<?php echo base_url() ;?>user_assets/images/logo/favicon.png" type="image/png">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="<?php echo base_url() ;?>user_assets/css/bootstrap.min.css">
  <!-- aos -->
  <link rel="stylesheet" href="<?php echo base_url() ;?>user_assets/css/aos.css">
  <!-- Swiper -->
  <link rel="stylesheet" href="<?php echo base_url() ;?>user_assets/css/swiper-bundle.min.css">
  <!-- magnific Popup -->
  <link rel="stylesheet" href="<?php echo base_url() ;?>user_assets/css/magnific-popup.css">
  <!-- Main css -->
  <link rel="stylesheet" href="<?php echo base_url() ;?>user_assets/css/main.css">
</head>

<body class="tp-magic-cursor">


  <!-- ========================== Settings Panel start ==================================== -->
<div class="settings-panel position-fixed top-50 translate-middle-y tw-z-999 d-flex align-items-center">
  <button type="button"
    class="settings-button tw-w-12 tw-h-12 bg-main-600 text-white hover-bg-main-two-600 tw-duration-100 d-flex justify-content-center align-items-center">
    <i class="ph-fill ph-gear-six setting-icon tw-text-2xl tw-leading-none animation-rotate tw-w-6 tw-h-6"></i>
    <i class="ph-bold ph-x close-icon tw-text-2xl tw-leading-none tw-w-6 tw-h-6"></i>
  </button>
  
  <div class="settings-panel__content bg-white tw-px-6 tw-py-13 d-flex flex-column tw-gap-10 scroll-sm overflow-y-auto">
    <div class="d-flex flex-column tw-gap-10">
      <div class="">
        <h6 class="settings-panel__title text-center tw-mb-6 text-uppercase">
          Cursor
        </h6>
        <div class="settings-panel__buttons cursor__buttons d-flex tw-gap-4">
          <button type="button"
            class="settings-panel__button cursor-animate btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 tw-px-3 tw-py-305 flex-grow-1 rounded-0 active">
            <span class="btn-text">Animate </span>
          </button>
          <button type="button"
            class="settings-panel__button cursor-default btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 tw-px-3 tw-py-305 flex-grow-1 rounded-0">
            <span class="btn-text">Default </span>
          </button>
        </div>
      </div>
      <div class="">
        <h6 class="settings-panel__title text-center tw-mb-6 text-uppercase">
          Direction
        </h6>
        <div class="settings-panel__buttons d-flex tw-gap-4">
          <button type="button"
            class="settings-panel__button direction-ltr btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 tw-px-3 tw-py-305 flex-grow-1 rounded-0 active">
            <span class="btn-text">LTR </span>
          </button>
          <button type="button"
            class="settings-panel__button direction-rtl btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 tw-px-3 tw-py-305 flex-grow-1 rounded-0">
            <span class="btn-text">RTL </span>
          </button>

        </div>
      </div>
    </div>
  </div>
</div>
<!-- ========================== Settings Panel end ==================================== -->

  <!--==================== Overlay Start ====================-->
  <div class="overlay"></div>
  <!--==================== Overlay End ====================-->

  <!--==================== Sidebar Overlay End ====================-->
  <div class="side-overlay"></div>
  <!--==================== Sidebar Overlay End ====================-->

  <!-- Custom Toast Message start -->
  <div id="toast-container"></div>
  <!-- Custom Toast Message End -->

  <!-- ==================== Scroll to Top End Here ==================== -->
  <div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
      <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
  </div>
  <!-- ==================== Scroll to Top End Here ==================== -->

  <!-- Custom Cursor Start -->
  <div class="cursor"></div>
  <span class="dot"></span>
  <!-- Custom Cursor End -->

  <!-- custom-cursor start -->
  <div id="magic-cursor" class="cursor-white-bg">
    <div id="ball"></div>
  </div>
  <!-- custom-cursor end -->

  <!-- ==================== bottom blur shadow start Here ==================== -->
  <div class="blur-bottom-shadow tw-duration-300"></div>
  <!-- ==================== bottom blur shadow End Here ==================== -->


  <!-- ==================== Mobile Menu Start Here ==================== -->
<div class="mobile-menu d-lg-none d-block scroll-sm position-fixed bg-white tw-w-300-px tw-h-screen overflow-y-auto tw-p-6 tw-z-999 tw--translate-x-full tw-pb-68 ">

    <button type="button" class="close-button position-absolute tw-end-0 top-0 tw-me-2 tw-mt-2 tw-w-605 tw-h-605 rounded-circle d-flex justify-content-center align-items-center text-neutral-900 bg-neutral-200 hover-bg-neutral-900 hover-text-white"> 
        <i class="ph ph-x"></i>
    </button>

    <div class="mobile-menu__inner">
        <a href="<?= base_url(); ?>" class="mobile-menu__logo">
            <img src="<?php echo base_url() ;?>user_assets/images/logo/logo.png" alt="Logo">
        </a>
        <div class="mobile-menu__menu">
            <!-- Nav menu Start -->
<ul class="nav-menu d-lg-flex align-items-center nav-menu--mobile d-block tw-mt-8">
  <li class="nav-menu__item has-submenu activePage">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Home</a>
    <!-- mega menu start -->
<div
  class="mega-menu tw-p-6 tw-rounded-lg scroll-sm nav-submenu position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md tw-duration-200 tw-z-99">
  <div class="row g-4 row-cols-1 row-cols-lg-3 row-cols-xl-4">
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url(); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img1.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url(); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url(); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Home Printing</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url(); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img2.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url(); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url(); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Home Mega Shop</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url('shop'); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img3.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url('shop'); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url('shop'); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Print on Demand</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url('quote'); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img4.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url('quote'); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url('quote'); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Home Services</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 5</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 6</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 7</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 8</span>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- mega menu end -->
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Pages</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('about-us'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          About Us</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Our Services</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('quote'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Service Details</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('quote'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Pricing Plan</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('about-us'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Team</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('cart'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Cart</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('checkout'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Checkout</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('faq'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          FAQ</a>
      </li>
    </ul>
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Shop</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Shop New
        </a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Shop New Details
        </a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Shop
        </a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">Shop
          Details</a>
      </li>
    </ul>
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Blog</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('blog'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Blog Classic</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('blog'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Blog Details</a>
      </li>
    </ul>
  </li>
  <li class="nav-menu__item">
    <a href="<?= base_url('contact'); ?>" class="nav-menu__link text-heading tw-py-3 fw-medium w-100">Contact</a>
  </li>
</ul>
<!-- Nav menu End  -->
        </div>
    </div>
</div>
<!-- ==================== Mobile Menu End Here ==================== -->

<!-- ============================ Top header Start ============================ -->
<div class="top-header tw-py-4 border-bottom border-neutral-200 bg-white z-1">
    <div class="container max-w-1752-px">
        <div class="d-flex align-items-center justify-content-between tw-gap-6">
            <div class="d-md-flex d-none align-items-center tw-gap-62-px flex-grow-1">
                <!-- Logo Start -->
                <div class="logo d-lg-flex d-none">
                    <a href="<?= base_url(); ?>" class="link">
                        <img src="<?php echo base_url() ;?>user_assets/images/logo/logo.png" alt="Logo" class="max-w-200-px">
                    </a>
                </div>
                <!-- Logo End  -->

                <!-- Search start -->
                <form action="<?= base_url('search'); ?>" method="GET" class="max-w-810-px w-100 position-relative d-md-flex d-none"><input type="text" name="search"
                        class="tw-py-305 tw-ps-8 border border-main-two-600 rounded-pill focus-outline-0 focus-border-main-600 w-100 tw-pe-150-px"
                        placeholder="What are you looking for?">
                    <button type="submit" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600   tw-ps-6 tw-pe-405 tw-py-3 position-absolute tw-end-0 top-50 translate-middle-y tw-me-105">
                        <span class="btn-text">Search </span>
                        <span class="btn-icon-animation d-flex">
                           <img src="<?php echo base_url() ;?>user_assets/images/icons/icon-search-white.png" alt="Search Icon">
                        </span>
                    </button>
                </form>
                <!-- Search start -->
            </div>

            <div
                class="d-flex align-items-center tw-gap-48-px flex-lg-shrink-0 flex-md-grow-0 flex-grow-1 justify-content-md-start justify-content-between">
                <div class="d-flex align-items-center tw-gap-3 animation-item">
                    <span
                        class="tw-w-12 tw-h-12 border border-neutral-100 d-lg-flex d-none justify-content-center align-items-center text-main-600 rounded-circle flex-shrink-0 flex-grow-1">
                        <img src="<?php echo base_url() ;?>user_assets/images/icons/icon-phone.png" alt="Phone Icon" class="animate__heartBeat">
                    </span>
                    <div class="flex-grow-1">
                        <span class="text-neutral-600 tw-text-sm d-block">Online Order</span>
                        <a href="tel:+97431166554"
                            class="text-heading tw-text-base tw-sm-text-sm hover-text-main-600 fw-semibold">+974 3116 6554</a>
                    </div>
                </div>
                <div class="d-flex align-items-center tw-gap-3 animation-item">
                    <span
                        class="tw-w-12 tw-h-12 border border-neutral-100 d-lg-flex d-none justify-content-center align-items-center text-main-600 rounded-circle flex-shrink-0 flex-grow-1">
                        <img src="<?php echo base_url() ;?>user_assets/images/icons/icon-envelope.png" alt="Envelope Icon" class="animate__heartBeat">
                    </span>
                    <div class="flex-grow-1">
                        <span class="text-neutral-600 tw-text-sm d-block">Email Contact</span>
                        <a href="mailto:printstoreqa@gmail.com"
                            class="text-heading tw-text-base tw-sm-text-sm hover-text-main-600 fw-semibold">printstoreqa@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ============================ Top header End ============================ -->

<!-- Header Start  -->
<header class="header sticky-bg-white bg-white tw-py-3 tw-transition-all tw-z-99">
    <div class="container max-w-1752-px">
        <div class="d-flex align-items-center justify-content-between tw-gap-6">
            <div class="header-menu d-lg-block d-none">
                <!-- Nav menu Start -->
<ul class="nav-menu d-lg-flex align-items-center tw-gap-10">
  <li class="nav-menu__item has-submenu activePage">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Home</a>
    <!-- mega menu start -->
<div
  class="mega-menu tw-p-6 tw-rounded-lg scroll-sm nav-submenu position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md tw-duration-200 tw-z-99">
  <div class="row g-4 row-cols-1 row-cols-lg-3 row-cols-xl-4">
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url(); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img1.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url(); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url(); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Home Printing</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url(); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img2.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url(); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url(); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Home Mega Shop</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url('shop'); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img3.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url('shop'); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url('shop'); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Print on Demand</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <a href="<?= base_url('quote'); ?>" class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/home-img4.png" alt="Home Page Image"
              class="tw-h-320-px w-100 object-fit-cover object-top">
          </a>
          <div class="d-lg-flex d-none">
            <div
              class="mega-menu-item__overlay position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-scale-08 group-hover-item-scale-1 tw-rounded-lg pointer-event-none">
            </div>
            <div
              class="mega-menu-item__buttons position-absolute top-0 tw-start-0 w-100 h-100 d-flex justify-content-center align-items-center flex-column tw-gap-4 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1">
              <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?= base_url('quote'); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading">
                  <span class="btn-text">Live Preview</span>
                  <span class="btn-icon-animation d-flex">
                    <i class="ph-bold ph-arrow-down-right"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="tw-mt-4 text-center">
          <a href="<?= base_url('quote'); ?>"
            class="text-heading hover-text-heading hover-common-underline fw-semibold fw-semibold tw-text-lg text-capitalize line-clamp-1">Home Services</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 5</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 6</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 7</span>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="mega-menu-item group-item">
        <div class="position-relative border border-neutral-100 tw-rounded-lg overflow-hidden">
          <span class="d-block">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/coming-soon-img.png" alt="Home Page Image"
              class="tw-h-440-px w-100 object-fit-cover object-top">
          </span>
        </div>
        <div class="tw-mt-4 text-center">
          <span class="text-heading fw-semibold tw-text-md text-capitalize line-clamp-1">Home 8</span>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- mega menu end -->
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Pages</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('about-us'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          About Us</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Our Services</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('quote'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Service Details</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('quote'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Pricing Plan</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('about-us'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Team</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('cart'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Cart</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('checkout'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Checkout</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('faq'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          FAQ</a>
      </li>
    </ul>
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Shop</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Shop New
        </a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Shop New Details
        </a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Shop
        </a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('shop'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">Shop
          Details</a>
      </li>
    </ul>
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Blog</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('blog'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Blog Classic</a>
      </li>
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?= base_url('blog'); ?>"
          class="nav-submenu__link hover-bg-neutral-100 text-heading fw-medium w-100 d-block tw-py-2 tw-px-305 tw-rounded">
          Blog Details</a>
      </li>
    </ul>
  </li>
  <li class="nav-menu__item">
    <a href="<?= base_url('contact'); ?>" class="nav-menu__link text-heading tw-py-3 fw-medium w-100">Contact</a>
  </li>
</ul>
<!-- Nav menu End  -->
            </div>
            <!-- Logo Start -->
            <div class="logo d-lg-none d-flex">
                <a href="<?= base_url(); ?>" class="link">
                    <img src="<?php echo base_url() ;?>user_assets/images/logo/logo.png" alt="Logo" class="max-w-200-px">
                </a>
            </div>
            <!-- Logo End  -->
            <div class="d-flex align-items-center gap-sm-3 gap-2">
                <div class="d-flex align-items-center gap-sm-3 gap-2">
                    <a href="javascript:void(0)"
                        class="d-flex align-items-center justify-content-center gap-4 tw-text-3xl text-heading tw-leading-none position-relative hover-text-main-600 hover--translate-y-1 active--translate-y-scale-9 tw-me-4">
                        <i class="ph ph-heart-straight"></i>
                        <span
                            class="tw-w-6 tw-h-6 d-flex align-items-center justify-content-center rounded-circle bg-main-600 text-white tw-text-xs position-absolute top-0 tw-end-0 tw--me-16-px tw--mt-10-px">0</span>
                    </a>
                    <a href="<?= base_url('cart'); ?>"
                        class="d-flex align-items-center justify-content-center gap-4 tw-text-3xl text-heading tw-leading-none position-relative hover-text-main-600 hover--translate-y-1 active--translate-y-scale-9 tw-me-4">
                        <i class="ph ph-shopping-cart"></i>
                        <span
                            class="tw-w-6 tw-h-6 d-flex align-items-center justify-content-center rounded-circle bg-main-600 text-white tw-text-xs position-absolute top-0 tw-end-0 tw--me-16-px tw--mt-10-px"><?= (int)($cart_count ?? 0); ?></span>
                    </a>
                    <a href="javascript:void(0)"
                        class="d-flex align-items-center justify-content-center gap-4 tw-text-3xl text-heading tw-leading-none position-relative hover-text-main-600 hover--translate-y-1 active--translate-y-scale-9">
                        <i class="ph ph-user"></i>
                    </a>
                </div>
                <div class="d-lg-none d-flex">
                    <button type="button" class="toggle-mobileMenu leading-none text-neutral-800 tw-text-9 d-flex">
                        <i class="ph ph-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Header End  -->

<div id="smooth-wrapper">
    <div id="smooth-content" class="inner-pages-bottom-space">

        <!-- ==================== Breadcrumb Start Here ==================== -->
<section class="breadcrumb py-80 background-img bg-img section-animation-onload " data-background-image="<?php echo base_url() ;?>user_assets/images/bg/breadcrumb-gradient-bg.png">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div>
                    <h1 class="text-38-px text-center tw-mb-4"><?= htmlspecialchars($page_heading ?? "Printstore Qatar"); ?></h1>
                    <ul class="d-flex align-items-center justify-content-center tw-gap-5">
                        <li><a href="<?= base_url(); ?>" class="hover--translate-y-1 hover-common-underline text-neutral-600 hover-text-heading text-uppercase"> <i class="las la-home"></i> HOMEPAGE</a> </li>
                        <li class="text-neutral-400 d-flex"><i class="ph-fill ph-caret-double-right"></i></li>
                        <li> <span class="text-main-600 text-uppercase"><?= htmlspecialchars($breadcrumb_label ?? ($page_heading ?? "Page")); ?></span> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->
<?php if ($this->session->flashdata('flashSuccess')): ?>
<div class="container tw-mt-6"><div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($this->session->flashdata('flashSuccess')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
<?php endif; ?>
<?php if ($this->session->flashdata('flashError')): ?>
<div class="container tw-mt-6"><div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
<?php endif; ?>
