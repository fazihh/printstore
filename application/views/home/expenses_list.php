<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">Expenses &amp; Net Profit (<?php echo htmlspecialchars($selected_month); ?>)</h4>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <form method="GET" class="d-inline-flex gap-2 align-items-center">
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>" class="form-control form-control-sm" onchange="this.form.submit()">
                    </form>
                    <?php if (!empty($templates)): ?>
                        <form method="POST" action="<?php echo base_url('Admin/applyRecurringExpenses'); ?>" class="d-inline-block ms-2">
                            <input type="hidden" name="month" value="<?php echo htmlspecialchars($selected_month); ?>">
                            <button type="submit" class="btn btn-sm btn-outline-primary">Apply Recurring Monthly Expenses</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashSuccess')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashSuccess')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card mb-0"><div class="card-body">
                        <p class="text-muted text-uppercase fs-12 mb-1">Monthly Revenue</p>
                        <h4 class="mb-0 text-primary">QAR <?php echo number_format($summary['monthly_revenue'] ?? 0, 2); ?></h4>
                    </div></div>
                </div>
                <div class="col-md-3">
                    <div class="card mb-0"><div class="card-body">
                        <p class="text-muted text-uppercase fs-12 mb-1">Production Cost</p>
                        <h4 class="mb-0">QAR <?php echo number_format($summary['production_cost'] ?? 0, 2); ?></h4>
                    </div></div>
                </div>
                <div class="col-md-3">
                    <div class="card mb-0"><div class="card-body">
                        <p class="text-muted text-uppercase fs-12 mb-1">Total Expenses (Daily + Recurring)</p>
                        <h4 class="mb-0 text-warning">QAR <?php echo number_format($summary['total_expenses'] ?? 0, 2); ?></h4>
                        <small class="text-muted">Daily: QAR <?php echo number_format($summary['daily_expenses'] ?? 0, 2); ?> | Recurring: QAR <?php echo number_format($summary['recurring_expenses'] ?? 0, 2); ?></small>
                    </div></div>
                </div>
                <div class="col-md-3">
                    <?php $netProfit = $summary['net_profit'] ?? 0; ?>
                    <div class="card mb-0"><div class="card-body">
                        <p class="text-muted text-uppercase fs-12 mb-1">Net Profit</p>
                        <h4 class="mb-0 text-<?php echo $netProfit >= 0 ? 'success' : 'danger'; ?>">QAR <?php echo number_format($netProfit, 2); ?></h4>
                        <small class="text-muted">Net Cost: QAR <?php echo number_format($summary['net_cost'] ?? 0, 2); ?></small>
                    </div></div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0">Add Expense</h5></div>
                        <div class="card-body">
                            <form method="POST" action="<?php echo base_url('Admin/addExpense'); ?>">
                                <div class="mb-3">
                                    <label class="form-label">Expense Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" required placeholder="e.g., Studio Rent / CMYK Ink">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <select name="category" class="form-select">
                                        <option value="Ink &amp; Paper">Ink &amp; Paper</option>
                                        <option value="Rent">Studio Rent</option>
                                        <option value="Salaries">Staff Salaries</option>
                                        <option value="Utilities">Electricity &amp; Internet</option>
                                        <option value="Machine Maintenance">Machine Maintenance</option>
                                        <option value="Marketing">Marketing</option>
                                        <option value="General">General</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Expense Type</label>
                                    <select name="expense_type" id="expType" class="form-select">
                                        <option value="daily">Daily Expense</option>
                                        <option value="monthly_recurring">Monthly Recurring Expense</option>
                                    </select>
                                </div>
                                <div class="mb-3 form-check" id="expTplWrap" style="display:none;">
                                    <input type="checkbox" class="form-check-input" name="save_as_template" value="1" id="expTplCheck">
                                    <label class="form-check-label" for="expTplCheck">Save as recurring template for future months</label>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Amount (QAR) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Date</label>
                                        <input type="date" name="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" rows="2" class="form-control"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Save Expense</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0">Recorded Expenses (<?php echo htmlspecialchars($selected_month); ?>)</h5></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Type</th>
                                            <th>Amount (QAR)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($expenses)): foreach ($expenses as $e): ?>
                                        <tr>
                                            <td><small><?php echo date('d M Y', strtotime($e->expense_date)); ?></small></td>
                                            <td><strong><?php echo htmlspecialchars($e->title); ?></strong><?php if (!empty($e->notes)): ?><br><small class="text-muted"><?php echo htmlspecialchars($e->notes); ?></small><?php endif; ?></td>
                                            <td><?php echo htmlspecialchars($e->category); ?></td>
                                            <td><span class="badge bg-<?php echo $e->expense_type === 'monthly_recurring' ? 'info' : 'secondary'; ?>"><?php echo $e->expense_type === 'monthly_recurring' ? 'Monthly Recurring' : 'Daily'; ?></span></td>
                                            <td class="fw-bold">QAR <?php echo number_format((float)$e->amount, 2); ?></td>
                                            <td>
                                                <form method="post" action="<?php echo base_url('Admin/deleteExpense/' . (int)$e->id . '?month=' . urlencode($selected_month)); ?>" class="d-inline" onsubmit="return confirm('Delete this expense?');">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">&times;</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; else: ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">No expenses recorded for <?php echo htmlspecialchars($selected_month); ?>.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('expType').addEventListener('change', function() {
    document.getElementById('expTplWrap').style.display = this.value === 'monthly_recurring' ? 'block' : 'none';
});
</script>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
