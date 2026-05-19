<?php

namespace App\Controllers;

class Adminajax extends BaseController
{		
    public function index(){
		die('There is nothing here..');
	}
	
	private function checkValidAJAX(){
		if( !isset($_POST) || !isset($_POST['post_unique_key']) )
			die('Unauthorize Access!!');
	}
	
	public function createEditUser(){
		$this->checkValidAJAX();

		$check_condition = isset($_POST['wb_uniq_id']) ? array('u_email'=>$_POST['wb_email'], 'u_id !='=>$_POST['wb_uniq_id']) : array('u_email'=>$_POST['wb_email']);

		$res = $this->model->get_data( 'users', $check_condition,'u_id,u_name' , [] );

		$plan = $this->request->getPost('wb_userplan');

		//$oto_ar = ['is_fe' => 0, 'is_oto1' => 0, 'is_oto2' => 0, 'is_oto3' => 0, 'is_oto4' => 0, 'is_fastpass' => 0, 'is_bundle' => 0];
		$oto_ar = ['is_fe' => 0, 'is_oto1' => 0, 'is_oto1_gold'=>0, 'is_oto2' => 0, 'is_oto2_gold'=>0, 'is_oto3' => 0, 'is_oto3_gold'=>0,  'is_oto4' => 0, 'is_oto5' => 0, 'is_oto5_gold'=>0, 'is_oto6' => 0, 'is_oto7' => 0, 'is_oto8' => 0, 'is_fe_golden' => 0, 'is_oto9' => 0, 'is_oto10' => 0, 'is_oto11' => 0];
		foreach ($oto_ar as $key => $value) {
			if( in_array($key, $plan) ){
				$oto_ar[$key] = 1;
			}
		}

		/*if( $oto_ar['is_fastpass'] == 1 ){
			$oto_ar['is_oto1'] = 1;
			$oto_ar['is_oto2'] = 1;
			$oto_ar['is_oto4'] = 1;
			$oto_ar['is_oto5'] = 1;
		}*/

		if ( empty($res) ) {

			$password_message = $_POST['wb_password'];

			$dArray = array(
                'u_name'    	=>  $_POST['wb_username'],
                'u_email'    	=>  $_POST['wb_email'],
                'u_password'    =>  md5($_POST['wb_password']),
                'u_status'    	=>  1,
                'u_type'    	=>  2,
				'u_purchaseddate' 	=> date("Y-m-d H:i:s"),
				'u_planupdate_date' => date("Y-m-d H:i:s"),
            );

			$dArray = array_merge($dArray, $oto_ar);

			if( empty($_POST['wb_password']) ){ 
				unset($dArray['u_password']); 
				unset($dArray['u_purchaseddate']); 
	
				$password_message = 'Existing password will work';

			}
			
			if (isset($_POST['wb_uniq_id'])) {

				$existing = $this->model->get_data( 'users', array('u_id' => $_POST['wb_uniq_id']),'*' , [] );

				unset($dArray['u_type']);
				if( $dArray['is_oto5'] ){
					//$dArray['u_apikey'] = empty( $existing[0]['u_apikey'] ) ? generateGUID() : $existing[0]['u_apikey'];
				}

				if( $dArray['is_oto4'] ){
					//createAutoleadFindrUser( $_POST['wb_email'],  $_POST['wb_username']);
				}

				$this->model->set_data( 'users', $dArray , array('u_id'=>$_POST['wb_uniq_id']) ); $message = 'updated';

				// update team plan also
				// $this->model->set_data( 'users', array('u_plan' => $plan) , array('u_parentid'=>$_POST['wb_uniq_id']) );

			}else{

				if( $dArray['is_oto5'] ){
					//$dArray['u_apikey'] = generateGUID();
				}

				if( $dArray['is_oto4'] ){
					//createAutoleadFindrUser( $_POST['wb_email'],  $_POST['wb_username']);
				}

				$this->model->put_data( 'users', $dArray); $message = 'added';
			}

			if( isset($_POST['send_email_to_client']) ){       // send email to client
				$body = '<p>Hello '.$_POST['wb_username'].'</p>';
				$body .= '<p>Here is the new login credentials for your '.SITENAME.' account.</p>';
				$body .= '<p>Email : '.$_POST['wb_email'].'</p>';
				$body .= '<p>Password : '.$password_message.'</p><br/>';
				/*if( isset( $dArray['u_apikey'] ) ){
					$body .= '<p>Here is your purchase code for Ai Sales Store: '.$dArray['u_apikey'].' <br/> ';
				}*/
				$body .= '<p>To your success.<br/>Team, '.SITENAME.'</p>';
				sendUserEmailMandrill($_POST['wb_email'],'New Login Credentials ['.SITENAME.']',$body , SITENAME);
			}

			$browserResponse['message'] = 'User '.$message.' successfully';
			$browserResponse['status']   = 'success';
			$browserResponse['redirect']   = 'reload';
		}else{
			$browserResponse['message'] = 'Email already exists';
			$browserResponse['status']   = 'error';
			$browserResponse['redirect']   = '';
		}

		echo json_encode($browserResponse);die();

	}

