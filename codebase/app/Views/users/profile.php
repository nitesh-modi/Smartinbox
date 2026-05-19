<div class="ai_main_wrap">
    <div class="ai_mainContent_wrap">
        <div class="ai_header_Wrap">
            <div class="ai_header_left">
                <span class="ai_mobile_btn ai_mobile_toggle" >
                    <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                    </svg>
                </span>
                <h2 class="ai_header_heading">Profile</h2>
            </div>
        </div>
        <div class="ai_Setting_Page">
            <div class="ai_Setting_wrap">
                <div class="ai_Setting_box">
                    <div class="ai_Setting_top">
                        <div class="ai_Setting_proImg">
                            <img src="<?= session()->get('pic') ?>" alt="image" class="img-fluid">
                        </div>
                        <div class="ai_Setting_proDetails">
                            <h1><?= session()->get('fullname') ?></h1>
                            <p><?= session()->get('email') ?></p>
                            <ul class="ai_Setting_plans">
                                <?php
                                    if(!empty($user_plans) ) {
                                        foreach ($user_plans as $p) {
                                            $p['name'] = ($p['title'] == 'FE') ? '' : $p['name'];
                                            $p['name'] = ($p['title'] == 'FE Golden') ? '' : $p['name'];
                                            echo '<li>'.$p['title'].' '.$p['name'].'</li>';
                                        }
                                    }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <div class="ai_Setting_btm radius_border_bg">
                        <form id="updateProfileForm" data-posturl="<?= encryptPostUrl('ajax/updateUserProfile') ?>">
                            <div class="ai_SettingBtmInner">
                                <div class="ai_Setting_btmLeft">
                                    <ul class="ai_Setting_filedList d-flex flex-wrap">
                                        <li>
                                            <label class="ai_input_label mb_10 fw400">Name</label>
                                            <input type="text" name="name" class="ai_Input" placeholder="Enter name" value="<?= session()->get('fullname') ?>">
                                        </li>
                                        <li>
                                            <label class="ai_input_label mb_10 fw400">Email</label>
                                            <input type="text"  name="email" class="ai_Input" placeholder="Enter Email" value="<?= session()->get('email') ?>" readonly>
                                        </li>
                                        <?php if(session()->get('id') != 4){?>
                                            <li>
                                                <label class="ai_input_label mb_10 fw400">Password</label>
                                                <input type="text"  name="pass" class="ai_Input" placeholder="Enter Password">
                                            </li>
                                            <li>
                                                <label class="ai_input_label mb_10 fw400">Confirm Password</label>
                                                <input type="text"  name="conf_pass" class="ai_Input" placeholder="Enter Confirm Password">
                                            </li>
                                        <?php }?>
                                    </ul>
                                </div>
                                <div class="ai_Setting_btmRight">
                                    <label class="ai_input_label mb_10 fw400">Upload Profile Image</label>
                                    <label class="ai_uploadBoxWrap" for="profile_img">
                                        <input type="file" name="files" class="d-none" id="profile_img" onchange="validateImage(this, 300, 300)">
                                        <span class="ai_uploadIcon"><img src="<?= base_url() ?>assets/images/svg/upload.svg" alt="image" class="img-fluid"></span>
                                        <p class="ai_uploadText"><span class="primary_color"> Upload </span> or drop your file here</p>
                                        <span class="ai_uploadRemndt">Recommended size 300x300</span>
                                    </label>
                                </div>
                            </div>
                            <ul class="d-flex flex-wrap mt_30">
                                <li>
                                    <input type="hidden" name="kemy" value="<?= encryptPostUrl('uploads/users/user_'.session()->get('id').'/profile') ?>">
                                    <a href="javascript:;" data-action="submitMe" data-form="updateProfileForm" class="ai_aniBtn max-width btn50 fw500">Save Changes</a>
                                </li>
                            </ul>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>