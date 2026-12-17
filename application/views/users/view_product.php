<?php
$metaTitle = !empty($product->seo_title) ? $product->seo_title : ($product->product_name . ' | Printstore Qatar');
$this->load->view('includes/user_header', [
    'meta_title'       => $metaTitle,
    'meta_description' => $product->seo_description ?? $product->short_description ?? '',
    'page_heading'     => $product->product_name,
    'breadcrumb_label' => $product->category_name ?: 'Product Details',
]);

$hasDiscount = !empty($product->discount_price) && (float)$product->discount_price > 0 && (float)$product->discount_price < (float)$product->price;
$basePrice   = $hasDiscount ? (float)$product->discount_price : (float)$product->price;
$moq         = max(1, (int)($product->moq ?: 1));
$mainImg     = ps_resolve_image([
    !empty($product->main_image) ? 'uploads/products/' . $product->main_image : '',
    !empty($product->category_image) ? 'uploads/categories/' . $product->category_image : '',
], 'user_assets/images/thumbs/product-img1.png');

$sizes     = array_filter(array_map('trim', explode(',', (string)$product->size)));
$papers    = array_filter(array_map('trim', explode(',', (string)$product->paper_type)));
$colors    = array_filter(array_map('trim', explode(',', (string)$product->color)));
$materials = array_filter(array_map('trim', explode(',', (string)$product->material)));
?>

