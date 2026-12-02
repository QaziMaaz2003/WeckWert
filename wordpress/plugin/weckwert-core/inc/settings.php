<?php
if (!defined('ABSPATH')) {
    exit;
}

/** Fields on Settings > Weckwert Site: key => [label, type, help]. Grouped by section. */
function wk_settings_schema() {
    return array(
        'Contact details (used in the top bar, footer, Contact page and form)' => array(
            'phone'      => array('Phone number', 'text', 'Shown everywhere. Example: 229-233-8292'),
            'email'      => array('Public email address', 'email', 'Shown on the Contact page and footer.'),
            'form_to'    => array('Send contact-form messages to', 'email', 'Every submission from the Contact form is emailed here. Leave empty to use the public email.'),
            'address1'   => array('Address line 1', 'text', ''),
            'address2'   => array('Address line 2', 'text', ''),
            'city'       => array('City shown in the top bar', 'text', ''),
            'maps_url'   => array('Google Maps link (Get directions)', 'url', ''),
            'maps_embed' => array('Google Maps embed address', 'url', 'The address used by the map on the Contact page.'),
        ),
        'Header & footer' => array(
            'brand_name'       => array('Company name', 'text', ''),
            'legal_name'       => array('Legal name (footer copyright)', 'text', ''),
            'topbar_note'      => array('Top bar message', 'text', 'Small text on the right of the green top bar.'),
            'header_cta_label' => array('Header button label', 'text', ''),
            'header_cta_url'   => array('Header button link', 'text', 'Example: /contact/'),
            'footer_blurb'     => array('Footer description', 'textarea', ''),
            'footer_tagline'   => array('Footer bottom line', 'text', ''),
        ),
        'Closing call-to-action band (green band above the footer)' => array(
            'cta_eyebrow'      => array('Small heading', 'text', ''),
            'cta_title'        => array('Title', 'textarea', ''),
            'cta_text'         => array('Text', 'textarea', ''),
            'cta_button_label' => array('Button label', 'text', ''),
            'cta_button_url'   => array('Button link', 'text', ''),
        ),
        'Contact form' => array(
            'form_eyebrow'    => array('Small heading', 'text', ''),
            'form_title'      => array('Title', 'text', ''),
            'form_text'       => array('Intro text', 'textarea', ''),
            'form_success'    => array('Message shown after sending', 'textarea', ''),
            'form_categories' => array('Project category choices', 'textarea', 'One per line.'),
            'form_scales'     => array('Approximate scale choices', 'textarea', 'One per line.'),
            'form_timelines'  => array('Timeline choices', 'textarea', 'One per line.'),
        ),
    );
}

add_action('admin_menu', function () {
    add_options_page('Weckwert Site', 'Weckwert Site', 'manage_options', 'weckwert-site', 'wk_render_settings_page');
});

add_action('admin_init', function () {
    register_setting('wk_settings_group', 'wk_settings', array(
        'type'              => 'array',
        'sanitize_callback' => 'wk_sanitize_settings',
        'default'           => array(),
    ));
});

function wk_sanitize_settings($input) {
    $clean = array();
    foreach (wk_settings_schema() as $fields) {
        foreach ($fields as $key => $def) {
            $val = isset($input[$key]) ? wp_unslash($input[$key]) : '';
            switch ($def[1]) {
                case 'email':
                    $clean[$key] = sanitize_email($val);
                    break;
                case 'url':
                    $clean[$key] = esc_url_raw($val);
                    break;
                case 'textarea':
                    $clean[$key] = sanitize_textarea_field($val);
                    break;
                default:
                    $val = sanitize_text_field($val);
                    // site-relative links such as /contact/ are allowed for link fields
                    $clean[$key] = $val;
            }
        }
    }
    return $clean;
}

function wk_render_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $saved = get_option('wk_settings', array());
    $saved = is_array($saved) ? $saved : array();
    $defs  = wk_defaults();
    ?>
    <div class="wrap">
        <h1>Weckwert Site</h1>
        <p>Change the company details used across the website. Leave a field empty to use its built-in default (shown as grey placeholder text).</p>

        <?php if (isset($_GET['wk_test'])) : ?>
            <?php if ($_GET['wk_test'] === 'sent') : ?>
                <div class="notice notice-success"><p>Test email sent to <strong><?php echo esc_html(wk_get('form_to') ?: wk_get('email')); ?></strong>. Check that inbox (and the spam folder). If it does not arrive, install a free SMTP plugin such as “WP Mail SMTP” and connect your mailbox.</p></div>
            <?php else : ?>
                <div class="notice notice-error"><p>The test email could not be sent. Your web server is not allowed to send mail directly. Install a free SMTP plugin such as “WP Mail SMTP” and connect your mailbox, then try again.</p></div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="post" action="options.php">
            <?php settings_fields('wk_settings_group'); ?>
            <?php foreach (wk_settings_schema() as $section => $fields) : ?>
                <h2 class="title"><?php echo esc_html($section); ?></h2>
                <table class="form-table" role="presentation">
                    <?php foreach ($fields as $key => $def) :
                        $val = isset($saved[$key]) ? $saved[$key] : '';
                        $ph  = isset($defs[$key]) ? $defs[$key] : '';
                        ?>
                        <tr>
                            <th scope="row"><label for="wk_<?php echo esc_attr($key); ?>"><?php echo esc_html($def[0]); ?></label></th>
                            <td>
                                <?php if ($def[1] === 'textarea') : ?>
                                    <textarea id="wk_<?php echo esc_attr($key); ?>" name="wk_settings[<?php echo esc_attr($key); ?>]" rows="3" class="large-text" placeholder="<?php echo esc_attr($ph); ?>"><?php echo esc_textarea($val); ?></textarea>
                                <?php else : ?>
                                    <input id="wk_<?php echo esc_attr($key); ?>" name="wk_settings[<?php echo esc_attr($key); ?>]" type="<?php echo $def[1] === 'text' ? 'text' : esc_attr($def[1]); ?>" value="<?php echo esc_attr($val); ?>" class="large-text" placeholder="<?php echo esc_attr($ph); ?>">
                                <?php endif; ?>
                                <?php if ($def[2]) : ?><p class="description"><?php echo esc_html($def[2]); ?></p><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endforeach; ?>
            <?php submit_button('Save changes'); ?>
        </form>

        <hr>
        <h2 class="title">Check that contact-form email works</h2>
        <p>Sends a test message to the address above, using the same method as the Contact form.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="wk_test_mail">
            <?php wp_nonce_field('wk_test_mail'); ?>
            <?php submit_button('Send test email', 'secondary', 'submit', false); ?>
        </form>
        <p class="description">Every message sent through the Contact form is also saved in <a href="<?php echo esc_url(admin_url('edit.php?post_type=wk_submission')); ?>">Contact Messages</a>, so nothing is lost even if an email is delayed.</p>
    </div>
    <?php
}
