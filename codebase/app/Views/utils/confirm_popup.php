<!-- Confirm modal start -->
<div class="ai_deleteModal modal fade" id="confirm_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content p-0">
            <button type="button" class="btn_close" data-bs-dismiss="modal">
                <img src="<?= base_url() ?>assets/images/svg/cross.svg" alt="cross">
            </button>
            <!-- Modal body -->
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="ai_modal_textIcon">
                            <span class="ai_modal_deleteIcon">
                                <img src="<?= base_url() ?>assets/images/svg/action_delete.svg" alt="Delete">
                            </span>
                            <p id="conf_title" class="ai_modal_deleteIconT fw700"></p>
                        </div>
                        <div class="ai_bottomDelete">
                            <p id="conf_text" class="ai_modal_details fw500 mb_30"></p>
                            <ul class="wb_btm_btnList wb_btn_list d-flex flex-wrap gap-3">
                                <li>
                                    <a href="javascript:;" class="ai_btn darkBtn max-width btn50 fw700" id="conf_cancel_btn" data-bs-dismiss="modal">Cancel</a>
                                </li>
                                <li>
                                    <a href="javascript:;" class="ai_btn max-width btn50 fw700" id="conf_btn" >Yes</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>