<?php
class BeRocket_policy_pages_addon extends BeRocket_framework_addon_lib {
    public $addon_file = __FILE__;
    public $plugin_name = 'terms_cond_popup';
    public $php_file_name   = 'custom_post_policy';
    function init_active($file_path = '') {
        $pluginpath = dirname(BeRocket_terms_cond_popup_file);
        require_once($pluginpath . '/libraries/post_conditions.php');
        require_once($pluginpath . '/libraries/custom_post_type.php');
        parent::init_active($file_path);
        BeRocket_terms_cond_popup::getInstance()->register_import_export_post('br_policy_cond_page');
    }
    function get_addon_data() {
        $data = parent::get_addon_data();
        return array_merge($data, array(
            'addon_name'    => __('Policy Pages', 'terms-and-conditions-popup-for-woocommerce'),
            'image'         => plugins_url('/policy.png', __FILE__),
            'tooltip'       => esc_html__( 'Choose an existing page for each rule. Match by user role, customer status, shipping zone, country detected from the shopper’s IP address, day of the week, or products in the cart.', 'terms-and-conditions-popup-for-woocommerce' )
                . '<br><br>' . esc_html__( 'The first matching rule determines which page is shown. If no rule matches, checkout uses the default page.', 'terms-and-conditions-popup-for-woocommerce' )
        ));
    }
}
new BeRocket_policy_pages_addon();
