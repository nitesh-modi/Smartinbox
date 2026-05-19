<div class="ai_main_wrap">
    <div class="ai_mainContent_wrap">
        <div class="ai_header_Wrap">
            <div class="ai_header_left">
                <span class="ai_mobile_btn ai_mobile_toggle" >
                    <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                    </svg>
                </span>
                <h2 class="ai_header_heading">Domains (<?= count($domains_list) ?>/<?= $domain_limit ?>)</h2>
            </div>
            <div class="ai_header_right">
                <ul class="ai_btn_list d-flex flex-wrap align-items-center grow-li">
                    <?php if( count($domains_list) < $domain_limit) { ?>
                    <li>
                        <a href="javascript:;" class="ai_aniBtn btnP-0-20 btn50 fw600" data-bs-toggle="modal" data-bs-target="#createDomain_modal">
                            <span class="aiBtnIcon Left pr_10">
                                <img src="<?= base_url() ?>assets/images/svg/plus.svg" alt="Create New" class="img-fluid">
                            </span>
                            Add Domain
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="ai_Domain_Page">
            <div class="content_padding">
                <!-- <div class="ai_Domain_instruction radius_border_bg mb_10">
                    <h2 class="ai_common_heading mb_20">Here are the instructions to Connect a Custom Domain</h2>
                    <ul class="ai_di_list">
                        <li>
                            <p>Please use top-level domains only (sub-domains won’t work).</p>
                        </li>
                        <li>
                            <p>Please enter your domain above without any www, http or https (domain.com for example).</p>
                        </li>
                        <li>
                            <p>Enter your domain name for example "mydomain.com" (without the quotation marks) and click the "Add Domain" button.</p>
                        </li>
                        <li>
                            <p> Copy this IP address for the A Record: 104.255.220.94</p>
                        </li>
                        <li>
                            <p>Select your type as "A Record".</p>
                        </li>
                        <li>
                            <p>Set Host as "@".</p>
                        </li>
                        <li>
                            <p>Paste the copied IP Address from step 4 into the value field.</p>
                        </li>
                        <li>
                            <p>Leave TTL as Automatic or 14400.</p>
                        </li>
                        <li>
                            <p>Click Save and you're done.</p>
                        </li>
                    </ul>
                </div>
                <span class="d-flex mt_5 mb_30"> <strong>Note:</strong>It can take up to 48-72 hours to reflect.</span> -->


                <div class="ai_instruction_accordion_wrap mb_30" id="ai_instruction_accordion">
                    <h2 class="ai_instruction_accordion_heading" id="ai_instruction_headingOne">
                        <button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Here are the instructions to Connect a Custom Domain
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="ai_instruction_headingOne" data-bs-parent="#ai_instruction_accordion">
                        <div class="ai_instruction_accordion_body">
                            <div class="ai_di_top">
                                <ul class="ai_di_list">
                                    <li>
                                        <p>Step 1: Access DNS Management </br>
                                            Log in to your domain registrar (e.g., Cloudflare, GoDaddy, Namecheap, AWS Route 53, etc.).</br>
                                            Locate the DNS Management or DNS Settings section.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Step 2: Add MX Record (Mail Exchanger)</br>
                                        DNS Type: MX</br>
                                        Host/Name: @ (or leave blank if not required)</br>
                                        Value/Target: mail.smartinbox.co.in</br>
                                        Priority: 10 (or adjust based on your mail provider)</br>
                                        TTL: 600 (or use default)
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Step 3: Add CNAME Records (Alias) <br>
                                        Autodiscover (For Email Clients)</br>
                                        DNS Type: CNAME</br>
                                        Host/Name: autodiscover</br>
                                        Value/Target: mail.smartinbox.co.in</br>
                                        TTL: 600</br>

                                        <br>

                                        Autoconfig (For Automatic Email Configuration)</br>
                                        DNS Type: CNAME</br>
                                        Host/Name: autoconfig</br>
                                        Value/Target: mail.smartinbox.co.in</br>
                                        TTL: 600
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Step 4: Add SRV Record (Service Locator)<br>
                                        DNS Type: SRV</br>
                                        Host/Name: _autodiscover._tcp</br>
                                        Priority: 0</br>
                                        Weight: 0</br>
                                        Port: 443</br>
                                        Value/Target: mail.smartinbox.co.in</br>
                                        TTL: 600
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Step 5: Add TXT Records (SPF, DMARC, DKIM)<br>
                                        SPF Record (Sender Policy Framework)</br>
                                        DNS Type: TXT</br>
                                        Host/Name: @</br>
                                        Value/Target: v=spf1 mx -all</br>
                                        TTL: 600
                                        <br>
                                        <br>
                                        DMARC Record (Email Authentication Policy)</br>
                                        DNS Type: TXT</br>
                                        Host/Name: _dmarc</br>
                                        Value/Target: v=DMARC1; p=none</br>
                                        TTL: 600
                                        <br>
                                        <br>
                                        DKIM Record (DomainKeys Identified Mail)</br>
                                        DNS Type: TXT</br>
                                        Host/Name: dkim._domainkey</br>
                                        Value/Target:</br>
                                        bash</br>
                                        Copy</br>
                                        Edit</br>
                                        v=DKIM1; k=rsa; t=s; s=email;
                                        p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAum4Wlb6fhWHjnWIQvOw5Gd6bHMQYSx/xgt/vtGn3nEb+HWhIIo15ybZUhvBVFuPmAQR6V83yGRjY3aBA2FhD5uSjJu2sJUxPljhpdIdWD75zMdz15rHIv7Ws5OlQwkdL71CG6s1U8Tae6ULssQ7B/hXRwB/vAB4VgU9P3cBoe6IXb7Q4WIEm0txFmPsabVrycsXmPaFhoZD2gFJyTG6UhpECPROXHB7g8XU3mwu/BRhdgVCCvSRhjBrrBlCCkmC6PDqfq19F3ICo7bX5XNp9Gezhq/gkq9nOAJC6FXpoBHPgP/hFdtaCcVqBUU6NvlbKwQVT1wFeOHtbm03Ndm66qwIDAQAB
                                        TTL: 600
                                        </p>
                                    </li>

                                </ul>
                                <span class="d-flex mt_30"> <strong>Note:</strong>It can take up to 48-72 hours to reflect.</span>
                            </div>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Correct Data</th>
                                    <th scope="col">Current State</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>example_domain.com</td>
                                        <td>MX</td>
                                        <td>mail.smartinbox.co.in</td>
                                        <td>2</td>

                                    </tr>
                                    <tr>
                                        <td>autodiscover.example_domain.com</td>
                                        <td>CNAME</td>
                                        <td>mail.smartinbox.co.in</td>
                                        <td>2</td>

                                    </tr>
                                    <tr>
                                        <td>_autodiscover._tcpexample_domain.com</td>
                                        <td>SRV</td>
                                        <td>mail.smartinbox.co.in</td>
                                        <td>2</td>

                                        </tr>

                                    <tr>
                                        <td>autoconfig.example_domain.com</td>
                                        <td>CNAME</td>
                                        <td>mail.smartinbox.co.in</td>
                                        <td>2</td>

                                        </tr>
                                    <tr>
                                        <td>example_domain.com</td>
                                        <td>TXT</td>
                                        <td>mail.smartinbox.co.in</td>
                                        <td>2</td>

                                        </tr>
                                    <tr>
                                        <td>_dmarc.example_domain.com</td>
                                        <td>TXT</td>
                                        <td>mail.smartinbox.co.in</td>
                                        <td>2</td>

                                        </tr>
                                    <tr>
                                        <td>dkim._domainkey.example_domain.com</td>
                                        <td>TXT</td>
                                        <td>v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAwJhWSPrCO9p4Kb8jwucrfOIigkY0jRYL31j2rZbt9To/7qFKjYY9E+A4tht5zodQBP3/OjP8ELXPqpiYy/MZ9LzHWvedqplLEx3poNSjtA9v3YL1xVgcViXYZOzXnCHut1Fv6dq+jYnCkyMlRAioL6w43tEYaS089V9RMZuG2LCr4avM2OOpjbSS5RBaLabkE/hsETzZ4OyL50+GdFqQsAGHPLgQQSRp/894NchWVu/GKCWY7Ex/7Vc0QNxSxvo8ngA3TppIIg2dBAJnOUZ4JOo2EsLsHUvY34CsS9N/Cq628GlFfzihRi06n8cvcu1R/MouOr6z1RP+/7tOK7IXJQIDAQAB</td>
                                        <td>2</td>

                                        </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <ul class="ai_btn_list d-flex flex-wrap align-items-center justify-content-end pb_10">
                    <li>
                        <div class="ai_normalSearch">
                            <input type="text" class="ai_normalSearchInput cv1 ai_search_table" placeholder="Search Here">
                            <span class="ai_normalSearchIcon">
                                <img src="<?= base_url() ?>assets/images/svg/search.svg" alt="search">
                            </span>
                        </div>
                    </li>
                </ul>
                <div class="ai_tableWrap">
                    <table class="ai_table ai_datatable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Domain Name</th>
                            <th>Created Emails</th>
                            <th>Emails Limit</th>
                            <th>Added On </th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; foreach ($domains_list as $key => $singleDomain) { $i++; ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $singleDomain['domain'] ?></td>
                                    <td><?= $singleDomain['created_mailbox'] ?></td>
                                    <td><?= $singleDomain['mailboxes'] ?></td>
                                    <td><?= date('M d, Y', strtotime($singleDomain['date_created']) ) ?></td>

                                    <td>
                                        <ul class="ai_TactionList">
                                            <!--li>
                                                <span class="d-inline-block editDomainBtn" data-posturl="<?= encryptPostUrl('adminapi/getDomains') ?>" data-domain-id="<?= $singleDomain['id'] ?>">
                                                    <a href="javascript:;" class="ai_tbl_actionBox yellow" data-bs-toggle="tooltip" title="Edit Domain">
                                                        <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_edit.svg" alt="Edit Email">
                                                    </a>
                                                </span>
                                            </li>
                                            <li>
                                                <span class="d-inline-block">
                                                    <a href="javascript:;" class="ai_tbl_actionBox red copy_text" data-bs-toggle="tooltip" title="Copy Domain Name" data-copy-text="<?= $singleDomain['domain'] ?>">
                                                        <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_copy.svg" alt="Copy Domain">
                                                    </a>
                                                </span>
                                            </li-->
                                            <li>
                                                <span class="d-inline-block">
                                                    <a href="javascript:;" class="ai_tbl_actionBox red deleteDomainBtn" data-bs-toggle="tooltip" title="Delete Domain" data-posturl="<?= encryptPostUrl('adminapi/removeDomain') ?>" data-domain-id="<?= $singleDomain['id'] ?>">
                                                        <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_delete.svg" alt="Delete Domain">
                                                    </a>
                                                </span>
                                            </li>
                                            <li>
                                                <span class="d-inline-block domainVerifyBtn" data-posturl="<?= encryptPostUrl('adminapi/domainVerify') ?>" data-domain-name="<?= $singleDomain['domain'] ?>">
                                                    <a href="javascript:;" class="ai_tbl_actionBox red" data-bs-toggle="tooltip" title="DNS Records" >
                                                        <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_dns.svg" alt="DNS Records">
                                                    </a>
                                                </span>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Add Domain  modal start -->
<div class="modal fade" id="addDomain_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <button type="button" class="btn_close" data-bs-dismiss="modal">
                <img src="<?= base_url() ?>assets/images/svg/cross.svg" alt="cross">
            </button>
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Add Domain</h4>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">Domain Name</label>
                            <input type="text" class="ai_Input" placeholder="Enter Domain Name">
                        </div>
                        <ul class="d-flex flex-wrap gap-3">
                            <li>
                                <a href="" class="ai_btn max-width btn50 fw500" >Continue</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete modal start -->
<div class="ai_deleteModal modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content p-0">
            <button type="button" class="btn_close" data-bs-dismiss="modal">
                <img src="<?= base_url() ?>/assets/images/svg/cross.svg" alt="cross">
            </button>
            <!-- Modal body -->
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="ai_modal_textIcon">
                            <span class="ai_modal_deleteIcon">
                                <img src="<?= base_url() ?>/assets/images/svg/action_delete.svg" alt="Delete">
                            </span>
                            <p class="ai_modal_deleteIconT fw600">Delete</p>
                        </div>
                        <div class="ai_bottomDelete">
                            <p class="ai_modal_details fw400 mb_30">You're about to delete the data. Are you sure you want to proceed?</p>
                            <ul class="ai_btm_btnList ai_btn_list d-flex flex-wrap gap-3">
                                <li>
                                    <a href="#" class="ai_btn darkBtn max-width btn50 fw500" data-bs-dismiss="modal">No, Keep it</a>
                                </li>
                                <li>
                                    <a href="#" class="ai_btn max-width btn50 fw500" >Yes, Delete!</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Create Domain modal start -->
<div class="ai_CampaignType_modal modal fade" id="createDomain_modal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <button type="button" class="btn_close" data-bs-dismiss="modal">
                <img src="<?= base_url() ?>/assets/images/svg/cross.svg" alt="cross">
            </button>
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title" data-title="Create Domain">Add Domain</h4>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <div class="row">
                    <form id="createDomainForm" data-posturl="<?= encryptPostUrl('adminapi/createDomain') ?>">
                    <div class="col-md-12">
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">Domain</label>
                            <input type="text" class="ai_Input require" name="domain" data-error="Please enter domain" placeholder="Enter Domain Name">
                            <span class="input_note">Please do not use www or https</span>
                        </div>
                        <!-- <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">Description</label>
                            <input type="text" class="ai_Input require" name="description" data-error="Please enter description" placeholder="Enter Description">
                        </div>
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">Emails</label>
                            <input type="number" class="ai_Input require" name="mailboxes" data-error="Please enter number of emails" placeholder="Enter Number Of Emails">
                        </div>
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">Maximum Quota</label>
                            <input type="number" class="ai_Input require" name="maxquota" data-error="Please enter maximum quota" placeholder="Enter Maximum Quota">
                        </div> -->
                        <ul class="d-flex flex-wrap gap-3">
                            <li>
                                <input type="hidden" name="domain_id" value="0">
                                <a href="javascript:;" data-action="submitMe" data-form="createDomainForm" class="ai_btn max-width btn50 fw500 modal-conf-btn">Add Domain</a>
                            </li>
                        </ul>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

