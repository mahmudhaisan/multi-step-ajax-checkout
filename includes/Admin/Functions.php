<?php

namespace Jackpot\Lottery\Admin;

/**
 * Functions Handler Class
 */
class Functions
{
    public function __construct()
    {
     

        // Remove unwanted product data tabs
        add_filter('woocommerce_product_data_tabs', array($this, 'remove_product_data_tabs'));

        // Remove shipping fields from product data
        add_action('woocommerce_product_options_shipping', array($this, 'remove_shipping_fields'), 1);
    }

    /**
     * Remove unwanted product data tabs
     */
    public function remove_product_data_tabs($tabs)
    {
        // Remove Shipping tab
        if (isset($tabs['shipping'])) {
            unset($tabs['shipping']);
        }

        // Remove Linked Products tab
        if (isset($tabs['linked_product'])) {
            unset($tabs['linked_product']);
        }

        // Remove Advanced tab
        if (isset($tabs['advanced'])) {
            unset($tabs['advanced']);
        }

        // Remove Get More Options (Usually from third-party plugins)
        if (isset($tabs['get_more_options'])) {
            unset($tabs['get_more_options']);
        }

        return $tabs;
    }

    /**
     * Remove fields from the shipping tab
     */
    public function remove_shipping_fields()
    {
        // Remove the Shipping class field
        remove_action('woocommerce_product_options_shipping', 'woocommerce_product_options_shipping_class', 10);

        // Remove the weight and dimensions fields
        remove_action('woocommerce_product_options_shipping', 'woocommerce_product_options_weight', 10);
        remove_action('woocommerce_product_options_shipping', 'woocommerce_product_options_dimensions', 10);
    }
}
