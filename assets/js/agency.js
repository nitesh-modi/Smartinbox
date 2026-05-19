/*--------------------- Copyright (c) 2024 -----------------------
[Master Javascript]
Project: aisales 
Version: 1.0.0
-------------------------------------------------------------------*/
$(document).ready(function() {

    $(".createAgencyUser").on("click", function() {
        change_modal_title_action('#addUser_modal .modal-title', '#addUser_modal .modal-conf-btn', 'Add Sub User', 'Add Sub User');
        $('#addUser_modal [name="su_name"], [name="su_email"], [name="su_id"]').val('');
        $('[name="su_userplan[]"]').val('').trigger('change');
        $('#addUser_modal [name="su_email"] [name="su_password"]').addClass('require');
        $('#addUser_modal').modal('show');
    });

    $(document).on("click", ".deleteSubUser", function() {
        let func = `remove_it(\'${ $('.url_container').data('remove-ageny-user') }\', \'${ $(this).data('sub-user-id') }\')`;
        confirm_popup_function('Delete', 'You\'re about to delete the agency user. Are you sure you want to proceed?', func, 'Yes, Delete!', 'No, Keep it')
    });

    $(document).on("click", ".getSubUser", function () {  
        let obj = new FormData();
        obj.append('keey', $('.url_container').data('get-agency-user') );
        obj.append('unq_id', $(this).data('sub-user-id') )
        initiateAjaxRequest(obj, (resp) => {
            resp = JSON.parse(resp);
            if(resp.status == 'success'){
                change_modal_title_action('#addUser_modal .modal-title', '#addUser_modal .modal-conf-btn', 'Update Sub User', 'Update Sub User');
                $('#addUser_modal').modal('show');
                $('[name="su_password"]').removeClass('require');
            }
        })

    })
})
