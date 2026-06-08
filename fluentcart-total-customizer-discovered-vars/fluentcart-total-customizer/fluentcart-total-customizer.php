<?php
/**
 * Plugin Name: FluentCart Total Customizer
 * Description: Admin UI for FluentCart CSS variables, discovered override variables, direct checkout selectors, import/export, and advanced custom CSS.
 * Version: 0.0.3
 * Author: Stingray82
 * License: GPLv2 or later
 * Text Domain: fluentcart-total-customizer
 */

if (!defined('ABSPATH')) { exit; }

final class FCT_Total_Customizer {
    const OPTION = 'fct_total_customizer_settings';
    const NONCE  = 'fct_total_customizer_nonce';

    private static $instance = null;

    public static function instance() {
        if (!self::$instance) { self::$instance = new self(); }
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', [$this, 'admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('wp_enqueue_scripts', [$this, 'output_frontend_css'], 99);
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
        add_action('admin_init', [$this, 'handle_import_export']);
    }

    public function variables() {
        return [
            'Global' => [
                ['--fct-btn-bg-color', '#253241', 'Primary button background', ':root', 'Use your main brand colour. Keep contrast high with the text colour.'],
                ['--fct-btn-text-color', '#ffffff', 'Primary button text', ':root', 'Usually white or near-black depending on button background.'],
                ['--fct-btn-border-color', '#253241', 'Primary button border', ':root', 'Match the button background for solid buttons, or contrast for outlined buttons.'],
                ['--fct-primary-text-color', '#2F3448', 'Headings and important text', ':root', 'Use your darkest readable brand/neutral text colour.'],
                ['--fct-secondary-text-color', '#565865', 'Descriptions and body text', ':root', 'Slightly lighter than primary text for hierarchy.'],
                ['--fct-border-color', '#d6dae1', 'Input borders and dividers', ':root', 'Use a subtle neutral; too dark makes the UI feel heavy.'],
                ['--fct-primary-bg-color', '#4f46e5', 'Primary backgrounds', ':root', 'Brand accent used across important UI backgrounds.'],
                ['--fct-secondary-bg-color', '#f9fafb', 'Secondary backgrounds', ':root', 'Soft section background. Good for cards and panels.'],
                ['--fct-input-bg-color', '#ffffff', 'Input background', ':root', 'Keep simple; off-white can work on pure white pages.'],
                ['--fct-input-text-color', '#2F3448', 'Input text', ':root', 'Should be highly readable against the input background.'],
                ['--fct-input-border-color', '#d6dae1', 'Input border', ':root', 'Use a clear but not distracting line colour.'],
            ],
            'Checkout' => [
                ['--fct-checkout-btn-bg-color', 'var(--fct-checkout-primary-bg-color)', 'Place Order button', '.fct-checkout', 'Most important conversion button. Make it obvious and accessible.'],
                ['--fct-checkout-btn-text-color', '#ffffff', 'Checkout button text', '.fct-checkout', 'Check contrast carefully because this button drives purchases.'],
                ['--fct-checkout-input-bg-color', '#ffffff', 'Checkout input background', '.fct-checkout', 'Keep fields easy to scan.'],
                ['--fct-checkout-input-text-color', '#2F3448', 'Checkout input text', '.fct-checkout', 'Use a dark neutral for form readability.'],
                ['--fct-checkout-input-border-color', 'var(--fct-checkout-border-color)', 'Checkout input border', '.fct-checkout', 'Use stronger contrast if users miss fields.'],
                ['--fct-checkout-summary-bg-color', '#ffffff', 'Order summary background', '.fct-checkout', 'Can be tinted to separate summary from form.'],
                ['--fct-checkout-payment-method-bg-color', '#ffffff', 'Payment methods background', '.fct-checkout', 'Keep neutral so payment choices are clear.'],
                ['--fct-checkout-shipping-methods-bg', '#ffffff', 'Shipping methods background', '.fct-checkout', 'Use the same family as payment method panels.'],
            ],
            'Product Cards' => [
                ['--fct-card-bg', '#ffffff', 'Product card background', '.fct-product-card', 'Use white for clean grids or a subtle brand tint for boutique stores.'],
                ['--fct-card-border-color', '#d6dae1', 'Product card border', '.fct-product-card', 'Subtle borders define cards without adding clutter.'],
                ['--fct-card-primary-text-color', '#2F3448', 'Product title', '.fct-product-card', 'Make product names easy to read.'],
                ['--fct-card-text-color', '#565865', 'Product description', '.fct-product-card', 'Secondary text should not overpower titles/prices.'],
                ['--fct-heading-color', '#2F3448', 'Card headings', '.fct-product-card', 'Coordinate with product title colour.'],
                ['--fct-card-btn-bg-color', '#253241', 'Product card button background', '.fct-product-card', 'Use a clear action colour for View Options/Add buttons.'],
                ['--fct-card-btn-text-color', '#ffffff', 'Product card button text', '.fct-product-card', 'Keep high contrast for clickability.'],
            ],
            'Product Buttons' => [
                ['--fct-add-to-cart-btn-bg-color', '#ffffff', 'Add to Cart background', ':root', 'Often works well as a secondary/outlined style.'],
                ['--fct-add-to-cart-btn-text-color', '#2f3448', 'Add to Cart text', ':root', 'Readable secondary action text.'],
                ['--fct-add-to-cart-btn-hover-bg-color', '#f5f6f7', 'Add to Cart hover background', ':root', 'Slight change confirms hover without looking noisy.'],
                ['--fct-add-to-cart-btn-border-color', '#d6dae1', 'Add to Cart border', ':root', 'Define the button when background is white.'],
                ['--fct-direct-btn-bg-color', '#253241', 'Buy Now background', ':root', 'Use a stronger primary colour than Add to Cart.'],
                ['--fct-direct-btn-text-color', '#ffffff', 'Buy Now text', ':root', 'High contrast encourages immediate purchase.'],
            ],
            'Cart Drawer' => [
                ['--fct-cart-drawer-bg', '#ffffff', 'Drawer background', '.fct-cart-drawer', 'Use a clean background so cart contents are readable.'],
                ['--fct-cart-drawer-border-color', '#d6dae1', 'Drawer border', '.fct-cart-drawer', 'Helps separate the drawer from the page.'],
                ['--fct-cart-drawer-primary-text-color', '#2F3448', 'Drawer primary text', '.fct-cart-drawer', 'Product names and totals need strong contrast.'],
                ['--fct-cart-drawer-secondary-text-color', '#565865', 'Drawer secondary text', '.fct-cart-drawer', 'Use for metadata like quantity or product details.'],
                ['--fct-cart-drawer-btn-bg-color', '#253241', 'Drawer action button', '.fct-cart-drawer', 'Main checkout/cart action. Treat as conversion-critical.'],
                ['--fct-cart-drawer-btn-text-color', '#ffffff', 'Drawer button text', '.fct-cart-drawer', 'Must be readable against the action colour.'],
                ['--fct-cart-drawer-open-btn-bg-color', '#253241', 'Floating cart icon button', '.fct-cart-drawer', 'Should stand out but not clash with your theme.'],
                ['--fct-view-cart-btn-bg-color', '#253241', 'View Cart button', '.fct-cart-drawer', 'Can match drawer action button for consistency.'],
                ['--fct-cart-drawer-badge-bg-color', '#ef4444', 'Cart badge background', '.fct-cart-drawer', 'Use alert/accent colour so item count is visible.'],
                ['--fct-cart-drawer-badge-text-color', '#ffffff', 'Cart badge text', '.fct-cart-drawer', 'Usually white against red/accent backgrounds.'],
            ],
            'Customer Dashboard' => [
                ['--fct-customer-dashboard-primary-text-color', '#2F3448', 'Dashboard primary text', '.fct-customer-dashboard', 'Main account text. Keep readable.'],
                ['--fct-customer-dashboard-secondary-text-color', '#565865', 'Dashboard secondary text', '.fct-customer-dashboard', 'Useful for muted labels/descriptions.'],
                ['--fct-customer-dashboard-title-color', '#1f2937', 'Dashboard page title', '.fct-customer-dashboard', 'Should clearly identify account sections.'],
                ['--fct-customer-dashboard-sub-title-color', '#6b7280', 'Dashboard section title', '.fct-customer-dashboard', 'Softer than main title.'],
                ['--fct-customer-dashboard-nav-text-color', '#4b5563', 'Nav item text', '.fct-customer-dashboard', 'Default menu links.'],
                ['--fct-customer-dashboard-nav-active-text-color', '#4f46e5', 'Active nav text', '.fct-customer-dashboard', 'Shows the current account section.'],
                ['--fct-customer-dashboard-nav-active-bg-color', '#eef2ff', 'Active nav background', '.fct-customer-dashboard', 'Use a light tint of your brand colour.'],
                ['--fct-customer-dashboard-nav-active-bar-color', '#4f46e5', 'Active nav indicator', '.fct-customer-dashboard', 'Small accent that reinforces current page.'],
                ['--fct-customer-dashboard-btn-bg-color', '#4f46e5', 'Dashboard action button', '.fct-customer-dashboard', 'Use your brand action colour.'],
                ['--fct-customer-dashboard-btn-text-color', '#ffffff', 'Dashboard button text', '.fct-customer-dashboard', 'Keep contrast accessible.'],
                ['--fct-customer-dashboard-logout-btn-bg-color', '#ef4444', 'Logout button', '.fct-customer-dashboard', 'Red/destructive colour makes sign-out distinct.'],
            ],
            'Shop Page' => [
                ['--fct-shop-primary-text-color', '#2F3448', 'Shop primary text', '.fct-shop-app', 'Main product/shop text.'],
                ['--fct-shop-secondary-text-color', '#565865', 'Shop secondary text', '.fct-shop-app', 'Descriptions, filters, and supporting text.'],
                ['--fct-shop-primary-bg-color', '#ffffff', 'Shop primary background', '.fct-shop-app', 'Overall shop surface.'],
                ['--fct-shop-secondary-bg-color', '#f9fafb', 'Shop secondary background', '.fct-shop-app', 'Filter sections and subtle panels.'],
                ['--fct-shop-btn-bg-color', '#253241', 'Shop filter/sort button background', '.fct-shop-app', 'Control buttons need to feel clickable.'],
                ['--fct-shop-btn-text-color', '#ffffff', 'Shop filter/sort button text', '.fct-shop-app', 'Readable button labels.'],
                ['--fct-shop-paginator-bg', '#ffffff', 'Pagination background', '.fct-shop-app', 'Keep pagination visually separate from product grid.'],
                ['--fct-shop-paginator-items-color', '#4b5563', 'Pagination item text', '.fct-shop-app', 'Default page number colour.'],
                ['--fct-shop-paginator-items-active-bg', '#4f46e5', 'Active pagination background', '.fct-shop-app', 'Use brand colour for the active page.'],
                ['--fct-shop-paginator-items-active-color', '#ffffff', 'Active pagination text', '.fct-shop-app', 'Contrast with active background.'],
                ['--fct-shop-paginator-items-hover-bg', '#f3f4f6', 'Pagination hover background', '.fct-shop-app', 'Subtle hover cue.'],
            ],

            'Discovered Core Variables' => [
                ['--fct-active-border-color', '#8D9095', 'Active/focused border colour', ':root', 'Undocumented fallback used by checkout, modal checkout, and single product selected states.'],
                ['--fct-divider-color', '#EAECF0', 'Divider colour', ':root', 'Used for shop/customer dashboard/checkout dividers where available.'],
                ['--fct-input-placeholder-text-color', '#ADB5C2', 'Input placeholder text', ':root', 'Controls checkout placeholder text through the checkout-specific fallback.'],
                ['--fct-input-disabled-bg-color', '#F5F6F7', 'Disabled input background', ':root', 'Checkout uses this as the fallback for disabled fields.'],
                ['--fct-primary-active-text-color', '#017EF3', 'Primary active text', ':root', 'Used in modal checkout active text states.'],
                ['--fct-secondary-active-border-color', '#017EF3', 'Secondary active border', ':root', 'Used in modal checkout secondary active states.'],
                ['--fct-border-gray-divider', '#EAECF0', 'Grey divider', ':root', 'Found in FluentCart shared styles; useful for subtle separators.'],
                ['--fct-text-system-dark', '#101828', 'System dark text', ':root', 'Found in shared FluentCart styles for darker system text.'],
                ['--fct-text-system-mid', '#667085', 'System muted text', ':root', 'Found in shared FluentCart styles for muted system text.'],
                ['--fct-primary-500', '#7f56d9', 'Primary 500 accent', ':root', 'Found in shared styles; may affect accent UI in some FluentCart assets.'],
                ['--fct-bg-color', '#f5f7fa', 'App background', ':root', 'Used by bundled FluentCart app/addon assets.'],
                ['--fct-bg-secondary', '#f5f7fa', 'Secondary app background', ':root', 'Used by bundled FluentCart app assets.'],
                ['--fct-text-primary', '#0E121B', 'App primary text', ':root', 'Used by FluentCart app.css.'],
                ['--fct-text-secondary', '#525866', 'App secondary text', ':root', 'Used by FluentCart app.css.'],
                ['--fct-country-input-width', '100%', 'Country input width', ':root', 'Used in shared styles; set values like 100%, 50%, 320px.'],
            ],
            'Checkout Select Dropdown' => [
                ['--fct-select-input-bg', '#ffffff', 'Select input background', ':root', 'Used by the nice-select country/state dropdown input surface.'],
                ['--fct-select-input-text-color', '#2F3448', 'Select input text', ':root', 'Controls selected country/state text where FluentCart uses the select variable.'],
                ['--fct-select-dropdown-bg', '#ffffff', 'Select dropdown background', ':root', 'Controls the country dropdown menu background.'],
                ['--fct-select-option-hover-bg', '#f6f6f6', 'Select option hover background', ':root', 'Controls the hover row colour in the country dropdown.'],
            ],
            'Customer Dashboard Cards & Pagination' => [
                ['--fct-customer-dashboard-card-bg', '#ffffff', 'Dashboard card background', ':root', 'Undocumented variable used in customer profile cards.'],
                ['--fct-customer-dashboard-card-border-color', '#D6DAE1', 'Dashboard card border', ':root', 'Undocumented variable used in customer profile cards.'],
                ['--fct-customer-dashboard-card-heading-color', '#2F3448', 'Dashboard card heading', ':root', 'Undocumented variable for card headings.'],
                ['--fct-customer-dashboard-paginator-items-active-bg', '#253241', 'Dashboard active pagination background', ':root', 'Undocumented dashboard pagination active state.'],
                ['--fct-customer-dashboard-paginator-items-active-border', '#253241', 'Dashboard active pagination border', ':root', 'Undocumented dashboard pagination active border.'],
                ['--fct-customer-dashboard-paginator-items-active-color', '#ffffff', 'Dashboard active pagination text', ':root', 'Undocumented dashboard pagination active text.'],
            ],
            'Single Product' => [
                ['--fct-single-product-primary-text-color', '#2F3448', 'Single product primary text', '.fct-single-product-page', 'Product title, price, key info.'],
                ['--fct-single-product-secondary-text-color', '#565865', 'Single product secondary text', '.fct-single-product-page', 'Descriptions and supporting details.'],
                ['--fct-single-product-border-color', '#d6dae1', 'Single product borders', '.fct-single-product-page', 'Used around selectors and layout elements.'],
                ['--fct-single-product-active-border-color', '#4f46e5', 'Active product option border', '.fct-single-product-page', 'Use brand colour to show selected states.'],
                ['--fct-single-product-qty-bg', '#eaecf0', 'Quantity selector background', '.fct-single-product-page', 'Should feel clickable/editable.'],
                ['--fct-single-product-qty-text-color', '#2F3448', 'Quantity selector text', '.fct-single-product-page', 'Readable quantity numbers.'],
            ],
        ];
    }


