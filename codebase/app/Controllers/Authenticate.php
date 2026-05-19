<?php

namespace App\Controllers;

class Authenticate extends BaseController {
	protected $browserResponse;
	public function __construct(){
		$this->browserResponse = array('status'=>'error','message'=>'','redirect'=>'');
    }

	private function checkValidAJAX(){
		if( !isset($_POST) || !isset($_POST['post_unique_key']) )
			die('Unauthorize Access!!');
	}

	public function postreceiver(){
		$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '' ;
		if( strpos($ref,base_url()) === false )
			die('Unauthorize Access!!');
		if( !isset($_POST) )
			die('Unauthorize Access POST!!');
		

		// Check if files were uploaded as an array
		if ( (isset($_FILES['files']) && $_FILES['files']['name'] != '') || 
			 (isset($_FILES['widget_button_settings']['tmp_name']['icon']) && $_FILES['widget_button_settings']['tmp_name']['icon'] != '' ) ||
			 (isset($_FILES['page_settings_btn_icon']['tmp_name']) && $_FILES['page_settings_btn_icon']['tmp_name'] != '' ) ||
			 (isset($_FILES['page_settings_bg_img']['tmp_name']) && $_FILES['page_settings_bg_img']['tmp_name'] != '' ) ||
			 (isset($_FILES['page_logo']['tmp_name']) && $_FILES['page_logo']['tmp_name'] != '' ) ||
			 (isset($_FILES['page_favicon']['tmp_name']) && $_FILES['page_favicon']['tmp_name'] != '' )
		   ) {
			$request = service('request');
			
			$media_url = decryptPostUrl($_POST['kemy']);
			if (!is_dir($media_url)) { // create folder if not exist
				mkdir($media_url, 0777, true);
			}

			$rules = [];
			foreach ($_FILES as $k => $f) {
				$rules[$k] = [
					'uploaded['.$k.']',
				// 	'mime_in['.$files_var.',image/jpg,image/jpeg,image/png]',
					'max_size['.$k.',1024]',
					'is_image['.$k.']',
					'permit_empty['.$k.']'
				]; 

				$upload_url = $media_url;
				$upload_post_key = 'files_path';

				if( $k == 'page_settings_btn_icon' ){
					// $upload_url = $upload_url . '/page_btn_icon/';
					$upload_post_key = 'page_btn_icon';
				}
				if( $k == 'page_settings_bg_img' ){
					// $upload_url = $upload_url . '/page_bg_img/';
					$upload_post_key = 'page_bg_img';
				}
				if( $k == 'widget_button_settings' ){
					// $upload_url = $upload_url . '/widget_btn_img/';
					$upload_post_key = 'widget_btn_img';
				}
				if( $k == 'page_logo' ){
					$upload_post_key = 'page_logo';
				}
				if( $k == 'page_favicon' ){
					$upload_post_key = 'page_favicon';
				}

				$files = $request->getFiles($rules)[$k] ?? null;
				
				$_POST[$upload_post_key] = [];

				if (is_array($files)) {
					foreach ($files as $file) {
						if ($file->isValid() && !$file->hasMoved()) {
							// $newName = $file->getName();
							$newName = $file->getRandomName();

							$_POST[$upload_post_key][] = $upload_url .'/'. $newName;
							$file->move( $upload_url, $newName);
						}else{
							$errors = $file->getErrorString();
						}
					}
				} else if ($files !== null) {
					// Single file upload
					if ($files->isValid() && !$files->hasMoved()) {
						// $newName = $files->getName();
						$newName = $files->getRandomName();
	
						$_POST['pic_name'] = $newName;
						$_POST[$upload_post_key][] = $upload_url .'/'. $newName;
						$files->move( $upload_url, $newName);
					}else{
						$errors = $files->getErrorString();
					}
				}
				/* if (isset($errors) && !empty($errors)) {
					$this->browserResponse['message'] = $errors;
					echo json_encode($this->browserResponse);
					die();
				} */
			}			
		} 
		
		$url = decryptPostUrl($_POST['keey']);

		unset($_POST['keey']);
		$_POST['post_unique_key'] = 1;
		$urlArray = explode('authenticate/',$url);
		if( $urlArray[0] != "" ){
			if( !session()->has('loginstatus') && !session()->has('adminloginstatus') ){
				$this->browserResponse['message'] = 'Something went wrong. Please, try again.';
				$this->browserResponse['redirect'] = "reload" ;
				echo json_encode($this->browserResponse);
				die();
			}
			$_POST['userId'] = session()->get('id');
			$_POST['parentId'] = session()->get('parentid');
			$_POST['plans'] = json_encode( session()->get('plans'));
			$ch = curl_init();  
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_URL, base_url().$url);  
			curl_setopt($ch, CURLOPT_HEADER, FALSE);  
			curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($_POST));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
			$response = curl_exec($ch); 
			
