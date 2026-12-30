<?php
class BeRocket_terms_show_popup_variants_addon extends BeRocket_framework_addon_lib {
    public $addon_file      = __FILE__;
    public $plugin_name     = 'terms_cond_popup';
    public $php_file_name   = 'variants_add';
    function get_addon_data() {
        $data = parent::get_addon_data();
        return array_merge($data, array(
            'addon_name'    => __('Popup Show Variants', 'terms-and-conditions-popup-for-woocommerce'),
            'image'         => plugins_url('/popup-variants.png', __FILE__),
            'tooltip'       => esc_html__( 'Open the popup when checkout loads, with an optional delay. You can also open it when the shopper scrolls past a set distance or when a selected checkout element comes into view.', 'terms-and-conditions-popup-for-woocommerce' )
        ));
    }
}
new BeRocket_terms_show_popup_variants_addon();
