<?php

/**

 * SMS Mode WooCommerce admin Class

 *

 * @since 1.0.0

 * @author Ahmed Benali

 */



    if ( ! defined( 'ABSPATH' ) ) {

        exit; // Exit if accessed directly

    }



	class ABA_Woo_Smsmode_Settings {

    /**

     * Bootstraps the class and hooks required actions & filters.

     *

     */

    public function __construct() {

        add_filter( 'woocommerce_get_sections_advanced', array($this,'woo_smsmode') );

		add_filter( 'woocommerce_get_settings_advanced', array($this,'woosmsmode_all_settings'), 10, 2 );

    }

	/**

	* Create the section beneath the products tab

	**/

	function woo_smsmode( $sections ) {

		

		$sections['woosmsmode'] = __( 'SMS Mode', 'text-domain' );

		return $sections;

		

	}

	

	/**

	* Add settings to the specific section we created before

	*/

	

	function woosmsmode_all_settings( $settings, $current_section ) {

		if ( $current_section == 'woosmsmode' ) {

			$settings_smsmode = apply_filters(

				'woocommerce_settings_woo_sms', array(

						array( 

								'title' => __( 'SMS Mode Settings', 'woo-smsmode' ),

								'type' => 'title',

								'desc' => __( 'The following options are used to configure SMS Mode', 'woo-smsmode' ),

								'id' => 'smsmodesetting',

							),

						array(

								'title'     => __( 'Enable/Disable', 'woo-smsmode' ),

								'desc' => __( 'Enable SMS Mode', 'woo-smsmode' ),

								'type'     => 'checkbox',

								'default'     => 'no',

								'id' => 'enabled',

							),

						array(

								'title'     => __( 'Instructions', 'woo-smsmode' ),

								'desc' => __( 'Instructions that will be added above checkout button telling the client about SMS validation.', 'woo-smsmode' ),

								'type'     => 'textarea',

								'default'     => '',

								'desc_tip'    => true,

								'id' => 'instructions',

							),

						array(

								'title'       => __( 'Access Token', 'woo-smsmode' ),

								'type'        => 'text',

								'desc' => __( 'Please enter your SMS Mode access token.', 'woo-smsmode' ),

								'desc_tip'    => true,

								'id' => 'access_token',

							),

						array(

								'title'       => __( 'Debug log', 'woo-smsmode' ),

								'type'        => 'checkbox',

								'label'       => __( 'Enable logging', 'woo-smsmode' ),

								'default'     => 'no',

								'desc' => sprintf( __( 'Log SMS Mode events, such as API requests, inside %s Note: We recommend using this for debugging purposes only and deleting the logs when finished.', 'woo-smsmode' ), '<code>' . WC_Log_Handler_File::get_log_file_path( 'SMS Mode' ) . '</code>' ),

								'id' => 'debuglog',

							),

						array( 

								'type' => 'sectionend',

								'id' => 'smsmodesec',

							),

						)

					);

			return $settings_smsmode;

		

		

		 /* If not, return the standard settings*/

		 

		} else {

			return $settings;

		}

	}

	}