<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Security helpers: same-site redirects, simple file-based rate limiting,
 * and a spam honeypot check for public forms.
 */

if (!function_exists('ps_safe_redirect_back')) {
    /**
     * Redirect to the Referer only when it points at this site; otherwise go to $fallback.
     */
    function ps_safe_redirect_back($fallback = '') {
        $target  = base_url($fallback);
        $referer = isset($_SERVER['HTTP_REFERER']) ? (string)$_SERVER['HTTP_REFERER'] : '';
        if ($referer !== '') {
            $siteHost = parse_url(base_url(), PHP_URL_HOST);
            $refHost  = parse_url($referer, PHP_URL_HOST);
            $refScheme = strtolower((string)parse_url($referer, PHP_URL_SCHEME));
            if ($refHost && $siteHost && strcasecmp($refHost, $siteHost) === 0 && in_array($refScheme, ['http', 'https'], true)) {
                $target = $referer;
            }
        }
        redirect($target);
        exit;
    }
}

if (!function_exists('ps_rate_limit_file')) {
    function ps_rate_limit_file($bucket) {
        $dir = APPPATH . 'cache/ratelimit/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        return $dir . hash('sha256', $bucket) . '.json';
    }
}

if (!function_exists('ps_rate_limit_read')) {
    /**
     * Return the list of hit timestamps for $bucket still inside $windowSeconds.
     */
    function ps_rate_limit_read($bucket, $windowSeconds) {
        $file = ps_rate_limit_file($bucket);
        if (!is_file($file)) {
            return [];
        }
        $hits = json_decode((string)@file_get_contents($file), true);
        if (!is_array($hits)) {
            return [];
        }
        $cutoff = time() - (int)$windowSeconds;
        return array_values(array_filter($hits, function ($t) use ($cutoff) {
            return (int)$t > $cutoff;
        }));
    }
}

if (!function_exists('ps_rate_limited')) {
    /**
     * TRUE when $bucket already has $max or more hits inside $windowSeconds.
     */
    function ps_rate_limited($bucket, $max, $windowSeconds) {
        return count(ps_rate_limit_read($bucket, $windowSeconds)) >= (int)$max;
    }
}

if (!function_exists('ps_rate_limit_hit')) {
    /**
     * Record one hit for $bucket.
     */
    function ps_rate_limit_hit($bucket, $windowSeconds) {
        $hits   = ps_rate_limit_read($bucket, $windowSeconds);
        $hits[] = time();
        @file_put_contents(ps_rate_limit_file($bucket), json_encode($hits), LOCK_EX);
    }
}

if (!function_exists('ps_rate_limit_clear')) {
    function ps_rate_limit_clear($bucket) {
        $file = ps_rate_limit_file($bucket);
        if (is_file($file)) {
            @unlink($file);
        }
    }
}

if (!function_exists('ps_client_ip')) {
    function ps_client_ip() {
        return (string)get_instance()->input->ip_address();
    }
}

if (!function_exists('ps_honeypot_tripped')) {
    /**
     * Public forms carry a hidden "website" field that people never fill in; bots usually do.
     */
    function ps_honeypot_tripped() {
        $val = get_instance()->input->post('website');
        return $val !== NULL && trim((string)$val) !== '';
    }
}

if (!function_exists('ps_honeypot_field')) {
    /**
     * Markup for the hidden honeypot field.
     */
    function ps_honeypot_field() {
        return '<div style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">'
             . '<label>Leave this empty<input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label></div>';
    }
}
