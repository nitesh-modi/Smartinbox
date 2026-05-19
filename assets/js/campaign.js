/*--------------------- Copyright (c) 2024 -----------------------
[Master Javascript]
Project: aisales 
Version: 1.0.0
-------------------------------------------------------------------*/

(function($) {
    "use strict";
    
    // Your jQuery code here
    $(document).ready(function() {

        const hash = window.location.hash;
        if (hash) {
            // Activate the tab matching the hash
            $(`a[data-bs-target="${hash}"]`).tab('show');
            if( hash == '#tabChoosePage' ){
                $('#page_settings_section, .page_settings_elements').removeClass('d-none');
                $('#widget_settings_section, .widget_settings_elements').addClass('d-none');
            }
            if( hash == '#tabChooseWidget' ){
                $('#page_settings_section, .page_settings_elements').addClass('d-none');
                $('#widget_settings_section, .widget_settings_elements').removeClass('d-none');
            }
        }

        // Update the URL hash when a tab is clicked
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            const target = $(e.target).data('bs-target');
            history.replaceState(null, null, target); // Update the URL hash without reloading
        });

        if( $('.selectFontFamilyField').length ){
            $('.selectFontFamilyField').select2({
                placeholder: $(this).attr("data-placeholder"),
                width: '100%',
                // dropdownParent: $(this).parent(),
                templateResult: function(state) {
                    if (!state.id) {
                        return state.text; // Return default if no id
                    }
        
                    // Get the font-family from data-font attribute
                    const fontFamily = $(state.element).data('font-family');
        
                    // Create a custom element with the specified font family
                    const $state = $('<span>').text(state.text).css('font-family', atob( fontFamily));
                    return $state;
                }
            });
        }

        $(document).on('click', '.showHideTestimonials', function () {  
            if( $(this).prop('checked') ){
                $(this).closest('.ai_testimonials_survey').find('.testiMonialsSection').removeClass('d-none');
            }else{
                $(this).closest('.ai_testimonials_survey').find('.testiMonialsSection').addClass('d-none');
            }
        })
        
        $(document).on('click', '.showHideCoupon', function () {  
            if( $(this).prop('checked') ){
                $(this).closest('.aid_coupon_parent').find('.aid_coupon_section').removeClass('d-none');
            }else{
                $(this).closest('.aid_coupon_parent').find('.aid_coupon_section').addClass('d-none');
            }
        })

        $(document).on('change', '.uploadTempImage', function () {  
            let product_id = $(this).data('product-id');
            var all_files = $(this)[0].files;

            let testmonial_ids = [];

            $(this).closest('.testiMonialsSection').find('.testImgId').each(function(i, obj) {
                testmonial_ids.push($(obj).data('id'))
            });

            if( all_files.length > 3 ){
                showNotifications('error', 'Only 3 Images could be uploaded for a single product');
                return false;
            }
            
            if( parseInt(all_files.length + testmonial_ids.length) > 3 ){
                showNotifications('error', 'Only 3 Images could be uploaded for a single product');
                return false;
            }

            if( testmonial_ids.length >= 3 ){
                showNotifications('error', 'Only 3 Images could be uploaded for a single product');
                return false;
            }
            
			// delayedLoop(all_files); //uploads disabled
            delayedLoop( all_files, product_id, $(this).closest('.testiMonialsSection').find('.uploadedFilesPreview'), $(this).closest('.testiMonialsSection').find('.aid_imageUploadProgressBars') ) 
        })

        $(document).on('change', '.customAvatarUpload', function () {  
            var all_files = $(this)[0].files;
            if( all_files.length )
                uploadAvatarImage( all_files ) 
        })
        
        $(document).on('dblclick', '.renameAvatar', function () {  
            $(this).attr('contenteditable', true); 
        })

        $(document).on('click', '.aid_rename_avatar_btn', function () {  
            $(this).addClass('d-none')
            $('.aid_rename_avatar_save_btn').removeClass('d-none')
            $('.renameAvatar').attr('contenteditable', true); 
            $('.renameAvatar').focus();
        })

        $(document).on('click', '.aid_rename_avatar_save_btn', function () {  
            renameAvatarFunction();
        })
        
        $(document).on('keydown', '.renameAvatar', function (e) { 
            let avatar_name =  $('.renameAvatar').text().trim()
            /* if( avatar_name.length > 11 ){
                avatar_name.slice(0, -1)
                $('.renameAvatar').text(avatar_name)
                // e.preventDefault();
                return false;
            }  */
            if( e.key === "Enter" ){
                e.preventDefault();
                renameAvatarFunction()
            }
        })

        function renameAvatarFunction(){
            const _this = $('.renameAvatar');
            const avatar_name =  $('.renameAvatar').text().trim()
            if( avatar_name.length == '' ){
                showNotifications('error', 'Avatar name cannot be empty');
                return false;
            }
            if( avatar_name.length > 12 ){
                showNotifications('error', 'Avatar name must be under 12 characters');
                return false;
            }

            let obj = new FormData()
            obj.append('avatar_name', avatar_name)
            obj.append('campaign_id', campaign_id)
            obj.append('keey', $('.selectAvatarSection').data('rename-avatar-url') )

            if( process_running )
                return false;
            processStatus(true);

            initiateAjaxRequest(obj, (resp) => {
                resp = JSON.parse(resp);
                processStatus(false)
                _this.attr('contenteditable', false); 
                $('.aid_rename_avatar_btn').removeClass('d-none')
                $('.aid_rename_avatar_save_btn').addClass('d-none')

            });
        }

        

        function uploadAvatarImage(image){
            // return false;
            var xhr = new XMLHttpRequest();
            const random_id = guidGenerator();
            $('.choose_avatar_text').append( fileUploadLoader(random_id) );
     
            // Configure the XHR request
            xhr.open('POST', baseurl+'ajax/uploadAvatarImage', true);
     
            // Track the upload progress
            xhr.upload.onprogress = function(event) {
                if (event.lengthComputable ) {
                   var percentComplete = Math.round((event.loaded / event.total) * 100);
                   $('#'+random_id).css('width', percentComplete + '%')
                   console.log('Upload Progress: ' + percentComplete + '%');
                   if( percentComplete == 100 ){
                        setTimeout(() => {
                            $('#'+random_id).parent().fadeOut("slow", function() {
                                $(this).remove();
                            });
                        }, 1500);
                   }
                   
                }
            };
     
            // Handle the completion of the request
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    console.log(response)
                    if( response.status == 'success' ){
                        $('#custom_avatar_img').attr('src', baseurl+ response.file_path[0].path)
                        $('#custom_avatar_img_lgtbox').attr('href',baseurl + response.file_path[0].path)
                        $('[data-avatar="custom"]').removeClass('d-none');
                        $('.custom_avatar_preview').addClass('added avatarSelect');
                    }else{
                        showNotifications('error', response.message);
                    }
                } else {
                  console.error('Upload failed with status ' + xhr.status);
                }
            };
     
            // Handle any errors that may occur
            xhr.onerror = function() {
                console.error('XHR request error');
            };

            // Data to be sent in the request body
            const formData = new FormData();
            formData.append('camp_id', campaign_id);
            if( image.length )
                for (let i = 0; i < image.length; i++) {
                    formData.append("avatar_image[]", image[i]); 
                }
            else{
                formData.append("avatar_image[]", image); 
            }
            // Send the request with the FormData
            xhr.send(formData);
        }

        function uploadFileS3(files, product_id, preview_section, progress_section){
            // return false;
            var xhr = new XMLHttpRequest();
            const random_id = guidGenerator();
            $(progress_section).append( fileUploadLoader(random_id) );
     
            // Configure the XHR request
            xhr.open('POST', baseurl+'ajax/uploadImageToTemp', true);
     
            // Track the upload progress
            xhr.upload.onprogress = function(event) {
                if (event.lengthComputable ) {
                   var percentComplete = Math.round((event.loaded / event.total) * 100);
                   $('#'+random_id).css('width', percentComplete + '%')
                   console.log('Upload Progress: ' + percentComplete + '%');
                   if( percentComplete == 100 ){
                        setTimeout(() => {
                            $('#'+random_id).parent().fadeOut("slow", function() {
                                $(this).remove();
                            });
                        }, 1500);
                   }
                   
                }
            };
     
            // Handle the completion of the request
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    console.log(response)
                    if( response.status == 'success' ){
                        $(preview_section).append( getPreviewHtmlElement(response.file_path) );
                    }else{
                        showNotifications('error', response.message);
                    }
                } else {
                  console.error('Upload failed with status ' + xhr.status);
                }
            };
     
            // Handle any errors that may occur
            xhr.onerror = function() {
                console.error('XHR request error');
            };

            // Data to be sent in the request body
            const formData = new FormData();
            formData.append('camp_id', campaign_id);
            formData.append('product_id', product_id);
            if( files.length )
                for (let i = 0; i < files.length; i++) {
                    formData.append("images[]", files[i]); 
                }
            else{
                formData.append("images[]", files); 
            }
            // Send the request with the FormData
            xhr.send(formData);
        }

        async function delayedLoop(all_files, product_id, preview_section, progress_section) {
             
            if( all_files.length > 3 ){
                showNotifications('error', 'Please select or drop 3 files only');
                return false;
            }
            
            for (var i = 0; i < all_files.length; i++){	
                uploadFileS3( all_files[i] , product_id, preview_section, progress_section) 
                await sleep(1000); // Wait for 1 second
            }
        }

        function sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }

        function getPreviewHtmlElement(file_paths){
            let html = '';
            file_paths.forEach(element => {
                html += `<li>
                    <img data-id="${element.id}" src="${baseurl+element.path}" alt="image" class="img-fluid testImgId">
                    <span class="btn_close pointer removeTestimonialImg" data-id="${element.id}"><img src="${baseurl}assets/images/svg/cross.svg" alt="cross"></span>
                </li>`;
            });
            return html;
        }

        function fileUploadLoader(random_id){
            let html = `<div class="progress mt_10 mb_20">
                    <div class="progress-bar progress-bar-striped bg-success" id="${random_id}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                </div>`;
            return html;
        }
        
        function uploadFileS3(files, product_id, preview_section, progress_section){
            // return false;
            var xhr = new XMLHttpRequest();
            const random_id = guidGenerator();
            $(progress_section).append( fileUploadLoader(random_id) );
     
            // Configure the XHR request
            xhr.open('POST', baseurl+'ajax/uploadImageToTemp', true);
     
            // Track the upload progress
            xhr.upload.onprogress = function(event) {
                if (event.lengthComputable ) {
                   var percentComplete = Math.round((event.loaded / event.total) * 100);
                   $('#'+random_id).css('width', percentComplete + '%')
                   console.log('Upload Progress: ' + percentComplete + '%');
                   if( percentComplete == 100 ){
                        setTimeout(() => {
                            $('#'+random_id).parent().fadeOut("slow", function() {
                                $(this).remove();
                            });
                        }, 1500);
                   }
                   
                }
            };
     
            // Handle the completion of the request
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    console.log(response)
                    if( response.status == 'success' ){
                        $(preview_section).append( getPreviewHtmlElement(response.file_path) );
                    }else{
                        showNotifications('error', response.message);
                    }
                } else {
                  console.error('Upload failed with status ' + xhr.status);
                }
            };
     
            // Handle any errors that may occur
            xhr.onerror = function() {
                console.error('XHR request error');
            };

            // Data to be sent in the request body
            const formData = new FormData();
            formData.append('camp_id', campaign_id);
            formData.append('product_id', product_id);
            if( files.length )
                for (let i = 0; i < files.length; i++) {
                    formData.append("images[]", files[i]); 
                }
            else{
                formData.append("images[]", files); 
            }
            // Send the request with the FormData
            xhr.send(formData);
        }

        $(document).on('change', '#page_settings_bg_img', function () {  
            $('#force_set_bgimg_field').remove()
            console.log('fdf')
        })

        $(document).on("click", ".removeTestimonialImg", function() {
            
            let meta_data = { remove_dom_content: $(this).closest('li'), hide_modal: $('#confirm_modal') }
            let func = `remove_it(\'${ $('.url_container').data('remove-testmonial-img') }\', \'${ $(this).data('id') }\', \'removeTestimonialImg\')`;
            confirm_popup_function('Remove', 'You\'re about to remove testimonial image. Are you sure you want to proceed?', func, 'Yes, Remove!', 'No');
        });

        $(".createCampaignBtn").on("click", function() {
            change_modal_title_action('#createCampaign_modal .modal-title', '#createCampaign_modal .modal-conf-btn', 'Campaign Name', 'Continue');
            $('#createCampaign_modal [name="campaign_name"], .createCampaign_modal [name="campaign_id"]').val('');
            $('#createCampaign_modal [name="questionnaire_lang"]').val( 'English' ).trigger('change');
            $('[data-form="camp_form"]').addClass('showCampType').attr('data-action', '');
            $('#createCampaign_modal').find('.modal-dialog').removeClass('modal-lg').addClass('modal-md');
            $('#camp_type').addClass('d-none');
            $('#camp_form').removeClass('d-none');
            $('#createCampaign_modal').modal('show');
        });

        $(document).on('click', '.backToForm', function () {  
            if( $('[data-page="u_no_campaigns"]').length ){
                $("#camp_form").removeClass('d-none');
                $('[data-form="camp_form"]').addClass('showCampType').attr('data-action', '');
                $('#createCampaign_modal').modal('hide');
            }else{
                change_modal_title_action('#createCampaign_modal .modal-title', '#createCampaign_modal .modal-conf-btn', 'Campaign Name', 'Continue');
                $('[data-form="camp_form"]').addClass('showCampType').attr('data-action', '');
                $('#createCampaign_modal').find('.modal-dialog').removeClass('modal-lg').addClass('modal-md');
                $('#camp_type').addClass('d-none');
                $('#camp_form').removeClass('d-none');
            }
        })

        $(document).on('click', '.showCampType', function (e) { 
            
            let myForm = $("#camp_form"); 
            let _this = $(e.target);
        	let btntxt = _this.html();

            checkValidation(myForm)
                .then(() => {
                    change_modal_title_action('#createCampaign_modal .modal-title', '#createCampaign_modal .modal-conf-btn', 'Campaign Type', 'Continue');
                    $('#createCampaign_modal').find('.modal-dialog').removeClass('modal-md').addClass('modal-lg');
                    myForm.addClass('d-none');
                    $('#camp_type').removeClass('d-none');
                    $('[data-form="camp_form"]').removeClass('showCampType').attr('data-action', 'submitMe');
                    $('#createCampaign_modal').modal('show');
                })
                .catch((message) => {
                    _this.html(btntxt).prop("disabled", false);
                    showNotifications("error", message);
                });
        })

        $(document).on('click', '.selectCampType', function (e) { 
            $('.selectCampType').removeClass('active');
            $(this).addClass('active');
            $('[name="campaign_type"]').val($(this).data('type'));
        })
        
        $(document).on("click", ".deleteCampaignBtn", function() {
            let func = `remove_it(\'${ $('.url_container').data('remove-url') }\', \'${ $(this).data('camp-id') }\')`;
            confirm_popup_function('Delete', 'You\'re about to delete the data. Are you sure you want to proceed?', func, 'Yes, Delete!', 'No, Keep it')
        });

        $(document).on("click", ".updateCampaignBtn", function() {
            change_modal_title_action('#createCampaign_modal .modal-title', '#createCampaign_modal .modal-conf-btn', 'Update Campaign', 'Update');
            $('#createCampaign_modal [name="campaign_name"]').val( atob($(this).data('camp-name')) );
            $('#createCampaign_modal [name="campaign_id"]').val( $(this).data('camp-id') );
            $('#createCampaign_modal [name="questionnaire_lang"]').val( $(this).data('camp-lang') ).trigger('change');
            $('#camp_type').addClass('d-none');
            $('#camp_form').removeClass('d-none');
            $('[data-form="camp_form"]').removeClass('showCampType').attr('data-action', 'submitMe');
            $('#createCampaign_modal').find('.modal-dialog').removeClass('modal-lg').addClass('modal-md');
            $('#createCampaign_modal').modal('show');
        });

        $(".saveProductsNContinue").on('click', function () { 
            const _this = $(this);
            const _prev_txt = _this.text();

            let inputs = $('input[name="product_name[]"]');
            
            try {
                let products_list = [];
                inputs.each(function(index) {

                    let field1 = $('input[name="product_name[]"]')[index];
                    let field2 = $('input[name="redirect_url[]"]')[index];
                    let field3 = $('input[name="website_url[]"]')[index];
                    let field4 = $('textarea[name="generated_content[]"]')[index];
                    let field5 = $('input[name="product_id[]"]')[index];
                    let coupon_code = $('input[name="coupon_code[]"]')[index];
                    let show_testimonials = $('input[name="show_testimonials[]"]')[index];
                    let show_coupon = $('input[name="show_coupon[]"]')[index];

                    if( field1.value.trim() == '' )
                        return showNotifications('error', field1.getAttribute('data-error') )
                    
                    if( field2.value.trim() == '' )
                        return showNotifications('error', field2.getAttribute('data-error') )
                    if( !validURL(field2.value.trim())  )
                        return showNotifications('error', 'Please enter proper redirect url' )

                    if( coupon_code?.value == '' && show_coupon.checked  )
                        return showNotifications('error', 'Please add your coupon code in product' )
                    
                    /* if( field3.value.trim() == '' )
                        return showNotifications('error', field3.getAttribute('data-error') )
                    if( !validURL(field3.value.trim())  )
                        return showNotifications('error', 'Please enter proper website url' ) */
                    
                    if( field4.value.trim() == '' )
                        return showNotifications('error', field4.getAttribute('data-error') )

                    let testmonial_ids = [];

                    $($('.uploadedFilesPreview')[index]).find('.testImgId').each(function(i, obj) {
                        testmonial_ids.push($(obj).data('id'))
                    });
                    

                    let product_details = {
                        'product_name': field1.value.trim(),
                        'redirect_url': field2.value.trim(),
                        'website_url' : field3.value.trim(),
                        'generated_content': field4.value.trim(),      
                        'product_id': field5.value.trim(),  
                        'testimonial_img_ids': testmonial_ids,     
                    }

                    if( coupon_code?.value ){
                        product_details.coupon_code = coupon_code.value.trim();
                    }
                    if( show_testimonials ){
                        product_details.show_testimonials = (show_testimonials.checked ? 1 : 0 );
                    }
                    if( show_coupon ){
                        product_details.show_coupon = (show_coupon.checked? 1 : 0);
                    }

                    products_list.push( product_details );
                });

                if( getting_errors ){
                    return false;
                }
                
                if( products_list != '' ){
                    let obj = new FormData();
                    obj.append('keey', $('.url_container').data('product-add-url'));
                    obj.append('products_data', JSON.stringify(products_list));
                    obj.append('campaign_id', campaign_id);
                    obj.append('rm_ids', removed_p_ids);

                    if( process_running )
                        return false;
                    _this.text('Saving...');
                    processStatus(true);

                    initiateAjaxRequest(obj, (resp) => {
                        resp = JSON.parse(resp);
                        processStatus(false)
                        // _this.text(_prev_txt);
                        if( resp?.status == 'success' && resp.changesMade ){

                            if( process_running )
                                return false;
                            _this.text('Analyzing...');
                            processStatus(true);
                        
                            let obj1 = new FormData();
                            obj1.append('keey', $('.url_container').data('get-ai-questionnarie'));
                            obj1.append('campaign_id', campaign_id);

                            initiateAjaxRequest(obj1, (resp1) => {
                                resp1 = JSON.parse(resp1);
                                _this.text(_prev_txt);
                                if( resp1?.status == 'success' ){

                                }
                            });
                        }else{
                            _this.text(_prev_txt);
                        }
                    });
                }

            } catch (error) {
                console.log(error)
            }
        })

        $('.addMoreProductsBtn').on('click', function () {  
            const product_denotion = $('.product_denotion').data('denotion');
            const to_replace = 'Add '+product_denotion+' '+ ($('.ai_addProduct_box').length + 1);
            const add_product_html_clone = add_product_html;
            // add_product_html_clone.replaceAll('survey1', 'survey'+ $('.ai_addProduct_box').length )
            $(add_product_html_clone.replace('Add '+product_denotion+' 1', to_replace).replaceAll('survey1', 'survey'+ ($('.ai_addProduct_box').length+1) ) ).insertBefore('.productsFormContainerBottom');
            console.log($(add_product_html_clone))
            if( $('.ai_addProduct_box').length >= allow_pr_limit ){
                $('.addMoreProductsBtn').addClass('d-none')
            }
        })

        $(document).on('click', '.getWebsiteContent', function () {  
            const _this = $(this);
            let obj = new FormData();

            const website_url = $(this).siblings('input[name="website_url[]"]').val().trim();
            if( website_url.length <= 0 ){
                return showNotifications('error', 'Please provide website url');
            }

            obj.append('keey', $('.url_container').data('get-website-url') )
            obj.append('website_url', $(this).siblings('input[name="website_url[]"]').val() )

            if( process_running )
                return false;
            processStatus(true);
            showNotifications('success', 'Generating Product Details...', false);

            initiateAjaxRequest(obj, (resp) => {
                resp = JSON.parse(resp);
                processStatus(false)

                _this.closest('.ai_addProduct_box').find('textarea[name="generated_content[]"]').val(resp?.data);
                _this.closest('.ai_addProduct_box').find('.contentSection').removeClass('d-none');

            });

            
        })

        $('.regenerateQuestions').on('click', function () {
            const _this = $(this);
            const _prev_txt = _this.text();

            if( process_running )
                return false;
            _this.text('Re-Generating...');
            processStatus(true);
        
            let obj1 = new FormData();
            obj1.append('keey', $('.url_container').data('get-ai-questionnarie'));
            obj1.append('campaign_id', campaign_id);
            obj1.append('regenrating', true);

            initiateAjaxRequest(obj1, (resp1) => {
                processStatus(false)
                resp1 = JSON.parse(resp1);
                _this.text(_prev_txt);
            });
        })

        $('.saveQuestionnaire').on('click', function () {
            const answerIds = []; 
            const _this     = $(this);
            const _prev_txt = _this.text();

            for (let index = 0; index < 5; index++) {
                let getIndx = typeof $('.questionnaireAns:checked')[index] != 'undefined' ? 
                    parseInt($('.questionnaireAns:checked')[index].getAttribute('data-index')) 
                    : 0;
                    
                answerIds.push(getIndx);
            } 
            console.log(answerIds)
            // return false;

            if( process_running )
                return false;
            _this.text('Saving...');
            processStatus(true);
        
            let obj1 = new FormData();
            obj1.append('keey', $('.url_container').data('save-ai-questionnarie-answers'));
            obj1.append('campaign_id', campaign_id);
            obj1.append('answer_indexes', answerIds);

            initiateAjaxRequest(obj1, (resp1) => {
                resp1 = JSON.parse(resp1);
                _this.text(_prev_txt);
            });

        })

        $(document).on('click', '.selectAvatarSection .avatarSelect', function (e) {
            $('.selectAvatarSection .avatarSelect').removeClass('active');
            $(this).addClass('active');  
            $('input[name="avatar[selected_avatar]"]').val($(this).data('avatar'));
        })

        $(document).on('click', '.copyEmbedCode', function (e) {  
            if( $('#copyEmbedContainer').length ){
                copyText($('#copyEmbedContainer').text());
                showNotifications('success', 'Embed Code Copied!');
                $('#copyEmbedContainer').select();
            }else{
                if( $(this).data('campaign-status') == 'complete' ){
                    const this_camp_id = btoa($(this).data('camp-id'));
                    copyText(`<script src="${baseurl+'embed/'+this_camp_id}"></script>`);
                    showNotifications('success', 'Embed Code Copied!');
                }else{
                    showNotifications('error', 'Campaign is incomplete');
                }
            }
        })
        $(document).on('click', '.copyShareLink', function (e) {  
            if( $('#copyShareLinkContainer').length ){
                copyText($('#copyShareLinkContainer').val());
                showNotifications('success', 'Share Link Copied!');
                $('#copyShareLinkContainer').select();
            }else{
                if( $(this).data('campaign-status') == 'complete' ){
                    const this_camp_id = btoa($(this).data('camp-id'));
                    copyText(`${baseurl+'shared/'+this_camp_id}`);
                    showNotifications('success', 'Share Link Copied!');
                }else{
                    showNotifications('error', 'Campaign is incomplete');
                }
            }
            
        })

        $(document).on('click', '.aidSelectTheme > :not(.ai_card_top)', function (e) {
            const hash = window.location.hash;
            window.location.href = baseurl + 'campaigns/manage/' + campaign_id + '/step3?theme=' + $(this).closest('.aidSelectTheme').data('theme-id') + '&selected=true'+hash;
            // window.location.href = baseurl + 'campaigns/manage/' + campaign_id + '/step3?theme=' + $(this).closest('.aidSelectTheme').data('theme-id') + '&selected=true&single_page=' + $('.aidSelectPage.active').data('page-theme-id') + '&is_selected_page=true';
            /* $('.aidSelectTheme').removeClass('active');
            $(this).addClass('active');
            $('input[name="theme_id"]').val( $(this).data('theme-id') ); */
        })
        $(document).on('click', '.aidSelectPage > :not(.ai_card_top)', function (e) {
            const hash = window.location.hash;
            window.location.href = baseurl + 'campaigns/manage/' + campaign_id + '/step3?single_page=' + $(this).closest('.aidSelectPage').data('page-theme-id') + '&is_selected_page=true'+hash;
            // window.location.href = baseurl + 'campaigns/manage/' + campaign_id + '/step3?theme=' + $('.aidSelectTheme.active').data('theme-id') + '&selected=true&single_page=' + $(this).closest('.aidSelectPage').data('page-theme-id') + '&is_selected_page=true';
            /* $('.aidSelectTheme').removeClass('active');
            $(this).addClass('active');
            $('input[name="theme_id"]').val( $(this).data('theme-id') ); */
        })

        $(document).on('click', '.choose_widget_theme', function () {  
            $('#page_settings_section, .page_settings_elements').addClass('d-none');
            $('#widget_settings_section, .widget_settings_elements').removeClass('d-none');
        })
        $(document).on('click', '.choose_page_theme', function () {  
            $('#page_settings_section, .page_settings_elements').removeClass('d-none');
            $('#widget_settings_section, .widget_settings_elements').addClass('d-none');
        })

    });
    const removed_p_ids = [];
    
    $(document).on('click', '.removeProductSection', function () { 
        if( $('.ai_addProduct_box').length > 1 ){
            const this_p_id = $(this).closest('.ai_addProduct_box').find('input[name="product_id[]"]').val().trim();
            if( this_p_id.length ){
                removed_p_ids.push(this_p_id);
            }
            $(this).closest('.ai_addProduct_box').fadeOut("slow", function() {
                $(this).remove();
            });
            $('.addMoreProductsBtn').removeClass('d-none')

        } 
    })

    $(document).on('change','.choose_AR',function(){
        let responder = $(this).val();
        if( responder == 0 ){
            if( !arOnLoadEventTrigger )
                showNotifications('error', 'Please, choose a connected auto-responder.');
        }
        else if( responder == 1 ){
            if( !arOnLoadEventTrigger )
                showNotifications('error', 'Connect auto-responder from the Integrations page.');
        }
        else{
            if( !arOnLoadEventTrigger )
                showNotifications('success', 'Fetching list from '+ responder + '. Please, wait..');
            let obj = new FormData();
            obj.append('keey', $('.url_container').data('getlistfromar') )
            obj.append('showNotifications', !arOnLoadEventTrigger )
            obj.append('responder', responder)
            initiateAjaxRequest(obj, (resp) => {
                resp = JSON.parse(resp);
                if( resp.status == 'success' ){
                    setTimeout(() => {
                        $(resp.targetElement).val( $(resp.targetElement).data('selected') ).trigger('change')
                    }, 1000);
                }
            })
        }
    });

    $(document).on('change', '.selectPageBgType', function (e) {  
        if( $(this).val() == 'image' ){
            $('#pageBgImageSection, .pageBgImageSection').removeClass('d-none')
            $('#pageBgColorSection').addClass('d-none')
        }else if( $(this).val() == 'color' ){
            $('#pageBgColorSection').removeClass('d-none')
            $('#pageBgImageSection, .pageBgImageSection').addClass('d-none')
        }
    })

    let arOnLoadEventTrigger = 0;
    $(document).ready(function () {
        setTimeout(() => {
            arOnLoadEventTrigger = 1;
            $('.choose_AR').trigger('change');
        }, 1000);
    });

    $(document).on('keyup', '#visitor_search', function () {
        var table = $(".ai_datatable").DataTable();
        table.column(2).search($(this).val()).draw();
    })
    $(document).on('keyup', '#conversions_search', function () {
        var table = $(".ai_datatable").DataTable();
        table.column(3).search($(this).val()).draw();
    })
    $('#date_search').on('apply.daterangepicker', function () {
        var table = $(".ai_datatable").DataTable();
        const dateString = $(this).val();
        const dateObject = new Date(dateString.split("/").reverse().join("-"));

        const options = { month: "short", day: "numeric", year: "numeric" };
        const formattedDate = dateObject.toLocaleDateString("en-US", options);
        table.column(5).search(formattedDate).draw();
    })

    $('[name="opt_in_form[enabled]"]').on('click', function () {
        if( $(this).prop('checked') ){
            $('.optinFormSection').removeClass('d-none')
        }else{
            $('.optinFormSection').addClass('d-none')
        }
    })


    /* $(document).on('click', '[name="opt_in_form[enabled]"]', function () {
        if( $(this).prop('checked') )
            if( ! $('[name="opt_in_form[display_position]"]').prop('checked') ){
                $('[name="opt_in_form[display_position]"]').prop('checked', true)
            }
    }) */
    
})(jQuery);
