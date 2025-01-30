<?php

namespace Jackpot\Lottery\Admin;

/**
 * Lottery class
 */


class Lottery
{
    const SIMPLE = 'simple';
    const MULTIPLE_PRIZE = 'multiple_prize';
    const JACKPOT = 'jackpot';

    public function __construct()
    {
        // Only show "Lottery" as product type
        add_filter('product_type_selector', [$this, 'set_lottery_product_type']);

        // Modify price label for lottery type
        add_filter('woocommerce_product_data_tabs', [$this, 'modify_price_label']);

        // Show relevant fields when "Lottery" is selected
        add_action('woocommerce_product_options_general_product_data', [$this, 'add_lottery_product_options']);



        // Save lottery fields
        add_action('woocommerce_process_product_meta', [$this, 'save_lottery_fields']);

        // Enqueue admin scripts for dynamic updates
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
    }

    // Only show "Lottery" as the product type
    public function set_lottery_product_type($types)
    {
        return ['lottery' => __('Lottery', 'woocommerce')];
    }

    // Change the price label to "Lottery Price"
    public function modify_price_label($tabs)
    {
        $tabs['general']['label'] = __('Lottery Setup', 'woocommerce');
        return $tabs;
    }

    // Show lottery options when "Lottery" is selected
    public function add_lottery_product_options()
    {
        echo '<div class="options_group lottery_options">';

        woocommerce_wp_select([
            'id' => '_lottery_type',
            'label' => __('Lottery Type', 'woocommerce'),
            'options' => [
                '' => __('Select Lottery Type', 'woocommerce'),
                self::SIMPLE => __('Simple Lottery', 'woocommerce'),
                self::MULTIPLE_PRIZE => __('Multiple Prize Lottery', 'woocommerce'),
                self::JACKPOT => __('Jackpot Lottery', 'woocommerce'),
            ],
        ]);

        // Lottery Buying Price (Uses WooCommerce Default Price Field)
        woocommerce_wp_text_input([
            'id' => '_regular_price', // Syncs directly with WooCommerce default price
            'label' => __('Lottery Price', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Set the ticket price for the lottery.', 'woocommerce'),
            'type' => 'number',
            'custom_attributes' => ['step' => '1', 'min' => '1', 'required' => true],
        ]);

        echo '</div>';

        // Separate fields for each lottery type
        $this->add_simple_lottery_fields();
        $this->add_multiple_prize_lottery_fields();
        $this->add_jackpot_lottery_fields();
    }




    // Show Simple Lottery Fields
    private function add_simple_lottery_fields()
    {
        echo '<div id="simple-lottery-fields" style="display:none;">';

        // Cash Prize
        echo '<p class="form-field">
        <label for="_simple_lottery_prize">' . __('Cash Prize', 'woocommerce') . '</label>
        <span class="description">' . __('Set the cash prize for this lottery.', 'woocommerce') . '</span>
        <input type="text" id="_simple_lottery_prize" name="_simple_lottery_prize" class="short" value="' . get_post_meta(get_the_ID(), '_simple_lottery_prize', true) . '" required>
    </p>';

        // Start Date
        echo '<p class="form-field">
        <label for="_simple_lottery_start_date">' . __('Lottery Start Date', 'woocommerce') . '</label>
        <input type="datetime-local" id="_simple_lottery_start_date" name="_simple_lottery_start_date" class="short" min="' . date('Y-m-d\TH:i') . '" value="' . get_post_meta(get_the_ID(), '_simple_lottery_start_date', true) . '" required>
    </p>';

        // End Date
        echo '<p class="form-field">
        <label for="_simple_lottery_end_date">' . __('Lottery End Date', 'woocommerce') . '</label>
        <input type="datetime-local" id="_simple_lottery_end_date" name="_simple_lottery_end_date" class="short" min="' . date('Y-m-d\TH:i') . '" value="' . get_post_meta(get_the_ID(), '_simple_lottery_end_date', true) . '" required>
    </p>';

        // Total Hours Field (Read-Only)
        echo '<p class="form-field">
        <label for="_simple_lottery_duration">' . __('Total Duration (Hours)', 'woocommerce') . '</label>
        <span class="description">' . __('This will calculate the total hours between start and end.', 'woocommerce') . '</span>
        <input type="text" id="_simple_lottery_duration" name="_simple_lottery_duration" class="short" value="' . get_post_meta(get_the_ID(), '_simple_lottery_duration', true) . '" readonly>
    </p>';

        echo '</div>';
    }




    // Multiple Prize Lottery Fields
    private function add_multiple_prize_lottery_fields()
    {
        echo '<div id="multiple-prize-fields" style="display:none;">';
        echo '<p><strong>' . __('Add Multiple Prizes', 'woocommerce') . '</strong></p>';
        echo '<div id="multiple-prizes-container">';
        echo '<button type="button" class="button add-milestone-prize">' . __('Add Prize', 'woocommerce') . '</button>';
        echo '</div>';
        echo '</div>';
    }

    // Jackpot Lottery Fields
    private function add_jackpot_lottery_fields()
    {
        echo '<div id="jackpot-lottery-fields" style="display:none;">';

        woocommerce_wp_text_input([
            'id' => '_jackpot_lottery_percentage',
            'label' => __('Jackpot Percentage', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Percentage of ticket sales added to jackpot.', 'woocommerce'),
            'type' => 'number',
            'custom_attributes' => ['min' => '1', 'max' => '100'],
        ]);

        echo '</div>';
    }



    // Save lottery fields
    public function save_lottery_fields($post_id)
    {

        if (isset($_POST['_lottery_type'])) {
            update_post_meta($post_id, '_lottery_type', sanitize_text_field($_POST['_lottery_type']));
        }

        if (isset($_POST['_lottery_price'])) {
            $lottery_price = sanitize_text_field($_POST['_lottery_price']);
            update_post_meta($post_id, '_regular_price', $lottery_price);
            update_post_meta($post_id, '_price', $lottery_price);
        }

        // Handle saving based on Lottery Type
        if ($_POST['_lottery_type'] === self::SIMPLE) {
            $this->save_simple_lottery_fields($post_id);
        } elseif ($_POST['_lottery_type'] === self::MULTIPLE_PRIZE) {
            $this->save_multiple_prize_lottery_fields($post_id);
        } elseif ($_POST['_lottery_type'] === self::JACKPOT) {
            // $this->save_jackpot_lottery_fields($post_id);
        }
    }


    // Save Simple Lottery Fields
    private function save_simple_lottery_fields($post_id)
    {
        if (isset($_POST['_simple_lottery_prize'])) {
            update_post_meta($post_id, '_simple_lottery_prize', sanitize_text_field($_POST['_simple_lottery_prize']));
        }

        if (isset($_POST['_simple_lottery_start_date'])) {
            update_post_meta($post_id, '_simple_lottery_start_date', sanitize_text_field($_POST['_simple_lottery_start_date']));
        }

        if (isset($_POST['_simple_lottery_end_date'])) {
            update_post_meta($post_id, '_simple_lottery_end_date', sanitize_text_field($_POST['_simple_lottery_end_date']));
        }

        if (isset($_POST['_simple_lottery_duration'])) {
            update_post_meta($post_id, '_simple_lottery_duration', sanitize_text_field($_POST['_simple_lottery_duration']));
        }
    }


    // Save Multiple Prize Lottery Fields
    private function save_multiple_prize_lottery_fields($post_id)
    {
        $prizes = [];
        if (!empty($_POST['_multiple_prize_name'])) {
            foreach ($_POST['_multiple_prize_name'] as $index => $name) {
                $prizes[] = [
                    'name' => sanitize_text_field($name),
                    'percentage' => intval($_POST['_multiple_prize_percentage'][$index]),
                    'image' => sanitize_text_field($_POST['_multiple_prize_image'][$index]),
                ];
            }
        }
        update_post_meta($post_id, '_multiple_prize_list', $prizes);
    }



    
    // Save Jackpot Lottery Fields
    private function save_jackpot_lottery_fields($post_id)
    {
        if (isset($_POST['_jackpot_lottery_percentage'])) {
            update_post_meta($post_id, '_jackpot_lottery_percentage', intval($_POST['_jackpot_lottery_percentage']));
        }
    }















    // Enqueue scripts
    public function enqueue_admin_scripts($hook)
    {
        if ('post.php' !== $hook && 'post-new.php' !== $hook) return;
        wp_enqueue_script('lottery-admin-script', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_ASSETS . '/js/admin.js', ['jquery'], null, true);
    }
}
