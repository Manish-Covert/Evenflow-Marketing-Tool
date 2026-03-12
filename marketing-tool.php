<?php

/**
 * Plugin Name:       Marketing Tool
 * Plugin URI:        https://www.covertcommunication.com/
 * Description:       Check your org marketing score.
 * Version:           1.1.2
 * Requires PHP:      7.3
 * Author:            Covert Communication
 * Author URI:        https://www.covertcommunication.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       marketingtool
 * Domain Path:       /languages 
 **/

require_once('admin/admin_settings.php');
require_once('include/shortcodeConstructor.php');
require_once('includes.php');

define('EFMRKTNG_VERSION', '1.1.2');
class EFMRKTNGTool extends EFMRKTNG_Construct_Admin_Settings
{
    use efmrktng_shortcodeConstructor;
    public $efmrktng_db_version = "1.1.0";
    public function __construct()
    {
        parent::__construct();
        //register_activation_hook(__FILE__, array($this, 'efmrktng_prefix_activate'));
        //register_deactivation_hook(__FILE__,  array($this, 'efmrktng_prefix_deactivate'));
        register_activation_hook(__FILE__, array($this, 'efmrktng_set_default_questions'));

        add_action('add_meta_boxes', array($this, 'efmrktng_quote_add_custom_box'));
        add_shortcode('efmrktng_wizard', array($this, 'efmrktng_shortcode'));
        add_action('wp_ajax_efmrktng_submit_quote', array($this, 'efmrktng_submit_quote'));
        add_action('wp_ajax_nopriv_efmrktng_submit_quote', array($this, 'efmrktng_submit_quote'));

        add_action('wp_ajax_efmrktng_get_questions', array($this, 'efmrktng_get_questions_callback'));
        add_action('wp_ajax_nopriv_efmrktng_get_questions', array($this, 'efmrktng_get_questions_callback'));

        add_filter('manage_efmrktng_quote_posts_columns', array($this, 'efmrktng_quote_columns'));
        add_action('manage_efmrktng_quote_posts_custom_column', array($this,  'efmrktng_fill_quote_columns'), 10, 2);

        add_action('wp_ajax_test_chart1', array($this, 'test_chart1'));
        add_action('wp_ajax_nopriv_test_chart1', array($this, 'test_chart1'));

        add_action('manage_posts_extra_tablenav', array($this, 'efmrktng_export_leads'));
        add_action('admin_init', array($this, 'efmrktng_export_leads_csv'));
    }

    public function efmrktng_export_leads($which)
    {
        if ($which === 'top' && get_current_screen()->post_type === 'efmrktng_quote') {

            $selected_date = isset($_GET['efmrktng_from_date']) ? esc_attr($_GET['efmrktng_from_date']) : '';

            echo '<form method="get" style="display:inline-block; margin-left:10px;">';

            // Preserve existing query args
            echo '<input type="hidden" name="post_type" value="efmrktng_quote">';
            echo '<input type="hidden" name="efmrktng_export" value="1">';

            echo '<input type="date" name="efmrktng_from_date" value="' . $selected_date . '" />';
            echo '<button type="submit" class="button button-primary">Export CSV</button>';

            echo '</form>';
        }
    }


    public function efmrktng_export_leads_csv()
    {
        if (!isset($_GET['efmrktng_export']) || $_GET['efmrktng_export'] != 1) {
            return;
        }


        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $from_date = isset($_GET['efmrktng_from_date']) ? sanitize_text_field($_GET['efmrktng_from_date']) : '';

        $post_type = 'efmrktng_quote';   // CHANGE THIS
        $meta_key  = 'quote_details';

        // Force these columns at the START
        $priority_columns = [
            'First Name',
            'Last Name',
            'Phone',
            'Email',
            'Title/Department',
            'Organization or University'
        ];

        $args = [
            'post_type'      => $post_type,
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ];

        if (!empty($from_date)) {
            $args['date_query'] = [
                [
                    'after'     => $from_date,
                    'inclusive' => true,
                    'column'    => 'post_date',
                ]
            ];
        }

        $posts = get_posts($args);

        if (empty($posts)) {
            wp_die('No posts found.');
        }

        $dynamic_columns = [];

        // Pass 1: collect all dynamic keys
        foreach ($posts as $post) {
            $data = get_post_meta($post->ID, $meta_key, true);
            $data = maybe_unserialize($data);

            if (is_array($data)) {
                foreach (array_keys($data) as $key) {
                    if (! in_array($key, $priority_columns, true)) {
                        $dynamic_columns[] = $key;
                    }
                }
            }
        }

        $dynamic_columns = array_values(array_unique($dynamic_columns));

        // Final CSV headers
        $headers = array_merge($priority_columns, $dynamic_columns);

        $filename = 'efmrktng-leads-' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=efmrktng-export-' . date('Y-m-d') . '.csv');

        echo "\xEF\xBB\xBF";
        $output = fopen('php://output', 'w');

        // Write header row
        fputcsv($output, $headers);

        // Pass 2: write data rows
        foreach ($posts as $post) {

            $data = get_post_meta($post->ID, $meta_key, true);
            $data = maybe_unserialize($data);
            $data = is_array($data) ? $data : [];

            $row = [];

            foreach ($headers as $header) {
                $row[] = isset($data[$header]) ? $data[$header] : '';
            }

            fputcsv($output, $row);
        }

        fclose($output);
        exit;
    }

