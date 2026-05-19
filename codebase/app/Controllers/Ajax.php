<?php

namespace App\Controllers;
use App\Libraries\Common_lib;

class Ajax extends BaseController
{	
	private $Common_lib;
	private $browserResponse = array('message' => '', 'status' => 'error', 'redirect' => '');
	
	public function __construct()
    {	
		$this->Common_lib = new Common_lib();
    }
	
    public function index(){
		die('There is nothing here..');
	}
	
	private function checkValidAJAX(){
		if( !isset($_POST) || !isset($_POST['post_unique_key']) )
			die('Unauthorize Access!!');
	}

	public function createUpdateDomain(){
		$this->checkValidAJAX();

		$domain = $this->request->getPost('domain');
		$description = $this->request->getPost('description');
		$mailboxes = $this->request->getPost('mailboxes');
		$max_quota = $this->request->getPost('max_quota');
		return json_encode($this->browserResponse);
	}

	public function updateUserProfile(){
		$this->checkValidAJAX();
		$userId = $this->request->getPost('userId');
		$name 		= $this->request->getPost('name');
		$email 		= $this->request->getPost('email');
		$pass 		= $this->request->getPost('pass');
		$conf_pass  = $this->request->getPost('conf_pass');
		if(!empty($name) && !empty($userId)){
			$uArray = array( 'u_name' => $name );

			if( $pass != '' || $conf_pass != '' ){
				if( strlen($pass) < 6 ){
					$this->browserResponse['message'] = 'Password cannot be less than 6 characters';
					return json_encode($this->browserResponse);
				}
				else if( $pass != $conf_pass ){
					$this->browserResponse['message'] = 'Password and confirm password does not match';
					return json_encode($this->browserResponse);
				}else{
					$uArray['u_password'] = md5( $conf_pass );
				}
			}

			$img_path = $this->request->getPost('files_path');
			if( $img_path != '' ){
				$uArray['u_pic'] = $img_path;
			}

			$existing_data = $this->model->get_data('users', array('u_id'=> $_POST['userId']) , 'u_id,u_pic');
			if( isset($existing_data[0]['u_pic']) && !empty($existing_data[0]['u_pic']) ){
				if( $img_path != '' ){
					if( file_exists(getcwd().'/'.$existing_data[0]['u_pic']) )
						unlink( getcwd().'/'.$existing_data[0]['u_pic'] );
					$uArray['u_pic'] = $img_path;
				}
			}

			$changes_resp = $this->model->set_data( 'users', $uArray , array('u_email'=> $email, 'u_id' => $_POST['userId']) );
			
			$this->browserResponse['status']   = 'success';
			
			if( $changes_resp ){

				$newData = $this->model->get_data('users', array('u_id'=> $_POST['userId']) , 'u_name, u_pic');

				$user_detail = array(
					'firstname' => explode(' ',$newData[0]['u_name'])[0],
					'pic' 		=> empty($newData[0]['u_pic'])? base_url(DEFAULT_PROFILE_PIC) : base_url($newData[0]['u_pic']),
					'fullname' 	=> $newData[0]['u_name']
				);
				$this->browserResponse['session']   = $user_detail;
				$this->browserResponse['message']  = 'Updated successfully';
				$this->browserResponse['redirect'] = 'reload';
			}else{
				$this->browserResponse['message']  = 'No changes detected';
			}
		}else{
			$this->browserResponse['message'] = 'User name is required';
		}
		return json_encode($this->browserResponse);
	}


	/* Agency Section */

