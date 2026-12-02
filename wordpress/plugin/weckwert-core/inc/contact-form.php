<?php
if (!defined('ABSPATH')) {
    exit;
}

/* ---------------------------------------------------------------------------
 * Form token: a signed timestamp (works even when pages are cached, unlike nonces).
 * ------------------------------------------------------------------------ */
function wk_form_token() {
    $t = time();
    return $t . '.' . hash_hmac('sha256', (string) $t, wp_salt('auth'));
}

function wk_form_token_valid($token) {
    $parts = explode('.', (string) $token);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) {
        return false;
    }
    if (!hash_equals(hash_hmac('sha256', $parts[0], wp_salt('auth')), $parts[1])) {
        return false;
    }
    $age = time() - (int) $parts[0];
    return $age >= 3 && $age <= 3 * DAY_IN_SECONDS; // not instant (bots), not ancient
}

/* ---------------------------------------------------------------------------
 * [wk_contact_form eyebrow="" title="" text=""]  — the "project brief" panel + form
 * ------------------------------------------------------------------------ */
function wk_contact_form_shortcode($atts) {
    $a = shortcode_atts(array(
        'id'      => 'brief',
        'eyebrow' => wk_get('form_eyebrow'),
        'title'   => wk_get('form_title'),
        'text'    => wk_get('form_text'),
    ), $atts, 'wk_contact_form');

    $cats  = wk_lines('form_categories');
    $scale = wk_lines('form_scales');
    $times = wk_lines('form_timelines');
    $def_c = $cats ? $cats[0] : '';
    $def_s = $scale ? $scale[min(1, count($scale) - 1)] : '';
    $def_t = $times ? $times[min(1, count($times) - 1)] : '';

    $state = isset($_GET['wk_form']) ? sanitize_key($_GET['wk_form']) : ''; // phpcs:ignore WordPress.Security.NonceVerification
    $page  = (is_ssl() ? 'https://' : 'http://') . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '') . strtok(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', '?');

    ob_start();
    ?>
    <div class="wk-brief" id="<?php echo esc_attr($a['id']); ?>" data-widget="form">
        <div class="wk-brief__panel">
            <p class="wk-eyebrow"><?php echo esc_html($a['eyebrow']); ?></p>
            <h2 class="wk-brief__title"><?php echo esc_html($a['title']); ?></h2>
            <p class="wk-brief__text"><?php echo esc_html($a['text']); ?></p>
            <div class="wk-brief__summary" aria-live="polite">
                <p class="wk-brief__summary-label">Your brief</p>
                <p class="wk-brief__summary-text" data-wk-summary><?php echo esc_html(implode(' · ', array_filter(array($def_c, $def_s, $def_t)))); ?></p>
            </div>
            <ul class="wk-brief__contact">
                <li><?php echo wk_icon('phone', 18); // phpcs:ignore ?><div><span>Call the office</span><a href="<?php echo esc_attr(wk_phone_href()); ?>"><?php echo esc_html(wk_get('phone')); ?></a></div></li>
                <li><?php echo wk_icon('mail', 18); // phpcs:ignore ?><div><span>Email</span><a href="mailto:<?php echo esc_attr(wk_get('email')); ?>"><?php echo esc_html(wk_get('email')); ?></a></div></li>
                <li><?php echo wk_icon('map-pin', 18); // phpcs:ignore ?><div><span>Visit</span><a href="<?php echo esc_url(wk_get('maps_url')); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(wk_get('address1') . ', ' . wk_get('address2')); ?></a></div></li>
            </ul>
        </div>

        <div class="wk-brief__form-wrap">
            <div class="wk-brief__success" role="status" tabindex="-1"<?php echo $state === 'sent' ? '' : ' hidden'; ?> data-wk-success>
                <?php echo wk_icon('check-circle', 40, ''); // phpcs:ignore ?>
                <h3 data-wk-success-title>Thank you.</h3>
                <p><?php echo esc_html(wk_get('form_success')); ?></p>
                <a class="wk-btn wk-btn--line" href="<?php echo esc_url(strtok($page, '?') . '#' . $a['id']); ?>"><span>Send another brief</span></a>
            </div>

            <form class="wk-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-wk-form<?php echo $state === 'sent' ? ' hidden' : ''; ?>>
                <input type="hidden" name="action" value="wk_contact">
                <input type="hidden" name="wk_t" value="<?php echo esc_attr(wk_form_token()); ?>">
                <input type="hidden" name="wk_page" value="<?php echo esc_url($page); ?>">
                <div class="wk-form__trap" aria-hidden="true"><label>Leave this field empty <input type="text" name="wk_website" tabindex="-1" autocomplete="off"></label></div>

                <div class="wk-form__error" role="alert" data-wk-error<?php echo $state === 'error' ? '' : ' hidden'; ?>><?php
                    if ($state === 'error') {
                        $code = isset($_GET['wk_err']) ? sanitize_key($_GET['wk_err']) : ''; // phpcs:ignore
                        $all  = wk_form_messages();
                        echo esc_html(isset($all[$code]) ? $all[$code] : 'Sorry, your message could not be sent. Please call us instead.');
                    }
                ?></div>

                <div class="wk-form__row">
                    <label class="wk-field"><span class="wk-field__label">Project category</span>
                        <select name="wk_category"><?php foreach ($cats as $c) : ?><option<?php selected($c, $def_c); ?>><?php echo esc_html($c); ?></option><?php endforeach; ?></select>
                    </label>
                    <label class="wk-field"><span class="wk-field__label">Approximate scale</span>
                        <select name="wk_scale"><?php foreach ($scale as $c) : ?><option<?php selected($c, $def_s); ?>><?php echo esc_html($c); ?></option><?php endforeach; ?></select>
                    </label>
                </div>

                <fieldset class="wk-field wk-field--chips">
                    <legend class="wk-field__label">Timeline goal</legend>
                    <div class="wk-chips">
                        <?php foreach ($times as $t) : ?>
                            <label class="wk-chip<?php echo $t === $def_t ? ' is-active' : ''; ?>"><input type="radio" name="wk_timeline" value="<?php echo esc_attr($t); ?>"<?php checked($t, $def_t); ?>><span><?php echo esc_html($t); ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="wk-form__row">
                    <label class="wk-field"><span class="wk-field__label">Full name *</span><input name="wk_name" type="text" autocomplete="name" required maxlength="120"></label>
                    <label class="wk-field"><span class="wk-field__label">Phone</span><input name="wk_phone" type="tel" autocomplete="tel" maxlength="40"></label>
                </div>
                <label class="wk-field"><span class="wk-field__label">Email address *</span><input name="wk_email" type="email" autocomplete="email" required maxlength="160"></label>
                <label class="wk-field"><span class="wk-field__label">Project details *</span><textarea name="wk_message" rows="4" required maxlength="5000" placeholder="Site location, size, what you’d like to build and any key dates."></textarea></label>
                <button type="submit" class="wk-btn wk-btn--green wk-btn--block"><span>Send this project brief</span><?php echo wk_icon('arrow-right', 17, 'wk-btn__icon'); // phpcs:ignore ?></button>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('wk_contact_form', 'wk_contact_form_shortcode');

/* ---------------------------------------------------------------------------
 * Handling a submission (works with JavaScript via AJAX, and without it).
 * ------------------------------------------------------------------------ */
/** The only messages a visitor can ever see in the form (no free text travels in the page address). */
function wk_form_messages() {
    return array(
        'token'  => 'Please reload the page and try again.',
        'rate'   => 'Too many messages in a short time. Please call us instead.',
        'fields' => 'Please fill in your name, a valid email address and the project details.',
        'mail'   => 'Sorry — your message could not be emailed. It was saved, but please also call us on ' . wk_get('phone') . '.',
    );
}

/** Finish a submission: JSON for the JavaScript form, or a redirect back to the page for the plain form. */
function wk_form_reply($ok, $code = '', $who = '') {
    $messages = wk_form_messages();
    if (wp_doing_ajax()) {
        $text = $ok ? wk_get('form_success') : (isset($messages[$code]) ? $messages[$code] : 'Sorry, your message could not be sent.');
        wp_send_json(array('success' => (bool) $ok, 'message' => $text, 'who' => $who), $ok ? 200 : 422);
    }
    $back = isset($_POST['wk_page']) ? esc_url_raw(wp_unslash($_POST['wk_page'])) : '';
    $back = $back ? wp_validate_redirect($back, home_url('/contact/')) : home_url('/contact/');
    $args = $ok ? array('wk_form' => 'sent') : array('wk_form' => 'error', 'wk_err' => $code);
    wp_safe_redirect(add_query_arg($args, $back) . '#brief');
    exit;
}

function wk_clean_line($s, $max) {
    $s = wp_strip_all_tags((string) wp_unslash($s));
    $s = preg_replace('/[\r\n\t]+/', ' ', $s);
    return mb_substr(trim($s), 0, $max);
}

function wk_handle_contact() {
    // Spam trap: a hidden field humans never fill in. Pretend all is well and drop it.
    if (!empty($_POST['wk_website'])) {
        wk_form_reply(true, '', 'there');
    }
    if (!wk_form_token_valid(isset($_POST['wk_t']) ? $_POST['wk_t'] : '')) {
        wk_form_reply(false, 'token');
    }

    $ip  = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'x';
    $key = 'wk_rl_' . md5($ip);
    $n   = (int) get_transient($key);
    if ($n >= 5) {
        wk_form_reply(false, 'rate');
    }

    $name  = wk_clean_line(isset($_POST['wk_name']) ? $_POST['wk_name'] : '', 120);
    $email = sanitize_email(wp_unslash(isset($_POST['wk_email']) ? $_POST['wk_email'] : ''));
    $phone = wk_clean_line(isset($_POST['wk_phone']) ? $_POST['wk_phone'] : '', 40);
    $msg   = sanitize_textarea_field(wp_unslash(isset($_POST['wk_message']) ? $_POST['wk_message'] : ''));
    $msg   = mb_substr($msg, 0, 5000);

    $cat   = wk_clean_line(isset($_POST['wk_category']) ? $_POST['wk_category'] : '', 80);
    $scale = wk_clean_line(isset($_POST['wk_scale']) ? $_POST['wk_scale'] : '', 80);
    $time  = wk_clean_line(isset($_POST['wk_timeline']) ? $_POST['wk_timeline'] : '', 80);
    $cat   = in_array($cat, wk_lines('form_categories'), true) ? $cat : '';
    $scale = in_array($scale, wk_lines('form_scales'), true) ? $scale : '';
    $time  = in_array($time, wk_lines('form_timelines'), true) ? $time : '';

    if ($name === '' || $msg === '' || !is_email($email)) {
        wk_form_reply(false, 'fields');
    }
    set_transient($key, $n + 1, HOUR_IN_SECONDS);

    $page = isset($_POST['wk_page']) ? esc_url_raw(wp_unslash($_POST['wk_page'])) : '';
    $to   = sanitize_email(wk_get('form_to'));
    if (!is_email($to)) {
        $to = sanitize_email(wk_get('email'));
    }
    if (!is_email($to)) {
        $to = get_option('admin_email');
    }

    // 1) Save it first, so a mail problem can never lose an enquiry.
    $post_id = wp_insert_post(array(
        'post_type'    => 'wk_submission',
        'post_status'  => 'private',
        'post_title'   => $name . ($cat ? ' — ' . $cat : ''),
        'post_content' => $msg,
    ));
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, 'wk_name', $name);
        update_post_meta($post_id, 'wk_email', $email);
        update_post_meta($post_id, 'wk_phone', $phone);
        update_post_meta($post_id, 'wk_category', $cat);
        update_post_meta($post_id, 'wk_scale', $scale);
        update_post_meta($post_id, 'wk_timeline', $time);
        update_post_meta($post_id, 'wk_page', $page);
        update_post_meta($post_id, 'wk_mail_to', $to);
    }

    // 2) Email it.
    $lines = array(
        'A new project brief was sent from the website contact form.',
        '',
        'Name:      ' . $name,
        'Email:     ' . $email,
        'Phone:     ' . ($phone ?: '—'),
        'Project:   ' . ($cat ?: '—'),
        'Scale:     ' . ($scale ?: '—'),
        'Timeline:  ' . ($time ?: '—'),
        '',
        'Project details:',
        $msg,
        '',
        '—',
        'Sent from: ' . ($page ?: home_url('/')),
        'Received:  ' . wp_date('F j, Y g:i a'),
        'You can reply directly to this email to answer ' . $name . '.',
    );
    $host    = wp_parse_url(home_url(), PHP_URL_HOST);
    $host    = preg_replace('/^www\./', '', (string) $host);
    $headers = array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>');
    if ($host && strpos($host, '.') !== false && !filter_var($host, FILTER_VALIDATE_IP)) {
        $headers[] = 'From: ' . wk_get('brand_name') . ' Website <wordpress@' . $host . '>';
    }
    $subject = '[' . wk_get('brand_name') . ' website] New project brief from ' . $name;

    update_option('wk_last_mail_error', '');
    $sent = wp_mail($to, $subject, implode("\n", $lines), $headers);
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, 'wk_mail_sent', $sent ? '1' : '0');
    }

    if (!$sent) {
        wk_form_reply(false, 'mail');
    }
    wk_form_reply(true, '', trim(strtok($name, ' ')));
}
add_action('admin_post_nopriv_wk_contact', 'wk_handle_contact');
add_action('admin_post_wk_contact', 'wk_handle_contact');
add_action('wp_ajax_nopriv_wk_contact', 'wk_handle_contact');
add_action('wp_ajax_wk_contact', 'wk_handle_contact');

