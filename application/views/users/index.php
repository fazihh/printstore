<!DOCTYPE html>
<html lang="en" class="">

<head>
<?php $this->load->view('includes/csrf_meta'); ?>
<!-- Primary SEO -->
<title>Printstore Qatar | Printing, Design & Custom Print Services</title>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="description" content="Printstore Qatar offers professional printing services including business cards, mugs, t-shirts, flyers, brochures, NFC cards, and custom designs. High-quality digital printing with fast delivery in Qatar.">

<meta name="keywords" content="printing services Qatar, print shop Doha, business cards Qatar, custom printing Qatar, flyer printing Doha, mug printing Qatar, t-shirt printing Qatar, NFC cards Qatar, digital printing services, Printstore Qatar">

<meta name="robots" content="index, follow">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="author" content="Printstore Qatar">

<!-- Open Graph (important for WhatsApp & social sharing) -->
<meta property="og:title" content="Printstore Qatar | Printing & Custom Design Services">
<meta property="og:description" content="Business cards, mugs, t-shirts, flyers, brochures, NFC cards & more. High-quality printing services in Qatar.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://printstore.qa">
<meta property="og:image" content="https://printstore.qa/assets/preview.jpg">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Printstore Qatar | Printing Services">
<meta name="twitter:description" content="Professional printing in Qatar – business cards, mugs, flyers, t-shirts & more.">
<meta name="twitter:image" content="https://printstore.qa/assets/preview.jpg">
  <!-- Title -->
  <title>Printop - Modern Printing & Print Shop HTML Template</title>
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
  <!--==================== Preloader Start ====================-->
   <!-- <div class="preloader">
        <div class="preloader__text text-white animated-title text-hover-animation-scale">Printstore</div>
        <div class="preloader__overlay">
            <div class="block block-1"></div>
            <div class="block block-2"></div>
            <div class="block block-3"></div>
            <div class="block block-4"></div>
            <div class="block block-5"></div>
            <div class="block block-6"></div>
            <div class="block block-7"></div>
            <div class="block block-8"></div>
            <div class="block block-9"></div>
            <div class="block block-10"></div>
            <div class="block block-11"></div>
            <div class="block block-12"></div>
            <div class="block block-13"></div>
            <div class="block block-14"></div>
            <div class="block block-15"></div>
            <div class="block block-16"></div>
            <div class="block block-17"></div>
            <div class="block block-18"></div>
            <div class="block block-19"></div>
            <div class="block block-20"></div>
        </div>
    </div> -->
  <!--==================== Preloader End ====================-->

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
        <a href="<?php echo base_url() ;?>Home/about_us"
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
    <a href="<?php echo base_url() ;?>Home/contact_us" class="nav-menu__link text-heading tw-py-3 fw-medium w-100">Contact</a>
  </li>
</ul>
<!-- Nav menu End  -->
        </div>
    </div>
</div>
<!-- ==================== Mobile Menu End Here ==================== -->

<div id="smooth-wrapper">
    <div id="smooth-content">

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

        <!-- ======================================== Banner section start =================================== -->
<section class="banner tw-pt-5 overflow-hidden">
    <div class="container max-w-1752-px">
        <div class="banner-inner d-flex tw-gap-52-px position-relative w-auto">
            <div class="banner-inner__sidebar max-w-330-px w-100 flex-shrink-0">
                <div class="bg-gradient-sidebar tw-rounded-20-px d-inline-block w-100">
                    <div class="">
<button type="button"
    class="tw-rounded-top-20-px bg-main-600 w-100 d-flex align-items-center justify-content-between text-white tw-px-6 tw-py-305">
    <span class="d-flex align-items-center tw-gap-4">
        <span class="tw-text-2xl">
            <i class="ph ph-list"></i>
        </span>
        <span class="fw-bold">Shop Categories</span>
    </span>
    <span>
        <i class="ph-bold ph-caret-down"></i>
    </span>
</button>
<ul class="position-relative">

<?php if (!empty($store_categories)): ?>
    <?php foreach ($store_categories as $category): ?>

        <li class="sidebar-list-item group group-item hover-bg-white">

            <a href="<?= base_url('category/' . $category->seo_slug); ?>"
                class="d-flex align-items-center justify-content-between text-heading hover-text-heading hover-scale-099 tw-px-6 tw-py-405 group text-capitalize hover-bg-white tw-duration-100">

                <span class="d-flex align-items-center tw-gap-4">

                    <span>
                        <img src="<?= !empty($category->category_image_backgroundless)
                            ? ps_resolve_image('uploads/categories/' . $category->category_image_backgroundless, 'user_assets/images/logo/favicon.png')
                            : base_url('user_assets/images/logo/favicon.png'); ?>"
                            alt="<?= $category->category_name; ?>"
                            style="width:20px;height:20px;object-fit:contain;">
                    </span>

                    <span class="fw-bold">
                        <?= $category->category_name; ?>
                    </span>

                </span>

                <span class="text-neutral-400 group-hover-text-heading">
                    <i class="ph-bold ph-caret-right"></i>
                </span>

            </a>

            <?php if (!empty($category->products)): ?>

                <div class="sidebar-dropdown-menu tw-p-4 tw-rounded-xl bg-white shadow position-absolute top-0 start-100 w-100 tw-invisible opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-200 h-100 tw-mt-4 tw-z-99">

                    <h2 class="tw-text-xl tw-ps-4 tw-mb-4">
                        <?= $category->category_name; ?>
                    </h2>

                    <ul>

                        <?php foreach ($category->products as $product): ?>

                            <li>
                                <a href="<?= base_url('product/' . $product->slug); ?>"
                                    class="text-heading fw-semibold tw-text-base hover-bg-main-600 hover-text-white tw-py-305 tw-px-4 tw-rounded-xl w-100 tw-duration-100">

                                    <?= $product->product_name; ?>

                                </a>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>

        </li>

    <?php endforeach; ?>
<?php endif; ?>

</ul>
</div>
                </div>
            </div>

            <div class="banner-inner__content flex-grow-1 d-inline-block">
                <!-- Header Start  -->
                <header class="d-flex align-items-center justify-content-between tw-gap-6 position-relative">
                    <div class="header-menu d-lg-block d-none">
                        <!-- Nav menu Start -->
<ul class="nav-menu d-lg-flex align-items-center tw-gap-40-px">
  <li class="nav-menu__item activePage">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Home</a>
    <!-- mega menu start -->

<!-- mega menu end -->
  </li>
  <li class="nav-menu__item has-submenu position-relative">
    <a href="javascript:void(0)" class="nav-menu__link text-heading tw-py-2 fw-medium w-100 tw-pe-5">Pages</a>
    <ul
      class="nav-submenu scroll-sm position-absolute start-0 top-100 tw-w-max bg-white tw-rounded-md overflow-hidden tw-p-2 tw-duration-200 tw-z-99">
      <li class="nav-submenu__item d-block tw-rounded tw-duration-200 position-relative">
        <a href="<?php echo base_url() ;?>Home/about_us"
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
    <a href="<?php echo base_url() ;?>Home/contact_us" class="nav-menu__link text-heading tw-py-3 fw-medium w-100">Contact</a>
  </li>
