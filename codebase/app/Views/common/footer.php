    <?php if( isset($page_data) && ($page_data['page_name'] == 'u_campaigns' || $page_data['page_name'] == 'u_no_campaigns' || $page_data['page_name'] == 'u_manage_campaigns') ): ?>
    <!-- Create Campaign modal start -->
    <div class="ai_CampaignType_modal modal fade" id="createCampaign_modal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <button type="button" class="btn_close" data-bs-dismiss="modal">
                    <img src="<?= base_url() ?>assets/images/svg/cross.svg" alt="cross">
                </button>
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Campaign</h4>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                    <?php if( $page_data['page_name'] == 'u_campaigns' ): ?>
                     <form id="camp_form" data-posturl="<?= encryptPostUrl('ajax/create_campaign') ?>">
                        <div class="col-md-12">
                            <div class="mb_20">
                                <label class="ai_input_label mb_10">Campaign Name</label>
                                <input type="text" name="campaign_name" class="ai_Input require" data-error="Campaign name is required" placeholder="Enter campaign name">
                                <input type="hidden" name="campaign_id">
                                <input type="hidden" name="campaign_type" value="0">
                            </div>
                            <div class="mb_20 ai_SB position-relative ai_normalSearch leads_sb">
                                <?php
                                    $languages = [
                                        "English" => "English",
                                        "Mandarin Chinese" => "Mandarin Chinese",
                                        "Hindi" => "Hindi",
                                        "Spanish" => "Spanish",
                                        "French" => "French",
                                        "Standard Arabic" => "Standard Arabic",
                                        "Bengali" => "Bengali",
                                        "Russian" => "Russian",
                                        "Portuguese" => "Portuguese",
                                        "Urdu" => "Urdu",
                                        "Indonesian" => "Indonesian",
                                        "German" => "German",
                                        "Japanese" => "Japanese",
                                        "Swahili" => "Swahili",
                                        "Marathi" => "Marathi",
                                        "Telugu" => "Telugu",
                                        "Turkish" => "Turkish",
                                        "Tamil" => "Tamil",
                                        "Vietnamese" => "Vietnamese",
                                        "Korean" => "Korean",
                                        "Punjabi" => "Punjabi",
                                        "Italian" => "Italian",
                                        "Gujarati" => "Gujarati",
                                        "Thai" => "Thai",
                                        "Persian" => "Persian",
                                        "Polish" => "Polish",
                                        "Ukrainian" => "Ukrainian",
                                        "Kannada" => "Kannada",
                                        "Malayalam" => "Malayalam",
                                        "Odia" => "Odia",
                                        "Dutch" => "Dutch",
                                        "Tagalog" => "Tagalog",
                                        "Romanian" => "Romanian",
                                        "Hausa" => "Hausa",
                                        "Burmese" => "Burmese",
                                        "Pashto" => "Pashto",
                                        "Yoruba" => "Yoruba",
                                        "Amharic" => "Amharic",
                                        "Sinhala" => "Sinhala",
                                        "Khmer" => "Khmer",
                                        "Somali" => "Somali",
                                        "Cebuano" => "Cebuano",
                                        "Serbo-Croatian" => "Serbo-Croatian",
                                        "Hungarian" => "Hungarian",
                                        "Chichewa" => "Chichewa",
                                        "Zulu" => "Zulu",
                                        "Quechua" => "Quechua",
                                        "Belarusian" => "Belarusian",
                                        "Xhosa" => "Xhosa",
                                    ];
                                    $selected_language = 'English';

                                ?>
                                <label class="ai_input_label mb_10">Questions Language</label>
                                <select class="ai_SelectBox_Search require" id="selectCampaignForLeads" name="questionnaire_lang" data-error="Language is required" >
                                    <?php foreach($languages as $key => $val): ?>
                                        <option <?= $selected_language == $val ? 'selected' : ''  ?> value="<?=$key?>"  ><?=$val?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                            <ul class="d-flex flex-wrap gap-3">
                                <li>
                                    <a href="javascript:;" data-action="submitMe" data-form="camp_form" class="ai_btn max-width btn50 fw700 modal-conf-btn" >Continue</a>
                                </li>
                            </ul>
                        </div>
                      </form>
                      <?php endif; ?>
                        <div id="camp_type" class="col-md-12 d-none">
                            <ul class="ai_CampaignTypeList ai_card_list cwt_list pb_20">
                                <li class="selectCampType" data-type="1">
                                    <span class="ai_CampaignTypeIcon">
                                        <img src="<?= base_url() ?>assets/images/campaigntype/lead_generation.png" alt="image">
                                    </span>
                                    <h1 class="ai_card_ttl fw700">Lead generation</h1>
                                    <p>Great for building your list, or driving traffic to webinars </p>
                                </li>
                                <li class="selectCampType active" data-type="0">
                                    <span class="ai_CampaignTypeIcon">
                                        <img src="<?= base_url() ?>assets/images/campaigntype/sell-products.png" alt="image">
                                    </span>
                                    <h1 class="ai_card_ttl fw700">Sell products and services</h1>
                                    <p>Great for digital & physical products, affiliates, ecommerce</p>
                                </li>
                                <li class="selectCampType" data-type="2">
                                    <span class="ai_CampaignTypeIcon">
                                        <img src="<?= base_url() ?>assets/images/campaigntype/book_qualified.png" alt="image">
                                    </span>
                                    <h1 class="ai_card_ttl fw700">Book qualified calls</h1>
                                    <p>Great for agencies, freelancers, coaches, etc</p>
                                </li>
                            </ul>
                            <ul class="d-flex flex-wrap gap-3">
                                <li>
                                    <a href="javascript:;" class="ai_btn darkBtn max-width btn50 fw700 backToForm">Back</a>
                                </li>
                                <li>
                                    <a href="javascript:;" data-action="submitMe" data-form="camp_form" class="ai_btn max-width btn50 fw700 modal-conf-btn" >Continue</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Create Campaign modal start -->
    <?php endif; ?>

    <!-- Create Email modal start -->
    <div class="ai_CampaignType_modal modal fade" id="createEmail_modal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <button type="button" class="btn_close" data-bs-dismiss="modal">
                    <img src="<?= base_url() ?>/assets/images/svg/cross.svg" alt="cross">
                </button>
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title" data-title="Create Email">Create Email</h4>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                    <form id="createMailboxForm" data-posturl="<?= encryptPostUrl('adminapi/createMailbox') ?>">
                        <div class="col-md-12">
                            <div class="mb_20">
                                <label class="ai_input_label mb_10 fw400">Domain</label>
                                <div class="ai_SB position-relative">
                                    <select name="domain_id" class="ai_SelectBox require" data-error="Please select domain" id="select_domain_id">
                                        <?php if(isset($domains_list)){ foreach ($domains_list as $k1 => $domainData) { ?>
                                            <option value="<?= $domainData['id'] ?>" data-domain-name="<?= $domainData['domain'] ?>"><?= $domainData['domain'] ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb_20">
                                <label class="ai_input_label mb_10 fw400">Business email</label>
                                <div class="ai_domain_prefix_wrap position-relative">
                                    <input type="text" name="name" class="ai_Input require" data-error="Business email required" placeholder="Enter Business Email">
                                    <span class="ai_domain_prefix" id="email_address_domain">@MyJob.net</span>
                                </div>
                            </div>
                            <div class="mb_20">
                                <div class="ai_input_label2 d-flex flex-wrap justify-content-between mb_10">
                                    <label class="ai_input_label fw400 fs14">Password</label>
                                    <span class="textIcon primary_color pointer fw400" id="generateRandomPass"><img src="<?= base_url() ?>assets/images/svg/regenerate.svg" alt="image" class="img-fluid pr_5"> Random Generate</span>
                                </div>
                                <input name="password" type="text" class="ai_Input require random_password" data-error="Password required" placeholder="Password">
                            </div>
                            <div class="mb_20">
                                <label class="ai_input_label fw400 fs14">Confirm Password</label>
                                <input name="password2" type="text" class="ai_Input require random_password" data-error="Confirm password required" placeholder="Confirm Password">
                            </div>
                            <!--div class="mb_20">
                                <label class="ai_input_label mb_10 fw400">Maximum Quota</label>
                                <input type="number" class="ai_Input require" name="maxquota" value="0" data-error="Please enter maximum quota" placeholder="Enter Maximum Quota">
                            </div-->
                            <ul class="d-flex flex-wrap gap-3">
                                <li>
                                    <input type="hidden" name="mailbox_id" value="0">
                                    <a href="javascript:;" data-action="submitMe" data-form="createMailboxForm" class="ai_btn max-width btn50 fw500 modal-conf-btn" >Create</a>
                                </li>
                            </ul>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Create Email modal start -->

    <?= view('utils/confirm_popup') ?>
    <?= view('utils/alert_notification') ?>
    <?= view('utils/dns_records_popup') ?>

    <?= csrf_field() ?>
    <script>window.baseurl = '<?= base_url() ?>'</script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- data table -->
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/3.2.4/js/dataTables.fixedHeader.min.js"></script>
    <!-- data table -->
    <!-- Select 2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <?php if(isset($pageSpecificJS)) {
        foreach($pageSpecificJS as $jsFile){
          echo strpos($jsFile,'ttps://') > 0 ? '<script src="'.$jsFile.'"></script>' : '<script src="'.base_url().'assets/js/'.$jsFile.'?v='.JS_VRN.'"></script>' ;
        }
    } ?>

    <script src="<?= base_url() ?>assets/js/custom.js?v=<?= JS_VRN ?>"></script>
    <script src="<?= base_url() ?>assets/js/common.js?v=<?= JS_VRN ?>"></script>
    <script src="<?= base_url() ?>assets/js/custom_code.js?v=<?= JS_VRN ?>"></script>
    </body>
</html>