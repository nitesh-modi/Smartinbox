<div class="ai_main_wrap">
        <div class="ai_mainContent_wrap">
            <div class="ai_header_Wrap">
                <div class="ai_header_left">
                    <span class="ai_mobile_btn ai_mobile_toggle" >
                        <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                        </svg>
                    </span>
                    <h2 class="ai_header_heading">Users</h2>
                </div>
                <div class="ai_header_right">
                    <ul class="ai_btn_list d-flex flex-wrap align-items-center grow-li">
                        <li>
                            <div class="ai_normalSearch">
                                <input type="text" class="ai_normalSearchInput cv1 ai_search_table" placeholder="Search Here">
                                <span class="ai_normalSearchIcon">
                                    <img src="<?= base_url() ?>assets/images/svg/search.svg" alt="search">
                                </span>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:;" class="ai_aniBtn btnP-0-20 btn50 fw500" data-bs-toggle="modal" data-bs-target="#addUser_modal" id="add_user">
                                <span class="aiBtnIcon Left pr_10">
                                    <img src="<?= base_url() ?>assets/images/svg/plus.svg" alt="Create New" class="img-fluid">
                                </span>
                                Create New
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="ai_Campaigns_Page">
                <div class="content_padding">
                    <div class="ai_tableWrap">
                        <table class="ai_table ai_datatable">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Plans</th>
                                <th>Date </th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // if($_SESSION['id']==22){
                                //     echo"<pre>";print_r($plans);
                                //     echo"<pre>";print_r($userList);die;
                                // }
                                $sno = 0; foreach ($userList as $key => $soloUser) { ++ $sno; ?>
                                    <tr>
                                        <td><?= $sno ?></td>
                                        <td><?= $soloUser['u_name'] ?></td>
                                        <td><?= $soloUser['u_email'] ?></td>
                                        <td>
                                            <?php 
                                                // ($soloUser['is_fe'] == 1?(isset($plans[0]['title']) ? $plans[0]['title'] : '' ) : '').
                                                // ($soloUser['is_oto1'] == 1?(isset($plans[1]['title']) ? ', '.$plans[1]['title'] : '' ):'').
                                                // ($soloUser['is_oto2'] == 1?(isset($plans[2]['title']) ? ', '.$plans[2]['title'] : '' ):'').
                                                // ($soloUser['is_oto3'] == 1?(isset($plans[3]['title']) ? ', '.$plans[3]['title'] : '' ):'').
                                                // ($soloUser['is_oto4'] == 1?(isset($plans[4]['title']) ? ', '.$plans[4]['title'] : '' ):'').
                                                // ($soloUser['is_oto5'] == 1?(isset($plans[5]['title']) ? ', '.$plans[5]['title'] : '' ):'')
                                                /*.
                                                ($soloUser['is_fastpass'] == 1?', '.$plans[5]['title']:'').
                                                ($soloUser['is_bundle'] == 1?', '.$plans[6]['title']:'') */
                                                $planNames = '';

                                                $planNames .= ($soloUser['is_fe'] == 1 && isset($plans[0]['name'])) ? $plans[0]['name'] : '';
                                                $planNames .= ($soloUser['is_oto1'] == 1 && isset($plans[1]['name'])) ? ', '.$plans[1]['name'] : '';
                                                $planNames .= ($soloUser['is_oto1_gold'] == 1 && isset($plans[2]['name'])) ? ', '.$plans[2]['name'] : '';
                                                $planNames .= ($soloUser['is_oto2'] == 1 && isset($plans[3]['name'])) ? ', '.$plans[3]['name'] : '';
                                                $planNames .= ($soloUser['is_oto2_gold'] == 1 && isset($plans[4]['name'])) ? ', '.$plans[4]['name'] : '';
                                                $planNames .= ($soloUser['is_oto3'] == 1 && isset($plans[5]['name'])) ? ', '.$plans[5]['name'] : '';
                                                $planNames .= ($soloUser['is_oto3_gold'] == 1 && isset($plans[6]['name'])) ? ', '.$plans[6]['name'] : '';
                                                $planNames .= ($soloUser['is_oto4'] == 1 && isset($plans[7]['name'])) ? ', '.$plans[7]['name'] : '';
                                                $planNames .= ($soloUser['is_oto5'] == 1 && isset($plans[8]['name'])) ? ', '.$plans[8]['name'] : '';
                                                $planNames .= ($soloUser['is_oto5_gold'] == 1 && isset($plans[9]['name'])) ? ', '.$plans[9]['name'] : '';
                                                $planNames .= ($soloUser['is_oto6'] == 1 && isset($plans[10]['name'])) ? ', '.$plans[10]['name'] : '';
                                                $planNames .= ($soloUser['is_oto7'] == 1 && isset($plans[11]['name'])) ? ', '.$plans[11]['name'] : '';
                                                $planNames .= ($soloUser['is_oto8'] == 1 && isset($plans[12]['name'])) ? ', '.$plans[12]['name'] : '';
                                                $planNames .= ($soloUser['is_fe_golden'] == 1 && isset($plans[13]['name'])) ? ', '.$plans[13]['name'] : '';
                                                $planNames .= ($soloUser['is_oto9'] == 1 && isset($plans[14]['name'])) ? ', '.$plans[14]['name'] : '';
                                                $planNames .= ($soloUser['is_oto10'] == 1 && isset($plans[15]['name'])) ? ', '.$plans[15]['name'] : '';
                                                $planNames .= ($soloUser['is_oto11'] == 1 && isset($plans[16]['name'])) ? ', '.$plans[16]['name'] : '';
                                                
                                                echo $planNames = ltrim($planNames, ', '); // Remove leading comma if needed
                                                

                                            ?>
                                        </td>
                                        <td><?= date('Md, Y',strtotime($soloUser['u_purchaseddate'])) ?></td>
                                        <td>
                                            <div class="mb_0">
                                                <div class="ai_checkbox cbBtn green ">
                                                    <input type="checkbox" id="active<?= $sno ?>" class="ai_checkboxInput updateUserStatus" data-uniqueid="<?= $soloUser['u_id'] ?>" <?= $soloUser['u_status'] == 1 ? 'checked': '' ?>  data-posturl="<?= encryptPostUrl('adminajax/updateActiveStatus') ?>">
                                                    <label for="active<?= $sno ?>" class="ai_checkboxLabel fw500">Active</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <ul class="ai_TactionList">
                                                <li>
                                                    <span class="d-inline-block updateUsreBtn" data-uniqueid="<?= $soloUser['u_id']; ?>" data-posturl="<?= encryptPostUrl('adminajax/getUser') ?>">
                                                        <a href="javascript:;" class="ai_tbl_actionBox yellow" data-bs-toggle="tooltip" title="Edit">
                                                            <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_edit.svg" alt="Edit">
                                                        </a>
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="d-inline-block deleteUserBtn" data-uniqueid="<?= $soloUser['u_id'] ?>"  data-posturl="<?= encryptPostUrl('adminajax/deleteId') ?>">
                                                        <a href="javascript:;" class="ai_tbl_actionBox red" data-bs-toggle="tooltip" title="Delete">
                                                            <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_delete.svg" alt="Delete">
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

    <!-- Create Sub User modal start -->
    <div class="modal fade" id="addUser_modal">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <button type="button" class="btn_close" data-bs-dismiss="modal">
                    <img src="<?= base_url() ?>assets/images/svg/cross.svg" alt="cross">
                </button>
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add User</h4>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <form id="user-create-update-form" data-posturl="<?= encryptPostUrl('adminajax/createEditUser') ?>">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb_20">
                                    <label class="ai_input_label mb_10 fw400">User Name</label>
                                    <input type="text" name="wb_username" class="ai_Input require" placeholder="Enate Name">
                                </div>
                                <div class="mb_20">
                                    <label class="ai_input_label mb_10 fw400">Email</label>
                                    <input type="text" name="wb_email" class="ai_Input require valid" placeholder="Enter Email" data-valid="email">
                                </div>
                                <div class="mb_20">
                                    <label class="ai_input_label mb_10 fw400">Password</label>
                                    <input type="text" name="wb_password" class="ai_Input require" placeholder="Enter password">
                                </div>
                                <div class="mb_20">
                                    <label class="ai_input_label mb_10 fw400">Plans</label>
                                    <div class="ai_SB position-relative">
                                        <select name="wb_userplan[]" class="ai_SelectBox_Search" data-error="Please, select a plan" multiple="" >
                                        <?php if(!empty($plans)) {
                                            $sno = 0;
                                            foreach($plans as $soloPlan) {  if($soloPlan['activated'] == 1){  ?>
                                                <option value="<?= $soloPlan['db_col'] ?>"><?= $soloPlan['name'] ?></option>
                                            <?php } } } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb_20">
                                    <div class="ai_checkbox cbBtn green ">
                                        <input type="checkbox" name="send_email_to_client" id="email" class="ai_checkboxInput">
                                        <label for="email" class="ai_checkboxLabel fw500">Send email to user </label>
                                    </div>
                                </div>
                                <ul class="d-flex flex-wrap gap-3">
                                    <li>
                                        <a href="javascript:;" class="ai_btn darkBtn max-width btn50 fw500" >Cancel</a>
                                    </li>
                                    <li>
                                        <a href="javascript:;" data-action="submitMe" data-form="user-create-update-form" class="ai_btn primary_gradient max-width btn50 fw500" >Add User</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Assign Campaigns To Sub User modal start -->
    <div class="modal fade" id="assignCampaign_modal">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <button type="button" class="btn_close" data-bs-dismiss="modal">
                    <img src="<?= base_url() ?>assets/images/svg/cross.svg" alt="cross">
                </button>
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Assign Campaigns To Sub User</h4>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ul class="ai_campaignList">
                                <li>
                                    <div class="ai_checkbox cbBtn">
                                        <input type="checkbox" id="camp1" class="ai_checkboxInput">
                                        <label for="camp1" class="ai_checkboxLabel fw500">Campaign Name 1 </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="ai_checkbox cbBtn">
                                        <input type="checkbox" id="camp2" class="ai_checkboxInput">
                                        <label for="camp2" class="ai_checkboxLabel fw500">Campaign Name 2</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="ai_checkbox cbBtn">
                                        <input type="checkbox" id="camp3" class="ai_checkboxInput">
                                        <label for="camp3" class="ai_checkboxLabel fw500">Campaign Name 3 </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="ai_checkbox cbBtn">
                                        <input type="checkbox" id="camp4" class="ai_checkboxInput">
                                        <label for="camp4" class="ai_checkboxLabel fw500">Campaign Name 4 </label>
                                    </div>
                                </li>
                            </ul>
                            <ul class="d-flex flex-wrap gap-3 mt_20">
                                <li>
                                    <a href="javascript:;" class="ai_btn darkBtn max-width btn50 fw500" >Cancel</a>
                                </li>
                                <li>
                                    <a href="javascript:;" class="ai_btn primary_gradient max-width btn50 fw500" >Update</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>