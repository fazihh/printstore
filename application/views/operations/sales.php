<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">Daily Sales &amp; Job Entry <?php echo !$is_admin ? '<small class="text-muted fs-13">(My Sales &amp; Assigned Jobs)</small>' : ''; ?></h4>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <form method="GET" class="d-inline-flex gap-2 align-items-center">
                        <label class="form-label mb-0 small text-muted">Month:</label>
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>" class="form-control form-control-sm" onchange="this.form.submit()">
                    </form>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashSuccess')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashSuccess')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Today's <?php echo $is_admin ? 'Total' : 'My'; ?> Sales</p>
                            <h4 class="mb-0">QAR <span id="sumTodayRevenue"><?php echo number_format($summary['today_revenue'], 2); ?></span></h4>
                            <small class="text-muted"><span id="sumTodayJobs"><?php echo (int)$summary['today_jobs']; ?></span> job(s) today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Monthly <?php echo $is_admin ? 'Total' : 'My'; ?> Revenue (<?php echo htmlspecialchars($selected_month); ?>)</p>
                            <h4 class="mb-0 text-primary">QAR <span id="sumMonthRevenue"><?php echo number_format($summary['monthly_revenue'], 2); ?></span></h4>
                            <small class="text-muted"><span id="sumMonthJobs"><?php echo (int)$summary['monthly_jobs']; ?></span> job(s) this month</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Logged In As</p>
                            <h5 class="mb-0"><?php echo htmlspecialchars($this->session->userdata('user_name')); ?></h5>
                            <small class="text-success">All new sales auto-attributed to your account</small>
                        </div>
                    </div>
                </div>
            </div>

            <?php
                $csrfField = '';
                if ($this->config->item('csrf_protection')) {
                    $csrfField = '<input type="hidden" name="' . html_escape($this->security->get_csrf_token_name()) . '" value="' . html_escape($this->security->get_csrf_hash()) . '">';
                }
            ?>
            <div class="card mb-4 border-primary">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="card-title mb-0">Quick Sale Entry</h5>
                    <small class="text-muted">Pick the service, check the total, press <kbd>Enter</kbd>. The form clears for the next sale.</small>
                </div>
                <div class="card-body">
                    <div id="qsAlert" class="alert d-none py-2 mb-3" role="status"></div>
                    <form method="POST" action="<?php echo base_url('Operations/addSale'); ?>" id="quickSaleForm" autocomplete="off">
                        <?php echo $csrfField; ?>
                        <div class="row g-2 align-items-end">
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label mb-1">Service <span class="text-danger">*</span></label>
                                <select name="service_id" id="opServiceId" class="form-select" autofocus>
                                    <option value="0">-- Other (type name) --</option>
                                    <?php foreach ($services as $sv): ?>
                                        <option value="<?php echo (int)$sv->id; ?>" data-unit="<?php echo htmlspecialchars($sv->pricing_unit ?? 'piece'); ?>">
                                            <?php echo htmlspecialchars($sv->product_name); ?> (<?php echo $sv->pricing_type === 'tiered' ? 'Tiered' : 'QAR ' . number_format((float)$sv->price, 2); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6" id="opCustomServiceWrap">
                                <label class="form-label mb-1">Service Name <span class="text-danger">*</span></label>
                                <input type="text" name="service_name_custom" id="opCustomName" class="form-control" placeholder="e.g., Custom Banner">
                            </div>
                            <div class="col-lg-1 col-4">
                                <label class="form-label mb-1">Qty</label>
                                <input type="number" name="quantity" id="opQty" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="col-lg-1 col-4 op-size d-none">
                                <label class="form-label mb-1">W (m)</label>
                                <input type="number" step="0.01" min="0" name="width_m" id="opWidth" class="form-control" placeholder="0.00">
                            </div>
                            <div class="col-lg-1 col-4 op-size d-none">
                                <label class="form-label mb-1">H (m)</label>
                                <input type="number" step="0.01" min="0" name="height_m" id="opHeight" class="form-control" placeholder="0.00">
                            </div>
                            <div class="col-lg-2 col-6">
                                <label class="form-label mb-1 fw-bold text-primary">Total (QAR)</label>
                                <input type="number" step="0.01" min="0" name="total_amount" id="opTotal" class="form-control fw-bold" value="0.00" required>
                            </div>
                            <div class="col-lg-2 col-6">
                                <label class="form-label mb-1">Payment</label>
                                <select name="payment_method" id="opPayMethod" class="form-select">
                                    <option value="cash">Cash</option>
                                    <option value="card">Card / POS</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="credit">Credit / Due</option>
                                </select>
                            </div>
                            <div class="col-lg-auto col-12 d-grid">
                                <button type="submit" class="btn btn-primary px-4" id="qsSubmit"><i class="las la-plus"></i> Add Sale</button>
                            </div>
                        </div>

                        <div class="mt-2">
                            <a href="#qsMore" class="small" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="qsMore">More details (date, price breakdown, cost, designer, notes)</a>
                        </div>
                        <div class="collapse" id="qsMore">
                            <div class="row g-2 mt-1">
                                <div class="col-md-2">
                                    <label class="form-label mb-1">Sale Date</label>
                                    <input type="date" name="sale_date" id="opDate" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-1">Unit Price (QAR)</label>
                                    <input type="number" step="0.01" min="0" name="unit_price" id="opUnitPrice" class="form-control" value="0.00">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-1">Add-on / Finish (QAR)</label>
                                    <input type="number" step="0.01" min="0" name="addon_price" id="opAddon" class="form-control" value="0.00">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-1">Production Cost (QAR)</label>
                                    <input type="number" step="0.01" min="0" name="production_cost" id="opCost" class="form-control" value="0.00">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-1">Payment Status</label>
                                    <select name="payment_status" id="opPayStatus" class="form-select">
                                        <option value="paid">Paid</option>
                                        <option value="partial">Partial</option>
                                        <option value="unpaid">Unpaid</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-1">Assign Designer</label>
                                    <select name="assigned_designer_id" id="opDesigner" class="form-select">
                                        <option value="">-- None --</option>
                                        <?php foreach ($designers as $des): ?>
                                            <option value="<?php echo (int)$des->id; ?>"><?php echo htmlspecialchars($des->name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label mb-1">Specifications</label>
                                    <input type="text" name="specifications" id="opSpecs" class="form-control" placeholder="e.g., 350gsm Matte, Double-sided">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label mb-1">Notes</label>
                                    <input type="text" name="notes" id="opNotes" class="form-control">
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="mt-3 small text-muted" id="qsSession" style="display:none">
                        Added in this session: <strong id="qsCount">0</strong> sale(s), <strong>QAR <span id="qsSum">0.00</span></strong>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Sales &amp; Jobs Log (<?php echo htmlspecialchars($selected_month); ?>)</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sale # &amp; Date</th>
                                    <th>Service &amp; Specs</th>
                                    <th>Qty / Size</th>
                                    <th>Total (QAR)</th>
                                    <?php if ($is_admin): ?><th>Cost / Margin</th><?php endif; ?>
                                    <th>Staff / Designer</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="salesTbody">
                                <?php if (!empty($sales)): foreach ($sales as $s): ?>
                                    <?php $this->load->view('operations/_sale_row', ['s' => $s, 'is_admin' => $is_admin, 'selected_month' => $selected_month]); ?>
                                <?php endforeach; else: ?>
                                <tr id="salesEmptyRow"><td colspan="<?php echo $is_admin ? 7 : 6; ?>" class="text-center text-muted py-4">No sales recorded for <?php echo htmlspecialchars($selected_month); ?>.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
(function() {
    const calcUrl = <?php echo json_encode(base_url('Operations/calcServicePriceAjax')); ?>;
    const selectedMonth = <?php echo json_encode($selected_month); ?>;
    const form = document.getElementById('quickSaleForm');
    const serviceEl = document.getElementById('opServiceId');
    const customWrap = document.getElementById('opCustomServiceWrap');
    const customName = document.getElementById('opCustomName');
    const qtyEl = document.getElementById('opQty');
    const wEl = document.getElementById('opWidth');
    const hEl = document.getElementById('opHeight');
    const unitEl = document.getElementById('opUnitPrice');
    const addonEl = document.getElementById('opAddon');
    const totalEl = document.getElementById('opTotal');
    const costEl = document.getElementById('opCost');
    const submitBtn = document.getElementById('qsSubmit');
    const alertEl = document.getElementById('qsAlert');
    const tbody = document.getElementById('salesTbody');
    let totalTouched = false;   // staff typed a total by hand: don't overwrite it
    let costTouched = false;
    let calcSeq = 0;
    let sessionCount = 0, sessionSum = 0;

    function showAlert(kind, text) {
        alertEl.className = 'alert alert-' + kind + ' py-2 mb-3';
        alertEl.textContent = text;
    }

    function selectedUnit() {
        const opt = serviceEl.options[serviceEl.selectedIndex];
        return opt ? (opt.getAttribute('data-unit') || 'piece') : 'piece';
    }

    function toggleFields() {
        const sid = parseInt(serviceEl.value || '0', 10);
        customWrap.style.display = sid > 0 ? 'none' : '';
        customName.required = sid <= 0;
        const showSize = sid <= 0 || selectedUnit() === 'sqm';
        document.querySelectorAll('.op-size').forEach(el => el.classList.toggle('d-none', !showSize));
    }

    function recalcManual() {
        if (totalTouched) return;
        const qty = Math.max(1, parseInt(qtyEl.value || '1', 10));
        const w = parseFloat(wEl.value || '0');
        const h = parseFloat(hEl.value || '0');
        const area = (w > 0 && h > 0) ? (w * h) : 1;
        const unit = parseFloat(unitEl.value || '0');
        const addon = parseFloat(addonEl.value || '0');
        totalEl.value = ((unit * area * qty) + addon).toFixed(2);
    }

    function recalcFromService() {
        toggleFields();
        const sid = parseInt(serviceEl.value || '0', 10);
        if (sid <= 0) { recalcManual(); return; }
        const seq = ++calcSeq;
        const body = new URLSearchParams({
            service_id: sid,
            quantity: qtyEl.value || 1,
            width_m: wEl.value || 0,
            height_m: hEl.value || 0,
            addon_price: addonEl.value || 0
        });
        fetch(calcUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: body
        })
        .then(r => r.json())
        .then(res => {
            if (seq !== calcSeq || !res.status) return;
            unitEl.value = Number(res.unit_price).toFixed(2);
            if (!totalTouched) totalEl.value = Number(res.total_amount).toFixed(2);
            if (!costTouched) costEl.value = Number(res.production_cost || 0).toFixed(2);
        })
        .catch(() => {});
    }

    function resetForNextSale() {
        // Keep date, payment method and status, so a run of similar sales is fast.
        serviceEl.value = '0';
        customName.value = '';
        qtyEl.value = '1';
        wEl.value = ''; hEl.value = '';
        unitEl.value = '0.00'; addonEl.value = '0.00';
        totalEl.value = '0.00'; costEl.value = '0.00';
        document.getElementById('opSpecs').value = '';
        document.getElementById('opNotes').value = '';
        document.getElementById('opDesigner').value = '';
        totalTouched = false; costTouched = false;
        toggleFields();
        serviceEl.focus();
    }

    serviceEl.addEventListener('change', () => { totalTouched = false; costTouched = false; recalcFromService(); });
    [qtyEl, wEl, hEl, addonEl].forEach(el => el.addEventListener('input', recalcFromService));
    unitEl.addEventListener('input', () => { totalTouched = false; recalcManual(); });
    totalEl.addEventListener('input', () => { totalTouched = true; });
    costEl.addEventListener('input', () => { costTouched = true; });

    // Enter on a dropdown saves the sale too (text and number boxes already do).
    form.querySelectorAll('select').forEach(sel => sel.addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : submitBtn.click(); }
    }));

    form.addEventListener('submit', function(e) {
        if (!window.fetch || !window.FormData) return; // old browser: normal page submit
        e.preventDefault();
        if (!form.reportValidity()) return;
        submitBtn.disabled = true;
        fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: new FormData(form)
        })
        .then(r => r.json())
        .then(res => {
            if (!res.status) { showAlert('danger', res.message || 'Could not save the sale.'); return; }
            if (res.month === selectedMonth) {
                const empty = document.getElementById('salesEmptyRow');
                if (empty) empty.remove();
                tbody.insertAdjacentHTML('afterbegin', res.row_html);
                const tr = tbody.firstElementChild;
                if (tr) { tr.classList.add('table-success'); setTimeout(() => tr.classList.remove('table-success'), 2500); }
            }
            if (res.summary) {
                document.getElementById('sumTodayRevenue').textContent = res.summary.today_revenue;
                document.getElementById('sumTodayJobs').textContent = res.summary.today_jobs;
                if (res.month === selectedMonth) {
                    document.getElementById('sumMonthRevenue').textContent = res.summary.monthly_revenue;
                    document.getElementById('sumMonthJobs').textContent = res.summary.monthly_jobs;
                }
            }
            sessionCount++; sessionSum += Number(res.total_amount || 0);
            document.getElementById('qsSession').style.display = '';
            document.getElementById('qsCount').textContent = sessionCount;
            document.getElementById('qsSum').textContent = sessionSum.toFixed(2);
            showAlert('success', res.message);
            resetForNextSale();
        })
        .catch(() => showAlert('danger', 'Could not save the sale. Reload the page and try again.'))
        .finally(() => { submitBtn.disabled = false; });
    });

    toggleFields();
})();
</script>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
