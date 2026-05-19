$(document).ready(function () {

    $(document).on("click", ".editDomainBtn", function () {

        let domainId = $(this).attr('data-domain-id');
        if (domainId) {
            let formData = new FormData()
            formData.append('keey', $(this).attr('data-posturl'));
            formData.append('domain_id', domainId);
            initiateAjaxRequest(formData, (resp) => {
                resp = JSON.parse(resp);
                if (resp.status == "success") {
                    change_modal_title_action('#createDomain_modal .modal-title', '#createDomain_modal .modal-conf-btn', 'Update Domain', 'Update');
                    let data = resp.data;
                    $('[name="domain_id"]').val(data.id);
                    $('[name="domain"]').val(data.domain).attr('readonly', true);
                    $('[name="description"]').val(data.description);
                    $('[name="mailboxes"]').val(data.mailboxes);
                    $('[name="maxquota"]').val(data.maxquota);
                    $('#createDomain_modal').modal('show');
                }
            });
        }
    });

    $(document).on("click", ".editMailboxBtn", function () {

        let mailboxId = $(this).attr('data-mailbox-id');
        if (mailboxId) {
            let formData = new FormData()
            formData.append('keey', $(this).attr('data-posturl'));
            formData.append('mailbox_id', mailboxId);
            initiateAjaxRequest(formData, (resp) => {
                resp = JSON.parse(resp);
                if (resp.status == "success") {
                    change_modal_title_action('#createEmail_modal .modal-title', '#createEmail_modal .modal-conf-btn', 'Update Email', 'Update');
                    let data = resp.data;
                    $('[name="mailbox_id"]').val(data.id);
                    $('[name="domain_id"]').val(data.domain_id).trigger('change').prop('disabled', true);
                    $('[name="name"]').val(data.name).attr('readonly',true);
                    $('[name="maxquota"]').val(data.maxquota);
                    $('[name="password"]').removeClass('require');
                    $('[name="password2"]').removeClass('require');
                    $('#createEmail_modal').modal('show');
                }
            });
        }

    });


    $(document).on("click", ".deleteDomainBtn", function () {
        let func = `remove_it(\'${$(this).attr('data-posturl')}\', \'${$(this).attr('data-domain-id')}\')`;
        confirm_popup_function('Delete', 'You\'re about to delete the data. Are you sure you want to proceed?', func, 'Yes, Delete!', 'No, Keep it')
    });

    $(document).on("click", ".deleteMailbox", function () {
        let func = `remove_it(\'${$(this).attr('data-posturl')}\', \'${$(this).attr('data-mailbox-id')}\')`;
        confirm_popup_function('Delete', 'You\'re about to delete the data. Are you sure you want to proceed?', func, 'Yes, Delete!', 'No, Keep it')
    });

    $(document).on("click", ".domainVerifyBtn", function () {
        let domain = $(this).attr('data-domain-name');
        if (domain) {
            let formData = new FormData()
            formData.append('keey', $(this).attr('data-posturl'));
            formData.append('domain', domain);
            initiateAjaxRequest(formData, (resp) => {
                resp = JSON.parse(resp);
                if (resp.status == "success") {
                    let tbody = '';

                    resp.data.forEach(record => {
                        tbody += `<tr>
                                    <td>${record.Domain}</td>
                                    <td>${record["Record Type"]}</td>
                                    <td>${record.Target} ${ record.Target ? `<span class="pl_3 d-inline-block pointer copy_text" data-copy-text="${record.Target}"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="18" height="18" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M271 512H80c-44.113 0-80-35.887-80-80V161c0-44.113 35.887-80 80-80h191c44.113 0 80 35.887 80 80v271c0 44.113-35.887 80-80 80zM80 121c-22.055 0-40 17.945-40 40v271c0 22.055 17.945 40 40 40h191c22.055 0 40-17.945 40-40V161c0-22.055-17.945-40-40-40zm351 261V80c0-44.113-35.887-80-80-80H129c-11.047 0-20 8.953-20 20s8.953 20 20 20h222c22.055 0 40 17.945 40 40v302c0 11.047 8.953 20 20 20s20-8.953 20-20zm0 0" fill="#65c9ff" opacity="1" data-original="#000000" class=""/></g></svg></span>` : ``}
                                    </td>
                                    <td>${record.verify ? `<svg  width="20" height="20" x="0" y="0" viewBox="0 0 512 512" ><g><linearGradient id="a" x1="394.91" x2="181.88" y1="448.88" y2="235.85" gradientTransform="matrix(0 -1 -1 0 598.36 478.25)" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#62e8a2"></stop><stop offset="1" stop-color="#13ce63"></stop></linearGradient><path fill="url(#a)" d="M512 123.2c0 15.1-6 29.7-16.7 40.4L229.8 429.1c-22.3 22.3-58.5 22.3-80.8 0L16.7 296.9c-21.7-22.9-20.8-59 2.1-80.7 22.1-21 56.7-20.9 78.7 0l91.9 91.9L414.5 82.9c22.3-22.3 58.5-22.3 80.8 0C506 93.6 512 108.1 512 123.2z" opacity="1" data-original="url(#a)" class=""></path></g></svg>`
                                :
                                `<svg width="20" height="20" viewBox="0 0 365.717 365"><g><g fill="#f44336"><path d="M356.34 296.348 69.727 9.734c-12.5-12.5-32.766-12.5-45.247 0L9.375 24.816c-12.5 12.504-12.5 32.77 0 45.25L295.988 356.68c12.504 12.5 32.77 12.5 45.25 0l15.082-15.082c12.524-12.48 12.524-32.75.02-45.25zm0 0" fill="#f44336" opacity="1" data-original="#f44336" class=""></path><path d="M295.988 9.734 9.375 296.348c-12.5 12.5-12.5 32.77 0 45.25l15.082 15.082c12.504 12.5 32.77 12.5 45.25 0L356.34 70.086c12.504-12.5 12.504-32.766 0-45.246L341.258 9.758c-12.5-12.524-32.766-12.524-45.27-.024zm0 0" fill="#f44336" opacity="1" data-original="#f44336" ></path></g></g></svg>`}</td>
                                </tr>`;
                    });
                    $('#dns_tbody').html(tbody);
                    $('#dns_records_modal').modal('show');
                } else {
                    console.log(resp);
                }
            });
        }
    });


    $(document).on("change", "#select_domain_id", function () {
        // Get the selected option
        let selectedOption = $(this).find(":selected");
        // Retrieve the data attribute
        let dataInfo = selectedOption.attr("data-domain-name");
        $('#email_address_domain').text("@"+dataInfo);
    });

    // Event listener for modal open
    $(document).on("click", '[data-bs-target="#createEmail_modal"]', function () {
        // Set the first value of the select list
        $("#select_domain_id").val($("#select_domain_id option:first").val());

        // Optionally, you can trigger a change event if needed
        $("#select_domain_id").change();
    });


});