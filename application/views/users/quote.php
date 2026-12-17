<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Request a Custom Quote | Printstore Qatar',
    'page_heading'     => 'Get a Custom Quote',
    'breadcrumb_label' => 'Quote',
]); ?>

<section class="py-120">
    <div class="container" style="max-width:860px;">
        <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-8">
            <h2 class="tw-text-3xl fw-semibold tw-mb-2">Request a Custom Printing Quote</h2>
            <p class="text-neutral-600 tw-mb-6">Need custom sizes, special finishes, or bulk corporate printing? Fill in the form below or message us directly on WhatsApp.</p>

            <form action="<?= base_url('Home/submitQuote'); ?>" method="POST" enctype="multipart/form-data">
<?= ps_honeypot_field(); ?>
                <div class="row gy-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Your Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                        <input type="text" name="customer_phone" class="form-control" placeholder="+974 ..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address (Optional)</label>
                        <input type="email" name="customer_email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Product / Service <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" list="psProductList" class="form-control" required value="<?= htmlspecialchars($selected_product ?? ''); ?>" placeholder="e.g., Business Cards, Roll-up Banner">
                        <datalist id="psProductList">
                            <?php if (!empty($products)): foreach ($products as $pr): ?>
                                <option value="<?= htmlspecialchars($pr->product_name); ?>">
                            <?php endforeach; endif; ?>
                        </datalist>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" min="1" value="100" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Size / Paper / Finish Specifications</label>
                        <input type="text" name="options_summary" class="form-control" placeholder="e.g., 350gsm Matte, Double-sided, 9x5.5cm">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Upload Artwork / Reference File <small class="text-neutral-500">(Optional — PDF, AI, PNG, JPG, ZIP)</small></label>
                        <input type="file" name="artwork" class="form-control" accept=".pdf,.ai,.eps,.psd,.png,.jpg,.jpeg,.webp,.zip">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Additional Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Delivery deadline, special finishing, etc."></textarea>
                    </div>
                    <div class="col-12 d-flex flex-wrap tw-gap-4 tw-mt-2">
                        <button type="submit" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600"><span class="btn-text">Submit Quote Request</span></button>
                        <a href="https://wa.me/97431166554?text=<?= rawurlencode('Hello PRINTSTORE! I would like to request a custom printing quote.'); ?>" target="_blank" rel="noopener" class="btn" style="background:#25D366;color:#fff;border-radius:50px;">
                            <i class="ph-fill ph-whatsapp-logo tw-me-1"></i> Chat on WhatsApp Instead
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
