/*--------------------- Copyright (c) 2023 -----------------------
[Master Javascript]
Project: aisales 
Version: 1.0.0
-------------------------------------------------------------------*/
(function ($) {
	"use strict";
	var aisales_naviagtor = {
		initialised: false,
		version: 1.0,
		mobile: false,
		init: function () {
			if (!this.initialised) {
				this.initialised = true;
			} else {
				return;
			}
			this.loader();
		},
		/*-----------------------------------------------------
			Loader
		-----------------------------------------------------*/
		loader: function () {
			$(window).on('load', function () {
				$(".wb_loader").delay(100).fadeOut("slow");
				$(".wb_loaderInner").delay(200).fadeOut("slow");
			});
			$(window).on('load', function () {
				// $("body").css("overflow-x", "hidden");
			});
			$(document).on('keydown', '.ai_auth_Input', function (e) {
				if (e.which == 13) {
					e.preventDefault();
					$(this).closest('form').find('[data-action="submitMe"]').trigger('click');
				}
			});
		}

	};
	aisales_naviagtor.init();
})(jQuery);
 

function readURL(input) {
	if (input.files && input.files[0]) {
		var order = "";
		if ($(input).data("contenttype") === undefined) var contenttype = "img";
		else {
			var contenttype = $(input).data("contenttype");
			order = $(input).data("order");
		}

		var imgName = input.files[0].name;
		if ($(input).hasClass("sizevalidation")) {
			var imgSize = input.files[0].size;
			var maxSize = $(input).data("size") * 1000000;
			if (imgSize > parseInt(maxSize)) {
				$(input).addClass("error").focus();
				showNotifications(
					"error",
					"There is an upload limit. Please, try again."
				);
				return false;
			}
		}
		if (contenttype == "img") {
			var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
			var extErrorMessage =
				"Please, upload image with JPG, JPEG or PNG extension.";
		} else if (contenttype == "video") {
			var allowedExtensions = /(\.mp4)$/i;
			var extErrorMessage =
				"Please, upload video file with MP4 extension.";
		} else if (contenttype == "audio") {
			var allowedExtensions = /(\.mp3)$/i;
			var extErrorMessage =
				"Please, upload audio file with MP3 extension.";
		} else if (contenttype == "zip") {
			var allowedExtensions = /(\.zip)$/i;
			var extErrorMessage =
				"Please, upload downloadable zip file with ZIP extension.";
		}

		if (!allowedExtensions.exec(input.files[0].name)) {
			$(input).addClass("error").focus();
			showNotifications("error", extErrorMessage);
			return false;
		}

		var reader = new FileReader();
		reader.onload = function (e) {
			let name = input.getAttribute("name");
			if (contenttype == "img") {
				$("#" + name + "_img").attr("src", e.target.result);
				if ($("#display_" + name).length > 0)
					$("#display_" + name).attr("src", e.target.result);
				if ($("[id='display_"+name+"']").length > 0)
					$("[id='display_"+name+"']").attr("src", e.target.result);
				if ($("[id='display_hide_"+name+"']").length > 0)
					$("[id='display_hide_"+name+"']").addClass("d-none");
			} else {
				let randomNum = Math.floor(Math.random() * 1000000 + 1);
				let ext =
					contenttype == "video"
						? ".mp4"
						: contenttype == "audio"
							? ".mp3"
							: ".zip";
				$("." + contenttype + "Progress_" + order).removeClass(
					"d-none"
				);
				ProcessUpload(
					input.files[0],
					"user_data/" + contenttype + randomNum + ext,
					contenttype,
					order
				)
					.then(function (data) {
						$(
							'input[name="' +
							contenttype +
							"Content_s3_" +
							order +
							'"]'
						).val(data.Location);
						$("." + contenttype + "Progress_" + order).addClass("d-none");
						$('label[for="' + contenttype + 'Content_' + order + '"]').children(".mo_file_btn").addClass("uploadDone");
						$('label[for="' + contenttype + 'Content_' + order + '"]').children(".mo_file_btn").text("Uploaded");
						showNotifications("success", "Uploaded Successfully.");
					})
					.catch(function (err) {
						setTimeout(() => {
							showNotifications("error", err);
						}, 500);
					});
				$("#showname_" + name).text(imgName);
			}
		};
		reader.readAsDataURL(input.files[0]);
	}
}

