<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Your Cart | Printstore Qatar',
    'page_heading'     => 'Shopping Cart',
    'breadcrumb_label' => 'Cart',
]); ?>

<section class="cart-section py-120">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center tw-mb-8 tw-gap-3">
            <div>
                <h2 class="tw-text-3xl fw-semibold tw-mb-1">Your Printing Cart</h2>
                <p class="text-neutral-600 mb-0">Quantities and tier prices update automatically. No account required.</p>
            </div>
            <?php if (!empty($cart)): ?>
                <a href="<?= base_url('Home/clearCart'); ?>" class="btn btn-outline-danger" onclick="return confirm('Remove all items from your cart?');">Clear Cart</a>
            <?php endif; ?>
        </div>

        <?php if (empty($cart)): ?>
            <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-12 text-center">
                <h4 class="tw-mb-3">Your cart is empty</h4>
                <p class="text-neutral-600 tw-mb-6">Browse our products or request a custom printing quote.</p>
                <div class="d-flex justify-content-center tw-gap-4 flex-wrap">
                    <a href="<?= base_url('shop'); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600"><span class="btn-text">Browse Products</span></a>
                    <a href="<?= base_url('quote'); ?>" class="btn bg-main-600 hover-bg-animation"><span class="btn-text">Get a Quote</span></a>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white border border-neutral-100 tw-rounded-xl overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="tw-p-4">Product</th>
                                <th class="tw-p-4">Options &amp; Artwork</th>
                                <th class="tw-p-4">Unit Price</th>
                                <th class="tw-p-4" style="width:175px;">Quantity</th>
                                <th class="tw-p-4">Subtotal</th>
                                <th class="tw-p-4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grandTotal = $summary['grand_total'] ?? 0;
                            foreach ($cart as $rowId => $item):
                                $moq = max(1, (int)($item['moq'] ?? 1));
                                $sub = (float)$item['unit_price'] * (int)$item['qty'];
                                $cartImg = ps_resolve_image([
                                    !empty($item['image']) ? 'uploads/products/' . $item['image'] : '',
                                    !empty($item['category_image']) ? 'uploads/categories/' . $item['category_image'] : '',
                                ], 'user_assets/images/thumbs/product-img1.png');
                            ?>
                            <tr data-row-id="<?= htmlspecialchars($rowId); ?>" data-moq="<?= $moq; ?>">
                                <td class="tw-p-4">
                                    <div class="d-flex align-items-center tw-gap-3">
                                        <img src="<?= $cartImg; ?>" alt="<?= htmlspecialchars($item['product_name']); ?>" style="width:64px; height:64px; object-fit:cover;" class="tw-rounded-lg border flex-shrink-0">
                                        <div>
                                            <a href="<?= base_url('product/' . ($item['slug'] ?: $item['product_id'])); ?>" class="fw-bold text-heading hover-text-main-600 text-decoration-none d-block">
                                                <?= htmlspecialchars($item['product_name']); ?>
                                            </a>
                                            <?php if ($moq > 1): ?>
                                                <small class="text-neutral-500">Min Order: <?= $moq; ?> pcs</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="tw-p-4">
                                    <small class="text-neutral-600 d-block tw-mb-1"><?= htmlspecialchars($item['options'] ?: 'Standard'); ?></small>
                                    <?php if (!empty($item['artwork_file'])): ?>
                                        <div class="d-flex flex-wrap align-items-center tw-gap-2 tw-mb-1">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                File: <?= htmlspecialchars($item['artwork_name'] ?? $item['artwork_file']); ?>
                                            </span>
                                            <a href="<?= base_url('Home/removeCartArtwork/' . $rowId); ?>" class="small text-danger text-decoration-none" onclick="return confirm('Remove uploaded artwork file?');">Remove file</a>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?= base_url('Home/updateCartArtwork/' . $rowId); ?>" method="POST" enctype="multipart/form-data" class="d-inline-block">
                                        <label class="btn btn-outline-secondary py-1 px-2" style="font-size:12px; cursor:pointer; border-radius:6px;">
                                            <?= !empty($item['artwork_file']) ? 'Replace Artwork' : '+ Upload Artwork (Optional)'; ?>
                                            <input type="file" name="artwork" class="d-none" accept=".pdf,.ai,.eps,.psd,.png,.jpg,.jpeg,.webp,.zip" onchange="this.form.submit()">
                                        </label>
                                    </form>
                                </td>
                                <td class="tw-p-4">
                                    <span class="ps-row-unit fw-semibold">QAR <?= number_format((float)$item['unit_price'], 2); ?></span>
                                </td>
                                <td class="tw-p-4">
                                    <div class="input-group input-group-sm" style="max-width:145px;">
                                        <button type="button" class="btn btn-outline-secondary ps-qty-dec" style="border-radius:6px 0 0 6px; padding:4px 10px;">&minus;</button>
                                        <input type="number" class="form-control text-center ps-qty-input" value="<?= (int)$item['qty']; ?>" min="<?= $moq; ?>">
                                        <button type="button" class="btn btn-outline-secondary ps-qty-inc" style="border-radius:0 6px 6px 0; padding:4px 10px;">+</button>
                                    </div>
                                    <small class="text-danger d-none ps-moq-hint">Min: <?= $moq; ?> pcs</small>
                                </td>
                                <td class="tw-p-4 fw-bold text-main-600">
                                    <span class="ps-row-subtotal">QAR <?= number_format($sub, 2); ?></span>
                                </td>
                                <td class="tw-p-4 text-end">
                                    <a href="<?= base_url('Home/removeCart/' . $rowId); ?>" class="text-danger fs-5 text-decoration-none" onclick="return confirm('Remove this item from cart?');">&times;</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="bg-neutral-100 d-flex flex-wrap justify-content-between align-items-center tw-gap-4 tw-p-6">
                    <div>
                        <a href="<?= base_url('shop'); ?>" class="btn bg-white text-heading border">Continue Shopping</a>
                        <span class="tw-text-sm text-neutral-600 tw-ms-3">Delivery / Pickup arranged via WhatsApp</span>
                    </div>
                    <div class="text-end">
                        <div class="h4 fw-bold tw-mb-3">Total: <span id="psGrandTotal" class="text-main-600">QAR <?= number_format($grandTotal, 2); ?></span></div>
                        <div class="d-flex flex-wrap tw-gap-3 justify-content-end">
                            <a href="<?= base_url('checkout'); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600"><span class="btn-text">Proceed to Checkout (Bank Transfer)</span></a>
                            <a id="psCartWhatsappBtn" href="<?= htmlspecialchars($summary['whatsapp_url']); ?>" target="_blank" rel="noopener" class="btn" style="background:#25D366;color:#fff;border-radius:50px;">
                                <i class="ph-fill ph-whatsapp-logo tw-me-1"></i> Order Cart via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($cart)): ?>
