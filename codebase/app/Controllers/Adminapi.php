<?php

namespace App\Controllers;

use App\Libraries\Common_lib;

class Adminapi extends BaseController
{		
	private $Common_lib;
    private $browserResponse = array('message' => '', 'status' => 'error', 'redirect' => '');
    public function __construct()
    {	

		$this->Common_lib = new Common_lib();
    }

    private function checkValidAJAX(){
		if( !isset($_POST) || !isset($_POST['post_unique_key']) )
			die('Unauthorize Access!!');
	}

    public function index(){
        echo "test";die;

    }
    
    public function createDomain(){

        //echo json_encode($_POST);die();

        //$this->checkValidAJAX();
        if(isset($_POST['domain']) && !empty($_POST['domain'])){

            if(isset($_POST['domain_id']) && $_POST['domain_id'] == 0){
                
                $userPlans = isset($_POST['plans']) ? json_decode($_POST['plans']) : [];

                $no_of_mailbox = getMailboxCount($userPlans);

                $url = MAILCOW_API_URL."api/v1/add/domain";
                $method = "POST";
                $headers = [
                    'accept: application/json',
                    'Content-Type: application/json',
                    'X-API-Key: '.MAILCOW_API_KEY
                ];

                $data = [
                            "active"=> "1",
                            "aliases"=> isset($_POST['aliases']) ? $_POST['aliases'] : "400", //Max. aliases
                            "backupmx"=> "0",
                            "defquota"=> "1024", //Default mailbox quota
                            "description"=> isset($_POST['description']) ? $_POST['description'] : "",
                            "domain"=> strtolower($_POST['domain']),
                            "mailboxes"=> $no_of_mailbox, //isset($_POST['mailboxes']) ? $_POST['mailboxes'] : "10", // Max. possible mailboxes
                            "maxquota"=> isset($_POST['maxquota']) ? $_POST['maxquota'] : "1024", //Max. quota per mailbox (MiB)
                            "quota"=> (1024 * (int)$no_of_mailbox), //"1024", // Domain quota
                            "relay_all_recipients"=> "0",
                            "rl_frame"=> "s",
                            "rl_value"=> "10",
                            "restart_sogo"=> "10",
                            "tags"=> [
                                "tag1",
                                "tag2"
                            ]
                    ];
                
                $response = $this->Common_lib->curlRequest($url, $method, $data, $headers);
                // print_r($response);
                $response = json_decode($response, true);
                if(isset($response[2]) && $response[2]['type'] == "success" ){

                    $dkim_key  = $this->getDkimKey($data['domain']);
                    $iarray = array(
                        'user_id'       => $this->request->getPost('userId'),
                        'domain'        => $data['domain'],
                        'description'   => $data['description'],
                        'mailboxes'     => $data['mailboxes'],
                        'maxquota'      => $data['maxquota'],
                        'dkim_key'      => $dkim_key,
                        'date_created'  => date('Y-m-d H:i:s'),
                    );
                    $this->model->put_data('domains', $iarray);

                    $this->browserResponse['message'] = 'Domain added successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                    $this->browserResponse['message'] = (isset($response[0]['msg'][0]) && $response[0]['msg'][0] == "domain_exists") ?  'Domain already exists' : 'Something went wrong1'; 
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }else{
                    $this->browserResponse['message'] = 'Something went wrong';
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   =  $response;
                }

            }else{ //Update domain
                $this->updateDomain();
            }
        
        }else{
            $this->browserResponse['message'] = 'Email already exists';
			$this->browserResponse['status']   = 'error';
			$this->browserResponse['redirect']   = '';

        }
        echo json_encode($this->browserResponse);die();
    }