function copyTextOld(text) {
	// Create a temporary textarea element
	const textarea = document.createElement("textarea");
	textarea.value = text;
	
	// Prevent it from being visible and affecting layout
	textarea.style.position = "absolute";
	textarea.style.left = "-9999px";
	
	// Append it to the body
	document.body.appendChild(textarea);
	
	// Select the text
	textarea.select();
	textarea.setSelectionRange(0, text.length); // For mobile devices
	
	// Copy the text
	try {
	  document.execCommand("copy");
	  console.log("Text copied to clipboard!");
	} catch (err) {
	  console.error("Failed to copy text: ", err);
	}
	
	// Remove the textarea from the document
	document.body.removeChild(textarea);
}

async function copyText(text) {
	try {
	  // Use the Clipboard API to copy text
	  await navigator.clipboard.writeText(text);
	  console.log("Text copied to clipboard!");
	} catch (err) {
	  console.error("Failed to copy text: ", err);
	}
}

$(document).on('click', '.downloadStoreZip', function () {  
	location.href = atob($(this).data('src'));
})

var reservedDomains = [
	// Tech Giants
	"google.com", "facebook.com", "twitter.com", "instagram.com", "linkedin.com", "youtube.com",
	"microsoft.com", "apple.com", "amazon.com", "github.com", "gitlab.com",
	
	// Popular email providers
	"gmail.com", "yahoo.com", "outlook.com", "hotmail.com", "icloud.com", "protonmail.com",
	
	// Media & Streaming
	"netflix.com", "spotify.com", "hulu.com", "twitch.tv", "disneyplus.com", "bbc.com",
	
	// E-commerce
	"ebay.com", "alibaba.com", "etsy.com", "flipkart.com", "walmart.com",
	
	// Social / Messaging
	"whatsapp.com", "snapchat.com", "telegram.org", "wechat.com", "discord.com",
	
	// Government & Organizations
	"gov", "gov.uk", "un.org", "nasa.gov", "whitehouse.gov", "who.int",
	
	// Reserved / popular domains
	"example.com", "test.com", "localhost", "domain.com", "web.com"
];

$(document).on("click", '[data-action="submitMe"]', (e) => {
	e.preventDefault();
	let _this = $(e.target);
	let btntxt = _this.html();

	if($("input[name='domain']").length > 0){
		var domain = $("input[name='domain']").val().trim().toLowerCase();

		// Regex for domain validation (subdomains allowed, modern TLDs)
		var domainPattern = /^(?!-)(?:[a-zA-Z0-9-]{1,63}\.)+[a-zA-Z]{2,}$/;

		if(!domainPattern.test(domain)){
			showNotifications("error", "Invalid domain format! Example: mydomain.com");
			return;
		}

		// Check if the domain is reserved
		if(reservedDomains.includes(domain)){
			showNotifications("error", "This domain is reserved / not allowed.");
			return;
		}
	}

	_this
		.html('<span class="sc_wait_pro">Processing...</span>')
		.prop("disabled", true);
		
	if($('#select_domain_id').length){
		var selectField = $('#select_domain_id');
		if (selectField.is(':disabled')) {
			selectField.prop('disabled', false);
		}
	}

	let myForm = $("#" + _this.data("form"));
	if (myForm.find('textarea.ckeditor').length) 				// if we schedule or send email template variables are replaced
		$('textarea.ckeditor').val(myEditor.getData())
	checkValidation(myForm)
		.then(() => {
			let dataForm = document.getElementById(myForm.attr("id"));
			var obj = new FormData(dataForm);
			obj.append("keey", myForm.data("posturl"));
			myForm.data('fileurl') != undefined ? obj.append("kemy", myForm.data("fileurl")) : '';
			initiateAjaxRequest(obj, (resp) => {
				setTimeout(() => {
					_this.html(btntxt).prop("disabled", false);
				}, 3000);
			});
			return false;
		})
		.catch((message) => {
			_this.html(btntxt).prop("disabled", false);
			showNotifications("error", message);
		});
});

