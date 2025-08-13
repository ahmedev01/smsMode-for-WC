<?php 



/**

 * SMS Mode Class

 *

 * Provides SMS Mode for WooCommerce websites;

 *

 * @class 		ABA_Smsmode_Woo

 * @version		1.0.0

 * @author 		Ahmed Benali

 */

if ( ! defined( 'ABSPATH' ) ) {

	exit; // Exit if accessed directly

}



if ( ! class_exists( 'ABA_Smsmode_Woo' ) ) {

class ABA_Smsmode_Woo {

    

    /** @var bool Whether or not logging is enabled */

    public static $log_enabled = false;



    /** @var WC_Logger Logger instance */

    public static $log = false;

    

    /**

	 * Constructor for SMS Mode settings.

     *

     * @since 1.0.0

     * @access public

	 */

		public function __construct() {

	  

			$this->id                 = 'woosmsmode';

            $this->supports           = apply_filters( 'aba_smsm_wc_supports', array( 'products' ) );

           

			// Load the settings.

			$this->init_form_fields();

		  

			// Define user set variables

			$this->enabledsms = get_option('enabled');

			$this->instructions = get_option( 'instructions' );

            $this->access_token    = get_option( 'access_token' );

            $this->debug        = get_option( 'debuglog', 'no' );

		  

            self::$log_enabled  = $this->debug;



            if (!$this->is_curl_enabled()){

                $this->enabled = 'no';

			self::log('cURL extension disabled', 'error');

            }else {

				add_filter('woocommerce_locate_template', array($this,'custom_woocommerce_locate_template'),10,3);

				add_action('woocommerce_checkout_after_customer_details', array($this,'customise_checkout_field'));

				add_action('woocommerce_checkout_update_order_meta', array($this,'customise_checkout_field_update_order_meta'));

				add_action('woocommerce_admin_order_data_after_billing_address', array($this,'my_custom_checkout_field_display_admin_order_meta'), 10, 1);

				add_action('woocommerce_order_details_before_order_table', array($this,'smsm_api_valid'));

				

            }		

		}

    

    /**

     * Logging method.

     *

     * @since 1.0.0

     * @access public

     * @param string $message

     * @param string $level

     */

    public static function log( $message, $level = 'info' ) {

        if ( self::$log_enabled ) {

            if ( empty( self::$log ) ) {

                self::$log = wc_get_logger();

            }

            self::$log->log( $level, $message, array( 'source' => 'smsmode' ) );

        }

    }

    

    /**

     * Check if php cURL extension is enabled.

     *

     * @since 1.0.0

     * @access public

     * @return bool

     */

    public function is_curl_enabled() {

        return function_exists('curl_version');

    }

    

    /**

     * Initialise SMS Mode settings form fields.

     *

     * @since 1.0.0

     * @access public

     */

    public function init_form_fields() {

        include( 'class-aba-woo-smsmode-settings.php' );

		new ABA_Woo_Smsmode_Settings();

    }

	

	/*

	 * Use our custom woo checkout form template

	 * 

	 * @since 1.0.0

     * @access public

	 */

	public function custom_woocommerce_locate_template( $template, $template_name, $template_path ) {

	  global $woocommerce;

	  $_template = $template;

	  if ( !$template_path ) $template_path = $woocommerce->template_url;

	  $plugin_path  = SMSM_WC_PLUGIN_PATH. '/templates/';

	  $template = locate_template(

		array(

		  $template_path . $template_name,

		  $template_name

		)

	  );

	  if ( file_exists( $plugin_path . $template_name ) ) {

		$template = $plugin_path . $template_name;

	  }

	  if ( !$template ) {

		$template = $_template;

	  }

	  return $template;

	}

	

	/**

    * Add SMS Validation in WooCommerce Checkout process.

    *

    * @since 1.0.0

    * @access public

    

	function register_smsm_api_handler() {

	if ( is_checkout()){

		wp_enqueue_style( 'smsm_api', SMSM_WC_PLUGIN_PATH.'/assets/js/smsapi.js' );

	  }

	}*/

	

	function smsm_api_valid($order){

	    $etatsms = get_post_meta( $order->get_id(), 'etatsms', true );

		if ($etatsms == 'non' || $etatsms == 'err'){

		 $ressms =$this->sms_mode_api_handler($order);

		if (strpos($ressms,'Accept')!=false){

		update_post_meta( $order->get_id(), 'etatsms', 'oui' );

		$etatsms = 'oui';

		}else{

			update_post_meta( $order->get_id(), 'etatsms', 'err' );

			$etatsms = 'err';

			$order->add_order_note( 'Erreur envoi SMS');

			$order->save();

			echo "<p>Une erreur est survenue lors de l'envoie du SMS de signature. Veuillez réessayer en actualisant la page.</p>";

		}

		}elseif ($etatsms == 'oui'){

		if ((empty($_POST['smscode'])) && ($order->get_status() == 'on-hold')){

		echo "<p>Un SMS a été envoyé à votre numéro de téléphone. Veuillez l'entrer ci-dessous pour procéder la commande.</p>

		<form name='smsvalidation' method='post' action=''>

		<input type='text' name='smscode' id='smscode' placeholder='Code SMS reçu'/>

		<input type='submit' name='validersms' id='validersms' value='Valider'/>

		</form>

		";

		}elseif((!empty($_POST['smscode'])) && ($order->get_status() == 'on-hold')){

			if ($_POST['smscode']== get_post_meta( $order->get_id(), 'codesms', true )){

				$order->set_status('processing','Signature SMS validée');

				$order->save();

				echo "<p>Votre signature à été validée.</p>";

			}else{

				$order->add_order_note( 'Saisie code SMS éronnée');

				$order->save();

				echo "<p>Votre saisie est éronnée. Si vous avez besoin d'aide contactez nous.</p>

		<form name='smsvalidation' method='post' action=''>

		<input type='text' name='smscode' id='smscode' placeholder='Code SMS reçu'/>

		<input type='submit' name='validersms' id='validersms' value='Valider'/>

		</form>

		";

			}

		}

		}

		}

	

	/**

     * Add SMS Validation in WooCommerce Checkout process.

     *

     * @since 1.0.0

     * @access public

     */

    public function sms_mode_checkout() {

		

    }

	

	/**

     * Add SMS Validation in WooCommerce Checkout process.

     *

     * @since 1.0.0

     * @access public

     */

    public function sms_mode_api_handler($order) {

	 $num=$order->get_billing_phone();

	 $lemail=$order->get_billing_email();

	 $url = 'https://api.smsmode.com/http/1.6/sendSMS.do';

	 $messagetext = 'Afin de confirmer votre module, veuillez valider sur le site ou par votre opérateur le code suivant : '.get_post_meta( $order->get_id(), 'codesms', true ).'. Un mail récapitulatif vous sera envoyé à '.$lemail.', avec votre facture proforma. Le service administratif est à votre écoute. Vous pouvez consulter nos CGV sur https://gestofi.com/conditions-generales-de-vente.';

	 $texte = iconv("UTF-8", "ISO-8859-15", $messagetext);

	 $fields_string = 'accessToken='.$this->access_token.'&message='.urlencode($texte).'&numero='.$num.'&emetteur=Gestofi';

	 $ch = curl_init();

	 curl_setopt($ch,CURLOPT_URL, $url);

	 curl_setopt($ch,CURLOPT_POST, 1);

	 curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);

	 curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

	 $result = curl_exec($ch);

	 curl_close($ch);

	 return $result;

	 }

	

	/**

	 * Add the field to the checkout page

	 */

	

	function customise_checkout_field($checkout)

	{

	  if (!empty($_GET['code'])){

		  $code=$_GET['code'];

		}else {

		  $code=rand(1000,9999);

		}

	  $etatsms='non';

	  woocommerce_form_field('codesms', array(

		'type' => 'text',

		'id' => 'codesms' ,

	  ) , $code);

	  

	  woocommerce_form_field('etatsms', array(

		'type' => 'text',

		'id' => 'etatsms' ,

	  ), $etatsms);

	}

	

	

	function customise_checkout_field_update_order_meta($order_id)

	{

	  if (!empty($_POST['codesms'])) {

		update_post_meta($order_id, 'codesms', sanitize_text_field($_POST['codesms']));

	  }

	  if (!empty($_POST['etatsms'])) {

		update_post_meta($order_id, 'etatsms', sanitize_text_field($_POST['etatsms']));

	  }

	}



	function my_custom_checkout_field_display_admin_order_meta($order){

		echo '<p><strong>'.__('Code SMS').':</strong> <br/>' . get_post_meta( $order->get_id(), 'codesms', true ) . '</p>';

		echo '<p><strong>'.__('Etat SMS').':</strong> <br/>' . get_post_meta( $order->get_id(), 'etatsms', true ) . '</p>';

	}

	}

}