	public function createAgencyUser(){
		$this->checkValidAJAX();

		$su_email = $this->request->getPost('su_email');
		$su_name  = $this->request->getPost('su_name');
		$su_password  = $this->request->getPost('su_password');
		$userId  = $this->request->getPost('userId');
		$su_id  = $this->request->getPost('su_id');
		$su_send_mail  = $this->request->getPost('su_send_mail');

		$check_condition = !empty($su_id) ? array('u_email'=> $su_email, 'u_id !='=> $su_id) : array('u_email'=> $su_email );

		$res = $this->model->get_data( 'users', $check_condition,'u_id,u_name' , [] );

		$site_name = SITE_NAME;
        /*$agency_settings = $this->model->select_data( '*', 'agency_settings', ['user_id'=> $userId] );
		if( !empty($agency_settings) ){
			$site_name = $agency_settings[0]['site_name'];
		}*/

		if ( empty($res) ) {

			$plan = $this->request->getPost('su_userplan');

			//$oto_ar = ['is_fe' => 0, 'is_oto1' => 0, 'is_oto2' => 0, 'is_oto3' => 0, 'is_oto4' => 0, 'is_fastpass' => 0, 'is_bundle' => 0];
			$oto_ar = ['is_fe' => 0, 'is_oto1' => 0, 'is_oto1_gold'=>0, 'is_oto2' => 0, 'is_oto2_gold'=>0, 'is_oto3' => 0, 'is_oto3_gold'=>0,  'is_oto4' => 0, 'is_oto5' => 0, 'is_oto5_gold'=>0, 'is_oto6' => 0];
			foreach ($oto_ar as $key => $value) {
				if( in_array($key, $plan) ){
					$oto_ar[$key] = 1;
				}
			}

			$password_message = 'Existing password will work';
			
			if (!empty($su_id)) {

				$uArray = array('u_name' => $su_name);

				if( !empty($su_password) ){   
					$uArray['u_password'] = md5($su_password);
					$password_message = $su_password;
				}

				$uArray = array_merge($uArray, $oto_ar);


				$this->model->set_data( 'users', $uArray , array('u_id'=>$su_id) ); 

				updateUserPreviousDomain($su_id); // update previous added domain

				$message = 'updated';

			}else{

				$iArray = array(
					'u_name'    	=>  $su_name,
					'u_email'    	=>  $su_email,
					'u_password'    =>  md5($su_password),
					'u_status'    	=>  1,
					'u_type'    	=>  2,
					// 'is_oto1'    =>  0,
					'u_purchaseddate' 	=> date("Y-m-d H:i:s"),
					'u_parentid'	=> $userId,
				);

				$iArray = array_merge($iArray, $oto_ar);

				$password_message = $su_password;

				$this->model->put_data( 'users', $iArray); 
				$message = 'added';
			}
			// echo json_encode(['a' => $su_send_mail]);exit;
			if( isset($_POST['su_send_mail']) ){       // send email to client
				$body = '<p>Hello '.$su_name.'</p>';
				$body .= '<p>Here is the new login credentials for your '.$site_name.' account.</p>';
				$body .= '<p>Login link : '.base_url('login').'</p>';
				$body .= '<p>Email : '.$su_email.'</p>';
				$body .= '<p>Password : '.$password_message.'</p><br/>';
				$body .= '<p>To your success.<br/>Team, '.$site_name.'</p>';
				//sendUserEmailMandrill($su_email,'New Login Credentials ['.$site_name.']',$body , $site_name);
			}

			$this->browserResponse['message'] = 'Agency user '.$message.' successfully';
			$this->browserResponse['status']   = 'success';
			$this->browserResponse['redirect']   = 'reload';
		}else{
			$this->browserResponse['message'] = 'Email already exists';
			$this->browserResponse['status']   = 'error';
			$this->browserResponse['redirect']   = '';
		}

		return json_encode($this->browserResponse);die();
	
	}

	public function deleteAgencyUserById(){
		$this->checkValidAJAX();

		$user_id  = $this->request->getPost('uniq_id');
		$parentId = $this->request->getPost('userId');

		$del_status = $this->model->delete_data( 'users', array('u_id'=>$user_id, 'u_parentid' => $parentId));
		if( $del_status ){
			/*$this->model->delete_data( 'campaigns', array('id'=>$_POST['uniq_id']));
			$this->model->delete_data( 'products', array('camp_id'=>$_POST['uniq_id']));
			$this->model->delete_data( 'campaign_analytics', array('camp_id'=>$_POST['uniq_id']));
			$this->model->delete_data( 'optin_form_responses', array('camp_id'=>$_POST['uniq_id']));
			$this->model->delete_data( 'temp_ai_prompt', array('camp_id'=>$_POST['uniq_id']));*/
			
			$this->browserResponse['message']  = 'Agency user deleted successfully';
			$this->browserResponse['status']   = 'success';
			$this->browserResponse['redirect'] = 'reload';
		}


		return json_encode($this->browserResponse);
	}

