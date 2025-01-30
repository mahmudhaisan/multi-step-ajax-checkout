<?php


namespace Jackpot\Lottery\Admin;

/**
 * Menu class
 */
class Menu {
    public function __construct() {
        add_action('admin_menu', array($this, 'create_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function create_admin_menu() {
        add_menu_page(
            'Lottery Management',
            'Lottery Management',
            'manage_options',
            'lottery_management',
            array($this, 'admin_dashboard_page'),
            'dashicons-tickets',
            6
        );

        add_submenu_page(
            'lottery_management',
            'All Lotteries',
            'All Lotteries',
            'manage_options',
            'all_lotteries',
            array($this, 'all_lotteries_page')
        );

        add_submenu_page(
            'lottery_management',
            'Add New Lottery',
            'Add New Lottery',
            'manage_options',
            'add_lottery',
            array($this, 'add_lottery_page')
        );

        add_submenu_page(
            'lottery_management',
            'Settings',
            'Settings',
            'manage_options',
            'lottery_settings',
            array($this, 'lottery_settings_page')
        );
    }

    public function register_settings() {
        register_setting('lottery_settings_group', 'lottery_email_notification');
        register_setting('lottery_settings_group', 'lottery_payment_gateway');
        register_setting('lottery_settings_group', 'lottery_default_timer');
    }

    public function admin_dashboard_page() {
        echo '<div class="wrap" style="font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; border-radius: 8px;">';
        echo '<h1 style="color: #333; text-align: center; font-size: 28px;">🎟️ Lottery Management Dashboard 🎟️</h1>';
        echo '<p style="text-align: center; font-size: 16px; color: #666;">Welcome to the Lottery Management Dashboard. Manage your lotteries efficiently and ensure a seamless experience for users.</p>';
        echo '<div style="display: flex; justify-content: center; margin-top: 20px;">';
        echo '<a href="admin.php?page=all_lotteries" style="background: #0073aa; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">View Lotteries</a>';
        echo '<a href="admin.php?page=add_lottery" style="background: #28a745; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Add New Lottery</a>';
        echo '</div>';
        echo '</div>';
    }

    public function all_lotteries_page() {
        echo '<div class="wrap"><h1>All Lotteries</h1><p>Manage all existing lotteries here.</p></div>';
    }

    public function add_lottery_page() {
        echo '<div class="wrap"><h1>Add New Lottery</h1><p>Use this form to create a new lottery.</p></div>';
    }

    public function lottery_settings_page() {
        ?>
        <div class="wrap">
            <h1>Lottery Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('lottery_settings_group'); ?>
                <?php do_settings_sections('lottery_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th>Email Notifications</th>
                        <td><input type="text" name="lottery_email_notification" value="<?php echo esc_attr(get_option('lottery_email_notification')); ?>" /></td>
                    </tr>
                    <tr>
                        <th>Payment Gateway</th>
                        <td><input type="text" name="lottery_payment_gateway" value="<?php echo esc_attr(get_option('lottery_payment_gateway')); ?>" /></td>
                    </tr>
                    <tr>
                        <th>Default Timer (Hours)</th>
                        <td><input type="number" name="lottery_default_timer" value="<?php echo esc_attr(get_option('lottery_default_timer')); ?>" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}