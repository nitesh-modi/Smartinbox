<?php

namespace App\Controllers;
use App\Libraries\Common_lib;

class Accounts extends BaseController
{

	private $Common_lib;
	public function __construct(){	
		$this->Common_lib = new Common_lib();
    }

	public function agency(){

		if( !checkPlans( session()->get('plans'), [11] ) ){
			return redirect()->back();
		}

		$data['glbLib'] = $this->gblLib;

		$data['pageName'] = "Agency";
		$data['page_data'] = array('page_title' => 'Agency', 'page_name' => 'u_agency');

        $data['pageSpecificJS'] = array('agency.js');

		$data['agency_limit']   = 100;

		if(checkPlans( session()->get('plans'), [2, 3] ) ){
			$data['agency_limit']   = 500;
		}

		$data['agency_users'] = $this->model->select_data( '*', 'users', ['u_parentid'=> session()->get('id')] );
		
		
		$plans_ar = session()->get('plans');
		foreach ($plans_ar as $key => $value) {
			if( $value > 5 ){
				unset($plans_ar[$key]);
			}
		}
		
		$data['plans'] = [];

		if(!empty($plans_ar)){
			$db = \Config\Database::connect(); // Connect to the database
			$builder = $db->table('u_plans');
			$builder->whereIn('id', $plans_ar);
			$query = $builder->get();
			$u_plans = $query->getResultArray();

			// $u_plans = $this->model->get_data( 'u_plans' , array() , '*' );
			$data['plans'] = $u_plans;
		}
		// echo"<pre>";print_r($data['plans']);
		// echo"<pre>";print_r($plans_ar);
		// die;
		return view('common/header',$data)
		.view('users/agency')
		.view('common/footer');
	}

	public function dfyStore(){

		if( checkPlans( session()->get('plans'), [9, 10] ) && session()->get('parentid') == 0 ){
			$data['glbLib'] = $this->gblLib;
			
			$data['pageName'] = "Store";
			$data['page_data'] = array('page_title' => 'Store', 'page_name' => 'u_store');
			
			$data['pageSpecificJS'] = array();
			$data['pageSpecificCSS'] = array();
			
			return view('common/header',$data)
			.view('users/dfy')
			.view('common/footer');
		}
		return redirect()->to('dashboard');

	}

	public function reseller(){

		if( checkPlans( session()->get('plans'), [12] ) && session()->get('parentid') == 0 ){
			$data['glbLib'] = $this->gblLib;
			
			$data['pageName'] = "Store";
			$data['page_data'] = array('page_title' => 'Store', 'page_name' => 'u_store');
			
			$data['pageSpecificJS'] = array();
			$data['pageSpecificCSS'] = array();
			
			return view('common/header',$data)
			.view('users/reseller')
			.view('common/footer');
		}
		return redirect()->to('dashboard');

	}


}
