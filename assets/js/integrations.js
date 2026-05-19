/*--------------------- Copyright (c) 2024 -----------------------
[Master Javascript]
Project: aisales 
Version: 1.0.0
-------------------------------------------------------------------*/

(function($) {
    "use strict";
    
    $(document).ready(function() {


        $('.wb_ar_integration').on('click', function (e) {
            $('.arCls').addClass('d-none')
            let responder = $(this).data('uniqueid');
            if ($(this).text() == 'Connect') {
                $('#'+responder).removeClass('d-none');
                $('#autoresponderModal').modal('show');
                $('.AR_name').text(responder)
            } else {
                let keey = $('.url_container').data('delurl');
                confirm_popup_function('Remove '+responder, 'Are you sure, you want to remove '+responder+'.', "remove_it('" + keey + "','" + responder + "' )")
            }
            /* if( $(this).hasClass('active') )
                $(this).prop('checked', true)
            else
                $(this).prop('checked', false) */
        });

        $('.autoResponder_connect').on('click', function(){
            let responder = $(this).data('responder');
            let formdata = new FormData();
            formdata.append('keey', $('.url_container').data('connectionurl'));
            formdata.append('responder', responder);
            var dataKeys = {};
            let err = 0;
            $('#'+responder).find('.ai_Input').each(function(){
                let v = $.trim($(this).val());
                if( v != "" )
                    dataKeys[$(this).attr('name')] = v;
                else{
                    err++;
                    showNotifications('error', 'Please, fill out each field to connect.');
                }
            });
            if( err == 0 ){
                formdata.append('apikey', JSON.stringify(dataKeys))
                initiateAjaxRequest(formdata);
            }
        });
    });
})(jQuery);


