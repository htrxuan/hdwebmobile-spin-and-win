<?php

namespace htrxuan\hdspin;

if (!defined('ABSPATH')) {
    exit;
}

class HDSPIN_Ajax
{

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('wp_ajax_hdspin_spin', array($this, 'spin'));
        add_action('wp_ajax_nopriv_hdspin_spin', array($this, 'spin'));
    }

    public function spin()
    {
        check_ajax_referer('hdspin_frontend_nonce', 'nonce');

        // Honeypot: real visitors never fill this hidden field.
        if (!empty($_POST['hdspin_hp'])) {
            wp_send_json_error(array('message' => __('Invalid submission.', 'hdwebmobile-spin-and-win')));
        }

        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

        if (!is_email($email)) {
            wp_send_json_error(array('message' => __('Please enter a valid email address.', 'hdwebmobile-spin-and-win')));
        }

        // Per-IP cap on spins, so a script cannot farm prizes with throwaway addresses.
        // WooCommerce's own visitor-IP helper (proxy/CDN aware), so shops behind a CDN do not
        // share one limit across every visitor.
        $ip        = class_exists('\\WC_Geolocation') ? \WC_Geolocation::get_ip_address() : (isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '');
        $limit_key = 'hdspin_ip_' . md5($ip . '|' . gmdate('Ymd'));
        $max_spins = (int) apply_filters('hdspin_max_spins_per_ip_per_day', 3);
        $spins     = (int) get_transient($limit_key);
        if ($max_spins > 0 && $spins >= $max_spins) {
            wp_send_json_error(array('message' => __('Too many spins from this connection today. Please try again tomorrow.', 'hdwebmobile-spin-and-win')));
        }

        // Parallel requests for one address must not each win a coupon. Released when the request ends.
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- a named lock has no WP API and must not be cached.
        if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', 'hdspin_' . md5($wpdb->prefix . strtolower($email))))) {
            wp_send_json_error(array('message' => __('Your spin is already being processed.', 'hdwebmobile-spin-and-win')));
        }

        if (HDSPIN_Coupon_Manager::has_email_spun($email)) {
            wp_send_json_error(array(
                'message' => __('This email has already been used to spin.', 'hdwebmobile-spin-and-win'),
                'code'    => 'already_spun',
            ));
        }

        $options  = HDSPIN_Admin::get_options();
        $segments = $options['segments'];

        $index = HDSPIN_Prize_Engine::pick_segment($segments);
        set_transient($limit_key, $spins + 1, DAY_IN_SECONDS);

        if (-1 === $index) {
            wp_send_json_error(array('message' => __('Spin & Win is not configured yet.', 'hdwebmobile-spin-and-win')));
        }

        $segment     = $segments[$index];
        $is_prize    = 'none' !== $segment['type'];
        $code        = null;
        $expiry_date = '';

        // Always record the spin (win or not) so has_email_spun() correctly blocks
        // re-spinning after a "no prize" result too -- see HDSPIN_Coupon_Manager.
        $coupon = HDSPIN_Coupon_Manager::create_prize_coupon($segment, $email, $options['coupon_expiry_days']);

        if ($is_prize && $coupon) {
            $code        = $coupon->get_code();
            $expiry_date = $coupon->get_date_expires() ? $coupon->get_date_expires()->date_i18n(get_option('date_format')) : '';

            $emails = WC()->mailer()->get_emails();
            if (isset($emails['hdspin_prize_won'])) {
                $emails['hdspin_prize_won']->trigger($email, $segment['label'], $code, $expiry_date);
            }
        }

        // Optionally keep the code out of the response: it then only reaches the inbox that won it.
        $reveal = !empty($options['reveal_code']);

        wp_send_json_success(array(
            'segment_index' => $index,
            'label'         => $segment['label'],
            'code'          => $reveal ? $code : null,
            'emailed'       => $is_prize && $coupon && !$reveal,
            'expiry_date'   => $expiry_date,
        ));
    }
}
