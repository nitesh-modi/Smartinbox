<div class="ai_auth_wrap">
      <div class="ai_auth_inner">
        <div class="ai_auth_right">
          <div class="ai_auth_rInner">
            <a href="#" class="ai_auth_logo">
              <img src="<?= base_url() ?>assets/images/auth/logo.png" class="img-fluid" alt="image">
            </a>
            <div class="ai_auth_heading">
              <h1 class="ai_auth_h_text">Sign in to your account</h1>
            </div>
            <p class="ai_auth_sheading">Enter your details below to continue</p>
            <div class="ai_authFiledBox">
                <form id="loginForm" data-posturl="<?= encryptPostUrl('authenticate/verifylogin') ?>">
                  <div class="ai_authInput_wrap mb_30">
                    <div class="ai_authInput_field position-relative">
                      <span class="ai_authInput_svg">
                       <svg width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <path d="M4.24251 14.8939H15.9092C16.793 14.8931 17.6403 14.5416 18.2652 13.9166C18.8902 13.2917 19.2416 12.4444 19.2425 11.5606V4.0606C19.2416 3.17682 18.8902 2.32948 18.2652 1.70455C17.6403 1.07962 16.793 0.728148 15.9092 0.727265L4.24251 0.727264C3.35873 0.728147 2.5114 1.07962 1.88647 1.70455C1.26154 2.32948 0.910063 3.17681 0.90918 4.0606L0.90918 11.5606C0.910062 12.4444 1.26154 13.2917 1.88647 13.9166C2.5114 14.5416 3.35873 14.8931 4.24251 14.8939ZM15.9092 2.39393C16.3511 2.39437 16.7747 2.57011 17.0872 2.88258C17.3997 3.19504 17.5754 3.61871 17.5758 4.0606L17.5758 11.5606C17.5754 12.0025 17.3997 12.4262 17.0872 12.7386C16.7747 13.0511 16.3511 13.2268 15.9092 13.2273L4.24251 13.2273C3.80062 13.2268 3.37695 13.0511 3.06449 12.7386C2.75202 12.4262 2.57629 12.0025 2.57585 11.5606L2.57585 4.0606C2.57629 3.61871 2.75202 3.19504 3.06449 2.88257C3.37695 2.57011 3.80062 2.39437 4.24251 2.39393L15.9092 2.39393Z" fill="#677790"/>
                         <path d="M10.0001 9.195C10.927 9.19508 11.8274 8.88567 12.5584 8.31583L18.0117 4.075C18.1863 3.9393 18.2999 3.73979 18.3274 3.52038C18.341 3.41173 18.3331 3.30147 18.3041 3.19588C18.2751 3.0903 18.2256 2.99145 18.1584 2.905C18.0912 2.81855 18.0076 2.74617 17.9125 2.69202C17.8173 2.63786 17.7124 2.60297 17.6038 2.58935C17.3844 2.56185 17.163 2.62263 16.9884 2.75833L11.5351 7C11.0965 7.34207 10.5563 7.52785 10.0001 7.52785C9.44388 7.52785 8.90363 7.34207 8.46507 7L3.01174 2.75833C2.83714 2.62263 2.61578 2.56185 2.39636 2.58935C2.17694 2.61686 1.97744 2.7304 1.84174 2.905C1.70603 3.0796 1.64525 3.30096 1.67276 3.52037C1.70026 3.73979 1.8138 3.9393 1.9884 4.075L7.44174 8.31667C8.17309 8.88573 9.0734 9.19537 10.0001 9.195Z" fill="#677790"/>
                         </svg>
                      </span>
                      <input type="email" data-valid="email" name="em" class="ai_auth_Input white_bg require valid" value="<?= (isset($_COOKIE['uem']) ? $_COOKIE['uem'] : '') ?>" data-error="Please enter email" placeholder="Enter Email Here">
                    </div>
                  </div>
                  <div class="ai_authInput_wrap mb_20">
                      <div class="ai_authInput_field position-relative">
                        <span class="ai_authInput_svg">
                          <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.1667 19.1666H3.83333C2.94955 19.1658 2.10222 18.8143 1.47729 18.1894C0.852355 17.5644 0.500882 16.7171 0.5 15.8333V10.8333C0.500882 9.94953 0.852355 9.1022 1.47729 8.47727C2.10222 7.85234 2.94955 7.50086 3.83333 7.49998H12.1667C13.0505 7.50086 13.8978 7.85234 14.5227 8.47727C15.1476 9.1022 15.4991 9.94953 15.5 10.8333V15.8333C15.4991 16.7171 15.1476 17.5644 14.5227 18.1894C13.8978 18.8143 13.0505 19.1658 12.1667 19.1666ZM3.83333 9.16665C3.39144 9.16709 2.96777 9.34282 2.65531 9.65529C2.34284 9.96775 2.16711 10.3914 2.16667 10.8333V15.8333C2.16711 16.2752 2.34284 16.6989 2.65531 17.0113C2.96777 17.3238 3.39144 17.4995 3.83333 17.5H12.1667C12.6086 17.4995 13.0322 17.3238 13.3447 17.0113C13.6572 16.6989 13.8329 16.2752 13.8333 15.8333V10.8333C13.8329 10.3914 13.6572 9.96775 13.3447 9.65529C13.0322 9.34282 12.6086 9.16709 12.1667 9.16665H3.83333Z" fill="#677790"/>
                            <path d="M11.75 9.16665H4.25C4.02899 9.16665 3.81702 9.07885 3.66074 8.92257C3.50446 8.76629 3.41667 8.55433 3.41667 8.33331V5.41665C3.41667 4.20107 3.89955 3.03528 4.75909 2.17574C5.61864 1.3162 6.78442 0.833313 8 0.833313C9.21558 0.833313 10.3814 1.3162 11.2409 2.17574C12.1004 3.03528 12.5833 4.20107 12.5833 5.41665V8.33331C12.5833 8.55433 12.4955 8.76629 12.3393 8.92257C12.183 9.07885 11.971 9.16665 11.75 9.16665ZM5.08333 7.49998H10.9167V5.41665C10.9167 4.6431 10.6094 3.90123 10.0624 3.35425C9.51541 2.80727 8.77355 2.49998 8 2.49998C7.22645 2.49998 6.48459 2.80727 5.93761 3.35425C5.39062 3.90123 5.08333 4.6431 5.08333 5.41665V7.49998Z" fill="#677790"/>
                            <path d="M8 13.75C8.69036 13.75 9.25 13.1903 9.25 12.5C9.25 11.8096 8.69036 11.25 8 11.25C7.30964 11.25 6.75 11.8096 6.75 12.5C6.75 13.1903 7.30964 13.75 8 13.75Z" fill="#677790"/>
                          </svg>
                        </span>
                        <input type="password" class="ai_auth_Input white_bg require" data-error="Please enter password" value="<?= (isset($_COOKIE['upwd']) ? $_COOKIE['upwd'] : '') ?>" name="pwd" placeholder="Enter Password Here">
                      </div>
                  </div>
                  <div class="ai_authKeepForgt">
                      <div class="ai_checkbox ai_cb_short green">
                          <input type="checkbox" name="rememberme" id="remember" class="ai_checkboxInput">
                          <label for="remember" class="ai_checkboxLabel fw500">Remember me </label>
                      </div>
                      <div class="ai_authFrgt">
                          <a href="<?= base_url('forgot-password') ?>" class="ai_auth_forgot primary_color fw600">Forgot Password?</a>
                      </div>
                  </div>
                  <div class="ai_authbtn_wrap">
                      <a href="javascript:;" data-action="submitMe" data-form="loginForm" class="ai_aniBtn btn60 fw600">
                        Login Now
                      </a>
                  </div>
                  <p class="ai_auth_register gray_link mt_40">Need Help? Contact to our support team <a href="mailto:support@productaccess.zohodesk.in" class="fw400" > support@productaccess.zohodesk.in</a></p>
              </form>
          </div>
          </div>
        </div>
      </div>
    </div>