    public function efmrktng_get_questions_callback()
    {
        $questions = get_option('efmrktng_questions', []);
        $result = [];

        if (!empty($questions)) {
            $q_num = 1;
            foreach ($questions as $q) {
                $ques_key = 'ques' . $q_num;
                $answers = $q['answers'] ?? [];
                $result[$ques_key] = [];

                foreach ($answers as $a) {
                    $text = trim($a['text'] ?? '');
                    if (!$text) continue;

                    $result[$ques_key][$text] = [
                        'score' => (int)($a['score'] ?? 0),
                        'flow'  => $a['readiness'] ?? '',
                        'index' => $a['index'] ?? '',
                        'max' => (int)($a['max'] ?? 0),
                    ];
                }

                $q_num++;
            }
        }
        wp_send_json_success($result);
    }


    /*public function efmrktng_prefix_activate()
    {
        if (! wp_next_scheduled('efmrktng_send_efmrktng_quote_csv')) {
            wp_schedule_event(time(), 'daily', 'efmrktng_send_efmrktng_quote_csv');
        }
    }

    public function efmrktng_prefix_deactivate()
    {
        $timestamp = wp_next_scheduled('efmrktng_send_efmrktng_quote_csv');
        if ($timestamp) {
            wp_clear_scheduled_hook('efmrktng_send_efmrktng_quote_csv');
        }
    }*/

    public function efmrktng_quote_columns($columns)
    {
        // Remove Author and Comments from Columns and Add custom column 1, custom column 2 and Post Id
        return array(
            'cb' => '<input type="checkbox" />',
            '_name' => __('Name'),
            '_email' => __('Email'),
            '_phone' => __('Phone'),
            '_quote_date' => __('Date Created')
        );
    }

    public function efmrktng_fill_quote_columns($column, $post_id)
    {
        // Fill in the columns with meta box info associated with each post
        $quote_details = get_post_meta($post_id, 'quote_details', true);
        switch ($column) {
            case '_name':
                echo get_the_title($post_id);
                break;
            case '_email':
                echo isset($quote_details['Email']) ? $quote_details['Email'] : '';
                break;
            case '_phone':
                echo isset($quote_details['Phone']) ? $quote_details['Phone'] : '';
                break;
            case '_quote_date':
                echo get_the_date('F j, Y', $post_id);
                break;
        }
    }

    public function efmrktng_shortcode($atts = [], $content = null)
    {

        $atts = shortcode_atts(array(
            'efmrktng_form_id' => rand(),
            'address_id' => rand(),
            'personal_info' => 1,
        ), $atts, 'bartag');

        $content = $this->efmrktng_openWrapper($atts);
        $content .= $this->efmrktng_wizard_form($atts);
        $content .= $this->efmrktng_closeWrapper();
        return $content;
    }

    public function efmrktng_quote_add_custom_box()
    {
        $screens = ['efmrktng_quote'];
        foreach ($screens as $screen) {
            add_meta_box(
                'quote_box_id',                 // Unique ID
                'Readiness Record Details',      // Box title
                array($this, 'efmrktng_quote_custom_fields_html'),  // Content callback, must be of type callable
                $screen                            // Post type
            );
        }
    }

    public function efmrktng_quote_custom_fields_html($post)
    {
        //print_r(get_post_meta($post->ID, 'quote_details', true));
        $quote_details = '';
        $quote_details = $this->efmrktng_printList($quote_details, get_post_meta($post->ID, 'quote_details', true));
        echo $quote_details;
    }