</ul>
<!-- Nav menu End  -->
                    </div>
                    <div class="d-flex align-items-center tw-gap-4 justify-content-between flex-lg-grow-0 flex-grow-1">
                        <div class="d-flex align-items-center tw-gap-4">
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
                        
                        <div class="d-xl-none d-flex align-items-center tw-gap-3 tw-me-6">
                            <button type="button"
                                class="category-btn leading-none d-xl-none d-flex text-neutral-800 tw-text-9">
                               <i class="ph ph-squares-four"></i>
                            </button>
                            <button type="button"
                                class="toggle-mobileMenu leading-none d-lg-none d-flex text-neutral-800 tw-text-9">
                                <i class="ph ph-list"></i>
                            </button>
                        </div>
                    </div>
                </header>
                <!-- Header End  -->

                <!-- Banner content start -->
<section class="tw-pt-9 section-animation-onload">
    <div class="position-relative mash-gradient-shape z-1">
        <div class="flex-grow-1 min-w-0">
            <div class="swiper banner-slider overflow-hidden animated-slider-wrapper">
                <div class="swiper-wrapper align-items-center">
                    
                    <!-- Slide 1: Custom Printing & Bulk Discounts -->
                    <div class="swiper-slide w-100">
                        <div class="d-flex align-items-md-center flex-md-row flex-column gap-md-0 gap-5 justify-content-between tw-xl-ps-74-px">
                            <div class="max-w-476-px">
                                <span class="border border-pink-600 tw-py-105 tw-px-4 md-rounded-pill tw-rounded-md text-heading d-inline-flex flex-sm-row flex-column tw-gap-1 fw-semibold active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-04">
                                    <span class="text-pink-600">20% OFF</span> Custom Printing Orders Above QAR 120
                                </span>
                                
                                <h2 class="h1 fw-semibold tw-mt-8 active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-04">
                                    Bring Your Ideas to Life with Custom Printing
                                </h2>
                                
                                <div class="tw-mt-10 d-flex flex-column tw-gap-5">
                                    <div class="d-flex align-items-center tw-gap-105 active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-06">
                                        <span class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                            <i class="ph-bold ph-check"></i>
                                        </span>
                                        <span class="tw-text-xl text-body-6">100% Satisfaction & Quality Guarantee</span>
                                    </div>
                                    <div class="d-flex align-items-center tw-gap-105 active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-08">
                                        <span class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                            <i class="ph-bold ph-check"></i>
                                        </span>
                                        <span class="tw-text-xl text-body-6">Vibrant Colors & Premium Paper Stock</span>
                                    </div>
                                </div>
                                
                                <div class="tw-mt-9 d-flex tw-gap-6 button-responsive-class">
                                    <div class="active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-1">
                                        <a href="<?php echo base_url('quote'); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600">
                                            <span class="btn-text">Get Instant Quote</span>
                                            <span class="btn-icon-animation d-flex">
                                                <i class="ph-bold ph-arrow-down-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-12">
                                        <a href="<?php echo base_url('shop'); ?>" class="btn bg-transparent border border-main-two-600 text-main-two-600 hover-bg-animation hover-bg-animation-main-two-600">
                                            <span class="btn-text">Explore Products</span>
                                            <span class="btn-icon-animation d-flex">
                                                <i class="ph-bold ph-arrow-down-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex-grow-1 text-center">
                                <img src="<?php echo base_url(); ?>user_assets/images/thumbs/banner-img1.png" alt="Custom Print Showcase" class="active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-1">
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2: Business & Marketing Materials -->
                    <div class="swiper-slide w-100">
                        <div class="d-flex align-items-md-center flex-md-row flex-column gap-md-0 gap-5 justify-content-between tw-xl-ps-74-px">
                            <div class="max-w-476-px">
                                <span class="border border-pink-600 tw-py-105 tw-px-4 md-rounded-pill tw-rounded-md text-heading d-inline-flex flex-sm-row flex-column tw-gap-1 fw-semibold active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-04">
                                    <span class="text-pink-600">Free Shipping</span> On Orders Over QAR 300
                                </span>
                                
                                <h2 class="h1 fw-semibold tw-mt-8 active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-04">
                                    Professional Business Cards & Marketing Prints
                                </h2>
                                
                                <div class="tw-mt-10 d-flex flex-column tw-gap-5">
                                    <div class="d-flex align-items-center tw-gap-105 active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-06">
                                        <span class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                            <i class="ph-bold ph-check"></i>
                                        </span>
                                        <span class="tw-text-xl text-body-6">Fast Turnaround & Same-Day Dispatch</span>
                                    </div>
                                    <div class="d-flex align-items-center tw-gap-105 active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-08">
                                        <span class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                            <i class="ph-bold ph-check"></i>
                                        </span>
                                        <span class="tw-text-xl text-body-6">Eco-Friendly & Sustainable Inks</span>
                                    </div>
                                </div>
                                
                                <div class="tw-mt-9 d-flex tw-gap-6 button-responsive-class">
                                    <div class="active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-1">
                                        <a href="<?php echo base_url('shop'); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600">
                                            <span class="btn-text">Shop Print Collection</span>
                                            <span class="btn-icon-animation d-flex">
                                                <i class="ph-bold ph-arrow-down-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-12">
                                        <a href="<?php echo base_url('contact'); ?>" class="btn bg-transparent border border-main-two-600 text-main-two-600 hover-bg-animation hover-bg-animation-main-two-600">
                                            <span class="btn-text">Custom Design Request</span>
                                            <span class="btn-icon-animation d-flex">
                                                <i class="ph-bold ph-arrow-down-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex-grow-1 text-center">
                                <img src="<?php echo base_url(); ?>user_assets/images/thumbs/banner-img2.png" alt="Business Print Products" class="active-slider-animate-updown transition-bounce tw-duration-600 transition-delay-1">
                            </div>
                        </div>
                    </div>

                </div>
                
                <!-- Controls -->
                <div class="d-md-flex d-none align-items-center justify-content-between tw-gap-5 position-absolute top-50 translate-middle-y w-100 z-1 pointer-events-none">
                    <button type="button" class="tw-w-13 tw-h-13 d-flex justify-content-center align-items-center bg-neutral-200 text-main-two-600 hover-text-white tw-text-xl hover-bg-main-600 tw-duration-300 border border-neutral-100 rounded-circle hover-border-main-600 pointer-events-auto banner-print-btn-prev" tabindex="0">
                        <i class="ph-bold ph-caret-left"></i>
                    </button>
                    <button type="button" class="tw-w-13 tw-h-13 d-flex justify-content-center align-items-center bg-neutral-200 text-main-two-600 hover-text-white tw-text-xl hover-bg-main-600 tw-duration-300 border border-neutral-100 rounded-circle hover-border-main-600 pointer-events-auto banner-print-btn-next" tabindex="0">
                        <i class="ph-bold ph-caret-right"></i>
                    </button>
                </div>
                <div class="d-md-none d-flex">
                    <div class="swiper-pagination style-one bottom-0"></div>
                </div>
            </div>
        </div>
    </div>
</section>
                <!-- Feature start -->