<section class="py-120">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-5">
                <div class="border border-neutral-100 tw-rounded-xl tw-p-4 bg-white tw-mb-4">
                    <img id="psMainProductImg" src="<?= $mainImg; ?>" alt="<?= htmlspecialchars($product->product_name); ?>" class="img-fluid w-100 tw-rounded-lg" style="max-height:420px; object-fit:contain;">
                </div>
                <?php if (!empty($gallery)): ?>
                <div class="d-flex flex-wrap tw-gap-3">
                    <img src="<?= $mainImg; ?>" class="tw-rounded-lg border" style="width:72px; height:72px; object-fit:cover; cursor:pointer;" onclick="document.getElementById('psMainProductImg').src=this.src;">
                    <?php foreach ($gallery as $g):
                        $gPath = 'uploads/products/' . $g->image;
                        if (!is_file(FCPATH . $gPath)) continue;
                    ?>
                        <img src="<?= base_url($gPath); ?>" class="tw-rounded-lg border" style="width:72px; height:72px; object-fit:cover; cursor:pointer;" onclick="document.getElementById('psMainProductImg').src=this.src;">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <?php if (!empty($product->category_name)): ?>
                    <span class="subtitle border border-main-600 rounded-pill tw-px-4 tw-py-1 text-main-600 d-inline-block tw-text-xs text-uppercase tw-mb-3"><?= htmlspecialchars($product->category_name); ?></span>
                <?php endif; ?>
                <h2 class="tw-text-3xl fw-semibold tw-mb-3"><?= htmlspecialchars($product->product_name); ?></h2>

                <div class="tw-mb-4">
                    <span class="h3 fw-bold text-main-600" id="psUnitPriceLabel">QAR <?= number_format($basePrice, 2); ?></span>
                    <small class="text-neutral-600">/ unit</small>
                    <?php if ($hasDiscount): ?>
                        <span class="text-neutral-500 text-decoration-line-through tw-ms-2">QAR <?= number_format((float)$product->price, 2); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product->short_description)): ?>
                    <p class="text-body tw-mb-4"><?= nl2br(htmlspecialchars($product->short_description)); ?></p>
                <?php endif; ?>

                <div class="d-flex flex-wrap tw-gap-4 tw-text-sm text-neutral-600 tw-mb-4">
                    <span><strong>Min Order (MOQ):</strong> <?= $moq; ?> pcs</span>
                    <?php if (!empty($product->turnaround_time)): ?>
                        <span><strong>Turnaround:</strong> <?= htmlspecialchars($product->turnaround_time); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($tiers) && ($product->pricing_type ?? 'fixed') === 'tiered'): ?>
                <div class="tw-mb-6">
                    <h6 class="fw-bold tw-mb-2">Bulk Tier Pricing (QAR)</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light"><tr><th>Quantity</th><th>Price per Unit</th></tr></thead>
                            <tbody>
                                <?php foreach ($tiers as $t): ?>
                                <tr>
                                    <td><?= (int)$t->min_qty; ?><?= !empty($t->max_qty) ? ' - ' . (int)$t->max_qty : '+'; ?></td>
                                    <td class="fw-bold text-main-600">QAR <?= number_format((float)$t->price, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <form action="<?= base_url('Home/addToCart'); ?>" method="POST" enctype="multipart/form-data" class="border border-neutral-100 tw-rounded-xl tw-p-6 bg-neutral-100">
                    <input type="hidden" name="product_id" value="<?= (int)$product->id; ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantity</label>
                            <input type="number" name="quantity" id="psQty" class="form-control" min="<?= $moq; ?>" value="<?= $moq; ?>" required>
                        </div>
                        <?php if (!empty($sizes)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Size</label>
                            <select name="size" id="psSize" class="form-select">
                                <?php foreach ($sizes as $s): ?><option value="<?= htmlspecialchars($s); ?>"><?= htmlspecialchars($s); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($papers)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Paper / Finish</label>
                            <select name="paper_type" id="psPaper" class="form-select">
                                <?php foreach ($papers as $pOpt): ?><option value="<?= htmlspecialchars($pOpt); ?>"><?= htmlspecialchars($pOpt); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($colors)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Color</label>
                            <select name="color" id="psColor" class="form-select">
                                <?php foreach ($colors as $cOpt): ?><option value="<?= htmlspecialchars($cOpt); ?>"><?= htmlspecialchars($cOpt); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($materials)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Material</label>
                            <select name="material" id="psMaterial" class="form-select">
                                <?php foreach ($materials as $mOpt): ?><option value="<?= htmlspecialchars($mOpt); ?>"><?= htmlspecialchars($mOpt); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Upload Design / Artwork <small class="text-muted">(Optional — PDF, AI, PNG, JPG, ZIP)</small></label>
                            <input type="file" name="artwork" class="form-control bg-white" accept=".pdf,.ai,.eps,.psd,.png,.jpg,.jpeg,.webp,.zip">
                        </div>

                        <div class="col-12 d-flex justify-content-between align-items-center bg-white tw-p-4 tw-rounded-lg border">
                            <span class="fw-semibold">Estimated Total:</span>
                            <span class="h4 fw-bold mb-0 text-main-600" id="psTotalPriceLabel">QAR <?= number_format($basePrice * $moq, 2); ?></span>
                        </div>

                        <div class="col-12 d-flex flex-wrap tw-gap-3 tw-mt-2">
                            <button type="submit" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 flex-grow-1 justify-content-center">
                                <span class="btn-text">Add to Cart (Bank Transfer)</span>
                            </button>
                            <a id="psWhatsappOrderBtn" href="#" target="_blank" rel="noopener" class="btn flex-grow-1 justify-content-center" style="background:#25D366;color:#fff;border-radius:50px;">
                                <i class="ph-fill ph-whatsapp-logo tw-me-1"></i> Order on WhatsApp
                            </a>
                            <a href="<?= base_url('quote?product=' . urlencode($product->product_name)); ?>" class="btn bg-main-600 hover-bg-animation justify-content-center">
                                <span class="btn-text">Custom Quote</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($product->description)): ?>
        <div class="tw-mt-12 tw-pt-8 border-top border-neutral-100">
            <h3 class="tw-text-2xl fw-semibold tw-mb-4">Product Description</h3>
            <div><?= $product->description; ?></div>
        </div>
        <?php endif; ?>

        <?php if (!empty($related_products) && count($related_products) > 1): ?>
        <div class="tw-mt-12 tw-pt-8 border-top border-neutral-100">
            <h3 class="tw-text-2xl fw-semibold tw-mb-6">Related Products</h3>
            <div class="row gy-4">
                <?php foreach (array_slice($related_products, 0, 3) as $rp): if ($rp->id == $product->id) continue; ?>
                    <?php $this->load->view('includes/product_card', ['p' => $rp]); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
(function() {
    const basePrice = <?= json_encode($basePrice); ?>;
    const pricingType = <?= json_encode($product->pricing_type ?? 'fixed'); ?>;
    const moq = <?= (int)$moq; ?>;
    const tiers = <?php
        $sortedTiers = $tiers ?? [];
        usort($sortedTiers, function($a, $b) { return (int)$b->min_qty <=> (int)$a->min_qty; });
        echo json_encode(array_map(function($t){
            return ['min' => (int)$t->min_qty, 'max' => (int)$t->max_qty, 'price' => (float)$t->price];
        }, $sortedTiers));
    ?>;
    const productName = <?= json_encode($product->product_name); ?>;
    const productUrl = <?= json_encode(base_url('product/' . ($product->slug ?: $product->id))); ?>;

    const qtyEl = document.getElementById('psQty');
    const unitEl = document.getElementById('psUnitPriceLabel');
    const totalEl = document.getElementById('psTotalPriceLabel');
    const waBtn = document.getElementById('psWhatsappOrderBtn');

    function updateCalc() {
        const qty = Math.max(moq, parseInt(qtyEl.value || moq, 10));
        let unit = basePrice;
        if (pricingType === 'tiered') {
            for (const t of tiers) {
                if (qty >= t.min && (t.max === 0 || qty <= t.max)) {
                    unit = t.price;
                    break;
                }
            }
        }
        const total = unit * qty;
        unitEl.textContent = 'QAR ' + unit.toFixed(2);
        totalEl.textContent = 'QAR ' + total.toFixed(2);

        const opts = [];
        ['psSize', 'psPaper', 'psColor', 'psMaterial'].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.value) opts.push(el.previousElementSibling.textContent + ': ' + el.value);
        });

        const msg = `Hello PRINTSTORE! I would like to order:\n*Product:* ${productName}\n*Quantity:* ${qty}\n`
            + (opts.length ? `*Options:* ${opts.join(', ')}\n` : '')
            + `*Estimated Total:* QAR ${total.toFixed(2)}\n*Link:* ${productUrl}`;
        waBtn.href = 'https://wa.me/97431166554?text=' + encodeURIComponent(msg);
    }

    qtyEl.addEventListener('input', updateCalc);
    ['psSize', 'psPaper', 'psColor', 'psMaterial'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateCalc);
    });
    updateCalc();
})();
</script>

<?php $this->load->view('includes/user_footer'); ?>