    public function updateDomain(){
        $this->checkValidAJAX();
        if(isset($_POST['domain_id']) && !empty($_POST['domain_id'])){

            $domainData = $this->model->select_data( 'id,created_mailbox,mailboxes,domain,description', 'domains', ['id'=> $_POST['domain_id'] ] );
            if(!empty($domainData)){

                $userPlans = isset($_POST['plans']) ? json_decode($_POST['plans']) : [];

                $no_of_mailbox = getMailboxCount($userPlans);

                $url = MAILCOW_API_URL."api/v1/edit/domain";
                $method = "POST";
                $headers = [
                    'accept: application/json',
                    'Content-Type: application/json',
                    'X-API-Key: '.MAILCOW_API_KEY
                ];

                $data = [
                            "attr"=> [
                                "active"=> "1",
                                "aliases"=> isset($_POST['aliases']) ? $_POST['aliases'] : "400", //Max. aliases
                                "backupmx"=> "0",
                                "defquota"=> "1024", //Default mailbox quota
                                "description"=> isset($_POST['description']) ? $_POST['description'] : "",
                                "mailboxes"=> $no_of_mailbox, //isset($_POST['mailboxes']) ? $_POST['mailboxes'] : "10", // Max. possible mailboxes
                                "maxquota"=> isset($_POST['maxquota']) ? $_POST['maxquota'] : "1024", //Max. quota per mailbox (MiB)
                                "quota"=> (1024 * (int)$no_of_mailbox), //"1024", // Domain quota
                                "tags"=> [
                                    "tag1",
                                    "tag2"
                                ]
                            ],
                            "items"=> $domainData[0]['domain']
                        ];
                
                $response = $this->Common_lib->curlRequest($url, $method, $data, $headers);
                
                $response = json_decode($response, true);
                if(!isset($response[0])){
                    $dkim_key  = $this->getDkimKey($domainData[0]['domain']);
                    $iarray = array(
                        'description'   => $data['attr']['description'],
                        'mailboxes'     => $data['attr']['mailboxes'],
                        'maxquota'      => $data['attr']['maxquota'],
                        'dkim_key'      => $dkim_key,
                        'date_updated'  => date('Y-m-d H:i:s'),
                    );
                    $this->model->set_data('domains', $iarray , array('id'=>$_POST['domain_id']) );

                    $this->browserResponse['message'] = 'Domain updated successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                    $this->browserResponse['message'] = isset($response[0]['msg']) ? $response[0]['msg'] : 'Something went wrong';
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }else{
                    $this->browserResponse['message'] = 'Something went wrong';
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }
            }else{
                $this->browserResponse['message'] = 'Domain details not found';
                $this->browserResponse['status']   = 'error';
                $this->browserResponse['redirect']   = '';
            }
        
        }else{
            $this->browserResponse['message'] = 'Email already exists';
			$this->browserResponse['status']   = 'error';
			$this->browserResponse['redirect']   = '';

        }
        echo json_encode($this->browserResponse);die();
    }

    public function getDomains(){
       
		//$this->checkValidAJAX();
        if(isset($_POST['domain_id']) &&  !empty($_POST['domain_id'] )){

            $domainData = $this->model->select_data( 'id,created_mailbox,mailboxes,domain,description,maxquota', 'domains', ['id'=> $_POST['domain_id'] ] );
            if(!empty($domainData)){
                $this->browserResponse['data']      = $domainData[0];
                $this->browserResponse['message']   = 'Domain details fetched successfully';
                $this->browserResponse['status']    = 'success';
                $this->browserResponse['redirect']  = '';
            }else {
                $this->browserResponse['message']   = 'Domain not found';
                $this->browserResponse['status']    = 'error';
                $this->browserResponse['redirect']  = '';
            }
        }else{
            $this->browserResponse['message'] = 'Domain id is required';
            $this->browserResponse['status']   = 'error';
            $this->browserResponse['redirect']   = '';
        }
        echo json_encode($this->browserResponse);die();
    }

    public function getDomainsDetails(){
       
		//$this->checkValidAJAX();
        $domin_id = isset($_POST['domain_id']) ? $_POST['domain_id'] : 'all'; // name of domain

        $url = MAILCOW_API_URL."api/v1/get/domain/".$domin_id;
        $method = "GET";
        $headers = [
            'accept: application/json',
            'X-API-Key: '.MAILCOW_API_KEY
        ];

        $response = $this->Common_lib->curlRequest($url, $method, $data=[], $headers);
        $response = json_decode($response, true);
        if(!empty($response)){
            $this->browserResponse['data'] = $response;
            $this->browserResponse['message'] = 'Domain details fetched successfully';
            $this->browserResponse['status']   = 'success';
            $this->browserResponse['redirect']   = 'reload';
        }else {
            $this->browserResponse['message'] = 'Domain not found';
            $this->browserResponse['status']   = 'error';
            $this->browserResponse['redirect']   = '';
        }
        echo json_encode($this->browserResponse);die();
    }

