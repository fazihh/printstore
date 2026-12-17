<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Staff &amp; Role Management</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?php echo base_url('Admin'); ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Staff</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashSuccess')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashSuccess')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0">Add Staff Member</h5></div>
                        <div class="card-body">
                            <form method="POST" action="<?php echo base_url('Admin/addStaff'); ?>">
                                <div class="mb-3">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required placeholder="e.g., Ahmed Designer">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Login Username <span class="text-danger">*</span></label>
                                    <input type="text" name="user_name" class="form-control" required placeholder="e.g., ahmed">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" required minlength="6">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role <span class="text-danger">*</span></label>
                                    <select name="role_id" class="form-select" required>
                                        <option value="2">Designer (Own Projects &amp; Own Sales)</option>
                                        <option value="3">Counter / Sales Staff (Own Counter Sales)</option>
                                        <option value="1">Admin / Owner (Full Access)</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Create Staff Account</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0">Team Accounts</h5></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($staff as $st): ?>
                                        <tr>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($st->name); ?></td>
                                            <td><code><?php echo htmlspecialchars($st->user_name); ?></code></td>
                                            <td>
                                                <?php if ((int)$st->role_id === 1): ?>
                                                    <span class="badge bg-danger-subtle text-danger">Admin / Owner</span>
                                                <?php elseif ((int)$st->role_id === 2): ?>
                                                    <span class="badge bg-info-subtle text-info">Designer</span>
                                                <?php else: ?>
                                                    <span class="badge bg-primary-subtle text-primary">Counter Staff</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo (int)$st->status === 1 ? 'success' : 'secondary'; ?>">
                                                    <?php echo (int)$st->status === 1 ? 'Active' : 'Disabled'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ((int)$st->id !== (int)$this->session->userdata('user_id')): ?>
                                                    <form method="post" action="<?php echo base_url('Admin/toggleStaffStatus/' . (int)$st->id); ?>" class="d-inline">
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                            <?php echo (int)$st->status === 1 ? 'Disable' : 'Enable'; ?>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <small class="text-muted">You</small>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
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

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