    public function efmrktng_printList($str = '', $array)
    {
        $str =  '<ul class="health_issue">';
        foreach ($array as $key => $value) {
            $str .= "<li>";
            if (is_array($value)) {
                $str .= '<strong style="display:block;">' . htmlspecialchars($key) . '</strong>';
                $str .= $this->efmrktng_printList($str, $value); // Recurse into sub-array
            } else {
                // Print key => value
                $str .= "$key: <strong>$value</strong>";
            }
            $str .= "</li>";
        }
        $str .= "</ul>";
        return $str;
    }

    public function efmrktng_submit_quote()
    {

        $quote_id = isset($_POST['quote_id']) ? sanitize_text_field($_POST['quote_id']) : '';
        if ($quote_id == '' || $quote_id == 'undefined') {
            $quote = array(
                'post_type'     => 'efmrktng_quote',
                'post_title'    => date('M-d-Y H:i'),
                'post_content'  => '',
                'post_status'   => 'publish',
                'post_author'   => 1
            );
            $quote_id = wp_insert_post($quote);
            update_post_meta($quote_id, 'quote_id', uniqid());
        }

        $temp = array();
        $first_name = isset($_POST['first_name']) ? sanitize_text_field($_POST['first_name']) : '';
        if ($first_name != '' && $first_name != 'undefined') {
            $temp['First Name'] = $first_name;

            $post_update = array(
                'ID'         => $quote_id,
                'post_title' =>  sanitize_text_field($_POST['first_name']) . ' - ' . sanitize_text_field($_POST['last_name'])
            );
            wp_update_post($post_update);
        }
        $last_name = isset($_POST['last_name']) ? sanitize_text_field($_POST['last_name']) : '';
        if ($last_name != '' && $last_name != 'undefined') {
            $temp['Last Name'] = $last_name;
        }
        $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
        if ($phone != '' && $phone != 'undefined') {
            $temp['Phone'] = $phone;
        }
        $email = isset($_POST['email']) ? sanitize_text_field($_POST['email']) : '';
        if ($email != '' && $email != 'undefined') {
            $temp['Email'] = $email;
        }

        $title = isset($_POST['title']) ? sanitize_text_field($_POST['title']) : '';
        if ($title != '' && $title != 'undefined') {
            $temp['Title/Department'] = $title;
        }

        $organization = isset($_POST['organization']) ? sanitize_text_field($_POST['organization']) : '';
        if ($organization != '' && $organization != 'undefined') {
            $temp['Organization or University'] = $organization;
        }

        $year_in_industry = isset($_POST['year_in_industry']) ? sanitize_text_field($_POST['year_in_industry']) : '';
        if ($year_in_industry != '' && $year_in_industry != 'undefined') {
            $temp['Years in Industry'] = $year_in_industry;
        }

        $how_long_in_current_role = isset($_POST['how_long_in_current_role']) ? sanitize_text_field($_POST['how_long_in_current_role']) : '';
        if ($how_long_in_current_role != '' && $how_long_in_current_role != 'undefined') {
            $temp['How long have you been in your current role?'] = $how_long_in_current_role;
        }

        $efmrktng_questions = get_option('efmrktng_questions', []);
        $efmrktng_questions_texts = [];

        foreach ($efmrktng_questions as $q_index => $question) {
            $efmrktng_questions_texts[] = esc_html($question['text']);
        }

        $ques1 = isset($_POST['ques1']) ? sanitize_text_field($_POST['ques1']) : '';
        if ($ques1 != '' && $ques1 != 'undefined') {
            $temp[$efmrktng_questions_texts[0]] = $ques1;
        }

        $ques2 = isset($_POST['ques2']) ? sanitize_text_field($_POST['ques2']) : '';
        if ($ques2 != '' && $ques2 != 'undefined') {
            $temp[$efmrktng_questions_texts[1]] = $ques2;
        }
        $ques3 = isset($_POST['ques3']) ? sanitize_text_field($_POST['ques3']) : '';
        if ($ques3 != '' && $ques3 != 'undefined') {
            $temp[$efmrktng_questions_texts[2]] = $ques3;
        }
        $ques4 = isset($_POST['ques4']) ? sanitize_text_field($_POST['ques4']) : '';
        if ($ques4 != '' && $ques4 != 'undefined') {
            $temp[$efmrktng_questions_texts[3]] = $ques4;
        }
        $ques5 = isset($_POST['ques5']) ? sanitize_text_field($_POST['ques5']) : '';
        if ($ques5 != '' && $ques5 != 'undefined') {
            $temp[$efmrktng_questions_texts[4]] = $ques5;
        }
        $ques6 = isset($_POST['ques6']) ? sanitize_text_field($_POST['ques6']) : '';
        if ($ques6 != '' && $ques6 != 'undefined') {
            $temp[$efmrktng_questions_texts[5]] = $ques6;
        }
        $ques7 = isset($_POST['ques7']) ? sanitize_text_field($_POST['ques7']) : '';
        if ($ques7 != '' && $ques7 != 'undefined') {
            $temp[$efmrktng_questions_texts[6]] = $ques7;
        }
        $ques8 = isset($_POST['ques8']) ? sanitize_text_field($_POST['ques8']) : '';
        if ($ques8 != '' && $ques8 != 'undefined') {
            $temp[$efmrktng_questions_texts[7]] = $ques8;
        }
        $ques9 = isset($_POST['ques9']) ? sanitize_text_field($_POST['ques9']) : '';
        if ($ques9 != '' && $ques9 != 'undefined') {
            $temp[$efmrktng_questions_texts[8]] = $ques9;
        }
        $ques10 = isset($_POST['ques10']) ? sanitize_text_field($_POST['ques10']) : '';
        if ($ques10 != '' && $ques10 != 'undefined') {
            $temp[$efmrktng_questions_texts[9]] = $ques10;
        }
        $ques11 = isset($_POST['ques11']) ? sanitize_text_field($_POST['ques11']) : '';
        if ($ques11 != '' && $ques11 != 'undefined') {
            $temp[$efmrktng_questions_texts[10]] = $ques11;
        }
        $ques12 = isset($_POST['ques12']) ? sanitize_text_field($_POST['ques12']) : '';
        if ($ques12 != '' && $ques12 != 'undefined') {
            $temp[$efmrktng_questions_texts[11]] = $ques12;
        }
        $ques13 = isset($_POST['ques13']) ? sanitize_text_field($_POST['ques13']) : '';
        if ($ques13 != '' && $ques13 != 'undefined') {
            $temp[$efmrktng_questions_texts[12]] = $ques13;
        }
        $ques14 = isset($_POST['ques14']) ? sanitize_text_field($_POST['ques14']) : '';
        if ($ques14 != '' && $ques14 != 'undefined') {
            $temp[$efmrktng_questions_texts[13]] = $ques14;
        }
        $ques15 = isset($_POST['ques15']) ? sanitize_text_field($_POST['ques15']) : '';
        if ($ques15 != '' && $ques15 != 'undefined') {
            $temp[$efmrktng_questions_texts[14]] = $ques15;
        }
        $ques16 = isset($_POST['ques16']) ? sanitize_text_field($_POST['ques16']) : '';
        if ($ques16 != '' && $ques16 != 'undefined') {
            $temp[$efmrktng_questions_texts[15]] = $ques16;
        }
        $ques17 = isset($_POST['ques17']) ? sanitize_text_field($_POST['ques17']) : '';
        if ($ques17 != '' && $ques17 != 'undefined') {
            $temp[$efmrktng_questions_texts[16]] = $ques17;
        }
        $ques18 = isset($_POST['ques18']) ? sanitize_text_field($_POST['ques18']) : '';
        if ($ques18 != '' && $ques18 != 'undefined') {
            $temp[$efmrktng_questions_texts[17]] = $ques18;
        }
        $ques19 = isset($_POST['ques19']) ? sanitize_text_field($_POST['ques19']) : '';
        if ($ques19 != '' && $ques19 != 'undefined') {
            $temp[$efmrktng_questions_texts[18]] = $ques19;
        }
        $ques20 = isset($_POST['ques20']) ? sanitize_text_field($_POST['ques20']) : '';
        if ($ques20 != '' && $ques20 != 'undefined') {
            $temp[$efmrktng_questions_texts[19]] = $ques20;
        }
        $ques21 = isset($_POST['ques21']) ? sanitize_text_field($_POST['ques21']) : '';
        if ($ques21 != '' && $ques21 != 'undefined') {
            $temp[$efmrktng_questions_texts[20]] = $ques21;
        }
        $ques22 = isset($_POST['ques22']) ? sanitize_text_field($_POST['ques22']) : '';
        if ($ques22 != '' && $ques22 != 'undefined') {
            $temp[$efmrktng_questions_texts[21]] = $ques22;
        }
        $ques23 = isset($_POST['ques23']) ? sanitize_text_field($_POST['ques23']) : '';
        if ($ques23 != '' && $ques23 != 'undefined') {
            $temp[$efmrktng_questions_texts[22]] = $ques23;
        }
        $ques24 = isset($_POST['ques24']) ? sanitize_text_field($_POST['ques24']) : '';
        if ($ques24 != '' && $ques24 != 'undefined') {
            $temp[$efmrktng_questions_texts[23]] = $ques24;
        }
        $ques25 = isset($_POST['ques25']) ? sanitize_text_field($_POST['ques25']) : '';
        if ($ques25 != '' && $ques25 != 'undefined') {
            $temp[$efmrktng_questions_texts[24]] = $ques25;
        }
        $ques26 = isset($_POST['ques26']) ? sanitize_text_field($_POST['ques26']) : '';
        if ($ques26 != '' && $ques26 != 'undefined') {
            $temp[$efmrktng_questions_texts[25]] = $ques26;
        }
        $ques27 = isset($_POST['ques27']) ? sanitize_text_field($_POST['ques27']) : '';
        if ($ques27 != '' && $ques27 != 'undefined') {
            $temp[$efmrktng_questions_texts[26]] = $ques27;
        }
        $ques28 = isset($_POST['ques28']) ? sanitize_text_field($_POST['ques28']) : '';
        if ($ques28 != '' && $ques28 != 'undefined') {
            $temp[$efmrktng_questions_texts[27]] = $ques28;
        }


        $efmrktng_process_score = isset($_POST['efmrktng_process_score']) ? sanitize_text_field($_POST['efmrktng_process_score']) : '';
        if ($efmrktng_process_score != '' && $efmrktng_process_score != 'undefined') {
            $temp['Process Score'] = $efmrktng_process_score;
        }

        $efmrktng_people_score = isset($_POST['efmrktng_people_score']) ? sanitize_text_field($_POST['efmrktng_people_score']) : '';
        if ($efmrktng_people_score != '' && $efmrktng_people_score != 'undefined') {
            $temp['People Score'] = $efmrktng_people_score;
        }

        $efmrktng_total_score = isset($_POST['efmrktng_total_score']) ? sanitize_text_field($_POST['efmrktng_total_score']) : '';
        if ($efmrktng_total_score != '' && $efmrktng_total_score != 'undefined') {
            $temp['Total Score'] = $efmrktng_total_score;
        }

        $efmrktng_lead_source = isset($_POST['efmrktng_lead_source']) ? sanitize_text_field($_POST['efmrktng_lead_source']) : '';
        if ($efmrktng_lead_source != '' && $efmrktng_lead_source != 'undefined') {
            $temp['Lead Source'] = $efmrktng_lead_source;
        }

        $efmrktng_personal_info = isset($_POST['efmrktng_personal_info']) ? sanitize_text_field($_POST['efmrktng_personal_info']) : '';
        if ($efmrktng_personal_info != '' && $efmrktng_personal_info != 'undefined') {
            $temp['Personal Info'] = $efmrktng_personal_info;
        }

        $temp['utmgclid'] = isset($_POST['gclid']) ? $_POST['gclid'] : '';
        $temp['msclkid'] = isset($_POST['msclkid']) ? $_POST['msclkid'] : '';
        $temp['fbclid'] = isset($_POST['fbclid']) ? $_POST['fbclid'] : '';
        $temp['utm_campaign'] = isset($_POST['utm_campaign']) ? $_POST['utm_campaign'] : '';
        $temp['utm_content'] = isset($_POST['utm_content']) ? $_POST['utm_content'] : '';
        $temp['utm_medium'] = isset($_POST['utm_medium']) ? $_POST['utm_medium'] : '';
        $temp['utm_source'] = isset($_POST['utm_source']) ? $_POST['utm_source'] : '';
        $temp['utm_term'] = isset($_POST['utm_term']) ? $_POST['utm_term'] : '';
        $temp['ad_id'] = isset($_POST['ad_id']) ? $_POST['ad_id'] : '';
        $temp['ad_set_name'] = isset($_POST['ad_set_name']) ? $_POST['ad_set_name'] : '';
        $temp['campaign_id'] = isset($_POST['campaign_id']) ? $_POST['campaign_id'] : '';
        $temp['PROLIFIC_PID'] = isset($_POST['PROLIFIC_PID']) ? $_POST['PROLIFIC_PID'] : '';
        $temp['STUDY_ID'] = isset($_POST['STUDY_ID']) ? $_POST['STUDY_ID'] : '';
        $temp['SESSION_ID'] = isset($_POST['SESSION_ID']) ? $_POST['SESSION_ID'] : '';

        $quote_array = array();


        /*$acknowledge = isset($_POST['acknowledge']) ? sanitize_text_field($_POST['acknowledge']) : '';
        if ($acknowledge != '' && $acknowledge != 'undefined') {
            $temp['Opt-In'] = 'Yes';
        } else {
            $temp['Opt-In'] = 'No';
        }*/

        $quote_array = $temp;
        update_post_meta($quote_id, 'quote_details', $quote_array);


        //Perform custom action after contact detail added
        /*if (isset($_POST['research']) && sanitize_text_field($_POST['research']) == true) {
            $this->efmrktng_send_email($quote_id, 'admin', 'research');
            $this->efmrktng_send_to_crm($quote_id, 'research');
        }*/

        //Perform custom action after contact detail added
        //if (isset($_POST['final_step']) && sanitize_text_field($_POST['final_step']) == true) {
        //$this->efmrktng_send_email($quote_id, 'client');
        //$this->efmrktng_send_email($quote_id, 'admin');
        //$this->efmrktng_send_to_crm($quote_id, 'final');
        //}

        if ($temp['Personal Info'] == 'Yes') {
            $ghl_contact_id = $this->efmrktng_send_to_crm($quote_id, 'final');
        } else {
            $ghl_contact_id = 'no-submission';
        }

        //$ghl_contact_id = 'xxx';
        $chart = false;
        $chart_desing = false;
        /*if(isset($_POST['chart']) && sanitize_text_field($_POST['chart']) == true) {
            $chart = true;
            $chart_desing = $this->efmrktng_generate_chart(sanitize_text_field($_POST['chart_data']));
        }*/
        //echo wp_json_encode(array('result' => 'true', 'quote_id' => $quote_id, 'chart' => $chart, 'chart_desing' => $chart_desing));
        echo wp_json_encode(array('result' => 'true', 'quote_id' => $quote_id, 'ghl_contact_id' => $ghl_contact_id));
        die();
    }

