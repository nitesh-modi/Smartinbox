<div class="ai_main_wrap">
    <div class="ai_mainContent_wrap">
        <div class="ai_header_Wrap">
            <div class="ai_header_left">
                <span class="ai_mobile_btn ai_mobile_toggle" >
                    <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                    </svg>
                </span>
                <h2 class="ai_header_heading">Domains Selling</h2>
            </div>

        </div>
        <div class="ai_Domain_selling_Page">
            <div class="content_padding">
                <div class="ai_cstmzTheme_wrap">
                    <div class="ai_cstmzThemeBox radius_border_bg mb_30">
                        <div class="ai_cstmzThemeHeader d-flex justify-content-between flex-wrap align-items-center">
                            <h1 class="fw600 fs18">Customize Page</h1>
                            <a href="<?= base_url('domain-details');?>" class="ai_btn max-width btn50 fw500" target="_black">Preview</a>
                        </div>
                        <div class="ai_cstmzThemeBody">
                            <form id="domainSellingForm" data-posturl="<?= encryptPostUrl('ajax/saveDomainSellingData') ?>">
                                <div class="row">
                                    <div class="col-md-6 mb_20">
                                        <label class="ai_input_label mb_10 fw500 fs14">Page Title</label>
                                        <input type="text" name="page_title" value="<?= (isset($domainSellingData[0]['page_title']) ? $domainSellingData[0]['page_title']: ''); ?>" class="ai_Input" placeholder="Enter Page Title">
                                    </div>
                                    <div class="col-md-6 mb_20">
                                        <label class="ai_input_label mb_10 fw500 fs14">Affiliate  Link</label>
                                        <input type="text" name="affiliate_link" value="<?= (isset($domainSellingData[0]['affiliate_link']) ? $domainSellingData[0]['affiliate_link']: ''); ?>" class="ai_Input" placeholder="Enter your namesilo affiliate link">
                                        <a class="fs14 primary_color " href="https://www.namesilo.com/support/v2/articles/account-options/affiliate-program-manager">How to get namesilo affiliate link</a>
                                    </div>
                                    <div class="col-md-6 mb_20">
                                        <label class="ai_input_label mb_10 fw500 fs14">Logo</label>
                                        <label class="ai_uploadBoxWrap" for="pageLogoFile">
                                            <input type="file" name="page_logo" class="d-none" id="pageLogoFile" onchange="readURL(this)" accept="image/png, image/jpg, image/jpeg" >
                                            <span class="ai_uploadIconPreview"><img src="<?= base_url().(isset($domainSellingData[0]['page_logo']) ? $domainSellingData[0]['page_logo']: 'assets/images/svg/upload.svg'); ?>" alt="image" class="img-fluid"></span>
                                            <p class="ai_uploadText"><span class="primary_color"> Upload </span> or drop your file here</p>
                                        </label>
                                    </div>
                                    <div class="col-md-6 mb_20">
                                        <label class="ai_input_label mb_10 fw500 fs14">Favicon</label>
                                        <label class="ai_uploadBoxWrap" for="pagefavFile">
                                            <input type="file" name="page_favicon" class="d-none" id="pagefavFile" onchange="readURL(this)" accept="image/png, image/jpg, image/jpeg">
                                            <span class="ai_uploadIconPreview"><img src="<?= base_url().(isset($domainSellingData[0]['page_favicon']) ? $domainSellingData[0]['page_favicon']: 'assets/images/svg/upload.svg'); ?>" alt="image" class="img-fluid"></span>
                                            <p class="ai_uploadText"><span class="primary_color"> Upload </span> or drop your file here</p>
                                        </label>
                                    </div>
                                </div>
                                <input type="hidden" name="kemy" value="<?= encryptPostUrl('uploads/users/user_'.session()->get('id').'/domain_selling') ?>">
                                <input type="hidden" name="domainSellingId" value="<?= (isset($domainSellingData[0]['id']) ? $domainSellingData[0]['id'] : '') ; ?>">
                            </form>
                        </div>
                    </div>
                    <ul class="d-flex flex-wrap justify-content-center gap-3 mt_30">
                        <li>
                            <a href="javascript:;" class="ai_btn darkBtn max-width btn50 fw500 copyMe" data-target="<?= base_url('domain-details'); ?>">Copy Link</a>
                        </li>
                        <li>
                            <a href="javascript:;" data-action="submitMe" data-form="domainSellingForm" class="ai_btn max-width btn50 fw500">Save</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>