<div class="tw-mt-14">
    <div class="row gy-3">
        <div class="col-xxl-3 col-sm-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            <div class="d-flex align-items-center tw-gap-4 animation-item bg-red-50 tw-py-405 tw-px-5 tw-rounded-20-px">
                <span
                    class="bg-white d-flex justify-content-center align-items-center rounded-circle tw-w-15 tw-h-15 flex-shrink-0">
                    <img src="<?php echo base_url() ;?>user_assets/images/icons/feature-icon1.png" alt="Feature Icon" class="animate__wobble">
                </span>
                <div class="">
                    <span class="tw-text-lg d-block fw-bold text-heading font-heading tw-mb-2"> Shipping Available</span>
                    <span class="tw-text-sm">Shipping all over the QA</span>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-sm-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
            <div
                class="d-flex align-items-center tw-gap-4 animation-item bg-blue-50 tw-py-405 tw-px-5 tw-rounded-20-px">
                <span
                    class="bg-white d-flex justify-content-center align-items-center rounded-circle tw-w-15 tw-h-15 flex-shrink-0">
                    <img src="<?php echo base_url() ;?>user_assets/images/icons/feature-icon2.png" alt="Feature Icon" class="animate__wobble">
                </span>
                <div class="">
                    <span class="tw-text-lg d-block fw-bold text-heading font-heading tw-mb-2">100% Satisfaction</span>
                    <span class="tw-text-sm">Shipping all over the Qatar</span>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-sm-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
            <div
                class="d-flex align-items-center tw-gap-4 animation-item bg-green-50 tw-py-405 tw-px-5 tw-rounded-20-px">
                <span
                    class="bg-white d-flex justify-content-center align-items-center rounded-circle tw-w-15 tw-h-15 flex-shrink-0">
                    <img src="<?php echo base_url() ;?>user_assets/images/icons/feature-icon3.png" alt="Feature Icon" class="animate__wobble">
                </span>
                <div class="">
                    <span class="tw-text-lg d-block fw-bold text-heading font-heading tw-mb-2">Secure Payments</span>
                    <span class="tw-text-sm">Shipping all over the Qatar</span>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-sm-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="800">
            <div
                class="d-flex align-items-center tw-gap-4 animation-item bg-yellow-50 tw-py-405 tw-px-5 tw-rounded-20-px">
                <span
                    class="bg-white d-flex justify-content-center align-items-center rounded-circle tw-w-15 tw-h-15 flex-shrink-0">
                    <img src="<?php echo base_url() ;?>user_assets/images/icons/feature-icon4.png" alt="Feature Icon" class="animate__wobble">
                </span>
                <div class="">
                    <span class="tw-text-lg d-block fw-bold text-heading font-heading tw-mb-2"> Support</span>
                    <span class="tw-text-sm">Shipping all over the QA</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feature end -->

            </div>
        </div>
    </div>
</section>
<!-- ======================================== Banner section end =================================== -->

        <!-- ================================== About section start ============================= -->
<section class="about py-120 portfolio-area position-relative">
    <div class="container">
        <div class="row gy-5 align-items-center">
            <div class="col-xl-6">
                <div class="row gy-4">
                    <div class="col-sm-6">
                        <div class="d-flex flex-column tw-gap-7 tw-mt-15">
                            <div
                                class="clip-animation image-double-animation tw-rounded-left-right-50-px overflow-hidden">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/sticker.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/sticker.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                            <div
                                class="clip-animation image-double-animation tw-rounded-left-right-50-px overflow-hidden">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/flyers.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/flyers.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex flex-column tw-gap-7">
                            <div
                                class="clip-animation image-double-animation tw-rounded-left-right-50-px overflow-hidden">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/rollup-banner.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/rollup-banner.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                            <div
                                class="clip-animation image-double-animation tw-rounded-right-bottom-50-px overflow-hidden">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/frames.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/custom/home/frames.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                <div class="ps-xxl-5">
                    <div class="section-heading tw-mb-10">
                        <span
                            class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                            <i class="ph-fill ph-caret-double-right"></i>
                            about Printop
                        </span>
                        <h2 class="text-reveal fw-semibold tw-mt-4">Premium Product Categories, You Have to
                            Customize</h2>
                        <p class="tw-mt-6 text-body tw-text-lg">We have all the equipment, know-how and every thing you
                            will need to receive fast, reliable printing services with high quality results.</p>
                    </div>
                    <div class="tw-mt-10 d-flex flex-column tw-gap-5">
                        <div class="d-flex align-items-center tw-gap-105">
                            <span
                                class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                <i class="ph-bold ph-check"></i>
                            </span>
                            <span class="tw-text-xl text-body-6">Customer happiness guarantee</span>
                        </div>
                        <div class="d-flex align-items-center tw-gap-105">
                            <span
                                class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                <i class="ph-bold ph-check"></i>
                            </span>
                            <span class="tw-text-xl text-body-6">Top quality prints using the latest
                                technology</span>
                        </div>
                        <div class="d-flex align-items-center tw-gap-105">
                            <span
                                class="tw-w-7 tw-h-7 tw-rounded-md bg-white text-main-600 d-flex align-items-center justify-content-center shadow-sm">
                                <i class="ph-bold ph-check"></i>
                            </span>
                            <span class="tw-text-xl text-body-6">Fast and free standard shipping</span>
                        </div>
                    </div>
                    <div class="tw-mt-12 d-flex tw-gap-6">
                        <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                            <a href="<?php echo base_url() ;?>Home/contact_us"
                                class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600">
                                <span class="btn-text">Get Started Now </span>
                                <span class="btn-icon-animation d-flex">
                                    <i class="ph-bold ph-arrow-down-right"></i>
                                </span>
                            </a>
                        </div>
                        <div class="custom-fade-animation" data-delay=".7" data-fade-from="bottom" data-ease="bounce">
                            <a href="<?= base_url('shop'); ?>"
                                class="btn bg-transparent border border-main-two-600 text-main-two-600 hover-bg-animation hover-bg-animation-main-two-600">
                                <span class="btn-text">Shop Now </span>
                                <span class="btn-icon-animation d-flex">
                                    <i class="ph-bold ph-arrow-down-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ================================== About section end ============================= -->

        <!-- ============================== Brand section start ============================== -->
<div class="brand ">
    <div class="container">
        <div class="text-center tw-mb-10">
            <span class="tw-text-lg text-heading fw-semibold font-heading text-reveal">Loved by over 100+ brands in Qatar</span>
        </div>
        <div class="swiper brand-slider left-right-gradient gradient-width-200">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="100">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/baladna.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
             
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="300">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/ctjv.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="400">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/gss.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="500">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/hamad-medical.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="600">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/oreedo.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="700">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/qatar-airways.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="700">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/qatar-energy.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="700">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/talabat.jpg" alt="Logo">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="element-double-animation" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="700">
                        <div class="d-flex justify-content-center tw-duration-300">
                            <img src="<?php echo base_url() ;?>user_assets/images/custom/brands/vodaphone.jpg" alt="Logo">
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>
<!-- ============================== Brand section end ============================== -->

        <!-- ======================= Product section start ============================= -->
