<div class="ai_main_wrap url_container" data-get-agency-user="<?= encryptPostUrl('ajax/getAgencyUserById') ?>" data-remove-ageny-user="<?= encryptPostUrl('ajax/deleteAgencyUserById') ?>">
    <div class="ai_mainContent_wrap">
        <div class="ai_header_Wrap">
            <div class="ai_header_left">
                <span class="ai_mobile_btn ai_mobile_toggle" >
                    <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                    </svg>
                </span>
                <h2 class="ai_header_heading">Agency Users (<?= count($agency_users) ?>/<?=$agency_limit; ?>)</h2>
            </div>
            <div class="ai_header_right">
                <ul class="ai_btn_list d-flex flex-wrap align-items-center grow-li">
                <?php if( count($agency_users) < $agency_limit ){ ?>
                    <li>
                        <a href="javascript:;" class="ai_aniBtn btnP-0-20 btn50 fw600 createAgencyUser">
                            <span class="aiBtnIcon Left pr_10">
                                <img src="<?= base_url() ?>assets/images/svg/plus.svg" alt="Create New" class="img-fluid">
                            </span>
                            Create New
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="ai_Domain_Page">
            <div class="content_padding">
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
                            <th>User Name</th>
                            <th>User Email</th>
                            <th>Date </th>
                            <!-- <th>Assign Campaign </th> -->
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php $sno = 0;  foreach ($agency_users as $key => $singleUser) { $sno++; ?>
                            <tr>
                                <td><?= $sno ?></td>
                                <td><?= $singleUser['u_name'] ?></td>
                                <td><?= $singleUser['u_email'] ?></td>
                                <td><?= date('M d, Y', strtotime($singleUser['u_purchaseddate'])) ?></td>

                                <td>
                                    <ul class="ai_TactionList">
                                        <li>
                                            <span class="d-inline-block getSubUser" data-sub-user-id="<?= $singleUser['u_id'] ?>">
                                                <a href="javascript:;" class="ai_tbl_actionBox yellow" data-bs-toggle="tooltip" title="Edit Email">
                                                    <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_edit.svg" alt="Edit Email">
                                                </a>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="d-inline-block">
                                                <a href="javascript:;" class="ai_tbl_actionBox red deleteSubUser" data-sub-user-id="<?= $singleUser['u_id'] ?>">
                                                    <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_delete.svg" alt="Delete Email">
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
<div class="ai_CampaignType_modal modal fade" id="addUser_modal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <button type="button" class="btn_close" data-bs-dismiss="modal">
                <img src="<?= base_url() ?>/assets/images/svg/cross.svg" alt="cross">
            </button>
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title" data-title="Create Email">Add Sub User</h4>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <div class="row">
                <form id="sub_user_form" data-posturl="<?= encryptPostUrl('ajax/createAgencyUser') ?>">
                    <div class="col-md-12">
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">User Name</label>
                            <input type="text" name="su_name" class="ai_Input require" data-error="User name required" placeholder="Enter Name Here">
                        </div>
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">User Email</label>
                            <input type="email" name="su_email" class="ai_Input require valid" data-valid="email" data-error="User email required" placeholder="Enter Email Here">
                        </div>
                        <div class="mb_20">
                            <div class="ai_input_label2 d-flex flex-wrap justify-content-between mb_10">
                                <label class="ai_input_label fw400 fs14">User Password</label>
                                <span class="textIcon primary_color pointer fw400" id="generateRandomPass"><img src="<?= base_url() ?>assets/images/svg/regenerate.svg" alt="image" class="img-fluid pr_5"> Random Generate</span>
                            </div>
                            <input name="su_password" type="text" class="ai_Input require random_password" data-error="User password required" placeholder="Enter Password Here">
                        </div>
                        <div class="mb_20">
                            <label class="ai_input_label mb_10 fw400">Plans</label>
                            <div class="ai_SB position-relative">
                                <select name="su_userplan[]" class="ai_SelectBox require" data-error="Please select plans" multiple="">
                                    <?php if(!empty($plans)) {
                                    $sno = 0;
                                    foreach($plans as $soloPlan) {  
                                        $soloPlan['name'] = ($soloPlan['title'] == 'FE') ? '' : $soloPlan['name']; 
                                         if($soloPlan['activated'] == 1){  ?>
                                        
                                        <option value="<?= $soloPlan['db_col'] ?>"><?= $soloPlan['title'] ?> <?= $soloPlan['name'] ?></option>
                                    <?php } } } ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb_20">
                            <div class="ai_checkbox cbBtn green ">
                                <input type="checkbox" name="su_send_mail" id="send_email" class="ai_checkboxInput" >
                                <label for="send_email" class="ai_checkboxLabel fw700">Send email to user </label>
                            </div>
                        </div>
                        <input type="hidden" name="su_id" value="">
                        <ul class="d-flex flex-wrap gap-3">
                            <li>
                                <input type="hidden" name="mailbox_id" value="0">
                                <a href="javascript:;" data-action="submitMe" data-form="sub_user_form" class="ai_btn max-width btn50 fw500 modal-conf-btn" >Create</a>
                            </li>
                        </ul>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>