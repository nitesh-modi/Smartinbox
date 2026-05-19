<?php

namespace App\Controllers;

use App\Libraries\Common_lib;

class Users extends BaseController
{
    private $Common_lib;
	public function __construct(){
		$this->Common_lib = new Common_lib();
    }

    public function index(){

        $data = [];
        $data['glbLib'] = $this->gblLib;
		return view('common/header',$data)
		.view('users/domain')
		.view('common/footer');

    }

}