    public function efmrktng_get_api_key()
    {
        return array(
            'access_token' => "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJsb2NhdGlvbl9pZCI6ImpGRDFzNEhKdnRGaVFPeWVIdUt6IiwidmVyc2lvbiI6MSwiaWF0IjoxNzUwNDM4MTY1MzY3LCJzdWIiOiJiQ1MwT1VVWlZtaGM3VVpKSEpUViJ9.lDe1i1REtoU9V-mqlPpXMTIPcHSRNKrrai0H9bPDzig",
            'locationId' => "jFD1s4HJvtFiQOyeHuKz"
        );
    }

    public function efmrktng_send_to_crm($quote_id, $type)
    {
        $custom_contact_fields = array();
        $quote_details = get_post_meta($quote_id, 'quote_details', true);
        if ($type == 'final') {
            $custom_contact_fields['which_best_describes_your_companys_primary_communication_tools'] = $quote_details['Which best describes your company’s primary communication tools?'];
            $custom_contact_fields['how_accessible_are_your_communication_tools_across_devices'] = $quote_details['How accessible are your communication tools across devices?'];
            $custom_contact_fields['how_much_of_your_external_communication_customerspartners_is_digitized'] = $quote_details['How much of your external communication (customers/partners) is digitized?'];
            $custom_contact_fields['what_best_describes_your_use_of_chatbots_or_virtual_assistants'] = $quote_details['What best describes your use of chatbots or virtual assistants?'];
            $custom_contact_fields['how_easily_do_your_systems_integrate_with_each_other'] = $quote_details['How easily do your systems integrate with each other?'];
            $custom_contact_fields['how_often_are_your_digital_communication_tools_updated_or_modernized'] = $quote_details['How often are your digital communication tools updated or modernized?'];
            $custom_contact_fields['to_what_extent_are_repetitive_communication_tasks_scheduling_reminders_updates_automated'] = $quote_details['To what extent are repetitive communication tasks (scheduling, reminders, updates) automated?'];
            $custom_contact_fields['how_are_communication_records_captured'] = $quote_details['How are communication records captured?'];
            $custom_contact_fields['how_reliable_is_your_communication_data'] = $quote_details['How reliable is your communication data?'];
            $custom_contact_fields['how_easily_can_your_organization_analyze_communication_patterns_volumes_responsiveness_etc'] = $quote_details['How easily can your organization analyze communication patterns (volumes, responsiveness, etc.)?'];
            $custom_contact_fields['how_is_customer_or_partner_feedback_collected_from_communications'] = $quote_details['How is customer or partner feedback collected from communications?'];
            $custom_contact_fields['how_do_you_share_communication_data_across_teams'] = $quote_details['How do you share communication data across teams?'];
            $custom_contact_fields['how_secure_is_your_communication_data'] = $quote_details['How secure is your communication data?'];
            $custom_contact_fields['how_do_you_use_data_from_communication_to_improve_processes'] = $quote_details['How do you use data from communication to improve processes?'];
            $custom_contact_fields['how_central_is_digital_communication_to_your_business_strategy'] = $quote_details['How central is digital communication to your business strategy?'];
            $custom_contact_fields['who_owns_communication_strategy_in_your_company'] = $quote_details['Who “owns” communication strategy in your company?'];
            $custom_contact_fields['how_do_you_evaluate_the_roi_of_communication_tools'] = $quote_details['How do you evaluate the ROI of communication tools?'];
            $custom_contact_fields['how_well_are_digital_communication_goals_aligned_with_overall_company_goals'] = $quote_details['How well are digital communication goals aligned with overall company goals?'];
            $custom_contact_fields['how_prepared_is_your_company_to_scale_communications_as_you_grow'] = $quote_details['How prepared is your company to scale communications as you grow?'];
            $custom_contact_fields['how_much_executive_support_exists_for_digital_communication_initiatives'] = $quote_details['How much executive support exists for digital communication initiatives?'];
            $custom_contact_fields['how_does_your_company_benchmark_its_communication_practices_against_industry_standards'] = $quote_details['How does your company benchmark its communication practices against industry standards?'];
            $custom_contact_fields['what_communication_policies_are_in_place_for_employees'] = $quote_details['What communication policies are in place for employees?'];
            $custom_contact_fields['how_consistently_are_communication_policies_followed'] = $quote_details['How consistently are communication policies followed?'];
            $custom_contact_fields['how_are_communication_tools_standardized_across_the_company'] = $quote_details['How are communication tools standardized across the company?'];
            $custom_contact_fields['how_is_sensitive_communication_handled'] = $quote_details['How is sensitive communication handled?'];
            $custom_contact_fields['how_do_you_ensure_accessibility_and_inclusivity_in_communication'] = $quote_details['How do you ensure accessibility and inclusivity in communication?'];
            $custom_contact_fields['how_is_training_on_digital_communication_handled'] = $quote_details['How is training on digital communication handled?'];
            $custom_contact_fields['how_are_communication_failures_or_risks_eg_downtime_misinformation_managed'] = $quote_details['How are communication failures or risks (e.g., downtime, misinformation) managed?'];
            $custom_contact_fields['process_score_bm'] = $quote_details['Process Score'];
            $custom_contact_fields['people_score_bm'] = $quote_details['People Score'];
            $custom_contact_fields['total_score_bm'] = $quote_details['Total Score'];

            $custom_contact_fields['titledepartment'] = $quote_details['Title/Department'];
            $custom_contact_fields['organization_or_university'] = $quote_details['Organization or University'];
            $custom_contact_fields['years_in_industry'] = $quote_details['Years in Industry'];
            $custom_contact_fields['how_long_have_you_been_in_your_current_role'] = $quote_details['How long have you been in your current role?'];

            $custom_contact_fields['lead_source'] = $quote_details['Lead Source'];
            $custom_contact_fields['optin_bm'] = $quote_details["Opt-In"];

            $custom_contact_fields['utmgclid'] = isset($quote_details['utmgclid']) ? $quote_details['utmgclid'] : '';
            $custom_contact_fields['msclkid'] = isset($quote_details['msclkid']) ? $quote_details['msclkid'] : '';
            $custom_contact_fields['fbclid'] = isset($quote_details['fbclid']) ? $quote_details['fbclid'] : '';
            $custom_contact_fields['utm_campaign'] = isset($quote_details['utm_campaign']) ? $quote_details['utm_campaign'] : '';
            $custom_contact_fields['utm_content'] = isset($quote_details['utm_content']) ? $quote_details['utm_content'] : '';
            $custom_contact_fields['utm_medium'] = isset($quote_details['utm_medium']) ? $quote_details['utm_medium'] : '';
            $custom_contact_fields['utm_source'] = isset($quote_details['utm_source']) ? $quote_details['utm_source'] : '';
            $custom_contact_fields['utm_term'] = isset($quote_details['utm_term']) ? $quote_details['utm_term'] : '';
            $custom_contact_fields['ad_id'] = isset($quote_details['ad_id']) ? $quote_details['ad_id'] : '';
            $custom_contact_fields['ad_set_name'] = isset($quote_details['ad_set_name']) ? $quote_details['ad_set_name'] : '';
            $custom_contact_fields['campaign_id'] = isset($quote_details['campaign_id']) ? $quote_details['campaign_id'] : '';
            $custom_contact_fields['prolific_pid'] = isset($quote_details['PROLIFIC_PID']) ? $quote_details['PROLIFIC_PID'] : '';
            $custom_contact_fields['study_id'] = isset($quote_details['STUDY_ID']) ? $quote_details['STUDY_ID'] : '';
            $custom_contact_fields['session_id'] = isset($quote_details['SESSION_ID']) ? $quote_details['SESSION_ID'] : '';
        }


        $accesstoken_data = $this->efmrktng_get_api_key();
        $accesstoken = $accesstoken_data['access_token'];


        $fields = array(
            "name" => $quote_details['First Name'] . ' ' . $quote_details['Last Name'],
            "email" => strtolower($quote_details['Email']),
            "phone" => $quote_details['Phone'],
            "locationId" => $accesstoken_data['locationId'],
            "customField" => $custom_contact_fields
        );

        $contactId = $this->efmrktng_FindLeadFromGohighlevel($accesstoken, strtolower($quote_details['Email']), $accesstoken_data['locationId']);
        if ($contactId != false) {
            unset($fields['locationId']);
            $contactId = $this->efmrktng_UpdateLeadtoGohighlevel($accesstoken, $fields, $contactId);
        } else {
            $contactId = $this->efmrktng_CreateLeadtoGohighlevel($accesstoken, $fields);
        }

        return $contactId;
    }