/** Remember why a mail failed so the admin can see it. */
add_action('wp_mail_failed', function ($error) {
    update_option('wk_last_mail_error', $error->get_error_message(), false);
});

/** Settings page: "Send test email". */
add_action('admin_post_wk_test_mail', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not allowed.');
    }
    check_admin_referer('wk_test_mail');
    $to = sanitize_email(wk_get('form_to'));
    if (!is_email($to)) {
        $to = sanitize_email(wk_get('email'));
    }
    $sent = wp_mail($to, '[' . wk_get('brand_name') . ' website] Test email', "This is a test email from the website.\n\nIf you can read this, contact-form messages will reach this inbox.\n\nSent: " . wp_date('F j, Y g:i a'));
    wp_safe_redirect(add_query_arg('wk_test', $sent ? 'sent' : 'failed', admin_url('options-general.php?page=weckwert-site')));
    exit;
});

/** Show a warning in the admin if the last contact-form email failed. */
add_action('admin_notices', function () {
    $err = get_option('wk_last_mail_error');
    if ($err && current_user_can('manage_options')) {
        echo '<div class="notice notice-warning"><p><strong>Website contact form:</strong> the last email could not be sent (' . esc_html($err) . '). Messages are still saved under <a href="' . esc_url(admin_url('edit.php?post_type=wk_submission')) . '">Contact Messages</a>. Use Settings → Weckwert Site → “Send test email”, or install an SMTP plugin.</p></div>';
    }
});
