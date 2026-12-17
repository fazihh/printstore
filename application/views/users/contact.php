<?php $this->load->view('includes/user_header', ['meta_title' => 'Contact Us | Printstore Qatar', 'page_heading' => 'Contact Us', 'breadcrumb_label' => 'Contact Us']); ?>


        <!-- ========================== Contact section start ========================= -->
<section class="contact-section pt-120">
    <div class="container">
        <div class="section-heading tw-mb-10 text-center">
            <span
                class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none bg-white">
                <i class="ph-fill ph-caret-double-right"></i>
                CONTACT US
            </span>
            <h2 class="text-reveal fw-semibold tw-mt-4">Contact Us for Your Help</h2>
        </div>
        <div class="row gy-4">
            <div class="col-xl-4 col-md-6">
                <div
                    class="h-100 border border-neutral-100 hover-border-neutral-600 tw-duration-300 tw-px-40-px tw-py-11 tw-rounded-20-px d-flex align-items-center tw-gap-5 group group-item animation-item">
                    <span
                        class="tw-w-16 tw-h-16 bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center group-hover-bg-main-two-600 tw-duration-300 flex-shrink-0">
                        <img src="<?php echo base_url() ;?>user_assets/images/icons/icon-phone-msg.png" alt="Phone Icon"
                            class="group-hover-item-text-invert-white tw-duration-300 animate__heartBeat">
                    </span>
                    <div class="">
                        <span class="text-body-11 tw-text-base">Call Us</span>
                        <h2 class="tw-text-xl  tw-mt-2">+974 3116 6554</h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div
                    class="h-100 border border-neutral-100 hover-border-neutral-600 tw-duration-300 tw-px-40-px tw-py-11 tw-rounded-20-px d-flex align-items-center tw-gap-5 group group-item animation-item">
                    <span
                        class="tw-w-16 tw-h-16 bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center group-hover-bg-main-two-600 tw-duration-300 flex-shrink-0">
                        <img src="<?php echo base_url() ;?>user_assets/images/icons/icon-location-circle.png" alt="Phone Icon"
                            class="group-hover-item-text-invert-white tw-duration-300 animate__heartBeat">
                    </span>
                    <div class="">
                        <span class="text-body-11 tw-text-base">Location</span>
                        <h2 class="tw-text-xl  tw-mt-2">Al Aziziya,Doha-Qatar</h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div
                    class="h-100 border border-neutral-100 hover-border-neutral-600 tw-duration-300 tw-px-40-px tw-py-11 tw-rounded-20-px d-flex align-items-center tw-gap-5 group group-item animation-item">
                    <span
                        class="tw-w-16 tw-h-16 bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center group-hover-bg-main-two-600 tw-duration-300 flex-shrink-0">
                        <img src="<?php echo base_url() ;?>user_assets/images/icons/icon-envelope-ad.png" alt="Phone Icon"
                            class="group-hover-item-text-invert-white tw-duration-300 animate__heartBeat">
                    </span>
                    <div class="">
                        <span class="text-body-11 tw-text-base">Make a Quote</span>
                        <h2 class="tw-text-xl  tw-mt-2">printstoreqa@gmail.com</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-mt-6">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <div class="">
                        <form action="<?= base_url('Home/postEnquiry'); ?>" method="POST"
                            class="bg-white border border-neutral-100 tw-py-10 tw-px-40-px tw-rounded-xl ">
<?= ps_honeypot_field(); ?>
                            <h2 class="tw-mt-2 tw-pb-6 mb-0 text-reveal">Get In Touch</h2>
                            <div class="row gy-4">
                                <div class="col-sm-6">
                                    <input type="text"
                                        class="border border-neutral-100 focus-border-main-600 tw-rounded-md tw-px-4 tw-py-305 w-100 focus-outline-0 text-body fw-medium"
                                        name="your-name" required placeholder="Your Name">
                                </div>
                                <div class="col-sm-6">
                                    <input type="email"
                                        class="border border-neutral-100 focus-border-main-600 tw-rounded-md tw-px-4 tw-py-305 w-100 focus-outline-0 text-body fw-medium"
                                        name="your-email" required placeholder="Email Address">
                                </div>
                                <div class="col-sm-6">
                                    <input type="tel"
                                        class="border border-neutral-100 focus-border-main-600 tw-rounded-md tw-px-4 tw-py-305 w-100 focus-outline-0 text-body fw-medium"
                                        name="your-phone" placeholder="Phone Number">
                                </div>
                                <div class="col-sm-6">
                                    <select name="your-subject" class="border border-neutral-100 focus-border-main-600 tw-rounded-md tw-px-4 tw-py-305 w-100 focus-outline-0 text-body fw-medium">
                                    <option value="" disabled selected>Select Subject</option>
                                    <option value="Marketing & Business Printing">Marketing & Business Printing (Flyers, Cards, Brochures)</option>
                                    <option value="Custom Packaging & Labels">Custom Packaging & Labels</option>
                                    <option value="Large Format & Signage">Large Format & Signage (Banners, Posters, Vinyl)</option>
                                    <option value="Apparel & Promotional Merch">Apparel & Promotional Merch</option>
                                    <option value="Custom Design Services">Custom Design Services</option>
                                    <option value="Bulk / Wholesale Order Quote">Bulk / Wholesale Order Quote</option>
                                    <option value="Order Status & Support">Order Status & Support</option>
                                    <option value="General Inquiry">General Inquiry</option>
                                </select>
                                </div>
                                <div class="col-sm-12">
                                    <textarea
                                        class="border border-neutral-100 focus-border-main-600 tw-rounded-md tw-px-4 tw-py-305 w-100 focus-outline-0 text-body fw-medium tw-h-160-px"
                                        name="your-message" required placeholder="Your comment"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="tw-mt-4">
                                        <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom"
                                            data-ease="bounce">
                                            <button type="submit"
                                                class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600">
                                                <span class="btn-text">Send Your Message </span>
                                                <span class="btn-icon-animation d-flex">
                                                    <i class="ph ph-paper-plane-tilt"></i>
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="google-map tw-rounded-xl overflow-hidden h-100">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4881.993054013552!2d51.449843576355356!3d25.24925152958848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e45db7041d7c7bf%3A0x6c7764798f8e004d!2zUHJpbnRzdG9yZSBQaG90byAmIFByaW50aW5nIFN0dWRpbyDYqNix2YrZhtiq2LPYqtmI2LE!5e1!3m2!1sen!2sqa!4v1789413553751!5m2!1sen!2sqa"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            class="w-100 h-100"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========================== Contact section end ========================= -->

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

        
<?php $this->load->view('includes/user_footer'); ?>