<?php
function efmrktng_enqueue_script()
{
	wp_enqueue_script('jquery-ui-datepicker');
	wp_enqueue_script('validation_script', plugin_dir_url(__FILE__) . 'js/jquery.validate.js', array('jquery'), EFMRKTNG_VERSION, false);
	wp_enqueue_script('efmrktng_phonemask_script', plugin_dir_url(__FILE__) . 'js/jquery-input-mask-phone-number.min.js', array('jquery'), EFMRKTNG_VERSION, false);
	wp_enqueue_script('efmrktng_timepicker_script', plugin_dir_url(__FILE__) . 'js/jquery.timepicker.min.js', array('jquery'), EFMRKTNG_VERSION, false);
	wp_enqueue_script('efmrktng_chart_script', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0', array('jquery'), EFMRKTNG_VERSION, false);
	wp_enqueue_script('efmrktng_script', plugin_dir_url(__FILE__) . 'js/custom.js', array('jquery'), EFMRKTNG_VERSION, false);
	wp_localize_script('efmrktng_script', 'efmrktng_ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
	//wp_localize_script( 'sw_script', 'ajax_phone_object', array( 'phone_utils' => plugin_dir_url( __FILE__ ) . 'js/utils.js' ) );

	//wp_enqueue_style( 'validation_phone_style', plugin_dir_url( __FILE__ ) . 'css/intlTelInput.css', array(), EFMRKTNG_VERSION, false );
	wp_enqueue_style('ui_style', plugin_dir_url(__FILE__) . 'css/jquery-ui.css', array(), EFMRKTNG_VERSION, false);
	wp_enqueue_style('efmrktng_timepicker_style', plugin_dir_url(__FILE__) . 'css/jquery.timepicker.min.css', array(), EFMRKTNG_VERSION, false);
	wp_enqueue_style('efmrktng_style', plugin_dir_url(__FILE__) . 'css/style.css', array(), EFMRKTNG_VERSION, false);
}
add_action('wp_enqueue_scripts', 'efmrktng_enqueue_script');

function efmrktng_hc_include_js($hook)
{
	// I recommend to add additional conditions just to not to load the scipts on each page
	if (isset($_GET["page"]) && sanitize_text_field($_GET["page"]) == "efmrktng_options") {
		wp_enqueue_script('hc_custom_script', plugin_dir_url(__FILE__) . 'admin/js/custom.js', array('jquery'), EFMRKTNG_VERSION, false);
		wp_localize_script('hc_custom_script', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
	}
	wp_register_style('hc_custom_style', plugin_dir_url(__FILE__) . 'admin/css/custom.css', false, EFMRKTNG_VERSION);
	wp_enqueue_style('hc_custom_style');
}
add_action('admin_enqueue_scripts', 'efmrktng_hc_include_js');