    public function removeDomain(){
        //echo json_encode($_POST['uniq_id']);die();
        //$this->checkValidAJAX();
        if(isset($_POST['uniq_id']) && !empty($_POST['uniq_id'])){

            $domainData = $this->model->select_data( 'id,created_mailbox,mailboxes,domain', 'domains', ['id'=> $_POST['uniq_id'] ] );
            if(!empty($domainData)){
                $url = MAILCOW_API_URL."api/v1/delete/domain";
                $method = "POST";
                $headers = [
                    'accept: application/json',
                    'Content-Type: application/json',
                    'X-API-Key: '.MAILCOW_API_KEY
                ];

                $data = [ $domainData[0]['domain'] ];
                
                $response = $this->Common_lib->curlRequest($url, $method, $data, $headers);
                //echo $response;die();
                $response = json_decode($response, true);
                if(isset($response[0]) && $response[0]['type'] == "success" ){
                    $this->model->delete_data( 'domains', array('id'=>$domainData[0]['id']));
                    $this->browserResponse['message'] = 'Domain removed successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                    $this->browserResponse['message'] = (isset($response[0]['msg'][0]) && $response[0]['msg'][0] == "domain_not_empty") ?  'Domain not empty' : 'Something went wrong1';
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }
            }else{
                $this->browserResponse['message'] = 'Domain not found';
                $this->browserResponse['status']   = 'error';
                $this->browserResponse['redirect']   = '';
            }
            
            
        } 
        echo json_encode($this->browserResponse);die();
    }

    private function getDkimKey($domain=''){
        $key = '';
		if($domain){
            $url = MAILCOW_API_URL."api/v1/get/dkim/".$domain;
            $method = "GET";
            $headers = [
                'accept: application/json',
                'X-API-Key: '.MAILCOW_API_KEY
            ];
    
            $response = $this->Common_lib->curlRequest($url, $method, $data=[], $headers);
            $response = json_decode($response, true);
            if(!empty($response) && isset($response['dkim_txt'])){
                $key =  $response['dkim_txt'];
            }
        }
        return $key;
    }

    /******MailBox API****/
    
