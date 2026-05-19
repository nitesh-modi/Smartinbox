<?php

namespace App\Controllers;

class Admin extends BaseController
{		
	
    public function index(){
		$data['pageName'] = "Dashboard";
		$data['header_data'] = array('page_name' => 'Dashboard', 'back_link' => '', 'back_text' => '', 'active_sidebar' => 'dashboard');
		$data['session'] = $this->session->get();

		$data['total_users'] = $this->model->count_all_results( 'u_id' , array( 'u_type' => 2) , 'users' );
		$data['main_users'] = $this->model->count_all_results( 'u_id' , array( 'u_type' => 2 ) , 'users' );
		$data['team_users'] = $this->model->count_all_results( 'u_id' , array( 'u_type' => 3 ) , 'users' );
		$data['active_users'] = $this->model->count_all_results( 'u_id' , array( 'u_status' => 1, 'u_type' => 2 ) , 'users' );
		$data['inactive_users'] = $this->model->count_all_results( 'u_id' , array( 'u_status' => 2, 'u_type' => 2 ) , 'users' );

		return view('admin/header',$data)
		.view('admin/dashboard')
		.view('admin/footer');
	}
    
	public function users_list(){
		$data['pageName'] = "Users";
		$data['pageSpecificJS'] = array('admin.js','https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', 'https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js', 'https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js',);
		$data['pageSpecificCSS'] = array('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', 'https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css', 'https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css');
			
		$data['header_data'] = array('page_name' => 'Users', 'back_link' => '', 'back_text' => '', 'active_sidebar' => 'users');
		$data['session'] = $this->session->get();

		$getUsers = $this->model->get_data( 'users' , array('u_type'=> 2, 'u_parentid'=> 0) , '*', '', array('u_id' => 'DESC') );
		$u_plans = $this->model->get_data( 'u_plans' , array() , '*' );
		$data['userList'] = $getUsers;
		$data['plans'] = $u_plans;
		

		return view('admin/header',$data)
		.view('admin/users_list')
		.view('admin/footer');
	}
	
	public function email_templates(){
		$data['pageName'] = "Email Template";
		$data['pageSpecificJS'] = array(base_url("assets/js/page_js/added/ckeditor/build/ckeditor.js"),'admin.js','https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', 'https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js', 'https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js',);
		$data['pageSpecificCSS'] = array('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', 'https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css', 'https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css');
			
		$data['header_data'] = array('page_name' => 'Email Template', 'back_link' => '', 'back_text' => '', 'active_sidebar' => 'emailtemplates');
		$data['session'] = $this->session->get();

		$emailTemplateList = $this->model->get_data( 'dfy_email_templates', [], '*', '', array('id' => 'DESC') );
		$data['emailTemplateList'] = $emailTemplateList;

		return view('admin/header',$data)
		.view('admin/email_templates')
		.view('admin/footer');
	}

	public function updateOTOS(){
		$res = $this->model->get_data( 'users', array(),'u_id,u_name,u_plan' );

		foreach ($res as $key => $value) {
			// $plan_ar = isset($res[0]['u_plan']) ? explode(', ', $res[0]['u_plan']) : [];
			$plan_ar = explode(', ', $value['u_plan']) ;
	
			$oto_ar = ['is_fe' => 0, 'is_oto1' => 0, 'is_oto2' => 0, 'is_oto3' => 0, 'is_oto4' => 0, 'is_fastpass' => 0, 'is_bundle' => 0];
			$i = 1;
			foreach ($oto_ar as $key => $v) {
					$oto_ar[ $key ] = in_array($i, $plan_ar)? 1 : 0;
					$i ++;
			}
			// $dArray = array_merge($dArray, $oto_ar);
			// echo '<pre>';
			// print_r($oto_ar);
			// print_r($value['u_id']);
			$this->model->set_data( 'users', $oto_ar , array('u_id'=> $value['u_id']) );
		}
	}
	
}