function checkValidation(form) {
	return new Promise((resolve, reject) => {
		$(".require").removeClass("error");
		form.find("input , textarea , select").each(function () {
			let _this = $(this);
			if (_this.hasClass("require") && $.trim(_this.val()) == "") {
				_this.addClass("error").focus();
				reject(
					_this.data("error")
						? _this.data("error")
						: "You have missed out some required fields"
				);
				return false;
			}
			if (_this.hasClass("numeric") && isNaN($.trim(_this.val()))) {
				_this.addClass("error").focus();
				reject(
					_this.data("error")
						? _this.data("error")
						: "Please, enter numeric value only."
				);
				return false;
			}
			if (_this.hasClass("notzero") && _this.val() == 0) {
				_this.addClass("error").focus();
				reject(
					_this.data("error")
						? _this.data("error")
						: "Please, enter value other than zero."
				);
				return false;
			}
			if (_this.hasClass("not_Same")) {
				if ($(_this.data('field1')).val() == $(_this.data('field2')).val()) {
					showNotifications('error', _this.data('error'))
					reject(
						_this.data("error")
							? _this.data("error")
							: "Fields cannot be same"
					);
					return false;
				}
			}
			if (_this.hasClass("is_minimum")) {
				if (_this.data('min_value') > _this.val()) {
					showNotifications('error', _this.data('error'))
					reject(
						_this.data("error")
							? _this.data("error")
							: "Fields cannot be same"
					);
					return false;
				}
			}
			if (_this.hasClass("m_length")) {
				if (_this.data('max_l') < _this.val().split(' ').length) {
					showNotifications('error', 'The name cannot be more than ' + _this.data('max_l') + ' words')
					reject(
						'The field '+ _this.attr('placeholder') +' cannot be more than ' + _this.data('max_l') + ' words'
					);
					return false;
				}
			}
			if (_this.hasClass("validate_password")) {
				let checkPass = checkPassword(_this.val());
				if (!checkPass.status) {
					showNotifications('error', checkPass.msg)
					reject(
						checkPass.msg
					);
					return false;
				}
			}
			if (_this.hasClass("replace_dynamic_variables")) {  // replace dynamic variables of subject
				_this.val(replaceDynamicVariables(_this.val()));
			}
			if (_this.hasClass("removeEmptyFields")) {  // remove this class containing empty file fields
				removeEmptyFields();
			}
			if (_this.hasClass("valid") && $.trim(_this.val()) != "") {
				//let email = /^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/;
				let email = /^([\w-]+(?:\.[\w-]+)*)(\+[\w-]+)?@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/;

				let url =
					/(http|https):\/\/[\w-]+(\.[\w-]+)+([\w.,@?^=%&amp;:\/~+#-]*[\w@?^=%&amp;\/~+#-])?/;
				let subdomain = /^[a-zA-Z0-9][a-zA-Z0-9.-]+[a-zA-Z0-9]$/;
				let valid = _this.attr("data-valid");
				if (valid !== undefined) {
					if (!eval(valid).test(_this.val().trim())) {
						_this.addClass("error").focus();
						reject(
							_this.data("error")
								? _this.data("error")
								: "Please enter a valid " + valid
						);
						return false;
					}
				}
			}
		});
		resolve();
	});
}


function checkPassword(password) {
	let status = true;
	let msg = ''
	if (password.length < 9) {
	  msg = "Password should be at least 9 characters long."; status = false;
	}
  
	// Regular expressions to check for alphanumeric characters
	const letterRegex = /[a-zA-Z]/;
	const numberRegex = /[0-9]/;
  
	if (!letterRegex.test(password) || !numberRegex.test(password)) {
	  msg = "Password should contain both letters and numbers."; status = false;
	}
  
	return {'status' : status, 'msg' : msg};
}

function handleAjaxResponse(response) {
    let jsonResponse;

    // Check if the response is an object (i.e., JSON)
    if (typeof response === 'object') {
        jsonResponse = response;
    } else {
        // Attempt to parse the response as JSON
        try {
            jsonResponse = JSON.parse(response);
        } catch (e) {
            console.error("Response is not valid JSON:", e);
            return null; // Return null or handle error as necessary
        }
    }

    return jsonResponse;
}
  
function initiateAjaxRequest(obj, cb = null) {
	obj.append("csrf_aisales", $('[name="csrf_aisales"]').val())
	$.ajax({
		url: baseurl + "authenticate/postreceiver",
		type: "POST",
		data: obj,
		contentType: false,
		cache: false,
		processData: false,
		headers: {'X-CSRF-TOKEN': $('[name="csrf_aisales"]').val()},
		success: function (resp) {
			handleResponse(resp);
			if (cb) {
				cb(resp);
			}
		}
	});
}
function handleResponse(resp) {
	let response = handleAjaxResponse(resp);
	if (response.message){
		if( response?.response_msg ){
			showNotifications(response.status, response.message, true, 9000);
		}else{
			showNotifications(response.status, response.message);
		}
	}

	if(response.alert)
		$(response.alertContainer).html(response.alert);

	if (response.html)
		$(response.targetElement).html(response.html);
	else if (response.singlevalue)
		$(response.targetElement).val(response.singlevalue);
	else if (response.bottext)
		showBotAnswers(response.bottext)
	else if (response.datatable) {
		var $lmTable = $(response.datatable).dataTable({ bRetrieve: true });
		$lmTable.fnDraw();
		if (response.redirect == "update_counts") resetCampaignCounts();
		$('.modal').modal('hide');
	}
	else if (response.form) {
		let formDataArray = JSON.parse(response.formData);
		$(response.form).find("input , textarea , select").each(function () {
			let _this = $(this);
			if (_this.prop("nodeName") == "SELECT")
				_this
					.val(formDataArray[_this.attr("name")])
					.trigger("change");
			else {
				if (_this.prop("type") == "radio")
					_this.val(formDataArray[_this.attr("name")]);
				else _this.val(formDataArray[_this.attr("name")]);
			}
		});
		if (response.openModal)
			$(response.openModal).modal('show');

	} else if (response.resetCheckbox) {
		$(response.resetCheckbox).prop("checked", false);
		if (response.redirect == "close") $(".modal").modal("hide");
	} else {
		setTimeout(function () {
			processStatus(false);
			if (response.redirect == "reload"){location.reload(); $(".modal").modal("hide"); } 
			else if (response.redirect == "close") $(".modal").modal("hide");
			else if (response.redirect == "update_counts") resetCampaignCounts();
			else if (response.redirect.charAt(0) == "/") {
				window.location.href = baseurl + response.redirect.substring(1);
				if (response.redirect.search("#") > 0) location.reload();
			}
		}, 1500);
	}
}

function resetCampaignCounts(){
	$('.modal').modal('hide');
	if( $('.wb_datatable_ajax').length ){
		$.ajax({
			type: "POST",
			url: baseurl+'ajax/getCampaignCountsData',
			data: {"csrf_aisales": $('[name="csrf_aisales"]').val(), 'post_unique_key' : '', 'campId' : campId} ,
			success: function (response) {
				resp = JSON.parse(response); 
				if(resp.status == 'success'){
					if( $('.camp_count_tabs li:nth-child(1)').length )	$(".camp_count_tabs li").eq(1).find('span').text(`${resp.data.count_contacted}`);
					if( $('.camp_count_tabs li:nth-child(2)').length )	$(".camp_count_tabs li").eq(2).find('span').text(`${resp.data.count_conversations}`);
					if( $('.camp_count_tabs li:nth-child(3)').length )	$(".camp_count_tabs li").eq(3).find('span').text(`${resp.data.count_scheduled}`);
					if( $('.camp_count_tabs li:nth-child(4)').length )	$(".camp_count_tabs li").eq(4).find('span').text(`${resp.data.count_sequence}`);
					if( $('.camp_count_tabs li:nth-child(5)').length )	$(".camp_count_tabs li").eq(5).find('span').text(`${resp.data.count_bounced}`);
					if( $('.camp_count_tabs li:nth-child(6)').length )	$(".camp_count_tabs li").eq(6).find('span').text(`${resp.data.count_blacklist}`);
				}
			}
		});
	}else{
		window.location.reload();
	}
}

let getting_errors = 0;

function showNotifications(type, message, hide_timout = true, timeoutseconds = 3000) {
	if( message == 'The action you requested is not allowed.' )
		location.reload();

	if( type == 'error' ){
		getting_errors ++;
	}

	$(".ai_toster_wrap").attr("id", type + "_msg");
	$(".ai_toster_wrap").addClass(type);
	message = "<p>" + message + "</p>";
	let spanText = type == "success" ? "<span>Success!</span>" : "<span>Error!</span>";
	$(".ai_toster_wrap").find("img").attr("src", baseurl + "assets/images/toster_" + type + ".svg");
	$(".ai_toster_msg").after().html(spanText + message);
	$(".ai_toster_wrap").addClass("open");
	if( hide_timout ){
		setTimeout(function () {
			$(".ai_toster_wrap").removeClass("open");
			$(".ai_toster_wrap").removeClass(type);
			getting_errors = 0;
		}, timeoutseconds);
	}
	setTimeout(function () {
		getting_errors = 0;
	}, 3000);
}

function saveProfile() {
	let u_name = $.trim($("#u_name").val());
	let pwd = $("#pwd").val();
	let re_pwd = $("#re_pwd").val();
	let check = 0;
	if (u_name != "") {
		if (pwd != "") {
			if (pwd != re_pwd)
				showNotifications(
					"error",
					"Both password fields should match."
				);
			else check = 1;
		} else check = 1;

		if (check == 1) {
			$.ajax({
				url: baseurl + "home/profile",
				type: "POST",
				data: { u_name: u_name, pwd: $("#pwd").val() },
				success: function (e) {
					if (e == 1)
						showNotifications(
							"success",
							"Profile updated successfully."
						);
					else
						showNotifications(
							"error",
							"Something went wrong. Please, refresh the page and try again."
						);

					setTimeout(function () {
						location.reload();
					}, 3000);
				},
			});
		}
	} else showNotifications("error", "Please enter the name.");
}

function confirm_popup_function(text, subtext, functions, btntxt = 'Yes', conf_cancel_btn = 'Cancel') {
	$('#conf_title').text(text);
	$('#conf_text').text(subtext);
	let del_img = subtext.includes("Note that this action can’t be undone");
	let conf_svg = '';

	if( del_img ){
		$('.wp_modal_deleteIcon').removeClass('d-none'); conf_svg = 'delete_modal';
	}
	else if(subtext.includes('Activated CRM')){
		$('.wp_modal_deleteIcon').removeClass('d-none'); conf_svg = 'crm_img';
	}
	else if(subtext.includes('add to Blacklist')){
		$('.wp_modal_deleteIcon').removeClass('d-none'); conf_svg = 'blacklist_img';
	}
	else{
		conf_svg = 'undefined'
		$('.wp_modal_deleteIcon').removeClass('d-none')
		// $('.wp_modal_deleteIcon').addClass('d-none')
	}
	$('.wp_modal_deleteIcon img').attr('src', baseurl + 'assets/images/svg/'+conf_svg+'.svg')
	
	$('#conf_btn').show().attr('onclick', functions).text(btntxt);
	$('#conf_cancel_btn').text(conf_cancel_btn);
	$('#confirm_modal').modal('show');
}

$(document).on('click', '#conf_btn', function(e){
	$(this).text('Processing...').attr('onclick', '')
})

function remove_it(keey, id, metadata = '') {
	let formData = new FormData();
	formData.append('uniq_id', id);
	formData.append('keey', keey);
	if (metadata != '')
		formData.append('meta_data', metadata)
	initiateAjaxRequest(formData, (resp) => {
		resp = JSON.parse(resp);
		if(resp.status == "success"){
			if( metadata == 'removeTestimonialImg' ){
				$('[data-id="'+id+'"]').parent().remove()
				$('#confirm_modal').modal('hide');
			}
		}else{
			$('#confirm_modal').modal('hide');
		}
	});
}

function change_modal_title_action(titleclass, actionclass, titletext, actiontext) {
	$(titleclass).text(titletext);
	$(actionclass).html(actiontext);
}

/* $(document).ready(function () {
	let active_class = $('body').attr('data-page');
	$('.ai_' + active_class).addClass('active')
}); */

function validateImage(input, maxWidth, maxHeight) {
	if (input.files && input.files[0]) {
		var reader = new FileReader();
		reader.onload = function (e) {
			var image = new Image();
			image.onload = function () {
				// check image dimensions
				if (image.width > maxWidth || image.height > maxHeight) {
					$(input).val('');
					showNotifications("error", "Image dimensions should be within " + maxWidth + " x " + maxHeight);
					return;
				}
				//   showNotifications("error","Image is valid");
				readURL(input)
			};
			image.onerror = function () {
			    $(input).val('');
				showNotifications("error", "Image is invalid");
			};
			image.src = e.target.result;			
		};
		reader.readAsDataURL(input.files[0]);
	}
}

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) { 
            $(input).parent().find('img').attr("src",e.target.result);
        };
        reader.readAsDataURL(input.files[0]); 
    }
}