<section class="product py-120">
    <div class="container">
        <div class="section-heading tw-mb-10">
            <span
                class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                <i class="ph-fill ph-caret-double-right"></i>
                TOP CATEGORIES
            </span>
            <h2 class="text-reveal fw-semibold tw-mt-4">Shop Product Range</h2>
            <p class="tw-mt-6 text-body tw-text-lg">Get your business logo into more hands, from personalized labels and
                stickers to brand.</p>
        </div>
    </div>

    <div class="swiper product-slider">
        <div class="swiper-wrapper">
            <?php
            $fallbacks = ["product-img1.png","product-img2.png","product-img3.png","product-img4.png","product-img5.png","product-img6.png"];
            $list = !empty($product_details) ? $product_details : [];
            if (!empty($list)):
                foreach ($list as $idx => $p):
                    $fb = "user_assets/images/thumbs/" . $fallbacks[$idx % count($fallbacks)];
                    $pImg = ps_resolve_image([
                        !empty($p->main_image) ? "uploads/products/" . $p->main_image : "",
                        !empty($p->category_image) ? "uploads/categories/" . $p->category_image : "",
                    ], $fb);
                    $pUrl = base_url("product/" . (!empty($p->slug) ? $p->slug : $p->id));
                    $pPrice = (!empty($p->discount_price) && (float)$p->discount_price > 0) ? (float)$p->discount_price : (float)$p->price;
            ?>
            <div class="swiper-slide h-unset d-flex">
                <div class="d-flex align-items-end w-100">
                    <div class="w-100">
                        <a href="<?= $pUrl; ?>" class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg" style="height:320px;">
                            <img src="<?= $pImg; ?>" alt="<?= htmlspecialchars($p->product_name); ?>" data-animate="true"
                                class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            <img src="<?= $pImg; ?>" alt="<?= htmlspecialchars($p->product_name); ?>"
                                class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                        </a>
                        <div class="tw-mt-8 d-flex justify-content-between align-items-center">
                            <a href="<?= $pUrl; ?>" class="text-body-7 hover-text-heading hover-common-underline fw-semibold h4 mb-0"><?= htmlspecialchars($p->product_name); ?></a>
                            <span class="fw-bold text-main-600">QAR <?= number_format($pPrice, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>
<!-- ======================= Product section end ============================= -->

        <!-- ========================== Contact Section start ================================== -->
<section class="contact-section">
    <div class="container">
        <div class="tw-rounded-36-px section-bg">
            <!-- Contact Form start -->
            <div class="bg-navy-black tw-p-5 tw-rounded-36-px">
                <div class="row gy-4 flex-wrap-reverse">
                    <div class="col-lg-5">
                        <div class="position-relative d-block h-100">
                            <div
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg img tw-rounded-36-px overflow-hidden h-100">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/contact-section-img.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/contact-section-img.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 align-self-center" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="200">
                        <div class="px-xl-5 px-lg-4 py-xl-0 py-4">
                            <div class="section-heading tw-mb-10">
                                <span
                                    class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                                    <i class="ph-fill ph-caret-double-right"></i>
                                    CONTACT US
                                </span>
                                <h2 class="text-reveal fw-semibold tw-mt-4 text-white">Contact Us for Print</h2>
                            </div>
                            <form action="<?= base_url('Home/postEnquiry'); ?>" method="POST" class="row gy-4">
<?= ps_honeypot_field(); ?>
                                <div class="col-sm-6">
                                    <div class="">
                                        <input type="text"
                                            class="bg-navy-black-light border border-white-39 tw-px-6 tw-py-305 tw-rounded-xl tw-placeholder-text-neutral-300 focus-border-neutral-200 focus-outline-0 w-100 text-white"
                                            name="your-name" required placeholder="Your name">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="">
                                        <input type="email"
                                            class="bg-navy-black-light border border-white-39 tw-px-6 tw-py-305 tw-rounded-xl tw-placeholder-text-neutral-300 focus-border-neutral-200 focus-outline-0 w-100 text-white"
                                            name="your-email" required placeholder="Your email">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="">
                                        <input type="tel"
                                            class="bg-navy-black-light border border-white-39 tw-px-6 tw-py-305 tw-rounded-xl tw-placeholder-text-neutral-300 focus-border-neutral-200 focus-outline-0 w-100 text-white"
                                            name="your-phone" placeholder="Your phone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <select name="your-subject"
                                        class="bg-navy-black-light border border-white-39 tw-px-6 tw-py-305 tw-rounded-xl tw-placeholder-text-neutral-300 focus-border-neutral-200 focus-outline-0 w-100 text-neutral-300 h-100">
                                        <option value="Choose a product">Choose a product</option>
                                        <option value="business-card">Business Card</option>
                                        <option value="flyer">Flyer</option>
                                        <option value="brochure">Brochure</option>
                                        <option value="poster">Poster</option>
                                        <option value="banner">Banner</option>
                                        <option value="sticker">Sticker</option>
                                        <option value="t-shirt-print">T-Shirt Printing</option>
                                        <option value="mug-print">Mug Printing</option>
                                        <option value="booklet">Booklet</option>
                                        <option value="calendar">Calendar</option>
                                        <option value="notebook">Notebook</option>
                                        <option value="letterhead">Letterhead</option>
                                        <option value="envelope">Envelope</option>
                                        <option value="id-card">ID Card</option>
                                        <option value="invitation-card">Invitation Card</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <div class="">
                                        <textarea
                                            class="bg-navy-black-light border border-white-39 tw-px-6 tw-py-305 tw-rounded-xl tw-placeholder-text-neutral-300 focus-border-neutral-200 focus-outline-0 w-100 text-white tw-min-h-184-px"
                                            name="your-message" required placeholder="Type your message..."></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom"
                                        data-ease="bounce">
                                        <button type="submit"
                                            class="btn bg-white text-heading hover-text-white hover-bg-animation hover-bg-animation-main-600 tw-py-405 tw-text-lg tw-px-705">
                                            <span class="btn-text">Get Started Now </span>
                                            <span class="btn-icon-animation d-flex">
                                                <i class="ph-bold ph-arrow-down-right"></i>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Contact Form end -->

            <!-- Choose Us start -->
            <div class="pt-120">
                <div class="section-heading tw-mb-10 tw-ps-80-px">
                    <span
                        class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                        <i class="ph-fill ph-caret-double-right"></i>
                        Our Features
                    </span>
                    <h2 class="text-reveal fw-semibold tw-mt-4">All the tools you need to build your brand</h2>
                </div>
            </div>
            <div class="tw-mt-13 tw-px-44-px">
                <div class="row card-animation-wrapper contact-features-wrapper">
                    <div class="col-xl-3 col-sm-6 card-animation">
                        <div
                            class="tw-pt-9 tw-px-36-px tw-pb-14 hover-bg-white tw-duration-200 tw-rounded-top-20-px group group-item hover-shadow-one h-100 animation-item section-bg">
                            <div class="max-w-230-px ">
                                <span class="d-flex">
                                    <img src="<?php echo base_url() ;?>user_assets/images/icons/choose-us-icon1.png" alt="Choose Us Icon"
                                        class="text-invert-black group-hover-item-text-invert-main-600 tw-duration-200 animate__bounce">
                                </span>
                                <div class="tw-mt-12">
                                    <h2 class="tw-text-xl tw-leading-155 text-capitalize">High quality offset printing
                                    </h2>
                                    <p class="tw-mt-6 text-body-3">Know-how and every thing you will need to receive
                                        fast, reliable
                                        printing services.</p>
                                    <a href="<?= base_url('shop'); ?>"
                                        class="text-heading fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-heading tw-mt-10 hover-common-underline">
                                        Shop Now
                                        <span class="btn-down-arrow">
                                            <i class="ph-bold ph-arrow-down-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 card-animation">
                        <div
                            class="tw-pt-9 tw-px-36-px tw-pb-14 hover-bg-white tw-duration-200 tw-rounded-top-20-px group group-item hover-shadow-one h-100 animation-item section-bg">
                            <div class="max-w-230-px ">
                                <span class="d-flex">
                                    <img src="<?php echo base_url() ;?>user_assets/images/icons/choose-us-icon2.png" alt="Choose Us Icon"
                                        class="text-invert-black group-hover-item-text-invert-main-600 tw-duration-200 animate__bounce">
                                </span>
                                <div class="tw-mt-12">
                                    <h2 class="tw-text-xl tw-leading-155 text-capitalize">Low minimums & easily
                                        customizable</h2>
                                    <p class="tw-mt-6 text-body-3">Know-how and every thing you will need to receive
                                        fast, reliable
                                        printing services.</p>
                                    <a href="<?= base_url('shop'); ?>"
                                        class="text-heading fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-heading tw-mt-10 hover-common-underline">
                                        Shop Now
                                        <span class="btn-down-arrow">
                                            <i class="ph-bold ph-arrow-down-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 card-animation">
                        <div
                            class="tw-pt-9 tw-px-36-px tw-pb-14 hover-bg-white tw-duration-200 tw-rounded-top-20-px group group-item hover-shadow-one h-100 animation-item section-bg">
                            <div class="max-w-230-px ">
                                <span class="d-flex">
                                    <img src="<?php echo base_url() ;?>user_assets/images/icons/choose-us-icon3.png" alt="Choose Us Icon"
                                        class="text-invert-black group-hover-item-text-invert-main-600 tw-duration-200 animate__bounce">
                                </span>
                                <div class="tw-mt-12">
                                    <h2 class="tw-text-xl tw-leading-155 text-capitalize">Faster delivery - Standard or
                                        Express</h2>
                                    <p class="tw-mt-6 text-body-3">Know-how and every thing you will need to receive
                                        fast, reliable
                                        printing services.</p>
                                    <a href="<?= base_url('shop'); ?>"
                                        class="text-heading fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-heading tw-mt-10 hover-common-underline">
                                        Shop Now
                                        <span class="btn-down-arrow">
                                            <i class="ph-bold ph-arrow-down-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 card-animation">
                        <div
                            class="tw-pt-9 tw-px-36-px tw-pb-14 hover-bg-white tw-duration-200 tw-rounded-top-20-px group group-item hover-shadow-one h-100 animation-item section-bg">
                            <div class="max-w-230-px ">
                                <span class="d-flex">
                                    <img src="<?php echo base_url() ;?>user_assets/images/icons/choose-us-icon4.png" alt="Choose Us Icon"
                                        class="text-invert-black group-hover-item-text-invert-main-600 tw-duration-200 animate__bounce">
                                </span>
                                <div class="tw-mt-12">
                                    <h2 class="tw-text-xl tw-leading-155 text-capitalize">Free 24/7 design & logistics
                                        support</h2>
                                    <p class="tw-mt-6 text-body-3">Know-how and every thing you will need to receive
                                        fast, reliable
                                        printing services.</p>
                                    <a href="<?= base_url('shop'); ?>"
                                        class="text-heading fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-heading tw-mt-10 hover-common-underline">
                                        Shop Now
                                        <span class="btn-down-arrow">
                                            <i class="ph-bold ph-arrow-down-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Choose Us end -->
        </div>

        <div class="scale-littlebit-onscroll max-w-810-px border border-neutral-100 md-rounded-pill tw-rounded-lg md-ps-10 tw-ps-6 tw-py-205 tw-pe-3 d-flex align-items-md-center justify-content-between tw-gap-3 flex-md-row flex-column tw-mt-15 mx-auto">
            <p class="text-body max-w-400-px">Do You Have Ineterest for OneTrack, Click the Purchase Button & Enjoy! Add
                To Cart</p>
            <div class="">
                <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                    <a href="<?php echo base_url() ;?>Home/contact_us" class="btn bg-main-600 hover-bg-animation hover-bg-animation-main-two-600">
                        <span class="btn-text">Get Started Now </span>
                        <span class="btn-icon-animation d-flex">
                            <i class="ph-bold ph-arrow-down-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- ========================== Contact Section end ================================== -->

        <!-- Marquee section start -->
<section class="pt-120">
    <div class="marquee_left d-flex align-items-center tw-gap-16 overflow-hidden">
        <div class="d-flex align-items-center tw-gap-10">
            <h2 class="h1 text-body-1 hover-text-heading tw-duration-200 text-uppercase">
                <span class="text-hover-animation-scale hover-text-heading">Top Quality</span>
            </h2>
        </div>
        <div class="d-flex align-items-center tw-gap-10 group group-item">
            <img src="<?php echo base_url() ;?>user_assets/images/icons/four-leaf.png" alt="Leaf Icon"
                class="animation-rotate group-hover-item-text-invert-black">
        </div>
        <div class="d-flex align-items-center tw-gap-10">
            <h2 class="h1 text-body-1 hover-text-heading tw-duration-200 text-uppercase">
                <span class="text-hover-animation-scale hover-text-heading">100% Quality</span>
            </h2>
        </div>
        <div class="d-flex align-items-center tw-gap-10 group group-item">
            <img src="<?php echo base_url() ;?>user_assets/images/icons/four-leaf.png" alt="Leaf Icon"
                class="animation-rotate group-hover-item-text-invert-black">
        </div>
        <div class="d-flex align-items-center tw-gap-10">
            <h2 class="h1 text-body-1 hover-text-heading tw-duration-200 text-uppercase">
                <span class="text-hover-animation-scale hover-text-heading">Free Delivery</span>
            </h2>
        </div>
        <div class="d-flex align-items-center tw-gap-10 group group-item">
            <img src="<?php echo base_url() ;?>user_assets/images/icons/four-leaf.png" alt="Leaf Icon"
                class="animation-rotate group-hover-item-text-invert-black">
        </div>
        <div class="d-flex align-items-center tw-gap-10">
            <h2 class="h1 text-body-1 hover-text-heading tw-duration-200 text-uppercase">
                <span class="text-hover-animation-scale hover-text-heading">Happy Client</span>
            </h2>
        </div>
        <div class="d-flex align-items-center tw-gap-10 group group-item">
            <img src="<?php echo base_url() ;?>user_assets/images/icons/four-leaf.png" alt="Leaf Icon"
                class="animation-rotate group-hover-item-text-invert-black">
        </div>
    </div>
</section>
<!-- Marquee section end -->

        <!-- =============================== Graphics section start ================================ -->
<section class="graphics py-120">
    <div class="container">
        <div class="row gy-4 align-items-center flex-wrap-reverse">
            <div class="col-lg-7">
                <div class="pe-xl-5" data-aos="zoom-in" data-aos-duration="2000" data-aos-delay="300">
                    <img src="<?php echo base_url() ;?>user_assets/images/custom/studio.png" alt="Studio Image">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="">
                    <div class="section-heading tw-mb-10">
                        <span class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                            <i class="ph-fill ph-caret-double-right"></i>
                            OUR STUDIO SERVICES
                        </span>
                        <h2 class="text-reveal fw-semibold tw-mt-4">Professional Photography & Custom Printing</h2>
                        <p class="tw-mt-6 text-body tw-text-lg">From instant passport photos and high-end studio portraits to creative outdoor baby shoots and premium framing, we have all the expertise and professional equipment to bring your memories to life with unmatched quality.</p>
                    </div>
                    <div class="">
                        <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                            <a href="<?php echo base_url() ;?>Home/contact_us" class="btn bg-main-600 hover-bg-animation hover-bg-animation-main-two-600">
                                <span class="btn-text">Book a Session</span>
                                <span class="btn-icon-animation d-flex">
                                    <i class="ph-bold ph-arrow-down-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="tw-pt-100-px d-flex align-items-center tw-gap-130-px">
                        <div class="custom-fade-animation" data-delay=".6" data-fade-from="left" data-ease="bounce">
                            <h2 class="h1 counter">100%</h2>
                            <span class="tw-text-lg">Quality Guaranteed</span>
                        </div>
                        <div class="custom-fade-animation" data-delay=".7" data-fade-from="right" data-ease="bounce">
                            <h2 class="h1 counter">10k+</h2>
                            <span class="tw-text-lg">Memories Captured</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =============================== Graphics section end ================================ -->

        <!-- ========================== Testimonials section start ========================== -->
<!-- <section class="py-120 testimonials section-bg">
    <div class="container max-w-1620-px">
        <div class="section-heading tw-mb-10 text-center">
            <span
                class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none bg-white">
                <i class="ph-fill ph-caret-double-right"></i>
                OUR TESTIMONIALS
            </span>
            <h2 class="text-reveal fw-semibold tw-mt-4">See what our customers say</h2>
            <div class="d-inline-flex align-items-center tw-gap-6 tw-mt-6">
                <h2 class="h3">4.82/5</h2>
                <span class="">
                    <img src="<?php echo base_url() ;?>user_assets/images/icons/trust-pilot-logo.png" alt="Truest Pilot Logo">
                </span>
            </div>
        </div>


        <div class="swiper testimonials-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img1.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Jessica Davis</h2>
                            <span class="d-block fw-medium tw-duration-300">CEO</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"Our experience with Creative Agency
                            has been
                            fantastic. They understood our goals and delivered a comprehensive."</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img2.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Michael Miller</h2>
                            <span class="d-block fw-medium tw-duration-300">Product Manager</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"Exceptional service! The
                            copywriting team truly
                            understood our needs and delivered beyond."</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img3.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Sophia Anderson</h2>
                            <span class="d-block fw-medium tw-duration-300">Digital Marketer</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"The team's ability to convey our
                            brand's message in
                            a compelling way is outstanding. Very satisfied with their.”</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img4.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Olivia Brown,</h2>
                            <span class="d-block fw-medium tw-duration-300">WP Developer</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"Highly recommend this copywriting
                            team. Their
                            quality of writing has greatly enhanced our brand's message."</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img5.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Michael</h2>
                            <span class="d-block fw-medium tw-duration-300">Director of Birzan</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"Their ability to craft relevant and
                            engaging
                            content has significantly improved our audience's engagement."</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img2.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Sophia Anderson</h2>
                            <span class="d-block fw-medium tw-duration-300">Digital Marketer</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"The team's ability to convey our
                            brand's message in
                            a compelling way is outstanding. Very satisfied with their.”</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img4.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Robiul Hasan</h2>
                            <span class="d-block fw-medium tw-duration-300">React Developer</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"Highly recommend this copywriting
                            team. Their
                            quality of writing has greatly enhanced our brand's message."</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img3.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">John Doe</h2>
                            <span class="d-block fw-medium tw-duration-300">UX/UI Designer</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"The team's ability to convey our
                            brand's message in
                            a compelling way is outstanding. Very satisfied with their.”</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="testimonials-item bg-white tw-rounded-20-px shadow-sm tw-px-6 tw-pt-9 tw-pb-15 tw-duration-300">
                        <span class="">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/testimonials-img4.png" alt="Testimonials Image">
                        </span>
                        <div class="tw-mt-4">
                            <h2 class="tw-text-base tw-mb-1 tw-duration-300">Olivia Brown,</h2>
                            <span class="d-block fw-medium tw-duration-300">WP Developer</span>
                        </div>
                        <ul class="tw-my-5 d-flex align-items-center tw-gap-1">
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="d-flex text-main-600 tw-text-lg tw-duration-300">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <p class="tw-text-lg text-body-5 fw-medium tw-duration-300">"Highly recommend this copywriting
                            team. Their
                            quality of writing has greatly enhanced our brand's message."</p>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination style-one bottom-0"></div>
        </div>
        <div class="d-flex justify-content-center tw-mt-10">
            <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="<?php echo base_url() ;?>Home/contact_us" class="btn bg-main-600 hover-bg-animation hover-bg-animation-main-two-600 ">
                    <span class="btn-text">All Testimonials </span>
                    <span class="btn-icon-animation d-flex">
                        <i class="ph-bold ph-arrow-down-right"></i>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section> -->
<!-- ========================== Testimonials section end ========================== -->

        
<!-- ========================= promo banner section start ============================ -->
<section class="promo-banner py-120 scale-section-wrapper tw-h-screen overflow-hidden">
    <div class="container">
        <div class="row gy-4">
            <!-- Card 1: Custom Print Products -->
            <div class="col-lg-6 z-2" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                <div class="tw-pt-12 tw-ps-40-px position-relative bg-pink-50 tw-rounded-20-px z-2 h-100 d-flex flex-column justify-content-between">
                    <div class="max-w-330-px">
                        <div class="d-inline-flex align-items-center tw-gap-105">
                            <span class="text-body d-flex">
                                <i class="ph-fill ph-caret-double-right"></i>
                            </span>
                            <span class="text-body text-uppercase">CUSTOM PRINT SHOP</span>
                        </div>
                        <h2 class="h3 tw-mt-4 text-reveal">Personalized Frames, Mugs, T-Shirts, Cards & Posters</h2>
                        <a href="<?= base_url('quote'); ?>" class="text-heading fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-heading tw-mt-10 hover-common-underline">
                            Explore Products
                            <span class="btn-down-arrow">
                                <i class="ph-bold ph-arrow-down-right"></i>
                            </span>
                        </a>
                    </div>

                    <div class="overflow-hidden">
                        <div class="tw-mt-9 w-100 min-w-max custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/promo-banner-img1.png" alt="Custom Print Products" class="move-on-cursor-hover" data-value="10">
                        </div>
    
                        <div class="position-absolute bottom-0 tw-end-0 z-n1 custom-fade-animation" data-delay=".8" data-fade-from="right" data-ease="bounce">
                            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/promo-banner-img2.png" alt="Print Overlay Shape">
                        </div>
                    </div>

                    <div class="position-absolute tw-end-0 bottom-0 tw-pe-16 me-xl-5 tw-pb-12 mb-xl-5 z-1">
                        <div class="position-relative">
                            <div class="area-bg scale-item"></div>
                            <div class="tw-w-160-px tw-h-160-px d-flex align-items-center justify-content-center z- min-w-max">
                                <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 z-n1">
                                    <img src="<?php echo base_url() ;?>user_assets/images/shapes/rounded-star.png" alt="Offer Badge" class="animation-rotate-right">
                                </div>
                                <div class="text-center scale-text">
                                    <h2 class="text-white text-uppercase fw-normal h5">UP TO</h2>
                                    <h2 class="text-white text-uppercase text-34-px tw-my-1">50%</h2>
                                    <h2 class="text-white text-uppercase fw-normal tw-text-lg">OFF</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Card 2: Print Quality & Production Features -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                <div class="tw-pt-12 tw-px-40-px position-relative bg-slate-100 tw-rounded-20-px overflow-hidden z-1 h-100 d-flex flex-column justify-content-between">
                    <div class="max-w-330-px mx-auto text-center">
                        <div class="d-inline-flex align-items-center tw-gap-105">
                            <span class="text-body d-flex">
                                <i class="ph-fill ph-caret-double-right"></i>
                            </span>
                            <span class="text-body text-uppercase">PREMIUM PRINT QUALITY</span>
                        </div>
                        <h2 class="h3 tw-mt-4 text-reveal">High-Resolution Output & Custom Finishing</h2>
                    </div>
                    <div class="tw-mt-9 w-100 min-w-max d-flex justify-content-center custom-fade-animation" data-delay=".99" data-fade-from="bottom" data-ease="bounce">
                        <img src="<?php echo base_url() ;?>user_assets/images/thumbs/promo-banner-img3.png" alt="Print Production Showcase" class="move-on-cursor-hover" data-value="6">
                    </div>

                    <div class="position-absolute bottom-0 tw-start-0 w-100 tw-mb-15 tw-pb-5 tw-px-40-px d-sm-block d-none">
                        <div class="d-flex align-items-center justify-content-between tw-gap-6 tw-px-9">
                            <div class="bg-white tw-rounded-md d-inline-flex tw-p-105 tw-pe-5 align-items-center tw-gap-2">
                                <span class="bg-main-600 text-white tw-w-6 tw-h-6 tw-rounded d-inline-flex justify-content-center align-items-center flex-shrink-0">
                                    <i class="ph ph-check"></i>
                                </span>
                                <span class="text-body-6">HD Color Accuracy</span>
                            </div>
                            <div class="bg-white tw-rounded-md d-inline-flex tw-p-105 tw-pe-5 align-items-center tw-gap-2">
                                <span class="bg-main-600 text-white tw-w-6 tw-h-6 tw-rounded d-inline-flex justify-content-center align-items-center flex-shrink-0">
                                    <i class="ph ph-check"></i>
                                </span>
                                <span class="text-body-6">Fast Turnaround</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between tw-gap-6 tw-pt-48-px">
                            <div class="bg-white tw-rounded-md d-inline-flex tw-p-105 tw-pe-5 align-items-center tw-gap-2">
                                <span class="bg-main-600 text-white tw-w-6 tw-h-6 tw-rounded d-inline-flex justify-content-center align-items-center flex-shrink-0">
                                    <i class="ph ph-check"></i>
                                </span>
                                <span class="text-body-6">Custom Sizing</span>
                            </div>
                            <div class="bg-white tw-rounded-md d-inline-flex tw-p-105 tw-pe-5 align-items-center tw-gap-2">
                                <span class="bg-main-600 text-white tw-w-6 tw-h-6 tw-rounded d-inline-flex justify-content-center align-items-center flex-shrink-0">
                                    <i class="ph ph-check"></i>
                                </span>
                                <span class="text-body-6">Durable Materials</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========================= promo banner section end ============================ -->

        <!-- =========================== FAQ Section start ================================= -->
<section class="faq position-relative z-1">
    <div class="bg-image-little-bit position-absolute w-100 z-n1 top-0 tw-start-0">
        <img src="<?php echo base_url() ;?>user_assets/images/thumbs/faq-bg-img.png" alt="FAQ Image" class="w-100 h-100 object-fit-cover">
    </div>
    <div class="container">
        <div class="row gy-4 flex-wrap-reverse">
            <div class="col-lg-5">
                <div class="h-100 d-lg-flex flex-column align-items-end justify-content-end">
                    <div class="tw-rounded-20-px overflow-hidden bg-white">
                        <div class="tw-py-8 tw-px-6">
                            <div class="d-flex align-items-center tw-gap-52-px flex-wrap">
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
                        <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                            <a href="<?php echo base_url() ;?>Home/contact_us"
                                class="btn bg-main-600 hover-bg-animation hover-bg-animation-main-two-600 rounded-0 tw-py-605 d-flex tw-text-xl">
                                <span class="btn-text">Quick Contact </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 ps-xl-5" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                <div class="tw-p-10 bg-white common-shadow-one tw-rounded-bottom-20-px">
                    <div class="section-heading tw-mb-10">
                        <span
                            class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                            <i class="ph-fill ph-caret-double-right"></i>
                            OUR FAQ'S
                        </span>
                        <h2 class="text-reveal fw-semibold tw-mt-4">Most Common Questions</h2>
                    </div>
                    <div class="accordion common-accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header h4">
                                <button class="accordion-button h4" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How are your T-shirts printed?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="text-body tw-text-lg">This store is a demonstration of a luxury brand
                                        using the Stiletto Shopify theme. Products and imagery for this demo.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header h4">
                                <button class="accordion-button h4 collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What is the best Print Shop material?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="text-body tw-text-lg">This store is a demonstration of a luxury brand
                                        using the Stiletto Shopify theme. Products and imagery for this demo.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header h4">
                                <button class="accordion-button h4 collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    What is the best T-shirt material?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="text-body tw-text-lg">This store is a demonstration of a luxury brand
                                        using the Stiletto Shopify theme. Products and imagery for this demo.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header h4">
                                <button class="accordion-button h4 collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    How long will my package take to arrive?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="text-body tw-text-lg">This store is a demonstration of a luxury brand
                                        using the Stiletto Shopify theme. Products and imagery for this demo.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header h4">
                                <button class="accordion-button h4 collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    How are your design printed?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="text-body tw-text-lg">This store is a demonstration of a luxury brand
                                        using the Stiletto Shopify theme. Products and imagery for this demo.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================== FAQ Section end ================================= -->

        <!-- ============================== Instagram post section start ================================ -->
<section class="instagram-post pt-120 px-md-0 px-3">
    <div class="position-relative lg-pt-100-px">
        <h2
            class="animated-title text-hover-animation-scale text-heading tw-leading-none text-uppercase text-center text-160-px position-absolute top-0 start-50 translate-middle-x d-lg-block d-none min-w-max">
            <span class="text-reveal">INSTAGRAM POST</span>
        </h2>

        <div class="swiper product-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img1.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img1.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img2.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img2.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img3.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img3.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img4.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img4.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img5.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img5.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img6.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img6.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide h-unset d-flex">
                    <div class="d-flex align-items-end w-100">
                        <div class="w-100">
                            <a href="<?= base_url('shop'); ?>"
                                class="clip-animation image-double-animation overflow-hidden position-relative d-block tw-rounded-lg">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img3.png" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="<?php echo base_url() ;?>user_assets/images/thumbs/instagram-post-img3.png" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============================== Instagram post section end ================================ -->

        <!-- ==================== Footer Start Here ==================== -->
<footer class="footer bg-white position-relative z-1 mt-auto">
  <div class="py-120">
    <div class="container container-two">
      <div class="row gy-5">
        <div class="col-xl-3 col-lg-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
          <div class="">
            <!-- Logo Start -->
            <div class="logo">
              <a href="<?= base_url(); ?>" class="link">
                <img src="<?php echo base_url() ;?>user_assets/images/logo/logo.png" alt="Logo" class="max-w-200-px">
              </a>
            </div>
            <!-- Logo End  -->
            <p class="tw-my-6 text-body-6">Al Aziziya ,Doha-Qatar</p>
            <div class="d-flex tw-gap-9 flex-column">
              <div class="d-flex align-items-center tw-gap-3 animation-item">
                <span
                  class="tw-w-12 tw-h-12 border border-neutral-100 d-lg-flex d-none justify-content-center align-items-center text-main-600 rounded-circle flex-shrink-0">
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
                  class="tw-w-12 tw-h-12 border border-neutral-100 d-lg-flex d-none justify-content-center align-items-center text-main-600 rounded-circle flex-shrink-0">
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
        <div class="col-xl-2 col-lg-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
          <div class="">
            <h2 class="h4 fw-semibold text-body-6 tw-mb-8">Information</h2>
            <ul class="d-flex flex-column tw-gap-4">
              <li>
                <a href="<?= base_url('about-us'); ?>" class="text-body-6 hover-text-heading hover-common-underline">About Us</a>
              </li>
              <li>
                <a href="<?= base_url('faq'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Shipping FAQ</a>
              </li>
              <li>
                <a href="<?= base_url('shop'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Custom Products</a>
              </li>
              <li>
                <a href="<?= base_url('blog'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Our Blog</a>
              </li>
              <li class="mb-0">
                <a href="javascript:void(0)" class="text-body-6 hover-text-heading hover-common-underline">Become a Partner</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
          <div class="">
            <h2 class="h4 fw-semibold text-body-6 tw-mb-8">Services</h2>
            <ul class="d-flex flex-column tw-gap-4">
              <li>
                <a href="<?= base_url('shop'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Printing Services</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-body-6 hover-text-heading hover-common-underline">Digital Scanning</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-body-6 hover-text-heading hover-common-underline">Copying Services</a>
              </li>
              <li>
                <a href="<?= base_url('quote'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Design Services</a>
              </li>
              <li>
                <a href="<?= base_url('quote'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Print on Demand</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
          <div class="">
            <h2 class="h4 fw-semibold text-body-6 tw-mb-8">Useful links</h2>
            <ul class="d-flex flex-column tw-gap-4">
              <li>
                <a href="<?= base_url('login'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Staff Login</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-body-6 hover-text-heading hover-common-underline">Print Provider</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-body-6 hover-text-heading hover-common-underline">Start a Return</a>
              </li>
              <li>
                <a href="<?= base_url('contact'); ?>" class="text-body-6 hover-text-heading hover-common-underline">Contact Us</a>
              </li>
              <li>
                <a href="javascript:void(0)" class="text-body-6 hover-text-heading hover-common-underline">Make your own shirt</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
          <div class="">
            <h2 class="h4 fw-semibold text-body-6 tw-mb-8">
              Subscribe Here
            </h2>
            <p class="text-body-6">
              Subscribe to our newsletter.
            </p>
            <form action="#" class="tw-mt-6 position-relative form-submit">
              <input type="email"
                class="form-control shadow-none border border-neutral-300 text-heading tw-rounded-xl tw-ps-6 tw-pe-15 focus-border-main-600 tw-h-13 tw-placeholder-text-neutral-600 focus-tw-placeholder-text-hidden tw-placeholder-transition-2"
                placeholder="Enter email" required>

              <button type="submit"
                class="tw-w-10 tw-h-10 flex-center tw-rounded-xl bg-main-600 text-white hover-bg-main-two-600 position-absolute top-50 tw--translate-y-50 tw-end-0 tw-me-105 tw-duration-300 d-flex justify-content-center align-items-center">
                <i class="ph ph-paper-plane-tilt"></i>
              </button>
            </form>
            <div class="tw-mt-7">
              <ul class="d-flex align-items-center tw-gap-3 animation-item">
                <li>
                  <a href="https://www.facebook.com/printstoreqatar/" target="_blank" rel="noopener"
                    class="tw-w-10 tw-h-10 rounded-circle bg-neutral-100 hover-bg-main-600 hover-text-white tw-text-xl d-flex justify-content-center align-items-center text-heading">
                    <i class="ph-fill ph-facebook-logo"></i>
                  </a>
                </li>
                <li>
                  <a href="https://maps.app.goo.gl/3MUdxvG95zXPGbcf7" target="_blank" rel="noopener"
                    class="tw-w-10 tw-h-10 rounded-circle bg-neutral-100 hover-bg-main-600 hover-text-white tw-text-xl d-flex justify-content-center align-items-center text-heading">
                    <i class="ph-bold ph-dribbble-logo"></i>
                  </a>
                </li>
                <li>
                  <a href="https://www.instagram.com/printstoreqatar/" target="_blank" rel="noopener"
                    class="tw-w-10 tw-h-10 rounded-circle bg-neutral-100 hover-bg-main-600 hover-text-white tw-text-xl d-flex justify-content-center align-items-center text-heading">
                    <i class="ph-bold ph-instagram-logo"></i>
                  </a>
                </li>
                <li>
                  <a href="https://g.page/r/CU0Ajo95ZHdsEBM/review" target="_blank" rel="noopener"
                    class="tw-w-10 tw-h-10 rounded-circle bg-neutral-100 hover-bg-main-600 hover-text-white tw-text-xl d-flex justify-content-center align-items-center text-heading">
                    <i class="ph-bold ph-twitter-logo"></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- bottom Footer -->
  <div class="border-top border-neutral-200 tw-py-8 custom-fade-animation"  data-delay=".6" data-fade-from="bottom" data-ease="bounce">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between tw-gap-4 flex-wrap">
        <div class="mb-0">
          <div class="">
            <img src="<?php echo base_url() ;?>user_assets/images/thumbs/payment-logos.png" alt="Payment Logos">
          </div>
        </div>
        <p class="text-body-6 text-line-1 fw-normal">
          &copy; 2026
          <a href="<?= base_url(); ?>" class="fw-semibold text-main-600 hover-common-underline hover-text-main-600">Printstore</a>
          All rights reserved.
        </p>
      </div>
    </div>
  </div>
</footer>
<!-- ==================== Footer End Here ==================== -->
    </div>
</div>

<!-- Jquery js -->
<script src="<?php echo base_url() ;?>user_assets/js/jquery-3.7.1.min.js"></script>
<!-- phosphor Js -->
<script src="<?php echo base_url() ;?>user_assets/js/phosphor-icon.js"></script>
<!-- Bootstrap Bundle Js -->
<script src="<?php echo base_url() ;?>user_assets/js/boostrap.bundle.min.js"></script>

<!-- gsap plugin -->
<script src="<?php echo base_url() ;?>user_assets/js/gsap-plugin.js"></script>
<!-- custom GSAP -->
<script src="<?php echo base_url() ;?>user_assets/js/custom-gsap.js"></script>

<!-- swiper -->
<script src="<?php echo base_url() ;?>user_assets/js/swiper-bundle.min.js"></script>
<!-- marquee -->
<script src="<?php echo base_url() ;?>user_assets/js/jquery.marquee.min.js"></script>
<!-- counter up -->
<script src="<?php echo base_url() ;?>user_assets/js/counterup.min.js"></script>
<!-- aos -->
<script src="<?php echo base_url() ;?>user_assets/js/aos.js"></script>
<!-- magnific popup -->
<script src="<?php echo base_url() ;?>user_assets/js/magnific-popup.min.js"></script>
<!-- typed js -->
<script src="<?php echo base_url() ;?>user_assets/js/typed.min.js"></script>
<!-- count down -->
<script src="<?php echo base_url() ;?>user_assets/js/count-down.js"></script>


<!-- main js -->
<script src="<?php echo base_url() ;?>user_assets/js/main.js"></script>

<a href="https://wa.me/97431166554?text=Hello%20PRINTSTORE%21%20I%20would%20like%20to%20enquire%20about%20your%20printing%20services." target="_blank" rel="noopener" style="position:fixed;bottom:24px;right:24px;z-index:9999;background:#25D366;color:#fff;padding:12px 20px;border-radius:50px;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,.22);text-decoration:none;display:inline-flex;align-items:center;gap:8px;"><i class="ph-fill ph-whatsapp-logo tw-text-2xl"></i> WhatsApp Us</a>
</body>

</html>