<?php
trait efmrktng_shortcodeConstructor
{
    public function efmrktng_openWrapper($atts)
    {
        $content = '<div class="efmrktng_form_wrapper">';
        return $content;
    }

    public function efmrktng_wizard_form($atts)
    {
        $content = '<form class="efmrktng_form" id="' . $atts['efmrktng_form_id'] . '">
        <input type="hidden" class="efmrktng_quote_id" name="efmrktng_quote_id" value="" />
        <input type="hidden" class="efmrktng_ghl_id" name="efmrktng_ghl_id" value="" />
        <input type="hidden" class="efmrktng_process_score" name="efmrktng_process_score" value="" />
        <input type="hidden" class="efmrktng_people_score" name="efmrktng_people_score" value="" />
        <input type="hidden" class="efmrktng_total_score" name="efmrktng_total_score" value="" />';
        $banner = '';
        $step1_class = 'step1';
        $enable_banner = get_option('efmrktng_enable_banner');
        if ((is_array($enable_banner) && isset($enable_banner[0]) && $enable_banner[0] === 'Yes')) {
            $banner = '<div class="efmrktng-banner">
                ' . get_option('efmrktng_banner_description', '') . '
            </div>';
            $step1_class .= ' banner-enabled';
            $content .= '<input type="hidden" class="efmrktng_lead_source" name="efmrktng_lead_source" value="BenchMark Book Promo Assessment" />';
        } else {
            $content .= '<input type="hidden" class="efmrktng_lead_source" name="efmrktng_lead_source" value="BenchMark Assessment" />';
        }

        $content .= '
            <!-- fieldsets -->
            <fieldset class="'.$step1_class.'">
                <div class="form-card">
                    <div class="text-title text-center"> 
                        <span class="efmrktng-question efmrktng-span-title1 efmrktng-title">How Connected Is Your Organization?</span>
                        <p><b><em>A 5-Minute Global Benchmark on Human-AI Collaboration</em></b></p>
                    </div>
                    <div class="text-center"> 
                        <div class="image mb2">
                            <img src="' . plugin_dir_url(__FILE__) . '../images/EvenFlow-icon.png" class="efmrktng-white" alt="Evenflow Icon" />
                        </div>
                        <p><b>Welcome to the EvenFlow Connected Conversations Assessment<sup>TM</b></sup><br/>
                            —an international research initiative uniting scholars and<br/>
                            industry leaders to define the future of human-AI collaboration.<br/>Your responses will inform the global benchmark for<br />connected communication and organizational readiness.<br/>
                            <b>Contribute to the Future of Research.</b></p>
                    </div>
                </div>
                <input type="button" name="next" class="next action-button step1-start-wizard-btn" value="Let’s Go! 🚀" />';
                $content.= $banner;
            $content.= '</fieldset> 
            <fieldset class="step2">
                <button type="button" name="previous" class="previous action-button-previous"><div class="inside-button-arrow-left"></div> Back</button>
                <div class="efmrktng-container">
                    <div class="efmrktng-row center-row">
                        <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                            <div class="image text-center">
                                <img src="' . plugin_dir_url(__FILE__) . '../images/EvenFlow-icon.png" class="efmrktng-white" alt="Evenflow Icon" width="150px" />
                            </div>
                            <div class="text-center">
                                <span class="efmrktng-question efmrktng-span-title2 mb2 efmrktng-title">Confirm Your Research Contribution</span>
                            </div>
                            <p>To ensure your insights are accurately credited within the global benchmark study, please confirm your professional details below. This information will also allow our research team to prepare your personalized readiness report and  notify you when results are published.</p>
                        </div>
                    </div>
                </div>
                
                <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="efmrktng-row center-row">
                                    <div class="efmrktng-col-md-5 efmrktng-col-sm-12 efmrktng-col-12">
                                        <input type="text" name="first_name" placeholder="First Name*" />
                                    </div>
                                    <div class="efmrktng-col-md-7 efmrktng-col-sm-12 efmrktng-col-12">
                                        <input type="text" name="last_name" placeholder="Last Name*" />
                                    </div>
                                </div>
                                <div class="efmrktng-row center-row">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                    <input type="email" name="email" placeholder="Email*" />
                                    </div>
                                </div>
                                <div class="efmrktng-row center-row">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                    <input type="text" name="title" placeholder="Title/Department" />
                                    </div>
                                </div>
                                <div class="efmrktng-row center-row">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                    <input type="text" name="organization" placeholder="Organization or University*" />
                                    </div>
                                </div>
                                <div class="efmrktng-row center-row">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                        <input type="text" name="phone" placeholder="Phone*" />
                                    </div>
                                </div>
                                <div class="required-label">*Required field</div>
                                <div class="efmrktng-row center-row">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                        <input type="button" name="next" class="action-button  next step10-expectation-btn  mb3" value="Begin Assessment" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="mb3"><em>Your participation contributes to an international academic collaboration recognized in upcoming publications and benchmark findings. All data is kept confidential and used solely for research purposes.</em></p>    
                        <div class="loader hidden"></div>
                        <p class="msg text-center"></p>
                        
                        <input type="button" name="next" class="next action-button hidden final-step" value="Submit" /> 
                    </div>
                </div>
            </fieldset>
            <fieldset class="step3">
                <button type="button" name="previous" class="previous action-button-previous"><div class="inside-button-arrow-left"></div> Back</button>
                <div class="efmrktng-container">
                    <div class="efmrktng-row center-row">
                        <div class="efmrktng-col-md-8 efmrktng-col-sm-12 efmrktng-col-12">
                            <div class="text-title strip-title">
                                <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3 mb3">Please tell us a little bit about You.</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-8 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="efmrktng-row center-row mb3">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                        Years in Industry*
                                        <select name="year_in_industry">
                                            <option value="">Select one</option>
                                            <option value="0–3 years">0–3 years</option>
                                            <option value="4–10 years">4–10 years</option>
                                            <option value="11–20 years">11–20 years</option>
                                            <option value="20+ years">20+ years</option>   
                                        </select>
                                    </div>
                                </div>
                                <div class="efmrktng-row center-row mb3">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                        How long have you been in your current role?*
                                        <select name="how_long_in_current_role">
                                            <option value="">Select one</option>
                                            <option value="Less than 1 year">Less than 1 year</option>
                                            <option value="1–3 years">1–3 years</option>
                                            <option value="4–7 years">4–7 years</option>
                                            <option value="8+ years">8+ years</option> 
                                        </select>
                                    </div>
                                </div>
                                <div class="efmrktng-row center-row mb3">
                                    <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                        Age*
                                        <select name="age">
                                            <option value="">Select one</option>
                                            <option value="Under 30">Under 30</option>
                                            <option value="30–45">30–45</option>
                                            <option value="46–60">46–60</option>
                                            <option value="60+">60+</option>   
                                        </select>
                                    </div>
                                </div>
                                <div class="required-label">*Required field. All answers are confidential.</div>
                            </div>
                        </div>
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(1).'
                            </div>
                        </div>     
                        <div class="loader hidden"></div>
                        <p class="msg text-center"></p>
                        
                        <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
                    </div>
                </div>
            </fieldset>
            <fieldset class="Ques1 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">Which best describes your company’s primary communication tools?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                    <li>
                                        <label><input type="radio" name="ques1" value ="Basic email and phone systems" /> Basic email and phone systems</label>
                                    </li>
                                    <li>
                                        <label><input type="radio" name="ques1" value ="Cloud-based messaging platforms (Teams, Slack, etc.)" /> Cloud-based messaging platforms (Teams, Slack, etc.)</label>
                                    </li>
                                    <li>
                                        <label><input type="radio" name="ques1" value ="Integrated digital workplace tools (CRM, ERP with comms features)" /> Integrated digital workplace tools (CRM, ERP with comms features)</label>
                                    </li>
                                    <li>
                                        <label><input type="radio" name="ques1" value ="AI-driven platforms that automate routing and responses" /> AI-driven platforms that automate routing and responses</label>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="ques1-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(2).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques2 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous"><div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                        <div class="efmrktng-container">
                            <div class="efmrktng-row center-row">
                                <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                    <div class="text-title strip-title">
                                        <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How accessible are your communication tools across devices?</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="efmrktng-container mt3">
                            <div class="efmrktng-row center-row">
                                <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                    <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques2" value ="Desktop-only" /> Desktop-only</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques2" value ="Desktop and mobile (limited functionality)" /> Desktop and mobile (limited functionality)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques2" value ="Fully mobile-optimized apps" /> Fully mobile-optimized apps</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques2" value ="Cloud-native, device-agnostic platforms" /> Cloud-native, device-agnostic platforms</label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="ques2-error"></div>
                            <div class="efmrktng-row center-row mt3 mb3">
                                <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                    '.$this->efmrktng_progress_bar(3).'
                                </div>
                            </div>
                        </div>
                    </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques3 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How much of your external communication (customers/partners) is digitized?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques3" value ="Mostly phone and email" /> Mostly phone and email</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques3" value ="Some digital portals or apps" /> Some digital portals or apps</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques3" value ="Majority handled through digital systems" /> Majority handled through digital systems</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques3" value ="Nearly all communication is automated/digital" /> Nearly all communication is automated/digital</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques3-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(4).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques4 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">What best describes your use of chatbots or virtual assistants?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques4" value ="Not used" /> Not used</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques4" value ="Used in a limited way (FAQs, support)" /> Used in a limited way (FAQs, support)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques4" value ="Integrated into customer interactions" /> Integrated into customer interactions</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques4" value ="Fully embedded into both internal and external communications" /> Fully embedded into both internal and external communications</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques4-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(5).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques5 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How easily do your systems integrate with each other?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques5" value ="Standalone tools (no integration)" /> Standalone tools (no integration)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques5" value ="Some point-to-point integrations" /> Some point-to-point integrations</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques5" value ="Connected through middleware/APIs" /> Connected through middleware/APIs</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques5" value ="Fully unified communication ecosystem" /> Fully unified communication ecosystem</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques5-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(6).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques6 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How often are your digital communication tools updated or modernized?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques6" value ="Rarely or never" /> Rarely or never</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques6" value ="Every few years" /> Every few years</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques6" value ="Annually" /> Annually</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques6" value ="Continuous updates and improvements" /> Continuous updates and improvements</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques6-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(7).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques7 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">To what extent are repetitive communication tasks (scheduling, reminders, updates) automated?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques7" value ="Not automated" /> Not automated</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques7" value ="Some automation for scheduling" /> Some automation for scheduling</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques7" value ="Broad automation in select workflows" /> Broad automation in select workflows</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques7" value ="End-to-end automated across most workflows" /> End-to-end automated across most workflows</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques7-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(8).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques8 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How are communication records captured?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques8" value ="Not consistently tracked" /> Not consistently tracked</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques8" value ="Stored manually (emails, notes)" /> Stored manually (emails, notes)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques8" value ="Logged in systems (CRM, ticketing)" /> Logged in systems (CRM, ticketing)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques8" value ="Automatically captured and analyzed in real time" /> Automatically captured and analyzed in real time</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques8-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(9).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques9 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How reliable is your communication data?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques9" value ="Incomplete and inconsistent" /> Incomplete and inconsistent</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques9" value ="Somewhat accurate but siloed" /> Somewhat accurate but siloed</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques9" value ="Generally accurate with occasional gaps" /> Generally accurate with occasional gaps</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques9" value ="Highly reliable and continuously validated" /> Highly reliable and continuously validated</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques9-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(10).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques10 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How easily can your organization analyze communication patterns (volumes, responsiveness, etc.)?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques10" value ="Not possible" /> Not possible</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques10" value ="Requires manual reporting" /> Requires manual reporting</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques10" value ="Available through dashboards" /> Available through dashboards</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques10" value ="Real-time insights with predictive analytics" /> Real-time insights with predictive analytics</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques10-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(11).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques11 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How is customer or partner feedback collected from communications?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques11" value ="Informally (conversations, emails)" /> Informally (conversations, emails)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques11" value ="Manually via surveys" /> Manually via surveys</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques11" value ="Digital forms or portals" /> Digital forms or portals</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques11" value ="Automated sentiment analysis and feedback loops" /> Automated sentiment analysis and feedback loops</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques11-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(12).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques12 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How do you share communication data across teams?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques12" value ="Rarely shared" /> Rarely shared</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques12" value ="Shared by request" /> Shared by request</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques12" value ="Shared regularly via reports" /> Shared regularly via reports</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques12" value ="Seamlessly available through shared platforms" /> Seamlessly available through shared platforms</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques12-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(13).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques13 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How secure is your communication data?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques13" value ="No clear policies" /> No clear policies</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques13" value ="Basic protections (passwords, standard email security)" /> Basic protections (passwords, standard email security)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques13" value ="Advanced protections (encryption, monitoring)" /> Advanced protections (encryption, monitoring)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques13" value ="Proactive, audited, policy-driven protection" /> Proactive, audited, policy-driven protection</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques13-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(14).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques14 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How do you use data from communication to improve processes?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques14" value ="Not at all" /> Not at all</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques14" value ="Occasionally, reactively" /> Occasionally, reactively</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques14" value ="Regularly through structured reviews" /> Regularly through structured reviews</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques14" value ="Continuously through AI-driven recommendations" /> Continuously through AI-driven recommendations</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques14-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(15).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques15 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How central is digital communication to your business strategy?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques15" value ="Not a focus" /> Not a focus</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques15" value ="Considered, but not prioritized" /> Considered, but not prioritized</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques15" value ="Important in most areas" /> Important in most areas</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques15" value ="Core to business model and operations" /> Core to business model and operations</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques15-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(16).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques16 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">Who “owns” communication strategy in your company?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques16" value ="No clear ownership" /> No clear ownership</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques16" value ="Individual departments" /> Individual departments</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques16" value ="Centralized leadership (IT, marketing, etc.)" /> Centralized leadership (IT, marketing, etc.)</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques16" value ="Shared, with alignment across leadership and teams" /> Shared, with alignment across leadership and teams</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques16-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(17).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques17 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How do you evaluate the ROI of communication tools?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques17" value ="Not measured" /> Not measured</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques17" value ="Occasionally considered" /> Occasionally considered</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques17" value ="Regularly tracked" /> Regularly tracked</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques17" value ="Integrated into strategic KPIs" /> Integrated into strategic KPIs</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques17-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(18).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step1-technology-gen-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques18 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How well are digital communication goals aligned with overall company goals?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques18" value ="Not aligned" /> Not aligned</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques18" value ="Somewhat aligned" /> Somewhat aligned</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques18" value ="Mostly aligned" /> Mostly aligned</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques18" value ="Fully aligned and measured" /> Fully aligned and measured</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques18-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(19).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques18-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques19 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How prepared is your company to scale communications as you grow?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques19" value ="No plans in place" /> No plans in place</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques19" value ="Reactive, ad hoc solutions" /> Reactive, ad hoc solutions</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques19" value ="Some scalable systems" /> Some scalable systems</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques19" value ="Fully scalable, automated by design" /> Fully scalable, automated by design</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques19-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(20).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques19-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques20 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How much executive support exists for digital communication initiatives?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques20" value ="None" /> None</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques20" value ="Limited" /> Limited</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques20" value ="Strong but inconsistent" /> Strong but inconsistent</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques20" value ="Consistent and proactive" /> Consistent and proactive</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques20-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(21).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques20-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques21 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How does your company benchmark its communication practices against industry standards?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques21" value ="Not at all" /> Not at all</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques21" value ="Occasionally" /> Occasionally</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques21" value ="Regularly" /> Regularly</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques21" value ="Continuously with best-in-class comparisons" /> Continuously with best-in-class comparisons</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques21-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(22).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques21-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques22 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">What communication policies are in place for employees?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques22" value ="None" /> None</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques22" value ="Basic etiquette guidelines" /> Basic etiquette guidelines</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques22" value ="Formal digital communication policies" /> Formal digital communication policies</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques22" value ="Dynamic policies that evolve with tools and needs" /> Dynamic policies that evolve with tools and needs</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques22-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(23).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques22-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques23 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How consistently are communication policies followed?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques23" value ="Rarely" /> Rarely</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques23" value ="Sometimes" /> Sometimes</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques23" value ="Usually" /> Usually</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques23" value ="Always, with monitoring and support" /> Always, with monitoring and support</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques23-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(24).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques23-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques24 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How are communication tools standardized across the company?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques24" value ="No standardization" /> No standardization</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques24" value ="Some teams use shared tools" /> Some teams use shared tools</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques24" value ="Most teams aligned" /> Most teams aligned</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques24" value ="Fully standardized and integrated" /> Fully standardized and integrated</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques24-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(25).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques24-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques25 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How is sensitive communication handled?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques25" value ="Ad hoc, with risk of leaks" /> Ad hoc, with risk of leaks</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques25" value ="Basic encryption or safeguards" /> Basic encryption or safeguards</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques25" value ="Secure processes in place" /> Secure processes in place</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques25" value ="Proactive monitoring, training, and enforcement" /> Proactive monitoring, training, and enforcement</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques25-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(26).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques25-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques26 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How do you ensure accessibility and inclusivity in communication?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques26" value ="No measures taken" /> No measures taken</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques26" value ="Some accommodations by request" /> Some accommodations by request</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques26" value ="Inclusive practices in most tools" /> Inclusive practices in most tools</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques26" value ="Accessibility built into all systems" /> Accessibility built into all systems</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques26-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(27).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques26-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques27 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How is training on digital communication handled?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques27" value ="No training provided" /> No training provided</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques27" value ="Informal peer support" /> Informal peer support</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques27" value ="Formal periodic training" /> Formal periodic training</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques27" value ="Ongoing, role-based, and adaptive training" /> Ongoing, role-based, and adaptive training</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques27-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(28).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques27-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="Ques28 screend-bg">
                <button type="button" name="previous" class="previous action-button-previous">
                    <div class="inside-button-arrow-left"></div> Back</button>
                    <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <div class="text-title strip-title">
                                    <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">How are communication failures or risks (e.g., downtime, misinformation) managed?</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="efmrktng-container mt3">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                <ul class="efmrktng-list mb3">
                                        <li>
                                            <label><input type="radio" name="ques28" value ="No plan in place" /> No plan in place</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques28" value ="Reactive response only" /> Reactive response only</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques28" value ="Documented response processes" /> Documented response processes</label>
                                        </li>
                                        <li>
                                            <label><input type="radio" name="ques28" value ="Proactive prevention and rapid recovery systems" /> Proactive prevention and rapid recovery systems</label>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="ques28-error"></div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(29).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border ques28-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>';

            $efmrktng_questions = get_option('efmrktng_questions', []);
            $ques_index = 1;

            foreach ($efmrktng_questions as $q_index => $question) {
                $question_text = esc_html($question['text']);
                $answers = $question['answers'] ?? [];

                $content .= '<fieldset class="Ques' . $ques_index . ' screend-bg">';

                // Previous button (skip for first)
                if ($ques_index > 1) {
                    $content .= '
                    <button type="button" name="previous" class="previous action-button-previous">
                        <div class="inside-button-arrow-left"></div> Back
                    </button>';
                }

                // Question container
                $content .= '
                    <div class="form-card">
                        <div class="efmrktng-container">
                            <div class="efmrktng-row center-row">
                                <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                    <div class="text-title strip-title">
                                        <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mt3">'
                                            . $question_text .
                                        '</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="efmrktng-container mt3">
                            <div class="efmrktng-row center-row">
                                <div class="efmrktng-col-md-10 efmrktng-col-sm-12 efmrktng-col-12">
                                    <ul class="efmrktng-list mb3">';

                // Loop answers
                foreach ($answers as $a_index => $ans) {
                    $ans_text = esc_html($ans['text'] ?? '');
                    if (!$ans_text) continue;
                    $content .= '
                                        <li>
                                            <label>
                                                <input type="radio" name="ques' . $ques_index . '" value="' . $ans_text . '" />
                                                ' . $ans_text . '
                                            </label>
                                        </li>';
                }

                $content .= '
                                    </ul>
                                </div>
                            </div>

                            <div class="ques' . $ques_index . '-error"></div>

                            <div class="efmrktng-row center-row mt3 mb3">
                                <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                    ' . $this->efmrktng_progress_bar($ques_index) . '
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="next action-button no-border step' . $ques_index . '-technology-gen-btn mb3">
                        Next
                        <div class="inside-button-arrow-right"></div>
                    </button>
                </fieldset>';

                $ques_index++;
            }
            $content .= '
            <fieldset class="step6">
                <div class="form-card">    
                    <div class="efmrktng-container">
                        <button type="button" name="previous" class="previous action-button-previous"><div class="inside-button-arrow-left"></div> Back</button>
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12 text-center">

                            <span class="efmrktng-question efmrktng-span-title2 efmrktng-title mt3"><Strong>The AI Ecosystems Readiness Flow<sup>TM</sup></strong></span>
                            <span class="efmrktng-question efmrktng-span-title3 efmrktng-title mb3">Distribution of Your Responses</span>

                                <div id="chartWrapper">
                                    <canvas id="efmrktng_chart">Loading chart...</canvas>

                                    <div class="quad3 t2">Readying</div>
                                    <div class="quad3 bl2">Leaders</div>
                                    <div class="quad3 br2">Laggards</div>
                                    <div class="quad3 l2"><span>Uncommitted</span><span>AT RISK</span><span>Committed</span></div>

                                    <!-- optional quadrant labels -->
                                    <div class="quad2 tl1">Uncommitted</div>
                                    <div class="quad2 tr1">Committed</div>

                                    <div class="quad tl">Learning</div>
                                    <div class="quad tr">Driving</div>
                                    <div class="quad bl">Reacting</div>
                                    <div class="quad br">Improving</div>
                                </div>
                            </div>
                        </div>
                        <div class="efmrktng-row center-row mt3 mb3">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(30).'
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="next action-button no-border step6-graph-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
            </fieldset>
            <fieldset class="step7">
                <button type="button" name="previous" class="previous action-button-previous"><div class="inside-button-arrow-left"></div> Back</button>
                <div class="form-card">
                    <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                <span class="efmrktng-span-title3 efmrktng-title text-center">Your Autonomous Communications<br/>Benchmark Score<sup>TM</sup> is:</span>
                                <div class="efmrktng-score-frame">
                                    <div class="score-1 score">043</div>
                                    <div class="score-2 score">038</div>
                                </div>
                                <span class="efmrktng-span-title3 efmrktng-title text-center">Your Results Matter.<br />Let’s keep the conversation going.</span>
                            </div>
                        </div>
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                                '.$this->efmrktng_progress_bar(31).'
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="next action-button no-border graph-result-btn">Next <div class="inside-button-arrow-right"></div></button>
                </div>
            </fieldset>            
            <fieldset class="step8">
                <button type="button" name="previous" class="previous action-button-previous"><div class="inside-button-arrow-left"></div> Back</button>
                <div class="form-card">
                <div class="efmrktng-container">
                        <div class="efmrktng-row center-row">
                            <div class="efmrktng-col-md-12 efmrktng-col-sm-12 efmrktng-col-12">
                    <div class="text-title text-center mb1"> 
                        <div class="image">
                            <img src="' . plugin_dir_url(__FILE__) . '../images/EvenFlow-icon.png" class="efmrktng-white" alt="Evenflow Icon" width="150px" />
                        </div>
                        <span class="efmrktng-span-title2 efmrktng-title">Your Benchmark Results Are In</span>
                        </div>
                        <div class="res-text">
                            ' . get_option('efmrktng_result_text', '') . '
                        </div>
                     </div>

                     <a target="_blank" href="' . get_option('efmrktng_schedule_consultation_url', '') . '" class="action-button schedule-consultation-btn mt2 mb2 text-center">Schedule Your 15-Minute Results Review</a>
<p class="mb3"><em>In this session, we’ll walk through your results, compare your position
within the global benchmark, and explore opportunities to participate
in upcoming research collaborations.</em></p>
                    
                    </div>
                    </div>
                </div>
            </fieldset>
        </form>
        ';
        /*<div class="efmrktng-col-md-3 efmrktng-col-sm-12 efmrktng-col-12">
                <input type="text" class="datepicker" name="date" placeholder="Date" />
            </div>
            <div class="efmrktng-col-md-3 efmrktng-col-sm-12 efmrktng-col-12">
                <input type="text" class="timepicker" name="time" placeholder="Date" />
            </div>*/
        return $content;
    }

    public function efmrktng_progress_bar($active = 1, $step = 31){
        $progress = '<ul class="efmrktng_progress">';
        /*for($i=1; $i<=$step; $i++){
            $progress .= '<li ';
            if($active == $i){
                $progress .= 'class="active"';    
            }
            $progress .= '></li>';
        }*/
        $progress .= '<li>page '.$active.' of '.$step.'</li>';
        $progress .= '</ul>';
        return $progress;
    }

    public function efmrktng_closeWrapper()
    {
        return '</div>';
    }
}