function validURL_old(url) {
    const pattern = /^(https?:\/\/)?(www\.)?([a-zA-Z0-9-]+)(\.[a-zA-Z]{2,})(\/\S*)?$/;
    return pattern.test(url);
}

function validURL(string) {
	let url;
	
	try {
	  url = new URL(string);
	} catch (_) {
	  return false;  
	}
  
	return url.protocol === "http:" || url.protocol === "https:";
}

$(document).on('click', '.wb_select-all', function (e) { 
	var oTable = $('.wb_datatable').DataTable();
	
	if ($(this).prop('checked')) {
		$('.chkLeads').removeClass('d-none');
		oTable.$("input[type='checkbox']").attr('checked', $(this.checked));
		$($(this).data('checkfields')).prop('checked', true)
	}
	else {
		oTable.$("input[type='checkbox']").attr('checked', false);
		$('.chkLeads').addClass('d-none');
		$($(this).data('checkfields')).prop('checked', false)
	}
})


$(document).on('click', '.wbd_row_select', function (e) {
	if ($(this).prop('checked')) {
		$('.chkLeads').removeClass('d-none');
	}
	else {
		if ($('.wb_select-all').prop('checked'))
			$('.chkLeads').removeClass('d-none');
		else
			$('.chkLeads').removeClass('d-none');
	}
	let checked = 0;
	$('.wbd_row_select').each(function (i, obj) {
		if ($(this).prop('checked'))
			checked++;
	});
	if (checked == 0) {
		$('.chkLeads').addClass('d-none');
	}
})