    public function createMailbox(){
        //$this->checkValidAJAX();
        if(isset($_POST['domain_id']) && !empty($_POST['domain_id']) && isset($_POST['name']) && !empty($_POST['name'])){
            
            if(isset($_POST['mailbox_id']) && $_POST['mailbox_id'] == 0){

                if(empty($_POST['password'])){
                    $this->browserResponse['message'] = 'Password is required!';
                    return json_encode($this->browserResponse);
                }

                if(empty($_POST['password2'])){
                    $this->browserResponse['message'] = 'Confirm password is required!';
                    return json_encode($this->browserResponse);
                }

                if( $_POST['password'] != $_POST['password2'] ){
                    $this->browserResponse['message'] = 'Password and confirm password must be same!';
                    return json_encode($this->browserResponse);
                }

                $emailCheck = $this->model->select_data( '*', 'emails', ['domain_id'=> $_POST['domain_id'], 'name' => $_POST['name'] ] );
                if( !empty($emailCheck) ){
                    $this->browserResponse['message'] = 'This mailbox already exist';
                    return json_encode($this->browserResponse);
                }


                $domainData = $this->model->select_data( 'created_mailbox,mailboxes,domain', 'domains', ['id'=> $_POST['domain_id'] ] );
                if( $domainData[0]['created_mailbox'] >= $domainData[0]['mailboxes'] ){
                    $this->browserResponse['message'] = 'Email creating quota exceeded. Your limit is '.$domainData[0]['mailboxes'];
                    return json_encode($this->browserResponse);
                }

                $domainEmails = $this->model->count_all_results('id',array('domain_id' => $_POST['domain_id'],'user_id' => $this->request->getPost('userId')), 'emails');

                $plan_arr = json_decode($_POST['plans']);
                if($domainEmails == 10 && checkPlans( $plan_arr, [4,5] )){
                    $this->browserResponse['message'] = 'Email creating quota exceeded.';
                    return json_encode($this->browserResponse);
                }

                if($domainEmails == 10 && checkPlans( $plan_arr, [6,7] )){
                    $this->browserResponse['message'] = 'Email creating quota exceeded.';
                    return json_encode($this->browserResponse);
                }
                
                $domainName = $domainData[0]['domain'];


                $url = MAILCOW_API_URL."api/v1/add/mailbox";
                $method = "POST";
                $headers = [
                    'accept: application/json',
                    'Content-Type: application/json',
                    'X-API-Key: '.MAILCOW_API_KEY
                ];

                $data = [
                        "active"=> "1",
                        "domain"=> $domainName, // name of domain
                        "local_part"=> $_POST['name'],
                        "name"=> $_POST['name'],
                        "password"=> $_POST['password'],
                        "password2"=> $_POST['password2'],
                        "quota"=> "1024", //( isset($_POST['maxquota'])? $_POST['maxquota'] : 0 ),
                        "force_pw_update"=> "0",
                        "tls_enforce_in"=> "1",
                        "tls_enforce_out"=> "1",
                    ];
                
                $response = $this->Common_lib->curlRequest($url, $method, $data, $headers);
                // echo $response;exit;
                //print_r($response);die;
                $response = json_decode($response, true);
                if(isset($response[1]) && $response[1]['type'] == "success" ){

                    $iarray = array(
                        'user_id'       => $this->request->getPost('userId'),
                        'domain_id'     => $this->request->getPost('domain_id'),
                        'name'          => $data['name'],
                        'email'         => $data['name'].'@'.$domainName,
                        "maxquota"      => $data['quota'],
                        'date_created'  => date('Y-m-d H:i:s'),
                    );
                    $this->model->put_data('emails', $iarray);

                    $this->model->set_data('domains', array('created_mailbox'=> $domainData[0]['created_mailbox']+1 ) , array('id'=>$_POST['domain_id']) );


                    $this->browserResponse['message'] = 'Mailbox added successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                    $message = 'Something went wrong';
                    if(isset($response[0]['msg'][0]) &&  $response[0]['msg'][0] == 'mailbox_quota_left_exceeded'){

                        $message = str_replace("_"," ",$response[0]['msg'][0]);

                    }else if(isset($response[0]['msg'][0]) &&  $response[0]['msg'][0] == 'object_exists'){

                        $message = 'Mailbox already exists';

                    }else if(isset($response[0]['msg'])){

                        $message = $response[0]['msg'];
                    }

                    $this->browserResponse['message'] =  $message;
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }
            }else{
                $this->updateMailbox();
            }
        }else{
            $this->browserResponse['message'] = 'Something went wrong';
            $this->browserResponse['status']   = 'error';
            $this->browserResponse['redirect']   = '';
        }
        echo json_encode($this->browserResponse);die();
    }


    public function updateMailbox(){
        $this->checkValidAJAX();
        if(isset($_POST['mailbox_id']) && !empty($_POST['mailbox_id'])){

            $emailData = $this->model->select_data( 'id,email,name', 'emails', ['id'=> $_POST['mailbox_id'] ] );
            if(!empty($emailData)){

                $url = MAILCOW_API_URL."api/v1/edit/mailbox";
                $method = "POST";
                $headers = [
                    'accept: application/json',
                    'Content-Type: application/json',
                    'X-API-Key: '.MAILCOW_API_KEY
                ];

                $data = [
                            "attr"=> [
                                "active"=> "1",
                                "force_pw_update"=> "0",
                                "name"=> $_POST['name'],
                                //"quota"=> ( isset($_POST['maxquota'])? $_POST['maxquota'] : 0 ),
                                "sogo_access"=> "1",
                                "tags"=>""  
                            ],
                            "items"=> [
                                $emailData[0]['email']
                            ]
                        ];
                
                if(isset($_POST['password']) && !empty($_POST['password']) ){
                    $data['attr']['password'] = $_POST['password'];
                }

                if(isset($_POST['password2']) && !empty($_POST['password2']) ){
                    $data['attr']['password2'] = $_POST['password2'];
                }

                $response = $this->Common_lib->curlRequest($url, $method, $data, $headers);
                $response = json_decode($response, true);
                if(!isset($response[0])){
                    $iarray = array(
                        'name'          => $data['attr']['name'],
                        //"maxquota"      => $data['attr']['quota'],
                        'date_updated'  => date('Y-m-d H:i:s'),
                    );
                    $this->model->set_data('emails', $iarray , array('id'=>$_POST['mailbox_id']) );

                    $this->browserResponse['message'] = 'Email updated successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }if(isset($response[0]) && $response[0]['type'] == "success" ){
                    $iarray = array(
                        'name'          => $data['attr']['name'],
                        //"maxquota"      => $data['attr']['quota'],
                        'date_updated'  => date('Y-m-d H:i:s'),
                    );
                    $this->model->set_data('emails', $iarray , array('id'=>$_POST['mailbox_id']) );

                    $this->browserResponse['message'] = 'Email updated successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                    $message = "Something went wrong";

                    if (isset($response[0]) && is_array($response[0]) && isset($response[0]['msg']) && is_array($response[0]['msg']) && isset($response[0]['msg'][0])) {
                        $message = $response[0]['msg'][0];
                    }

                    if(isset($response[0]['msg']) && $response[0]['msg'] == 'password_complexity'){
                        $message ='Weak password! Use at least 6 characters with a mix of letters, numbers, and symbols';
                    }

                    $this->browserResponse['data'] = $response;
                    $this->browserResponse['message'] = $message;
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }else{
                    $this->browserResponse['data'] = $response;
                    $this->browserResponse['message'] = 'Something went wrong';
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }
            }else{
                $this->browserResponse['message'] = 'Email details not found';
                $this->browserResponse['status']   = 'error';
                $this->browserResponse['redirect']   = '';
            }
        
        }else{
            $this->browserResponse['message'] = 'Email already exists';
			$this->browserResponse['status']   = 'error';
			$this->browserResponse['redirect']   = '';

        }
        echo json_encode($this->browserResponse);die();
    }


