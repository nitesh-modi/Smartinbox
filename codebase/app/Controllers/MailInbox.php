<?php

namespace App\Controllers;

use App\Libraries\Common_lib;

class MailInbox extends BaseController
{
    private $Common_lib;
	public function __construct(){
		$this->Common_lib = new Common_lib();
    }

    public function index(){

        $data = [];
        $data['glbLib'] = $this->gblLib;
		return view('common/header',$data)
		.view('mailbox/inbox')
		.view('common/footer');

    }


    public function single_mail(){

        $data = [];
        $data['glbLib'] = $this->gblLib;
		return view('common/header',$data)
		.view('mailbox/single_mail')
		.view('common/footer');

    }

}