    public function efmrktng_FindLeadFromGohighlevel($authtoken, $email, $locationId)
    {
        $headr = array();
        $headr[] = 'Content-type: application/json';
        $headr[] = 'Authorization: Bearer ' . $authtoken;

        $url = "https://rest.gohighlevel.com/v1/contacts/lookup?email=" . $email;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headr);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        //Execute cUrl session
        $response = curl_exec($ch);
        $response_decoded  = json_decode($response);
        curl_close($ch);
        if (isset($response_decoded->contacts) && count($response_decoded->contacts) > 0) {
            return $response_decoded->contacts[0]->id;
        } else {
            return false;
        }
    }

    public function efmrktng_UpdateLeadtoGohighlevel($authtoken, $payload, $contactid)
    {
        $payload_data = json_encode($payload);
        $headr = array();
        $headr[] = 'Content-type: application/json';
        $headr[] = 'Authorization: Bearer ' . $authtoken;

        $url = "https://rest.gohighlevel.com/v1/contacts/" . $contactid;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headr);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload_data); // Set the request as a POST FIELD for curl.

        //Execute cUrl session
        $response = curl_exec($ch);
        $response_decoded  = json_decode($response);
        curl_close($ch);
        if (isset($response_decoded->contact) && isset($response_decoded->contact->id)) {
            return $response_decoded->contact->id;
        } else {
            return false;
        }
    }

    public function efmrktng_CreateLeadtoGohighlevel($authtoken, $payload)
    {
        $payload_data = json_encode($payload);
        $headr = array();
        $headr[] = 'Content-type: application/json';
        $headr[] = 'Authorization: Bearer ' . $authtoken;

        $url = "https://rest.gohighlevel.com/v1/contacts/";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headr);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload_data); // Set the request as a POST FIELD for curl.

        //Execute cUrl session
        $response = curl_exec($ch);
        curl_close($ch);
        $response_decoded  = json_decode($response);
        if (isset($response_decoded->contact) && isset($response_decoded->contact->id)) {
            return $response_decoded->contact->id;
        } else {
            return false;
        }
    }
}
$EFMRKTNGTool = new EFMRKTNGTool();
