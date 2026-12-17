<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php /* One row of the Sales & Jobs log. Needs $s, $is_admin, $selected_month. */ ?>
<tr>
    <td>
        <strong><?php echo htmlspecialchars($s->sale_number); ?></strong><br>
        <small class="text-muted"><?php echo date('d M Y', strtotime($s->sale_date)); ?></small>
    </td>
    <td>
        <strong><?php echo htmlspecialchars($s->service_name); ?></strong>
        <?php if (!empty($s->specifications)): ?><br><small class="text-muted"><?php echo htmlspecialchars($s->specifications); ?></small><?php endif; ?>
    </td>
    <td>
        <?php echo (int)$s->quantity; ?>
        <?php if (!empty($s->width_m) && !empty($s->height_m)): ?>
            <br><small class="text-muted"><?php echo $s->width_m . 'm &times; ' . $s->height_m . 'm'; ?></small>
        <?php endif; ?>
    </td>
    <td>
        <strong>QAR <?php echo number_format((float)$s->total_amount, 2); ?></strong><br>
        <small class="badge bg-light text-dark border"><?php echo strtoupper($s->payment_method); ?> &bull; <?php echo ucfirst($s->payment_status); ?></small>
    </td>
    <?php if ($is_admin):
        $margin = (float)$s->total_amount - (float)$s->production_cost;
    ?>
    <td>
        <small class="text-muted d-block">Cost: QAR <?php echo number_format((float)$s->production_cost, 2); ?></small>
        <small class="fw-semibold text-<?php echo $margin >= 0 ? 'success' : 'danger'; ?>">Margin: QAR <?php echo number_format($margin, 2); ?></small>
    </td>
    <?php endif; ?>
    <td>
        <small class="d-block">By: <strong><?php echo htmlspecialchars($s->creator_name ?? 'Staff'); ?></strong></small>
        <?php if (!empty($s->designer_name)): ?>
            <small class="text-info d-block">Designer: <?php echo htmlspecialchars($s->designer_name); ?></small>
        <?php endif; ?>
    </td>
    <td>
        <form method="POST" action="<?php echo base_url('Operations/updateSaleStatus'); ?>" class="d-grid gap-1">
            <input type="hidden" name="sale_id" value="<?php echo (int)$s->id; ?>">
            <input type="hidden" name="month" value="<?php echo htmlspecialchars($selected_month); ?>">
            <?php if ($this->config->item('csrf_protection')): ?><input type="hidden" name="<?php echo html_escape($this->security->get_csrf_token_name()); ?>" value="<?php echo html_escape($this->security->get_csrf_hash()); ?>"><?php endif; ?>
            <select name="job_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach (['pending','designing','printing','completed','cancelled'] as $js): ?>
                    <option value="<?php echo $js; ?>" <?php echo $s->job_status === $js ? 'selected' : ''; ?>><?php echo ucfirst($js); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach (['paid','partial','unpaid'] as $ps): ?>
                    <option value="<?php echo $ps; ?>" <?php echo $s->payment_status === $ps ? 'selected' : ''; ?>><?php echo ucfirst($ps); ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </td>
</tr>