<script>
(function() {
    const endpoint = <?= json_encode(base_url('Home/updateCartAjax')); ?>;
    const grandTotalEl = document.getElementById('psGrandTotal');
    const waBtn = document.getElementById('psCartWhatsappBtn');
    const headerBadges = document.querySelectorAll('.ph-shopping-cart + span');

    function sendQtyUpdate(row, newQty) {
        const rowId = row.dataset.rowId;
        const moq = parseInt(row.dataset.moq || '1', 10);
        const input = row.querySelector('.ps-qty-input');
        const moqHint = row.querySelector('.ps-moq-hint');

        let qty = parseInt(newQty || moq, 10);
        if (isNaN(qty) || qty < moq) {
            qty = moq;
            if (moqHint) moqHint.classList.remove('d-none');
        } else if (moqHint) {
            moqHint.classList.add('d-none');
        }
        input.value = qty;

        const body = new URLSearchParams();
        body.append('row_id', rowId);
        body.append('qty', qty);

        fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString()
        })
        .then(r => r.json())
        .then(res => {
            if (!res.status) return;
            input.value = res.qty;
            row.querySelector('.ps-row-unit').textContent = 'QAR ' + res.unit_price;
            row.querySelector('.ps-row-subtotal').textContent = 'QAR ' + res.line_total;
            if (grandTotalEl) grandTotalEl.textContent = 'QAR ' + res.grand_total;
            if (waBtn && res.whatsapp_url) waBtn.href = res.whatsapp_url;
            headerBadges.forEach(b => b.textContent = res.cart_count);
        })
        .catch(() => {});
    }

    document.querySelectorAll('tr[data-row-id]').forEach(row => {
        const input = row.querySelector('.ps-qty-input');
        const decBtn = row.querySelector('.ps-qty-dec');
        const incBtn = row.querySelector('.ps-qty-inc');
        const moq = parseInt(row.dataset.moq || '1', 10);

        let debounceTimer = null;
        decBtn.addEventListener('click', () => {
            const cur = parseInt(input.value || moq, 10);
            sendQtyUpdate(row, Math.max(moq, cur - 1));
        });
        incBtn.addEventListener('click', () => {
            const cur = parseInt(input.value || moq, 10);
            sendQtyUpdate(row, cur + 1);
        });
        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => sendQtyUpdate(row, input.value), 300);
        });
    });
})();
</script>
<?php endif; ?>

<?php $this->load->view('includes/user_footer'); ?>
