(function($) {
    "use strict";
    
    // Your jQuery code here
    $(document).ready(function() {

        $(document).on('click', '.deleteUserBtn', function(e){
            let keey = $(this).data('posturl');
            let id = $(this).data('uniqueid');
            confirm_popup_function('Delete User', 'Are you sure, you want to delete this user. Note that this action can\'t be undone.', "deleteId('"+ keey +"',"+ id +" )" )
        })

        // update user
        $(document).on('click', '.updateUsreBtn', function(e){
            change_modal_title_action('#addUser_modal .modal-title', '#addUser_modal [data-action="submitMe"]', 'Edit User', 'Update User');
            $('[name="wb_password"]').after('<input type="hidden" name="wb_uniq_id" >').removeClass('require valid')
            let formData = new FormData()
            formData.append('keey', $(this).data('posturl'));
            formData.append('unq_id', $(this).data('uniqueid'));
            initiateAjaxRequest(formData, (resp) => {
                $('[name="wb_email"]').attr('readonly', true)
                $('#addUser_modal').modal('show');
            })
            
        })
        // add user
        $(document).on('click', '#add_user', function(e){
            change_modal_title_action('#addUser_modal .modal-title', '#addUser_modal [data-action="submitMe"]', 'Add New User', 'Add User');
            $('#user-create-update-form')[0].reset();
            $('[name="wb_uniq_id"]').remove()
            $('[name="wb_password"]').addClass('require valid')
            $('[name="wb_email"]').attr('readonly', false)
            $('[name="wb_userplan[]"]').val('').trigger('change');
        })
        
        $(document).on('click', '.updateUserStatus', function(e){
            let checked = $(this).prop('checked');
            
            let formData = new FormData()
            formData.append('keey', $(this).data('posturl'));
            formData.append('wb_active_status', checked);
            formData.append('uniq_id', $(this).data('uniqueid'));
        
            initiateAjaxRequest(formData)
        
        })

    });

})(jQuery);

function deleteId(keey, id){
    let formData = new FormData();
    formData.append('uniq_id', id);
    formData.append('keey', keey);
    initiateAjaxRequest(formData);
}