			if (curl_errno($ch)) {
				$error_msg = curl_error($ch);
				echo $error_msg;exit;
			}
			curl_close($ch);
			// echo $response;
			/* print_r($response);
			die(); */
			$resp = json_decode($response,true);
			if(isset($resp['session']))
			{	
				if(count($resp['session']) > 2)
					session()->set($resp['session']);
				else
					$this->session->set($resp['session'][0],$resp['session'][1]);
				unset($resp['session']);
			}
			echo json_encode($resp);
			die();
		}
		else{
			$this->{$urlArray[1]}();
		}
	}
	
	public function verifylogin(){
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'users', array('u_email'=>$_POST['em']),'*' , [] );
		
		if(!empty($res)){

			$userPlans = plansCheckArrayGet($res[0]['u_id']);

			if($res[0]['u_password'] != md5($_POST['pwd'])){
				$this->browserResponse['message'] = 'Your password doesn\'t match with our records.';
				echo json_encode($this->browserResponse);die();
			}
			if($res[0]['u_status'] == 2 ){
				$this->browserResponse['message'] = 'Your account is InActive. Please, contact support.';
				echo json_encode($this->browserResponse);die(); // InActive User
			}
			if($res[0]['u_status'] == 3 ){
				$this->browserResponse['message'] = 'Your account is Blocked. Please, contact support.';
				echo json_encode($this->browserResponse);die();// Blocked User
			}
			if( !checkPlans( $userPlans, [1,14] ) && $res[0]['u_type'] != 1 ){
				$this->browserResponse['message'] = 'Your don\'t have any activated FE product. Please purchase an FE product';
				echo json_encode($this->browserResponse);die();// Without FE User
			}

			$redirect = $res[0]['u_type'] == 1 ? '/admin' : '/dashboard' ; // ADMIN User ? Other User

			$nameInitials = substr($res[0]['u_name'],0,2);

			// assign parents plan to team user
			/* if( $res[0]['u_parentid'] != 0 ){
				$parents_data =  $this->model->get_data( 'users', array('u_id'=>$res[0]['u_parentid']),'*');
				if( !empty($parents_data) ){
					$res[0]['u_plan'] = $parents_data[0]['u_plan'];
					$res[0]['u_planupdate_date'] = $parents_data[0]['u_planupdate_date'];
				}
			} */
			

			$user_detail = array(
				( $res[0]['u_type'] == 1 ? 'adminloginstatus' : 'loginstatus') => 1,
				'id' => $res[0]['u_id'],
				'email' => $res[0]['u_email'],
				'firstname' => explode(' ',$res[0]['u_name'])[0],
				'initials' => $nameInitials,
				'type' => $res[0]['u_type'],
				'firsttime' => $res[0]['u_firsttime'],
				'pic' => empty($res[0]['u_pic'])? base_url(DEFAULT_PROFILE_PIC) : base_url($res[0]['u_pic']),
				'fullname' => $res[0]['u_name'],
				'parentid' => $res[0]['u_parentid'],
				'plans' => $userPlans,
				'plans_updated' => $res[0]['u_planupdate_date'],
			);

			session()->set($user_detail);

			$t = $res[0]['u_type'] == 2 ? 'u' : '' ;

			setcookie($t.'its_me', 'its_me', time() + (86400 * 30 * 24), "/");

			if( isset($_POST['rememberme']) && $_POST['rememberme'] == 'on' ) {
				setcookie($t.'em', $_POST['em'], time() + (86400 * 30 * 24), "/");
				setcookie($t.'pwd', $_POST['pwd'], time() + (86400 * 30 * 24), "/");
			}
			else{
				setcookie($t.'em', '', time() - (86400 * 30), "/");
				setcookie($t.'pwd', '', time() - (86400 * 30), "/");
			}

			$this->browserResponse['message'] = 'Welcome, you logged in successfully.';
			$this->browserResponse['status'] = 'success';
			$this->browserResponse['redirect'] = $redirect;
		}
		else
			$this->browserResponse['message'] = 'We can\'t find your email.';

		echo json_encode($this->browserResponse);die();
	}	

    public function signupold(){
		print_r($_POST);die;
		die();
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'users', array('u_email'=>$_POST['em']),'*');
		
		if(!empty($res)){
			$this->model->set_data( 'users', array('u_password'=>md5($_POST['pwd'])) , array('u_id'=>$res[0]['u_id']) );
			echo '2';
		}
		else{
			$dArray = array(
                'u_name'    =>  $_POST['nm'],
                'u_email'    =>  $_POST['em'],
                'u_password'    =>  md5($_POST['pwd']),
                'u_status'    =>  1,
                'u_type'    =>  2,
                'is_fe'    =>  1,
                'is_oto1'    =>  0
            );
			$this->model->put_data( 'users', $dArray);
			echo '5';
		}
		die();
	}

	public function signup(){
		//print_r($_POST);die;
		die();
		$this->checkValidAJAX();
		if(isset($_POST['em'])  && isset($_POST['pwd']) && !empty($_POST['em']) &&!empty($_POST['pwd'])){
			$res = $this->model->get_data( 'users', array('u_email'=>$_POST['em']),'*');
			
			if(!empty($res)){
				$this->browserResponse['message'] = 'This email ID is already registered with us.';
				echo json_encode($this->browserResponse);die();
			}
			else{
				$dArray = array(
					'u_name'    	=>  isset($_POST['nm']) ? $_POST['nm'] : "",
					'u_email'    	=>  $_POST['em'],
					'u_password'    =>  md5($_POST['pwd']),
					'u_status'    	=>  1,
					'u_type'    	=>  2,
					'is_fe'    		=>  1,
					'is_oto1'    	=>  0
				);
				$this->model->put_data( 'users', $dArray);
				$this->browserResponse['message'] = 'Registered successfully.';
				$this->browserResponse['status'] = 'success';
				$this->browserResponse['redirect'] = '/login';
			}
		}else{
			$this->browserResponse['message'] = 'Email ID & password is required.';
		}
		echo json_encode($this->browserResponse);
		die();
	}

	public function recoverYourPassword(){
		$this->checkValidAJAX();		
		$res = $this->model->get_data( 'users', array('u_email'=>$_POST['em']),'u_id,u_name,u_password,u_type,u_status' , [] );
		if(!empty($res)){
			if($res[0]['u_status'] == 2 ){
				$this->browserResponse['message'] = 'Your account is InActive. Please, contact support.';
				echo json_encode($this->browserResponse);die(); // InActive User
			}
			if($res[0]['u_status'] == 3 ){
				$this->browserResponse['message'] = 'Your account is Blocked. Please, contact support.';
				echo json_encode($this->browserResponse);die();// Blocked User
			}
			$pwd = substr(md5($res[0]['u_password']),0,8);
			$this->model->set_data( 'users', array('u_password'=>md5($pwd)) , array('u_id'=>$res[0]['u_id']) );
			
			$body = '<p>Hello '.$res[0]['u_name'].'</p>';
			$body .= '<p>Here is the new password for your '.$this->gblLib->site_name.' account.</p>';
			$body .= '<p>Password is : '.$pwd.'</p><br/>';
			$body .= '<p>To your success.<br/>Team, '.$this->gblLib->site_name.'</p>';
			sendUserEmailMandrill($_POST['em'],'New Password ['.$this->gblLib->site_name.']',$body , $this->gblLib->site_name);
			
			$this->browserResponse['message'] = 'Check your email for the new password.';
			$this->browserResponse['status'] = 'success';
			$this->browserResponse['redirect'] = '/';
		}
		else
			$this->browserResponse['message'] = 'Email with reset instructions has been sent.';

		echo json_encode($this->browserResponse);die();
	}

	public function createUser(){
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'users', array('u_email'=>$_POST['wb_email']),'u_id' , [] , 1);

		$plan = isset($_POST['wb_userplan']) ? implode(', ', $_POST['wb_userplan']) : '';

		if ( empty($res) ) {
			$dArray = array(
                'u_name'    =>  $_POST['wb_username'],
                'u_email'    =>  $_POST['wb_email'],
                'u_password'    =>  md5($_POST['wb_password']),
                'u_status'    =>  1,
                'u_type'    =>  2,
                // 'is_fe'    =>  1,
                // 'is_oto1'    =>  0,
				'u_plan' => $plan
            );
			$this->model->put_data( 'users', $dArray);
		}else{
			$this->browserResponse['message'] = 'Email exists';
		}

		echo json_encode($this->browserResponse);die();

	}

	public function getUser(){
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'users', array('u_id'=>$_POST['unq_id']),'*' , [] , 1);
		if (!empty($res)) {
			$this->browserResponse['status']    = 'success';
			$this->browserResponse['data']    	= $res[0];
		}
		echo json_encode($this->browserResponse);die();
	}

	function logout(){
		$this->session->destroy();
		return redirect()->to(base_url());
	}

}
?>