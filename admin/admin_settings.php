<?php
class EFMRKTNG_Construct_Admin_Settings
{
	public function __construct()
	{
		// Hook into the admin menu
		add_action('init', array($this, 'efmrktng_register_solar_quote'));
		add_action('admin_menu', array($this, 'efmrktng_create_plugin_settings_page'));

		// Add Settings and Fields
		add_action('admin_init', array($this, 'efmrktng_setup_sections'));
		add_action('admin_init', array($this, 'efmrktng_setup_fields_efmrktng_general_settings'));
	}

	function efmrktng_set_default_questions() {
		$existing = get_option('efmrktng_questions');
		if (!empty($existing)) return; // Don’t overwrite existing data if already set

		$default_questions = [
			[
				'text' => "Which best describes your company’s primary communication tools?",
				'answers' => [
					['text' => "Basic email and phone systems", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Cloud-based messaging platforms (Teams, Slack, etc.)", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Integrated digital workplace tools (CRM, ERP with comms features)", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "AI-driven platforms that automate routing and responses", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "How accessible are your communication tools across devices?",
				'answers' => [
					['text' => "Desktop-only", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Desktop and mobile (limited functionality)", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Fully mobile-optimized apps", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "Cloud-native, device-agnostic platforms", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "How much of your external communication (customers/partners) is digitized?",
				'answers' => [
					['text' => "Mostly phone and email", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Some digital portals or apps", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Majority handled through digital systems", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "Nearly all communication is automated/digital", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "What best describes your use of chatbots or virtual assistants?",
				'answers' => [
					['text' => "Not used", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Used in a limited way (FAQs, support)", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Integrated into customer interactions", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "Fully embedded into both internal and external communications", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "How easily do your systems integrate with each other?",
				'answers' => [
					['text' => "Standalone tools (no integration)", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Some point-to-point integrations", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Connected through middleware/APIs", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "Fully unified communication ecosystem", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "How often are your digital communication tools updated or modernized?",
				'answers' => [
					['text' => "Rarely or never", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Every few years", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Annually", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "Continuous updates and improvements", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "To what extent are repetitive communication tasks (scheduling, reminders, updates) automated?",
				'answers' => [
					['text' => "Not automated", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Technology'],
					['text' => "Some automation for scheduling", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Technology'],
					['text' => "Broad automation in select workflows", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Technology'],
					['text' => "End-to-end automated across most workflows", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Technology'],
				],
			],
			[
				'text' => "How are communication records captured?",
				'answers' => [
					['text' => "Not consistently tracked", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Stored manually (emails, notes)", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Logged in systems (CRM, ticketing)", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Automatically captured and analyzed in real time", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How reliable is your communication data?",
				'answers' => [
					['text' => "Incomplete and inconsistent", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Somewhat accurate but siloed", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Generally accurate with occasional gaps", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Highly reliable and continuously validated", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How easily can your organization analyze communication patterns (volumes, responsiveness, etc.)?",
				'answers' => [
					['text' => "Not possible", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Requires manual reporting", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Available through dashboards", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Available through dashboards", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How is customer or partner feedback collected from communications?",
				'answers' => [
					['text' => "Informally (conversations, emails)", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Manually via surveys", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Digital forms or portals", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Automated sentiment analysis and feedback loops", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How do you share communication data across teams?",
				'answers' => [
					['text' => "Rarely shared", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Shared by request", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Shared regularly via reports", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Seamlessly available through shared platforms", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How secure is your communication data?",
				'answers' => [
					['text' => "No clear policies", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Basic protections (passwords, standard email security)", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Advanced protections (encryption, monitoring)", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Proactive, audited, policy-driven protection", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How do you use data from communication to improve processes?",
				'answers' => [
					['text' => "Not at all", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Data'],
					['text' => "Occasionally, reactively", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Data'],
					['text' => "Regularly through structured reviews", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Data'],
					['text' => "Continuously through AI-driven recommendations", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Data'],
				],
			],
			[
				'text' => "How central is digital communication to your business strategy?",
				'answers' => [
					['text' => "Not a focus", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Considered, but not prioritized", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Important in most areas", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Core to business model and operations", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "Who “owns” communication strategy in your company?",
				'answers' => [
					['text' => "No clear ownership", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Individual departments", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Centralized leadership (IT, marketing, etc.)", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Shared, with alignment across leadership and teams", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "How do you evaluate the ROI of communication tools?",
				'answers' => [
					['text' => "Not measured", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Occasionally considered", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Regularly tracked", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Integrated into strategic KPIs", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "How well are digital communication goals aligned with overall company goals?",
				'answers' => [
					['text' => "Not aligned", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Somewhat aligned", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Mostly aligned", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Fully aligned and measured", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "How prepared is your company to scale communications as you grow?",
				'answers' => [
					['text' => "No plans in place", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Reactive, ad hoc solutions", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Some scalable systems", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Fully scalable, automated by design", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "How much executive support exists for digital communication initiatives?",
				'answers' => [
					['text' => "None", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Limited", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Strong but inconsistent", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Consistent and proactive", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "How does your company benchmark its communication practices against industry standards?",
				'answers' => [
					['text' => "Not at all", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Strategy'],
					['text' => "Occasionally", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Strategy'],
					['text' => "Regularly", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Strategy'],
					['text' => "Continuously with best-in-class comparisons", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Strategy'],
				],
			],
			[
				'text' => "What communication policies are in place for employees?",
				'answers' => [
					['text' => "None", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Basic etiquette guidelines", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Formal digital communication policies", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Dynamic policies that evolve with tools and needs", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
			[
				'text' => "How consistently are communication policies followed?",
				'answers' => [
					['text' => "Rarely", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Sometimes", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Usually", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Always, with monitoring and support", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
			[
				'text' => "How are communication tools standardized across the company?",
				'answers' => [
					['text' => "No standardization", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Some teams use shared tools", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Most teams aligned", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Fully standardized and integrated", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
			[
				'text' => "How is sensitive communication handled?",
				'answers' => [
					['text' => "Ad hoc, with risk of leaks", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Basic encryption or safeguards", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Secure processes in place", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Proactive monitoring, training, and enforcement", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
			[
				'text' => "How do you ensure accessibility and inclusivity in communication?",
				'answers' => [
					['text' => "No measures taken", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Some accommodations by request", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Inclusive practices in most tools", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Accessibility built into all systems", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
			[
				'text' => "How is training on digital communication handled?",
				'answers' => [
					['text' => "No training provided", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Informal peer support", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Formal periodic training", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Ongoing, role-based, and adaptive training", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
			[
				'text' => "How are communication failures or risks (e.g., downtime, misinformation) managed?",
				'answers' => [
					['text' => "No plan in place", 'score' => 1, 'max' => 5, 'readiness' => 'Reacting', 'index' => 'Policy'],
					['text' => "Reactive response only", 'score' => 2, 'max' => 5, 'readiness' => 'Learning', 'index' => 'Policy'],
					['text' => "Documented response processes", 'score' => 4, 'max' => 5, 'readiness' => 'Improving', 'index' => 'Policy'],
					['text' => "Proactive prevention and rapid recovery systems", 'score' => 5, 'max' => 5, 'readiness' => 'Driving', 'index' => 'Policy'],
				],
			],
		];

		update_option('efmrktng_questions', $default_questions);
	}


	public function efmrktng_register_solar_quote()
	{
		$labels = array(
			'name'               => _x('Quote', 'Quotes'),
			'singular_name'      => _x('Quotes', 'Quotes'),
			'add_new'            => _x('Add New', 'Quotes'),
			'add_new_item'       => __('Add New Quote'),
			'edit_item'          => __('Edit Quote'),
			'new_item'           => __('New Quote'),
			'all_items'          => __('All Quotes'),
			'view_item'          => __('View Quotes'),
			'search_items'       => __('Search Quotes'),
			'not_found'          => __('No quote found'),
			'not_found_in_trash' => __('No quote found in the Trash'),
			'parent_item_colon'  => __('Parent Quotes'),
			'menu_name'          => 'Quotes'
		);
		$args = array(
			'labels'        => $labels,
			'description'   => 'Holds Solar Quote specific data',
			'public'        => true,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'can_export'          => true,
			'menu_position' => 5,
			'publicly_queryable'  => false,
			'capability_type'     => 'page',
			'supports'      => array('title'),
			'has_archive'   => false
		);
		register_post_type('efmrktng_quote', $args);
	}

	public function efmrktng_create_plugin_settings_page()
	{
		// Add the menu item and page
		$page_title = 'Marketing Settings';
		$menu_title = 'Long Marketing Tool';
		$capability = 'manage_options';
		$slug = 'efmrktng_options';
		$callback = array($this, 'efmrktng_plugin_settings_page_content');
		$icon = 'dashicons-image-filter';
		$position = 100;
		add_menu_page($page_title, $menu_title, $capability, $slug, $callback, $icon, $position);
		add_submenu_page($slug, $page_title, 'Settings', 'manage_options', $slug);

		$link_our_new_CPT = 'edit.php?post_type=efmrktng_quote';
		add_submenu_page($slug, 'Game Quotes', 'Quotes', 'manage_options', $link_our_new_CPT);
	}

	public function efmrktng_plugin_settings_page_content()
	{ ?>
		<div class="wrap efmrktng-wizard">
			<div id="icon-themes" class="icon32"></div>
			<h2>Long Marketing Tool Settings</h2>
			<?php settings_errors(); ?>

			<form method="POST" action="options.php">
				<?php
				settings_fields('efmrktng_general_settings');
				do_settings_sections('efmrktng_general_settings');
				submit_button();
				?>
			</form>
		</div> <?php
			}

			public function efmrktng_section_callback($arguments)
			{
				switch ($arguments['id']) {
					case 'efmrktng_general_settings_section':
						break;
				}
			}

			public function efmrktng_setup_sections()
			{
				add_settings_section('efmrktng_general_settings_section', 'Settings', array($this, 'efmrktng_section_callback'), 'efmrktng_general_settings');
			}

			public function efmrktng_setup_fields_efmrktng_general_settings()
			{
				$fields = array(
					//General Settings Fields
					array(
						'uid' => 'efmrktng_enable_banner',
						'label' => 'Enable Banner on the Wizard',
						'section' => 'efmrktng_general_settings_section',
						'type' => 'checkbox',
						'options' => array('Yes' => 'Yes'),
						'default' => array(),
						'placeholder' => '',
						'helper' => '',
						'supplimental' => ''
					),
					array(
						'uid' => 'efmrktng_banner_description',
						'label' => 'Banner Description',
						'section' => 'efmrktng_general_settings_section',
						'type' => 'editor',
						'placeholder' => '',
						'helper' => '',
						'supplimental' => ''
					),
					array(
						'uid' => 'efmrktng_questions',
						'label' => 'Questions & Answers',
						'section' => 'efmrktng_general_settings_section',
						'type' => 'questions',
						'placeholder' => '',
						'helper' => '',
						'supplimental' => ''
					),
					array(
						'uid' => 'efmrktng_result_text',
						'label' => 'Result Text',
						'section' => 'efmrktng_general_settings_section',
						'type' => 'editor',
						'placeholder' => '',
						'helper' => '',
						'supplimental' => ''
					),
					array(
						'uid' => 'efmrktng_schedule_consultation_url',
						'label' => 'Schedule Consultation URL',
						'section' => 'efmrktng_general_settings_section',
						'type' => 'text',
						'placeholder' => '',
						'helper' => '',
						'supplimental' => ''
					),
					array(
						'uid' => 'efmrktng_enable_consultation_button',
						'label' => 'Enable Consultation Button',
						'section' => 'efmrktng_general_settings_section',
						'type' => 'checkbox',
						'options' => array('Yes' => 'Yes'),
						'default' => array(),
						'placeholder' => '',
						'helper' => '',
						'supplimental' => ''
					),
				);
				foreach ($fields as $field) {
					add_settings_field($field['uid'], $field['label'], array($this, 'efmrktng_field_callback'), 'efmrktng_general_settings', $field['section'], $field);
					register_setting('efmrktng_general_settings', $field['uid']);
				}
			}

			public function efmrktng_render_question_row($field_uid, $index, $question) {
				$index = (int) $index; // ✅ fix type issue
				$question_text = isset($question['text']) ? esc_attr($question['text']) : '';
				$answers = isset($question['answers']) ? $question['answers'] : [];

				$readiness_opts = ['Reacting', 'Learning', 'Improving', 'Driving'];
				$index_opts = ['Technology', 'Data', 'Strategy', 'Policy'];
				?>
				<div class="question-row" data-index="<?php echo esc_attr($index); ?>">
					<div class="question-header">
						<span class="question-number"><?php echo ($index + 1); ?>.</span>
						<strong>Question:</strong>
						<input type="text" name="<?php echo $field_uid; ?>[<?php echo $index; ?>][text]"
							value="<?php echo $question_text; ?>" class="regular-text" placeholder="Enter question text" />
						<button type="button" class="button remove-question">Remove</button>
					</div>

					<div class="answers">
						<strong>Answers:</strong>
						<?php for ($a = 0; $a < 4; $a++):
							$ans = isset($answers[$a]) ? $answers[$a] : [];
							$ans_text = isset($ans['text']) ? esc_attr($ans['text']) : '';
							$ans_score = isset($ans['score']) ? esc_attr($ans['score']) : '';
							$ans_max = isset($ans['max']) ? esc_attr($ans['max']) : '';
							$ans_readiness = isset($ans['readiness']) ? $ans['readiness'] : '';
							$ans_index = isset($ans['index']) ? $ans['index'] : '';
						?>
							<div class="answer">
								<label>Answer <?php echo $a + 1; ?>:</label>
								<input type="text" name="<?php echo $field_uid; ?>[<?php echo $index; ?>][answers][<?php echo $a; ?>][text]"
									value="<?php echo $ans_text; ?>" placeholder="Answer text" class="regular-text" />

								<label>Score:</label>
								<input type="number" name="<?php echo $field_uid; ?>[<?php echo $index; ?>][answers][<?php echo $a; ?>][score]"
									value="<?php echo $ans_score; ?>" style="width:80px;" />

								<label>Max:</label>
								<input type="number" name="<?php echo $field_uid; ?>[<?php echo $index; ?>][answers][<?php echo $a; ?>][max]"
									value="<?php echo $ans_max; ?>" style="width:80px;" />

								<label>Readiness:</label>
								<select name="<?php echo $field_uid; ?>[<?php echo $index; ?>][answers][<?php echo $a; ?>][readiness]">
									<?php foreach ($readiness_opts as $r): ?>
										<option value="<?php echo esc_attr($r); ?>" <?php selected($ans_readiness, $r); ?>><?php echo esc_html($r); ?></option>
									<?php endforeach; ?>
								</select>

								<label>Index:</label>
								<select name="<?php echo $field_uid; ?>[<?php echo $index; ?>][answers][<?php echo $a; ?>][index]">
									<?php foreach ($index_opts as $i): ?>
										<option value="<?php echo esc_attr($i); ?>" <?php selected($ans_index, $i); ?>><?php echo esc_html($i); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						<?php endfor; ?>
					</div>
				</div>
				<?php
			}


			public function efmrktng_field_callback($arguments)
			{
				$value = get_option($arguments['uid']);
				if (! $value) {
					$value = isset($arguments['default']) ? $arguments['default'] : '';
				}

				$size = isset($arguments['size']) ? $arguments['size'] : null;
				if (! $size) {
					$size = 30;;
				}

				//print_r($value);
				switch ($arguments['type']) {
					case 'text':
					case 'password':
					case 'number':
						printf('<input name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%4$s" size="%5$s" />', $arguments['uid'], $arguments['type'], $arguments['placeholder'], $value, $size);
						break;
					case 'country_code':
						printf('<input name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%4$s" size="%5$s" class="efmrktng_country_code" />', $arguments['uid'], $arguments['type'], $arguments['placeholder'], $value, $size);
						break;
					case 'text_tagify':
						$actual_text = array();
						$value = json_decode($value, true);
						if (is_array($value) && count($value) > 0) {
							foreach ($value as $val) {
								$actual_text[] = $val['value'];
							}
						}
						printf('<input name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%4$s" size="%5$s" />', $arguments['uid'], $arguments['type'], $arguments['placeholder'], implode(', ', $actual_text), $size);
						break;

					case 'textarea':
						printf('<textarea name="%1$s" id="%1$s" placeholder="%2$s" rows="5" cols="50">%3$s</textarea>', $arguments['uid'], $arguments['placeholder'], $value);
						break;
					case 'editor':
						$media_buttons = true;
						$editor_rows = 7;
						if (isset($arguments['editor-rows'])) {
							$editor_rows = $arguments['editor-rows'];
						}

						if (isset($arguments['media-button']) && $arguments['media-button'] == true) {
							$media_buttons = true;
						}
						wp_editor($value, $arguments['uid'], array('textarea_name' => $arguments['uid'], 'media_buttons' => $media_buttons, 'textarea_rows' => $editor_rows, 'wpautop' => false));
						break;
					case 'questions':
						?>
						<div class="efmrktng-questions-wrap" data-field="<?php echo esc_attr($arguments['uid']); ?>">
							<button type="button" class="button add-question">+ Add Question</button>
							<div class="questions-list" id="efmrktng-question-list">
								<?php
								if (!empty($value)) {
									foreach ($value as $q_index => $question) {
										$this->efmrktng_render_question_row($arguments['uid'], $q_index, $question);
									}
								}
								?>
							</div>
						</div>

						<!-- Template for new questions -->
						<script type="text/html" id="efmrktng-question-template">
							<?php $this->efmrktng_render_question_row($arguments['uid'], '__INDEX__', []); ?>
						</script>

						<script>
						jQuery(document).ready(function($) {
							const $questionsContainer = $('#efmrktng-question-list');
							function efmrktng_updateOrder() {
								
								$questionsContainer.find('.question-row').each(function (qIndex) {
									const $question = jQuery(this);
									const newQIndex = qIndex; // keep 0-based index

									// Update the question data-index attribute
									$question.attr('data-index', newQIndex);

									// Update question number display (1-based)
									$question.find('.question-number').text((newQIndex + 1) + '.');

									// Update the question text input name
									$question.find('input[type="text"]').first().attr(
										'name',
										'efmrktng_questions[' + newQIndex + '][text]'
									);

									// Update all answer fields inside this question
									$question.find('.answer').each(function (aIndex) {
										const $answer = jQuery(this);

										// Label text
										$answer.find('label').first().text('Answer ' + (aIndex + 1) + ':');

										// Update all input/select name attributes
										$answer.find('input, select').each(function () {
											const $input = jQuery(this);
											const name = $input.attr('name');

											if (name) {
												// Replace old question index and answer index safely
												const newName = name
													.replace(/efmrktng_questions\[\d+\]/, 'efmrktng_questions[' + newQIndex + ']')
													.replace(/\[answers\]\[\d+\]/, '[answers][' + aIndex + ']');
												$input.attr('name', newName);
											}
										});
									});
								});
							}

							const container = $('.efmrktng-questions-wrap');
							container.on('click', '.add-question', function() {
								const tmpl = $('#efmrktng-question-template').html();
								const index = container.find('.question-row').length;
								const newHtml = tmpl.replace(/__INDEX__/g, index);
								container.find('.questions-list').append(newHtml);
								efmrktng_updateOrder();

								$questionsContainer.find('.question-row:last .question-header .regular-text').focus();
							});
							container.on('click', '.remove-question', function() {
								$(this).closest('.question-row').remove();
								efmrktng_updateOrder();
							});

							 // Make question list sortable
							$("#efmrktng-question-list").sortable({
								handle: ".question-header",
								update: function() {
									$("#efmrktng-question-list .question-row").each(function(i) {
										$(this).attr("data-index", i);
										$(this).find(".question-number").text((i + 1) + ".");
										$(this).find("input, select, textarea").each(function() {
											let name = $(this).attr("name");
											if (name) {
												name = name.replace(/(\[\d+\])/, "[" + i + "]");
												$(this).attr("name", name);
											}
										});
									});
								}
							});
						});
						</script>

						<style>
						.efmrktng-questions-wrap .question-row {
							border: 1px solid #ccc;
							padding: 10px;
							margin-bottom: 10px;
							background: #f9f9f9;
						}
						.efmrktng-questions-wrap .answers {
							margin-left: 15px;
							padding: 10px;
							background: #fff;
							border: 1px solid #e1e1e1;
						}
						.efmrktng-questions-wrap .answer {
							display: flex;
							align-items: center;
							gap: 5px;
							margin-bottom: 5px;
							flex-wrap: wrap;
						}
						.efmrktng-questions-wrap .answer label {
							font-weight: 600;
    						margin: 0px 0 0 10px;
						}
						.efmrktng-questions-wrap .regular-text{
							width: 40em;
						}
						.efmrktng-questions-wrap .remove-question {
							float: right;
						}
						#efmrktng-question-list {
						margin-top: 10px;
						}
						.question-row {
						background: #fff;
						border: 1px solid #ccc;
						border-radius: 6px;
						padding: 10px;
						margin-bottom: 10px;
						cursor: move;
						}
						.question-header {
						display: flex;
						align-items: center;
						gap: 8px;
						margin-bottom: 8px;
						}
						.question-number {
						font-weight: bold;
						width: 25px;
						text-align: right;
						cursor: grab;
						}
						.answers {
						margin-left: 30px;
						}

						</style>
						<?php
						break;
					case 'language':
						$languages = get_available_languages();
						wp_dropdown_languages(array('name' => $arguments['uid'], 'id' => $arguments['uid'], 'selected' => $value, 'languages' => $languages, 'show_available_translations' => false));
						//wp_dropdown_languages( array($arguments['uid'])$value , $arguments['uid'], array( 'textarea_name' => $arguments['uid'], 'media_buttons' => false) );
						break;
					case 'select':
					case 'multiselect':
						if (! empty($arguments['options']) && is_array($arguments['options'])) {
							if (count($value) == 0) {
								$value = array(0 => '');
							}
							$attributes = '';
							$options_markup = '';
							if (isset($arguments['sort_array']) && $arguments['sort_array'] === true) {
								asort($arguments['options']);
							}
							foreach ($arguments['options'] as $key => $label) {
								$options_markup .= sprintf('<option value="%s" %s>%s</option>', $key, selected($value[array_search($key, $value, true)], $key, false), $label);
							}
							if ($arguments['type'] === 'multiselect') {
								$attributes = ' multiple="multiple" ';
							}
							printf('<select name="%1$s[]" id="%1$s" %2$s>%3$s</select>', $arguments['uid'], $attributes, $options_markup);
						}
						break;
					case 'radio':
					case 'checkbox':
						if (! empty($arguments['options']) && is_array($arguments['options'])) {
							$options_markup = '';
							$iterator = 0;
							foreach ($arguments['options'] as $key => $label) {
								if (count($value) == 0) {
									$value = array(0 => '');
								}
								$iterator++;
								$options_markup .= sprintf('<label for="%1$s_%6$s"><input id="%1$s_%6$s" name="%1$s[]" type="%2$s" value="%3$s" %4$s /> %5$s</label><br/>', $arguments['uid'], $arguments['type'], $key, checked($value[array_search($key, $value, true)], $key, false), $label, $iterator);
							}
							printf('<fieldset>%s</fieldset>', $options_markup);
						}
						break;
					case 'image':
						if ($value != '') {
							printf('
					<div class="file-upl-div">
					<div class="clear"></div>
					<a href="#" class="file-upl img-upld" data="%1$s"><img src="' . $value . '" style="max-width:400px;" /></a>
					<div class="clear"></div>
					<a href="#" class="file-rmv img-upld button button-primary">Remove image</a>
					<input type="hidden" name="%1$s" id="%1$s" value="%2$s"></div>', $arguments['uid'], $value);
						} else {
							printf('
					<div class="file-upl-div">
					<div class="clear"></div>
					<a href="#" class="file-upl img-upld button button-primary" data="%1$s">Upload image</a>
					<div class="clear"></div>
					<a href="#" class="file-rmv img-upld button button-primary" data="%1$s" style="display:none">Remove image</a>
					<input type="hidden" name="%1$s" id="%1$s" value="%2$s"></div>', $arguments['uid'], $value);
						}
						break;
					case 'color':
						printf('<input class="color-field" name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%4$s" />', $arguments['uid'], $arguments['type'], $arguments['placeholder'], $value);
						break;

					case 'html':
						if ($code = $arguments['code']) {
							echo $code;
						}
						break;
				}
				if ($helper = $arguments['helper']) {
					printf('<span class="helper"> %s</span>', $helper);
				}
				if ($supplimental = $arguments['supplimental']) {
					printf('<p class="description suppliment">%s</p>', $supplimental);
				}
			}
		}
				?>