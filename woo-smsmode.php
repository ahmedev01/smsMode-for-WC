<?php

/**

 * Plugin Name: smsMode WooCommerce Extension

 * Plugin URI: http://ahmedev.com

 * Description: Gérer l'envoi des SMS pour le site Gestofi.

 * Version: 1.0.0

 * Author: Ahmed Benali

 * Author URI: http://ahmedev.com

 * Text Domain: woo-smsmode

 * Domain Path: /languages

 *

 * WC requires at least: 3.5.4

 * WC tested up to: 5.0.3

 *

 * Copyright: © 2009-2019 WooCommerce.

 * License: GNU General Public License v3.0

 * License URI: http://www.gnu.org/licenses/gpl-3.0.html

 */

 

if ( ! defined( 'ABSPATH' ) ) {

    exit; // Exit if accessed directly

}



	/**

     * Required minimums and constants

     **/

    define( 'SMSM_WC_VERSION', '3.5.4' );

    define( 'SMSM_WC_MIN_PHP_VER', '7.1' );

    define( 'SMSM_WC_MIN_WC_VER', '3.5.2' );

    define( 'SMSM_WC_MAIN_FILE', __FILE__ );

    define( 'SMSM_WC_PLUGIN_PATH', untrailingslashit( plugin_dir_path( __FILE__ ) ) );

    define( 'SMSM_WC_PLUGIN_URL', untrailingslashit( plugin_dir_url( __FILE__ ) ) );

	

	/**

     * Adds woo-smsmode extension page links

     * 

     * @since 1.0.0

     * @param array $links (all plugin links)

     * @return array $links (all plugin links)

     */

	 

    add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'aba_smsmode_wc_plugin_links' );

    function aba_smsmode_wc_plugin_links( $links ) {

        $plugin_links = array(

            '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=advanced&section=woosmsmode' ) . '">' . __( 'Settings', 'woo-smsmode' ) . '</a>',

            '<a href="https://ahmedev.com">' . __( 'Support', 'woo-smsmode' ) . '</a>',

        );

        return array_merge( $plugin_links, $links );

    }

	

	/**

     * Include smsMode Class and Register sms System with WooCommerce

     * 

     * @since 1.0.0

     */

	add_action( 'plugins_loaded', 'aba_smsmode_wc_init', 0 );

    function aba_smsmode_wc_init() {



        if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

			deactivate_plugins( plugin_basename( __FILE__ ) );

			wp_die( 'This plugin requires Woocommerce to work properly.  Sorry about that.' );

		}

        include_once( 'includes/class-aba-smsmode-woo.php' );

		new ABA_Smsmode_Woo();



        // Load text domain

        load_plugin_textdomain( 'woo-smsmode', false, plugin_basename( __DIR__ ) . '/languages' );

    }

