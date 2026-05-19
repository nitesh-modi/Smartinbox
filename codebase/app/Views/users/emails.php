<div class="ai_main_wrap">
    <div class="ai_mainContent_wrap">
        <div class="ai_header_Wrap">
            <div class="ai_header_left">
                <span class="ai_mobile_btn ai_mobile_toggle" >
                    <svg viewBox="0 0 100 100"> <path class="ai_toggle_btn_line top" d="m 70,33 h -40 c 0,0 -8.5,-0.149796 -8.5,8.5 0,8.649796 8.5,8.5 8.5,8.5 h 20 v -20"></path> <path class="ai_toggle_btn_line middle" d="m 70,50 h -40"></path> <path class="ai_toggle_btn_line bottom" d="m 30,67 h 40 c 0,0 8.5,0.149796 8.5,-8.5 0,-8.649796 -8.5,-8.5 -8.5,-8.5 h -20 v 20"></path>
                    </svg>
                </span>
                <h2 class="ai_header_heading">Emails <!--(<?= count($emails_list) ?>/<?= $email_limit ?>)--></h2>
            </div>
            <div class="ai_header_right">
                <ul class="ai_btn_list d-flex flex-wrap align-items-center grow-li">
                    <?php if( count($emails_list) < $email_limit) { ?>
                    <li>
                        <a href="javascript:;" class="ai_aniBtn btnP-0-20 btn50 fw600" data-bs-toggle="modal" data-bs-target="#createEmail_modal">
                            <span class="aiBtnIcon Left pr_10">
                                <img src="<?= base_url() ?>assets/images/svg/plus.svg" alt="Create New" class="img-fluid">
                            </span>
                            Add Email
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
                            <th>Email</th>
                            <th>Webmail</th>
                            <th>Added On </th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; foreach ($emails_list as $key => $singleEmail) { $i++; ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= $singleEmail['email'] ?></td>
                                <td>
                                    <!-- its static need to be dynamic -->
                                    <a target="_blank" href="<?=MAILCOW_API_URL ?>" class=""> <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/webmail.svg" alt="webmail"></a>
                                </td>
                                <td><?= date('M d, Y', strtotime($singleEmail['date_created']) ) ?></td>

                                <td>
                                    <ul class="ai_TactionList">
                                        <li>
                                            <span class="d-inline-block editMailboxBtn" data-posturl="<?= encryptPostUrl('adminapi/getMailbox') ?>" data-mailbox-id="<?= $singleEmail['id'] ?>">
                                                <a href="javascript:;" class="ai_tbl_actionBox yellow" data-bs-toggle="tooltip" title="Edit Email">
                                                    <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_edit.svg" alt="Edit Email">
                                                </a>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="d-inline-block">
                                                <a href="javascript:;" class="ai_tbl_actionBox red copy_text" data-bs-toggle="tooltip" title="Copy WebMail Address" data-copy-text="<?=MAILCOW_API_URL ?>">
                                                    <img class="ai_tblABIcon" src="<?= base_url() ?>assets/images/svg/action_copy.svg" alt="Copy WebMail">
                                                </a>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="d-inline-block">
                                                <a href="javascript:;" class="ai_tbl_actionBox red deleteMailbox" data-bs-toggle="tooltip" title="Delete Email" data-posturl="<?= encryptPostUrl('adminapi/removeMailbox') ?>" data-mailbox-id="<?= $singleEmail['id'] ?>">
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