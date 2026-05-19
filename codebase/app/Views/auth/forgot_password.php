<div class="ai_auth_wrap">
      <div class="ai_auth_inner">
        <div class="ai_auth_right">
          <div class="ai_auth_rInner">
            <a href="#" class="ai_auth_logo">
              <img src="<?= base_url() ?>assets/images/auth/logo.png" class="img-fluid" alt="image">
            </a>
            <div class="ai_auth_heading">
              <h1 class="ai_auth_h_text">Hey! Don't Worry</h1>
            </div>
            <p class="ai_auth_sheading">Enter your email and we will send you a new password.</p>
            <div class="ai_authFiledBox">
                <form id="forgotForm" data-posturl="<?= encryptPostUrl('authenticate/recoverYourPassword') ?>">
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
                  <div class="ai_authKeepForgt">
                      <div class="ai_authFrgt">
                          <a href="<?= base_url('login') ?>" class="ai_auth_forgot primary_color fw400">Back to Login</a>
                      </div>
                  </div>
                  <div class="ai_authbtn_wrap">
                      <a href="javascript:;" data-action="submitMe" data-form="forgotForm" class="ai_aniBtn btn60 fw600">
                        Send Now
                      </a>
                  </div>
              </form>
          </div>
          </div>
        </div>
      </div>
    </div>