    public function getMailbox(){
       
		//$this->checkValidAJAX();
        if(isset($_POST['mailbox_id']) &&  !empty($_POST['mailbox_id'] )){

            $emailData = $this->model->select_data( 'id,email,name,domain_id,maxquota', 'emails', ['id'=> $_POST['mailbox_id'] ] );
            if(!empty($emailData)){
                $this->browserResponse['data']      = $emailData[0];
                $this->browserResponse['message']   = '';
                $this->browserResponse['status']    = 'success';
                $this->browserResponse['redirect']  = '';
            }else {
                $this->browserResponse['message']   = 'Email not found';
                $this->browserResponse['status']    = 'error';
                $this->browserResponse['redirect']  = '';
            }
        }else{
            $this->browserResponse['message'] = 'Mailbox id is required';
            $this->browserResponse['status']   = 'error';
            $this->browserResponse['redirect']   = '';
        }
        echo json_encode($this->browserResponse);die();
    }

    public function removeMailbox(){
        //echo json_encode($_POST);die();
        //$this->checkValidAJAX();
        if(isset($_POST['uniq_id']) && !empty($_POST['uniq_id'])){
            
            $emailCheck = $this->model->select_data( 'id,email,domain_id', 'emails', ['id'=> $_POST['uniq_id'] ] );
            if( !empty($emailCheck) ){

                $url = MAILCOW_API_URL."api/v1/delete/mailbox";
                $method = "POST";
                $headers = [
                    'accept: application/json',
                    'Content-Type: application/json',
                    'X-API-Key: '.MAILCOW_API_KEY
                ];

                $data = [$emailCheck[0]['email'] ];
                
                $response = $this->Common_lib->curlRequest($url, $method, $data, $headers);
                
                $response = json_decode($response, true);
                if(isset($response[0]) && $response[0]['type'] == "success" ){
                    $this->model->delete_data( 'emails', array('id'=>$emailCheck[0]['id']));

                    $domainData = $this->model->select_data( 'created_mailbox,mailboxes,domain', 'domains', ['id'=> $emailCheck[0]['domain_id'] ] );
                    if( !empty($domainData) ){
                        $this->model->set_data('domains', array('created_mailbox'=> $domainData[0]['created_mailbox']-1 ) , array('id'=>$emailCheck[0]['domain_id']) );
                    }
                    
                    $this->browserResponse['message'] = 'Mailbox removed successfully';
                    $this->browserResponse['status']   = 'success';
                    $this->browserResponse['redirect']   = 'reload';
                }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                    $this->browserResponse['message'] = isset($response[0]['msg']) ? $response[0]['msg'] : 'Something went wrong';
                    $this->browserResponse['status']   = 'error';
                    $this->browserResponse['redirect']   = '';
                }
            }
        } 
        echo json_encode($this->browserResponse);die();
    }

    public function getMailboxById(){
       
		//$this->checkValidAJAX();
        $mailbox_email = isset($_POST['mailbox_email']) ? $_POST['mailbox_email'] : 'all';

        $url = MAILCOW_API_URL."api/v1/get/mailbox/".$mailbox_email;
        $method = "GET";
        $headers = [
            'accept: application/json',
            'X-API-Key: '.MAILCOW_API_KEY
        ];

        $response = $this->Common_lib->curlRequest($url, $method, $data=[], $headers);
        $response = json_decode($response, true);
        if(!empty($response)){
            $this->browserResponse['data'] = $response;
            $this->browserResponse['message'] = 'Domain details fetched successfully';
            $this->browserResponse['status']   = 'success';
            $this->browserResponse['redirect']   = 'reload';
        }else {
            $this->browserResponse['message'] = 'Mailbox Not Found';
            $this->browserResponse['status']   = 'error';
            $this->browserResponse['redirect']   = '';
        }
        echo json_encode($this->browserResponse);die();
    }

    public function getMailboxByDomain(){
       
		//$this->checkValidAJAX();
        $domin_id = isset($_POST['domain_id']) ? $_POST['domain_id'] : ''; // name of domain

        $url = MAILCOW_API_URL."api/v1/get/mailbox/all/".$domin_id;
        $method = "GET";
        $headers = [
            'accept: application/json',
            'X-API-Key: '.MAILCOW_API_KEY
        ];

        $response = $this->Common_lib->curlRequest($url, $method, $data=[], $headers);
        $response = json_decode($response, true);
        if(!empty($response)){
            $this->browserResponse['data'] = $response;
            $this->browserResponse['message'] = 'Mailbox details fetched successfully';
            $this->browserResponse['status']   = 'success';
            $this->browserResponse['redirect']   = 'reload';
        }else {
            $this->browserResponse['message'] = 'Mailbox Not Found';
            $this->browserResponse['status']   = 'error';
            $this->browserResponse['redirect']   = '';
        }
        echo json_encode($this->browserResponse);die();
    }

    /******MailBox API****/


    public function domainVerifyOld()
    {
        try {
            // Check if the 'domain' parameter is set and not empty
            if (isset($_POST['domain']) && !empty($_POST['domain'])) {
           
                $domain = filter_var($_POST['domain'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME);

                if (!$domain) {
                    $this->browserResponse['message'] = 'Invalid domain name';
                    $this->browserResponse['status']   = 'error';
                    return json_encode($this->browserResponse);
                }

                $dns_type_map = [
                    DNS_TXT => 'TXT',
                    DNS_MX => 'MX',
                    DNS_CNAME => 'CNAME',
                    DNS_SRV => 'SRV',
                ];
                $response = [];

                // Fetch DNS records for each type
                foreach ($dns_type_map as $dns_constant => $dns_type) {
                    $domain_test = $domain;
                    if($dns_type == 'CNAME'){
                        $domain_test = 'autoconfig.'.$domain;
                    }
                    if($dns_type == 'SRV'){
                        $domain_test = '_autodiscover._tcp.'.$domain;
                    }
                    $records = @dns_get_record($domain_test, $dns_constant);
                    $response[$dns_type] = $records ?: [];
                }

                $this->browserResponse['data'] = $response;
                $this->browserResponse['message'] = 'DNS details fetched successfully';
                $this->browserResponse['status']   = 'success';
                $this->browserResponse['redirect']   = '';
                
            }else{
                $this->browserResponse['message'] = 'Domain parameter is required';
            }
        } catch (Exception $e) {
            
            $this->browserResponse['message'] =  $e->getMessage();
        }

        echo json_encode($this->browserResponse);die();
    }


    public function domainVerify()
    {
        //$this->checkValidAJAX();
        try {
            
            // Check if the 'domain' parameter is set and not empty
            if ( isset($_POST['domain']) && !empty($_POST['domain'])) {
                $dkim = '';
                $domainData = $this->model->select_data( 'dkim_key', 'domains', ['domain'=> $_POST['domain'] ] );
                if(!empty($domainData)){
                    $dkim = $domainData[0]['dkim_key'];
                }
                
                $domain = $_POST['domain']; // Single domain input
                $verify_with = 'mail.smartinbox.co.in';
                $txt1 = 'v=spf1 mx -all'; 
                $txt2 = 'v=DMARC1; p=none'; 

                // Validate the domain name
                if (!filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                    $this->browserResponse['message'] = 'Invalid domain name';
                    return json_encode($this->browserResponse);
                }

                // Define subdomains to query
                $subdomains_arr = [
                    'MX'=>[$domain],
                    "CNAME"=>["autodiscover.$domain","autoconfig.$domain"],
                    "SRV"=>["_autodiscover._tcp.$domain"],
                    "TXT"=>[
                            $domain,
                            "_dmarc.$domain",
                            "dkim._domainkey.$domain"
                    ]
                ];

                // Define the DNS record types to query
                $dns_type_map = [
                    DNS_MX => 'MX',
                    DNS_CNAME => 'CNAME',
                    DNS_SRV => 'SRV',
                    DNS_TXT => 'TXT',
                    
                ];

                $response = [];

                // Fetch DNS records for each subdomain and type
               
                foreach ($dns_type_map as $dns_constant => $dns_type) {

                    $subdomains = $subdomains_arr[$dns_type];
                    
                    foreach ($subdomains as $subdomain) {

                        $records = @dns_get_record($subdomain, $dns_constant);
                        //print_R($records);die;

                        $target = $verify_with;
                        if($dns_type === 'TXT'){

                            if(($subdomain === $domain)){
                                $target = $txt1;
                            }else
                            if((strpos($subdomain, '_dmarc') !== false)){
                                $target = $txt2;
                            }else
                            if((strpos($subdomain, 'dkim') !== false)){
                                $target = $dkim;
                            }else{
                                $target = '';
                            }
                        }

                        if ($records) {
                            foreach ($records as $record) {
                                $verify = false;
                                if($dns_type === 'MX' || $dns_type === 'CNAME' ){
                                    if( isset($record['target']) && $record['target'] === $verify_with){
                                        $verify = true;
                                    }

                                }else if($dns_type === 'SRV'){
                                    if(isset($record['target']) && isset($record['port']) &&  $record['target'] === $verify_with && $record['port'] === 443){
                                        $verify = true;
                                    }
                                }else if($dns_type === 'TXT'){
                                    if($record['txt'] === $txt1){
                                        $verify = true;
                                    }
                                    if($record['txt'] === $txt2){
                                        $verify = true;
                                    }

                                    if($record['txt'] === $dkim){
                                        $verify = true;
                                    }
                                }

                                if(($dns_type === 'TXT' && $subdomain === $domain)){
                                    $target = $txt1;
                                }else
                                if((strpos($subdomain, '_dmarc') !== false)){
                                    $target = $txt2;
                                }else if((strpos($subdomain, 'dkim') !== false)){
                                    $target = $dkim;
                                }else{
                                    $target = $verify_with;  //$record['target'] ?? ($record['txt'] ?? $verify_with);
                                }

                                $response[] = [
                                    'Domain' => $subdomain,
                                    'Record Type' => $dns_type,
                                    'Target' =>$target, //$record['target'] ?? ($record['txt'] ?? $verify_with),
                                    'Priority' => $record['pri'] ?? '—',
                                    'verify' => $verify,
                                    'port'=>$record['port'] ?? '',
                                    'record'=>$record
                                ];
                            }
                        }else{
                            $response[] = [
                                'Domain' => $subdomain,
                                'Record Type' => $dns_type,
                                'Target' => $target,
                                'Priority' => $record['pri'] ?? '—',
                                'verify' => false,
                                'record'=>$records
                            ];
                        }
                    }
                }
                
                // Success response
                $this->browserResponse['data'] = $response;
                $this->browserResponse['message'] = 'DNS details fetched successfully';
                $this->browserResponse['status']   = 'success';
                $this->browserResponse['redirect']   = '';
            } else {
                $this->browserResponse['message'] = 'Domain parameter is required';
            }
        } catch (Exception $e) {
            $this->browserResponse['message'] = $e->getMessage();
        }
        echo json_encode($this->browserResponse);die();
    }

   

    // public function updateUserPreviousDomain($uid=''){
    //     return $re = updateUserPreviousDomain($uid);
    // }


}   