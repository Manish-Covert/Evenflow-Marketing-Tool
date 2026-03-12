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
        //print_r($atts);
        $content = '<form class="efmrktng_form" id="' . $atts['efmrktng_form_id'] . '">
        <input type="hidden" class="efmrktng_quote_id" name="efmrktng_quote_id" value="" />
        <input type="hidden" class="efmrktng_ghl_id" name="efmrktng_ghl_id" value="" />
        <input type="hidden" class="efmrktng_process_score" name="efmrktng_process_score" value="" />
        <input type="hidden" class="efmrktng_people_score" name="efmrktng_people_score" value="" />
        <input type="hidden" class="efmrktng_total_score" name="efmrktng_total_score" value="" />
        <input value="" type="hidden" name="gclid" />
        <input value="" type="hidden" name="msclkid" />
        <input value="" type="hidden" name="fbclid" />
        <input value="" type="hidden" name="utm_source" />
        <input value="" type="hidden" name="utm_medium" />
        <input value="" type="hidden" name="utm_campaign" />
        <input value="" type="hidden" name="utm_term" />
        <input value="" type="hidden" name="utm_content" />
        <input value="" type="hidden" name="ad_id" />
        <input value="" type="hidden" name="ad_set_name" />
        <input value="" type="hidden" name="campaign_id" />
        <input value="" type="hidden" name="PROLIFIC_PID" />
        <input value="" type="hidden" name="STUDY_ID" />
        <input value="" type="hidden" name="SESSION_ID" />';
        $banner = '';
        $step1_class = 'step1';
        $enable_banner = get_option('efmrktng_enable_banner');
        if ((is_array($enable_banner) && isset($enable_banner[0]) && $enable_banner[0] === 'Yes')) {
            $banner = '<div class="efmrktng-banner">
                ' . get_option('efmrktng_banner_description', '') . '
            </div>';
            $step1_class .= ' banner-enabled';
        } 
        $content .= '<input type="hidden" class="efmrktng_lead_source" name="efmrktng_lead_source" value="BenchMark Assessment" />';
        if(isset($atts['personal_info']) && $atts['personal_info'] === 1){
            $content .= '<input type="hidden" class="efmrktng_personal_info" name="efmrktng_personal_info" value="Yes" />';
        } else {
            $content .= '<input type="hidden" class="efmrktng_personal_info" name="efmrktng_personal_info" value="No" />';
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
                        <p><b>Welcome to the AI Ecosystems Readiness Assessment<sup>TM</b></sup><br/>
                            —an international research initiative uniting scholars and<br/>
                            industry leaders to define the future of human-AI collaboration.<br/>Your responses will inform the global benchmark for<br />connected communication and organizational readiness.<br/>
                            <b>Contribute to the Future of Research.</b></p>
                    </div>
                </div>
                <input type="button" name="next" class="next action-button step1-start-wizard-btn" value="Let’s Go! 🚀" />';
                $content.= $banner;
            $content.= '</fieldset>';
            if(isset($atts['personal_info']) && $atts['personal_info'] == 1){
                $content .='<fieldset class="step2">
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
                            
                            <input type="button" name="next" class="next action-button hidden step2-contact-step-btn" value="Submit" /> 
                        </div>
                    </div>
                </fieldset>';
            }
            $content .= '<fieldset class="step3">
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
                        
                        <button type="button" class="next action-button no-border step3-additionall-info-btn mb3">Next <div class="inside-button-arrow-right"></div></button>
                    </div>
                </div>
            </fieldset>';

            $efmrktng_questions = get_option('efmrktng_questions', []);
            $ques_index = 1;
            $page_index = 2;

            foreach ($efmrktng_questions as $q_index => $question) {
                $question_text = esc_html($question['text']);
                $answers = $question['answers'] ?? [];
                shuffle($answers);
                //echo '<pre>'.print_r($answers).'</pre>';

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
                                    ' . $this->efmrktng_progress_bar($page_index) . '
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="next action-button no-border step' . $ques_index . '-ques-btn mb3">
                        Next
                        <div class="inside-button-arrow-right"></div>
                    </button>
                </fieldset>';

                $ques_index++;
                $page_index++;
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
                                '.$this->efmrktng_progress_bar($page_index++).'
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
                                '.$this->efmrktng_progress_bar($page_index++).'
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
                     </div>';
                    $enable_consultation_button = get_option('efmrktng_enable_consultation_button');
                    if ((is_array($enable_consultation_button) && isset($enable_consultation_button[0]) && $enable_consultation_button[0] === 'Yes')) {
                        $content .= '<a target="_blank" href="' . get_option('efmrktng_schedule_consultation_url', '') . '" class="action-button schedule-consultation-btn mt2 mb2 text-center">Schedule Your 15-Minute Results Review</a>
<p class="mb3"><em>In this session, we’ll walk through your results, compare your position
within the global benchmark, and explore opportunities to participate
in upcoming research collaborations.</em></p>';
                    } 
                    $content .= '</div>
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

    public function efmrktng_progress_bar($active = 1){
        $efmrktng_questions = get_option('efmrktng_questions', []);
        $step = count($efmrktng_questions) + 3;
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