	public function getUser(){
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'users', array('u_id'=>$_POST['unq_id']),'*' , [1]);
		if (!empty($res)) {
			$browserResponse['status']   = 'success';
			$browserResponse['data']     = $res[0];
			$browserResponse['redirect'] = '';

			$newar['wb_username'] = $res[0]['u_name'];
			$newar['wb_email']    = $res[0]['u_email'];

			$plans 	 = $this->model->select_data( 'db_col', 'u_plans');

			$assigned_plans = [];
			foreach ($plans as $key => $value) {
				if( $res[0][$value['db_col']] )
					$assigned_plans[] = $value['db_col'];
			}
			
			$newar['wb_userplan[]'] = $assigned_plans;
			$newar['wb_uniq_id'] =  $res[0]['u_id'];

			$browserResponse['formData'] = json_encode($newar);
			$browserResponse['form'] = '#user-create-update-form';

		}
		echo json_encode($browserResponse);die();
	}

	public function deleteId(){
		$this->checkValidAJAX();
		// $this->model->delete_data( 'users', array('u_id'=>$_POST['uniq_id']));
		$this->deleteFromEveryWhere($_POST['uniq_id']);
		$browserResponse['message'] = 'User deleted successfully';
		$browserResponse['status']   = 'success';
		$browserResponse['redirect']   = 'reload';
		echo json_encode($browserResponse);die();
	}
	
	private function deleteFromEveryWhere($user_id){
		
		if( !empty($user_id) && $user_id != '' ){
			$this->model->delete_data( 'users', array('u_id'=>$user_id));
			/*$this->model->delete_data( 'campaigns', array('user_id'=>$user_id));
			$this->model->delete_data( 'products', array('user_id'=>$user_id));
			$this->model->delete_data( 'campaign_analytics', array('user_id'=>$user_id));
			$this->model->delete_data( 'optin_form_responses', array('user_id'=>$user_id));
			$this->model->delete_data( 'temp_ai_prompt', array('user_id'=>$user_id));
			$this->model->delete_data( 'autoresponder', array('u_id'=>$user_id));*/

			/*$this->model->delete_data( 'emails_log', array('user_id'=>$user_id));
			$this->model->delete_data( 'support_tickets', array('tckt_senderid'=>$user_id));
			$this->model->delete_data( 'schedule_email', array('user_id'=>$user_id));
			$this->model->delete_data( 'notifications_list', array('user_id'=>$user_id));
			$this->model->delete_data( 'integration_list', array('user_id'=>$user_id));
			$this->model->delete_data( 'CRM_connections', array('user_id'=>$user_id));
			$this->model->delete_data( 'black_list', array('user_id'=>$user_id));
			$this->model->delete_data( 'bot_answers', array('user_id'=>$user_id));
			$this->model->delete_data( 'client_jobs', array('user_id'=>$user_id));
			$this->model->delete_data( 'email_list', array('user_id'=>$user_id));
			$this->model->delete_data( 'email_templates', array('user_id'=>$user_id));
			$this->model->delete_data( 'events_list', array('user_id'=>$user_id));
			$this->model->delete_data( 'event_splits', array('user_id'=>$user_id));
			$this->model->delete_data( 'campaign_list', array('user_id'=>$user_id));
			$this->model->delete_data( 'leads_list', array('user_id'=>$user_id));
	
			$ids = $this->model->get_data( 'sequence_list', array('user_id'=>$user_id),'id');
	
			if( !empty($ids) ){
				$ids_new = array();
				foreach ($ids as $key => $value) {
					$ids_new[]['sequence_id'] = $value['id'];
				}
				// $ids_str = implode(',',$ids_new);
				$this->model->delete_data( 'later_initiating_events', $ids_new, 'batch', 'sequence_id');
				$this->model->delete_data( 'sequence_list', array('user_id'=>$user_id));
			}*/
		}


	}

	public function updateActiveStatus(){
		$this->checkValidAJAX();
		$status = $_POST['wb_active_status'] == 'true'? 1: 2;
		$msg = $status == 1?'is active': 'is inactive';
		$this->model->set_data( 'users', array('u_status'=>$status), array('u_id'=>$_POST['uniq_id']));
		$browserResponse['message'] = 'User '.$msg;
		$browserResponse['status']   = 'success';
		$browserResponse['redirect']   = '';
		echo json_encode($browserResponse);die();
	}

		
	public function createEmailTemplate(){
		$this->checkValidAJAX();

		$emId = isset($_POST['em_id']) ? $_POST['em_id'] : 0 ;
		unset($_POST['em_id']);
		unset($_POST['post_unique_key']);
		unset($_POST['userId']);
		unset($_POST['parentId']);
		$browserResponse['status']   = 'success';
		$browserResponse['redirect']   = 'reload';
		$checkTitle = $this->model->get_data( 'dfy_email_templates', array('name'=>$_POST['name']));
		
		if ($emId == 0){
			if( empty($checkTitle) ){
				$this->model->put_data( 'dfy_email_templates', $_POST);
				$message = 'Email Template added successfully';
			}
			else{
				$message = 'Please, use different name, as it is already in use.';
				$browserResponse['status']   = 'error';
				$browserResponse['redirect']   = '';
			}
		}
		else{
			if( !empty($checkTitle) ){
				if( $checkTitle[0]['id'] == $emId ){
					$this->model->set_data( 'dfy_email_templates', $_POST , array('id'=>$emId) ); 
					$message = 'Email Template updated successfully';
				}
				else{
					$message = 'Please, use different name, as it is already in use.';
					$browserResponse['status']   = 'error';
					$browserResponse['redirect']   = '';
				}
			}
			else{
				$this->model->set_data( 'dfy_email_templates', $_POST , array('id'=>$emId) ); 
				$message = 'Email Template updated successfully';
			}
		}

		$browserResponse['message'] = $message;
		echo json_encode($browserResponse);die();

	}

	public function getEmailTemplate(){
		$this->checkValidAJAX();
		$res = $this->model->get_data( 'dfy_email_templates', array('id'=>$_POST['unq_id']),'*' , '' , array('id' => 'DESC'));
		if (!empty($res)) {
			$res[0]['em_id'] = $_POST['unq_id'];
			$browserResponse['status']    = 'success';
			$browserResponse['formData'] = json_encode($res[0]);
			$browserResponse['form'] = '#user-create-form';
			$browserResponse['openModal'] = '#add_email_template';
		}
		echo json_encode($browserResponse);die();
	}

	public function deleteEmailTemplate(){
		$this->checkValidAJAX();
		$this->model->delete_data( 'dfy_email_templates', array('id'=>$_POST['uniq_id']));
		$browserResponse['message'] = 'Email template deleted successfully';
		$browserResponse['status']   = 'success';
		$browserResponse['redirect']   = 'reload';
		echo json_encode($browserResponse);die();
	}

	
}