<?php

/**
 * Plugin Name: Progressive Simple Jackpot Lottery
 * Plugin URI: https://github.com/mahmudhaisan/
 * Description: Progressive Simple Jackpot Lottery
 * Version: 1.0.0
 * Author: Mahmudul Hasan
 * Author URI: https://github.com/mahmudhaisan
 * Developer: Mahmudul Hasan
 * Developer URI: https://github.com/mahmudhaisan
 * Text Domain: psjl
 * Domain Path: /languages
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

/**
 * The Main Plugin Class
 */
final class Progressive_Jackpot_Lottery
{

    /**
     *  * plugin version
     * @var string
     */
    const VERSION = '1.0';

    /**
     * Class Constructor
     */
    private function __construct()
    {
        $this->define_Plugin_comstants();
        register_activation_hook(__FILE__, [$this, 'activate']); // activation hook
        add_action('plugins_loaded', [$this, 'init_plugin']); //plugin init
      
        add_action('wp_enqueue_scripts', [$this, 'register_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_files']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_files']);
    }

    /**
     * Initialize Singleton Instance
     */
    public static function init()
    {
        static $instance = false;

        if (!$instance) {
            $instance = new self();
        }

        return $instance;
    }

    /**
     * Define Plugin Constants
     */
    public function define_Plugin_comstants()
    {
        define('PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_VERSION', self::VERSION);
        define('PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_FILE_PATH', __FILE__);
        define('PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_DIR_PATH', __DIR__);
        define('PROGRESSIVE_SIMPLE_JACKPOT_PLUGINS_DIR_PATH', plugin_dir_path(__FILE__));
        define('PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_URL', plugins_url('', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_FILE_PATH));
        define('PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_ASSETS', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_URL . '/assets');
    }

    /**
     * plugin activation callback function
     *
     * @return void
     */
    public function activate()
    {
        if (!class_exists('WooCommerce')) {
            deactivate_plugins(plugin_basename(__FILE__)); // Deactivate plugin
            wp_die(
                __('This plugin requires WooCommerce to be installed and activated.', 'psjl'),
                'Plugin Activation Error',
                array('back_link' => true)
            );
        }
        update_option('progressive_jackpot_plugin_version', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_VERSION);
    }


    /**
     * plugins activity after activating the plugin
     *
     * @return plugins basic things
     */
    public function init_plugin()
    {
        // works for backend
        if (is_admin()) {
            // admin menu class initialize
            new Jackpot\Lottery\Admin();
        } else { // for elsewhere
            new Jackpot\Lottery\Frontend(); // Frontend class initialize
        }
    }




    public function register_scripts()
    {
        // Ensure WooCommerce is active
        if (!class_exists('WooCommerce')) {
            return;
        }

        // Register Bootstrap (but don't enqueue it yet)
        wp_register_style('bootstrap-css', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_ASSETS . '/css/bootstrap.min.css');
        wp_register_script('bootstrap-js', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_ASSETS . '/js/bootstrap.min.js', array('jquery'), false, true);

        // Register main styles & scripts
        wp_register_style('psjl-style', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_ASSETS . '/css/style.css');
        wp_register_script('psjl-script', PROGRESSIVE_SIMPLE_JACKPOT_PLUGIN_ASSETS . '/js/script.js', array('jquery'), false, true);

        // Localize WooCommerce currency symbol
        wp_localize_script(
            'psjl-script',
            'progressive_jackpot_lottery',
            array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                // 'currency_symbol' => get_woocommerce_currency_symbol(),
            )
        );

    }



    public function enqueue_files()
    {


        // Load your plugin's script always
        wp_enqueue_style('bootstrap-css');
        wp_enqueue_style('psjl-style');
        wp_enqueue_script('psjl-script');
    }
}


/**
 * Initialize Main Plugin
 *
 * @return \Progressive_Jackpot_Lottery
 */

function init_simple_progressive_jackpot_class()
{
    return Progressive_Jackpot_Lottery::init();
}

// calling the main class instance
init_simple_progressive_jackpot_class();
