<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if ($this->config->item('csrf_protection')): ?>
<meta name="csrf-name" content="<?= html_escape($this->security->get_csrf_token_name()); ?>">
<meta name="csrf-token" content="<?= html_escape($this->security->get_csrf_hash()); ?>">
<script src="<?= base_url('assets/js/csrf.js'); ?>"></script>
<?php endif; ?>
