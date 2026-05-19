<div class="ai_main_wrap">
        <div class="ai_mainContent_wrap">
            <div class="ai_header_Wrap">
                <div class="ai_header_left">
                    <span class="ai_mobile_btn ai_mobile_toggle" >
                        <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                        </svg>
                    </span>
                    <h2 class="ai_header_heading">Dashboard</h2>
                </div>
            </div>
            <div class="ai_dashboard_Page">
                <div class="content_padding">
                    <div class="ai_dashboard_box_wrap">
                        <ul class="ai_dashboard_box_list">
                            <li class="hover_transform">
                                <a href="javascript:;" class="ai_db_box">
                                    <span class="ai_dbb_icon">
                                        <img src="<?= base_url() ?>assets/images/dashboard/campaigns.svg" class="img-fluid" alt="image"/>
                                    </span>
                                    <div class="ai_dbb_details">
                                        <h1><?= $total_users ?></h1>
                                        <p>Total Users</p>
                                    </div>
                                </a>
                            </li>
                            <li class="hover_transform">
                                <a href="javascript:;" class="ai_db_box">
                                    <span class="ai_dbb_icon">
                                        <img src="<?= base_url() ?>assets/images/dashboard/products.svg" class="img-fluid" alt="image"/>
                                    </span>
                                    <div class="ai_dbb_details">
                                        <h1><?= $active_users ?></h1>
                                        <p>Active Users</p>
                                    </div>
                                </a>
                            </li>
                            <li class="hover_transform">
                                <a href="javascript:;" class="ai_db_box">
                                    <span class="ai_dbb_icon">
                                        <img src="<?= base_url() ?>assets/images/dashboard/conversion.svg" class="img-fluid" alt="image"/>
                                    </span>
                                    <div class="ai_dbb_details">
                                        <h1><?= $inactive_users ?></h1>
                                        <p>Inactive Users</p>
                                    </div>
                                </a>
                            </li>
                            
                        </ul>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>