    public function direct_controls() {
        return [
            'Checkout Form Sections' => [
                ['checkout_section_heading_color', '.fct-checkout .fct_form_section_header_label', 'color', '#2F3448', 'Billing/shipping section heading colour', 'Changes the “Billing Address” heading and other checkout form section headings.'],
                ['checkout_section_heading_font_size', '.fct-checkout .fct_form_section_header_label', 'font-size', '', 'Section heading font size', 'Example: 18px, 1.25rem. Leave blank to use FluentCart/theme default.'],
                ['checkout_section_heading_font_weight', '.fct-checkout .fct_form_section_header_label', 'font-weight', '', 'Section heading weight', 'Example: 600 or 700. Useful when the heading needs more visual priority.'],
                ['checkout_section_heading_margin', '.fct-checkout .fct_form_section_header_label', 'margin', '', 'Section heading margin', 'Example: 0 0 12px. Controls spacing around Billing Address headings.'],
                ['checkout_section_header_bg', '.fct-checkout .fct_form_section_header', 'background-color', '', 'Section header background', 'Adds a background behind the heading row if you want boxed checkout sections.'],
                ['checkout_section_header_padding', '.fct-checkout .fct_form_section_header', 'padding', '', 'Section header padding', 'Example: 12px 16px. Use with a background colour for card-like sections.'],
                ['checkout_section_body_bg', '.fct-checkout .fct_form_section_body', 'background-color', '', 'Section body background', 'Styles the body containing country, address, city, and postcode fields.'],
                ['checkout_select_current_color', '.fct-checkout .fct-nice-select .current', 'color', '#2F3448', 'Country dropdown current text colour', 'Direct selector for the visible selected country text, useful when variables do not win.'],
                ['checkout_select_dropdown_bg', '.fct-checkout .fct-nice-select-dropdown', 'background-color', '#ffffff', 'Country dropdown menu background', 'Direct selector for the opened country list background.'],
                ['checkout_select_option_color', '.fct-checkout .fct-nice-select .option', 'color', '#2F3448', 'Country dropdown option text', 'Direct selector for country option labels.'],
                ['checkout_select_option_hover_bg', '.fct-checkout .fct-nice-select .option:hover, .fct-checkout .fct-nice-select .option.focus, .fct-checkout .fct-nice-select .option.selected.focus', 'background-color', '#f6f6f6', 'Country dropdown hover/selected background', 'Direct selector for hover/focus/selected country rows.'],
                ['checkout_section_body_padding', '.fct-checkout .fct_form_section_body', 'padding', '', 'Section body padding', 'Example: 16px. Adds breathing room around checkout address fields.'],
                ['checkout_section_border_radius', '.fct-checkout .fct_checkout_form_section', 'border-radius', '', 'Checkout section border radius', 'Example: 12px. Rounds each Billing/Shipping section container.'],
                ['checkout_section_border', '.fct-checkout .fct_checkout_form_section', 'border', '', 'Checkout section border', 'Example: 1px solid #e5e7eb. Helps separate address blocks.'],
            ],
        ];
    }