	public function getAgencyUserById(){
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'users', array('u_id'=>$_POST['unq_id'], 'u_parentid' => $this->request->getPost('userId')),'*' , [1]);
		if (!empty($res)) {
			$browserResponse['status']    = 'success';
			$browserResponse['data']    	= $res[0];
			$browserResponse['redirect']    	= '';

			$newar['su_name'] = $res[0]['u_name'];
			$newar['su_email'] = $res[0]['u_email'];
			$newar['su_id'] =  $res[0]['u_id'];

			$plans 	 = $this->model->select_data( 'db_col', 'u_plans');

			$assigned_plans = [];
			foreach ($plans as $key => $value) {
				if( $res[0][$value['db_col']] )
					$assigned_plans[] = $value['db_col'];
			}
			
			$newar['su_userplan[]'] = $assigned_plans;

			$browserResponse['formData'] = json_encode($newar);
			$browserResponse['form'] = '#sub_user_form';

		}
		echo json_encode($browserResponse);die();
	}

	public function saveAgencySettings(){
		$this->checkValidAJAX();

		$setting_id = $this->request->getPost('agency_id');
		$site_name = $this->request->getPost('site_name');
		$site_primary_color   = $this->request->getPost('site_primary_color');
		$site_secondary_color = $this->request->getPost('site_secondary_color');
		$site_font_color = $this->request->getPost('site_font_color');
		$site_icon = $this->request->getPost('files_path');
		$site_icon = $site_icon ? $site_icon : '';
		$userId = $this->request->getPost('userId');

		
		if( empty($setting_id) ){

			$iArray = array(
				'site_logo' 	=> $site_icon,
				'site_name' 	=> $site_name,
				'user_id'       => $userId,
				'primary_color' => $site_primary_color,
				'secondary_color' => $site_secondary_color,
				'font_color' => $site_font_color,
				'date_updated' => date('Y-m-d H:i:s'),
			);

			$this->model->put_data( 'agency_settings', $iArray); 

			$this->browserResponse['message'] = 'Settings saved successfully';
			$this->browserResponse['status']  = 'success';
			$this->browserResponse['redirect'] = 'reload';

		}else{

			$existing_data = $this->model->get_data( 'agency_settings', array('id'=> $setting_id, 'user_id' => $userId ),'*' , [1]);
			if( !empty( $existing_data ) ){
				if( $existing_data[0]['site_logo'] != '' ){
					if( file_exists( getcwd(). '/'. $existing_data[0]['site_logo'] ) && $site_icon != '' ){
						unlink( getcwd(). '/'. $existing_data[0]['site_logo'] );
					}
				}
			}

			$uArray = array(
				'site_name' 	=> $site_name,
				'primary_color' => $site_primary_color,
				'secondary_color' => $site_secondary_color,
				'font_color' => $site_font_color,
				'date_updated' => date('Y-m-d H:i:s'),
			);

			if( $site_icon != '' ){
				$uArray['site_logo'] = $site_icon;
			}

			$changes = $this->model->set_data( 'agency_settings', $uArray , array('id'=> $setting_id, 'user_id' => $userId) ); 

			$this->browserResponse['message'] = 'Settings saved successfully';
			$this->browserResponse['status']  = 'success';
			if( $changes ){
				$this->browserResponse['redirect'] = 'reload';
			}
		}

		echo json_encode($this->browserResponse);die();

	}

	/* Agency Section */
	
	/* Domain Selling Section */

	public function saveDomainSellingData(){
		$this->checkValidAJAX();
		
		$userId = $this->request->getPost('userId');
		$domainSellingId = $this->request->getPost('domainSellingId');
		$page_title = $this->request->getPost('page_title');
		$affiliate_link = $this->request->getPost('affiliate_link');
		$page_logo = $this->request->getPost('page_logo');
		$page_favicon = $this->request->getPost('page_favicon');

		// echo json_encode($page_logo);
		if(!empty($page_title)){
			if(!empty($affiliate_link)){
				if(!empty($page_logo)){
					if(!empty($page_favicon)){
						if( empty($domainSellingId) ){

							$iArray = array(
								'user_id'       => $userId,
								'page_title' 	=> $page_title,
								'affiliate_link' => $affiliate_link,
							);
							if(!empty($page_logo)){
								$iArray['page_logo'] = $page_logo;
							}
							if(!empty($page_favicon)){
								$iArray['page_favicon'] = $page_favicon;
							}
							
							$this->model->put_data( 'domain_selling', $iArray); 

							$this->browserResponse['message'] = 'Domain detials saved successfully';
							$this->browserResponse['status']  = 'success';
							$this->browserResponse['redirect'] = 'reload';

						}else{

							$existing_data = $this->model->get_data( 'domain_selling', array('id'=> $domainSellingId, 'user_id' => $userId ),'*' , [1]);
							if( !empty( $existing_data ) ){
								if( $existing_data[0]['page_logo'] != '' ){
									if( file_exists( getcwd(). '/'. $existing_data[0]['page_logo'] ) && $page_logo != '' ){
										unlink( getcwd(). '/'. $existing_data[0]['page_logo'] );
									}
								}
								if( $existing_data[0]['page_favicon'] != '' ){
									if( file_exists( getcwd(). '/'. $existing_data[0]['page_favicon'] ) && $page_favicon != '' ){
										unlink( getcwd(). '/'. $existing_data[0]['page_favicon'] );
									}
								}
							}

							$uArray = array(
								'page_title' 	=> $page_title,
								'affiliate_link' => $affiliate_link,
								'date_updated' => date('Y-m-d H:i:s'),
							);

							if(!empty($page_logo)){
								$uArray['page_logo'] = $page_logo;
							}
							if(!empty($page_favicon)){
								$uArray['page_favicon'] = $page_favicon;
							}

							$changes = $this->model->set_data( 'domain_selling', $uArray , array('id'=> $domainSellingId, 'user_id' => $userId) ); 

							$this->browserResponse['message'] = 'Domain detials update successfully';
							$this->browserResponse['status']  = 'success';
							if( $changes ){
								$this->browserResponse['redirect'] = 'reload';
							}
						}
					}else{
						$this->browserResponse['message'] = 'Page Favicon is required';
					}
				}else{
					$this->browserResponse['message'] = 'Page Logo is required';
				}
			}else{
				$this->browserResponse['message'] = 'Affiliate link is required';
			}
		}else{
			$this->browserResponse['message'] = 'Page title is required';
		}

		echo json_encode($this->browserResponse);die();
		
		die;

	}
	/* Domain Selling Section */


}