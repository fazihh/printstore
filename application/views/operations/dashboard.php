<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">My Workspace — <?php echo htmlspecialchars($this->session->userdata('user_name')); ?> <span class="badge bg-info-subtle text-info fs-12"><?php echo htmlspecialchars($role_label); ?></span></h4>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <form method="GET" class="d-inline-flex gap-2 align-items-center">
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>" class="form-control form-control-sm" onchange="this.form.submit()">
                        <a href="<?php echo base_url('Operations/sales'); ?>" class="btn btn-sm btn-primary text-nowrap">+ Log New Sale</a>
                    </form>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">My Today's Sales</p>
                            <h3 class="mb-0">QAR <?php echo number_format($summary['today_revenue'], 2); ?></h3>
                            <small class="text-muted"><?php echo (int)$summary['today_jobs']; ?> job(s) today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">My Monthly Revenue</p>
                            <h3 class="mb-0 text-primary">QAR <?php echo number_format($summary['monthly_revenue'], 2); ?></h3>
                            <small class="text-muted">Month: <?php echo htmlspecialchars($selected_month); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">My Monthly Jobs</p>
                            <h3 class="mb-0"><?php echo (int)$summary['monthly_jobs']; ?></h3>
                            <a href="<?php echo base_url('Operations/sales?month=' . urlencode($selected_month)); ?>" class="fs-12 text-decoration-underline">View All My Jobs</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">My Recent Sales &amp; Assigned Projects</h5>
                    <a href="<?php echo base_url('Operations/sales'); ?>" class="btn btn-sm btn-soft-primary">Open Full Sales Log</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sale #</th>
                                    <th>Date</th>
                                    <th>Service</th>
                                    <th>Qty</th>
                                    <th>Total (QAR)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($sales)): foreach ($sales as $s): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($s->sale_number); ?></strong></td>
                                    <td><?php echo date('d M Y', strtotime($s->sale_date)); ?></td>
                                    <td><?php echo htmlspecialchars($s->service_name); ?></td>
                                    <td><?php echo (int)$s->quantity; ?></td>
                                    <td class="fw-semibold">QAR <?php echo number_format((float)$s->total_amount, 2); ?></td>
                                    <td><span class="badge bg-warning-subtle text-warning"><?php echo ucfirst($s->job_status); ?></span></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No sales or assigned jobs yet for this month.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
