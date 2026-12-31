<?php

if ( ! defined( 'ABSPATH' ) ) exit;

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

final class Doku_Integration_Blocks extends AbstractPaymentMethodType {

    protected $name = 'doku_gateway';

    public function initialize() {
        $this->settings = get_option( 'woocommerce_doku_gateway_settings', array() );
    }

    public function is_active() {
        return false;
    }

    public function get_payment_method_script_handles() {
        return array();
    }

    public function get_payment_method_data() {
        return array();
    }
}