// search for all tables containing class .ai_search_table
$(document).on('keyup', '.ai_search_table', function () {
	var table = $(".ai_datatable").DataTable();
	table.search($(this).val()).draw();
})

function isEmpty( el ){
	return !$.trim(el.html())
}

function guidGenerator() {
    var S4 = function() {
       return (((1+Math.random())*0x10000)|0).toString(16).substring(1);
    };
    return (S4()+S4()+"-"+S4()+"-"+S4()+"-"+S4()+"-"+S4()+S4()+S4());
}

function convert(str, time = ' 00:00:00') {
	var date = new Date(str),
	  mnth = ("0" + (date.getMonth() + 1)).slice(-2),
	  day = ("0" + date.getDate()).slice(-2);
	return [date.getFullYear(), mnth, day].join("-") + time;
  }


  $(document).keydown(function(event) { 
	if (event.keyCode == 27) { 
	    $('[data-bs-toggle="tooltip"]').tooltip('hide');
	  $('.modal').modal('hide');
	}
  });
  let process_running = 0;
  function processStatus( status, redirect = '' ){
		if( status == true ){ // stop api propogation
			process_running ++;
			// $(".wb_loader2 ").removeClass('d-none');
		}else{
			if( redirect != '' ){
				setTimeout(() => { process_running = 0 }, 3000)
			}else{
				process_running = 0;
			}
			// $(".wb_loader2").delay(100).addClass('d-none');
		}
	}

$(document).on('click', '#generateRandomPass', function () {
	let password = generateRandomPassword();
	$('.random_password').val(password);
});

function generateRandomPassword() {
	const length = 12; // Adjust the password length here
	const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+<>?";
	let password = "";
	for (let i = 0; i < length; i++) {
		const randomIndex = Math.floor(Math.random() * charset.length);
		password += charset[randomIndex];
	}
	return password;
}

$(document).on('click', '.copy_text', function () {
	let c_text = $(this).attr('data-copy-text');
	copyText(c_text);
	showNotifications("success", "Copied successfully.");
});

$('.modal').on('hidden.bs.modal', function () { // reset modal after close
	let _this = $(this);
	$('#exampleModalLabel02').text($('#exampleModalLabel02').attr('data-title'));
	let form =_this.find('form');
	form.find("input[type=hidden]").val(0);
	if(form.length) form[0].reset();
	$('[name="domain"]').attr('readonly', false);
	$('[name="domain_id"]').val($('[name="domain_id"] option:first').val()).trigger('change').prop('disabled', false);
	$('[name="name"]').attr('readonly', false);
	let title = _this.find('.modal-title').attr('data-title');
	_this.find('.modal-title').text(title);
	_this.find('.modal-conf-btn').text('Create');
})