    public function defaults() {
        $defaults = ['enabled' => '1', 'custom_css' => ''];
        foreach ($this->variables() as $group) {
            foreach ($group as $v) { $defaults[$this->key($v[0])] = ''; }
        }
        foreach ($this->direct_controls() as $group) {
            foreach ($group as $v) { $defaults[$v[0]] = ''; }
        }
        return $defaults;
    }

    private function key($var) { return str_replace('-', '_', ltrim($var, '-')); }

    public function register_settings() {
        register_setting('fct_total_customizer_group', self::OPTION, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize'],
            'default' => $this->defaults(),
        ]);
    }

    public function sanitize($input) {
        $out = $this->defaults();
        $out['enabled'] = !empty($input['enabled']) ? '1' : '0';
        foreach ($this->variables() as $group) {
            foreach ($group as $v) {
                $key = $this->key($v[0]);
                $value = isset($input[$key]) ? trim(wp_unslash($input[$key])) : '';
                // Allow CSS-safe values: hex/rgb/hsl/named/var()/transparent/currentColor/basic lengths.
                if ($value === '' || preg_match('/^[#a-zA-Z0-9\s,.%()\-]+$/', $value)) {
                    $out[$key] = sanitize_text_field($value);
                }
            }
        }
        foreach ($this->direct_controls() as $group) {
            foreach ($group as $v) {
                $key = $v[0];
                $value = isset($input[$key]) ? trim(wp_unslash($input[$key])) : '';
                if ($value === '' || preg_match('/^[#a-zA-Z0-9\s,.%()\-\/]+$/', $value)) {
                    $out[$key] = sanitize_text_field($value);
                }
            }
        }
        $out['custom_css'] = isset($input['custom_css']) ? wp_strip_all_tags(wp_unslash($input['custom_css'])) : '';
        return $out;
    }


    public function handle_import_export() {
        if (!current_user_can('manage_options')) { return; }

        if (isset($_GET['page'], $_GET['fcttc_export']) && $_GET['page'] === 'fct-total-customizer') {
            check_admin_referer('fcttc_export_settings');
            $settings = wp_parse_args(get_option(self::OPTION, []), $this->defaults());
            nocache_headers();
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename=fluentcart-total-customizer-settings-' . gmdate('Y-m-d') . '.json');
            echo wp_json_encode([
                'plugin' => 'fluentcart-total-customizer',
                'version' => '1.0.3',
                'exported_at' => gmdate('c'),
                'settings' => $settings,
            ], JSON_PRETTY_PRINT);
            exit;
        }

        if (isset($_POST['fcttc_import_settings'])) {
            check_admin_referer('fcttc_import_settings');
            if (empty($_FILES['fcttc_import_file']['tmp_name'])) {
                add_settings_error(self::OPTION, 'fcttc_import_missing', 'Please choose a JSON settings file to import.', 'error');
                return;
            }
            $raw = file_get_contents($_FILES['fcttc_import_file']['tmp_name']);
            $json = json_decode($raw, true);
            $incoming = is_array($json) && isset($json['settings']) && is_array($json['settings']) ? $json['settings'] : $json;
            if (!is_array($incoming)) {
                add_settings_error(self::OPTION, 'fcttc_import_invalid', 'The imported file was not valid FluentCart Total Customizer JSON.', 'error');
                return;
            }
            update_option(self::OPTION, $this->sanitize($incoming));
            add_settings_error(self::OPTION, 'fcttc_import_success', 'FluentCart Total Customizer settings imported.', 'updated');
        }
    }

    public function admin_menu() {
        add_options_page('FluentCart Total Customizer', 'FluentCart Customizer', 'manage_options', 'fct-total-customizer', [$this, 'settings_page']);
    }

    public function admin_assets($hook) {
        if ($hook !== 'settings_page_fct-total-customizer') { return; }

        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');

        wp_add_inline_style('wp-admin', '.fcttc-wrap details{background:#fff;border:1px solid #dcdcde;margin:12px 0;padding:12px}.fcttc-wrap summary{font-size:16px;font-weight:600;cursor:pointer}.fcttc-grid{display:grid;grid-template-columns:260px 240px 1fr;gap:10px;align-items:start;margin:12px 0}.fcttc-grid input.regular-text{width:100%}.fcttc-tip{color:#646970}.fcttc-code{width:100%;min-height:180px;font-family:monospace}.fcttc-pill{display:inline-block;background:#f0f0f1;border-radius:20px;padding:2px 8px;margin-left:8px;color:#50575e;font-size:12px}.fcttc-note{color:#646970;font-size:12px;margin-top:4px}.wp-picker-container .wp-color-result.button{margin:0 6px 0 0}.fcttc-sticky-save{position:sticky;bottom:0;z-index:20;background:#fff;border-top:1px solid #dcdcde;padding:12px 0;margin-top:20px;box-shadow:0 -4px 12px rgba(0,0,0,.06)}.fcttc-tools{background:#fff;border:1px solid #dcdcde;padding:14px;margin:16px 0}.fcttc-tools h2{margin-top:0}');
        wp_add_inline_script('wp-color-picker', "jQuery(function($){ $('.fcttc-color-picker').wpColorPicker({ change: function(event, ui){ $(event.target).val(ui.color.toString()); }, clear: function(event){ $(event.target).val(''); } }); });");
    }

    public function settings_page() {
        if (!current_user_can('manage_options')) { return; }
        $settings = wp_parse_args(get_option(self::OPTION, []), $this->defaults());
        ?>
        <div class="wrap fcttc-wrap">
            <h1>FluentCart Total Customizer</h1>
            <?php settings_errors(self::OPTION); ?>
            <p>Override FluentCart CSS variables from one settings page. Leave a field blank to use FluentCart’s default/fallback.</p>
            <form method="post" action="options.php">
                <?php settings_fields('fct_total_customizer_group'); ?>
                <p><label><input type="checkbox" name="<?php echo esc_attr(self::OPTION); ?>[enabled]" value="1" <?php checked($settings['enabled'], '1'); ?>> Enable generated FluentCart CSS</label></p>
                <?php foreach ($this->variables() as $group_name => $vars): ?>
                    <details open>
                        <summary><?php echo esc_html($group_name); ?> <span class="fcttc-pill"><?php echo count($vars); ?> options</span></summary>
                        <?php foreach ($vars as $v): $key = $this->key($v[0]); ?>
                            <div class="fcttc-grid">
                                <label><code><?php echo esc_html($v[0]); ?></code><br><small><?php echo esc_html($v[3]); ?></small></label>
                                <?php $default_color = preg_match('/^#[0-9a-fA-F]{3,8}$/', $v[1]) ? $v[1] : ''; ?>
                                <div>
                                    <input class="regular-text fcttc-color-picker" type="text" name="<?php echo esc_attr(self::OPTION . '[' . $key . ']'); ?>" value="<?php echo esc_attr($settings[$key]); ?>" placeholder="<?php echo esc_attr($v[1]); ?>" data-default-color="<?php echo esc_attr($default_color); ?>">
                                    <div class="fcttc-note">Use the picker, paste a colour value, or leave blank for default.</div>
                                </div>
                                <div><strong><?php echo esc_html($v[2]); ?></strong><br><span class="fcttc-tip">Tip: <?php echo esc_html($v[4]); ?></span></div>
                            </div>
                        <?php endforeach; ?>
                    </details>
                <?php endforeach; ?>
                <?php foreach ($this->direct_controls() as $group_name => $controls): ?>
                    <details open>
                        <summary><?php echo esc_html($group_name); ?> <span class="fcttc-pill"><?php echo count($controls); ?> direct CSS controls</span></summary>
                        <?php foreach ($controls as $v): $key = $v[0]; ?>
                            <div class="fcttc-grid">
                                <label><code><?php echo esc_html($v[1] . ' { ' . $v[2] . ' }'); ?></code></label>
                                <?php $is_color = strpos($v[2], 'color') !== false; $default_color = preg_match('/^#[0-9a-fA-F]{3,8}$/', $v[3]) ? $v[3] : ''; ?>
                                <div>
                                    <input class="regular-text <?php echo $is_color ? 'fcttc-color-picker' : ''; ?>" type="text" name="<?php echo esc_attr(self::OPTION . '[' . $key . ']'); ?>" value="<?php echo esc_attr($settings[$key]); ?>" placeholder="<?php echo esc_attr($v[3]); ?>" data-default-color="<?php echo esc_attr($default_color); ?>">
                                    <div class="fcttc-note"><?php echo $is_color ? 'Use the picker, paste a colour value, or leave blank for default.' : 'Example values are shown in the tip. Leave blank for default.'; ?></div>
                                </div>
                                <div><strong><?php echo esc_html($v[4]); ?></strong><br><span class="fcttc-tip">Tip: <?php echo esc_html($v[5]); ?></span></div>
                            </div>
                        <?php endforeach; ?>
                    </details>
                <?php endforeach; ?>
                <h2>Advanced CSS</h2>
                <p>Add extra CSS for anything not covered by variables. This is printed after generated variables, so it can override them.</p>
                <textarea class="fcttc-code" name="<?php echo esc_attr(self::OPTION); ?>[custom_css]" placeholder=".fct-product-card { border-radius: 16px; }"> <?php echo esc_textarea($settings['custom_css']); ?></textarea>
                <div class="fcttc-sticky-save">
                    <?php submit_button('Save FluentCart Customizations', 'primary large', 'submit', false); ?>
                    <span class="fcttc-note">Sticky save stays visible at the bottom while you customise.</span>
                </div>
            </form>
            <div class="fcttc-tools">
                <h2>Import / Export Settings</h2>
                <p>Export your current customisations as JSON, or import a JSON export from another site.</p>
                <p><a class="button" href="<?php echo esc_url(wp_nonce_url(admin_url('options-general.php?page=fct-total-customizer&fcttc_export=1'), 'fcttc_export_settings')); ?>">Export Settings JSON</a></p>
                <form method="post" enctype="multipart/form-data">
                    <?php wp_nonce_field('fcttc_import_settings'); ?>
                    <input type="file" name="fcttc_import_file" accept="application/json,.json" required>
                    <?php submit_button('Import Settings', 'secondary', 'fcttc_import_settings', false); ?>
                </form>
            </div>
        </div>
        <?php
    }

    private function generated_css() {
        $settings = wp_parse_args(get_option(self::OPTION, []), $this->defaults());
        if ($settings['enabled'] !== '1') { return ''; }
        $by_selector = [];
        foreach ($this->variables() as $group) {
            foreach ($group as $v) {
                $key = $this->key($v[0]);
                if (!empty($settings[$key])) {
                    $by_selector[$v[3]][] = sprintf('  %s: %s;', $v[0], $settings[$key]);
                }
            }
        }
        $css = "/* FluentCart Total Customizer */\n";
        foreach ($by_selector as $selector => $lines) {
            $css .= $selector . " {\n" . implode("\n", $lines) . "\n}\n";
        }
        foreach ($this->direct_controls() as $group) {
            foreach ($group as $v) {
                $key = $v[0];
                if (!empty($settings[$key])) {
                    $css .= sprintf('%s { %s: %s; }\n', $v[1], $v[2], $settings[$key]);
                }
            }
        }
        if (!empty($settings['custom_css'])) {
            $css .= "\n/* Advanced FluentCart CSS */\n" . $settings['custom_css'] . "\n";
        }
        return $css;
    }

    public function output_frontend_css() {
        $css = $this->generated_css();
        if (!$css) { return; }
        wp_register_style('fct-total-customizer-inline', false, [], '1.0.3');
        wp_enqueue_style('fct-total-customizer-inline');
        wp_add_inline_style('fct-total-customizer-inline', $css);
    }
}

FCT_Total_Customizer::instance();
