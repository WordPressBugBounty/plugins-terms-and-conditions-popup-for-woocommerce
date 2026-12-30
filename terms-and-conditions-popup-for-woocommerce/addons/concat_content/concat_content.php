<?php
class BeRocket_terms_POPUPfilter_concat_content_addon extends BeRocket_framework_addon_lib {
    public $addon_file = __FILE__;
    public $plugin_name = 'terms_cond_popup';
    public $php_file_name   = 'concat_content_include';
    function get_addon_data() {
        $data = parent::get_addon_data();
        return array_merge($data, array(
            'addon_name'    => __('Concat Content', 'terms-and-conditions-popup-for-woocommerce'),
            'tooltip'       => esc_html__( 'When both pages have content, the popup shows the Terms and Conditions first, followed by the Privacy Policy. In the classic checkout, either document link opens the combined popup.', 'terms-and-conditions-popup-for-woocommerce' ),
            'image'         => plugins_url( '/concat-content.png', __FILE__ )
        ));
    }
}
new BeRocket_terms_POPUPfilter_concat_content_addon();
