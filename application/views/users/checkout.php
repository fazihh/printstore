<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Checkout - Bank Transfer | Printstore Qatar',
    'page_heading'     => 'Checkout',
    'breadcrumb_label' => 'Checkout',
]); ?>

<section class="py-120">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-7">
                <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-8">
                    <h3 class="tw-text-2xl fw-semibold tw-mb-4">Customer &amp; Delivery Details <small class="text-neutral-500 tw-text-sm fw-normal">(No Login Required)</small></h3>
                    <form action="<?= base_url('Home/placeOrder'); ?>" method="POST">
<?= ps_honeypot_field(); ?>
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone" class="form-control" placeholder="+974 ..." required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Email Address (Optional)</label>
                                <input type="email" name="customer_email" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Delivery / Pickup Option <small class="text-neutral-500 fw-normal">(Arranged on WhatsApp, no extra checkout fee)</small></label>
                                <textarea name="delivery_address" rows="2" class="form-control" placeholder="Write 'Studio Pickup (Al Aziziya)' or enter your Doha delivery address"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Order Notes (Optional)</label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Any special instructions..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 w-100 justify-content-center">
                                    <span class="btn-text">Confirm Order &amp; View Bank Transfer Details</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-8 tw-mb-6">
                    <h4 class="tw-text-xl fw-semibold tw-mb-4">Order Summary</h4>
                    <?php $grandTotal = 0; foreach ($cart as $item):
                        $sub = (float)$item['unit_price'] * (int)$item['qty'];
                        $grandTotal += $sub;
                    ?>
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <div>
                            <div class="fw-semibold"><?= htmlspecialchars($item['product_name']); ?> &times; <?= (int)$item['qty']; ?></div>
                            <?php if (!empty($item['options'])): ?><small class="text-neutral-500"><?= htmlspecialchars($item['options']); ?></small><?php endif; ?>
                        </div>
                        <div class="fw-bold">QAR <?= number_format($sub, 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between pt-2">
                        <span class="h5 fw-bold mb-0">Total</span>
                        <span class="h5 fw-bold mb-0 text-main-600">QAR <?= number_format($grandTotal, 2); ?></span>
                    </div>
                </div>

                <div class="bg-white border border-main-600 tw-rounded-xl tw-p-8">
                    <h4 class="tw-text-xl fw-semibold tw-mb-2 text-main-600">Bank Account Transfer Details</h4>
                    <p class="tw-text-sm text-neutral-600 tw-mb-4">Transfer the order total to our official bank account below:</p>
                    <table class="table table-sm table-borderless tw-text-sm mb-2">
                        <tr><td class="text-neutral-500">Bank Name:</td><td class="fw-bold"><?= htmlspecialchars($bank['bank_name'] ?? ''); ?></td></tr>
                        <tr><td class="text-neutral-500">Account Name:</td><td class="fw-bold"><?= htmlspecialchars($bank['account_name'] ?? ''); ?></td></tr>
                        <tr><td class="text-neutral-500">Account No:</td><td class="fw-bold"><?= htmlspecialchars($bank['account_number'] ?? ''); ?></td></tr>
                        <?php if (!empty($bank['iban'])): ?><tr><td class="text-neutral-500">IBAN:</td><td class="fw-bold"><?= htmlspecialchars($bank['iban']); ?></td></tr><?php endif; ?>
                        <?php if (!empty($bank['swift_code'])): ?><tr><td class="text-neutral-500">SWIFT/BIC:</td><td class="fw-bold"><?= htmlspecialchars($bank['swift_code']); ?></td></tr><?php endif; ?>
                        <?php if (!empty($bank['branch'])): ?><tr><td class="text-neutral-500">Branch:</td><td class="fw-bold"><?= htmlspecialchars($bank['branch']); ?></td></tr><?php endif; ?>
                    </table>
                    <?php if (!empty($bank['bank_instructions'])): ?>
                        <div class="bg-neutral-100 tw-p-4 tw-rounded-lg tw-text-sm mb-0"><?= nl2br(htmlspecialchars($bank['bank_instructions'])); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
