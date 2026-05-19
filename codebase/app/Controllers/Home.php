<?php

namespace App\Controllers;

class Home extends BaseController
{		
	public function p($type='login'){
		if( session()->get('loginstatus') )
			return redirect()->to(base_url('dashboard'));

		$data['pageName'] = ucwords(str_replace('-',' ',$type));
		$data['page_data'] = array('page_title' => 'Login', 'page_name' => 'u_login');
		$data['is_logged_in'] = 0;
		return view('common/auth_header',$data)
		.view('auth/'.$type)
		.view('common/auth_footer');
	}

    public function index(){
		if( session()->get('loginstatus') )
			return redirect()->to('dashboard');
		return redirect()->to('login');
	}

	public function getusers(){
		
		// $userData = ['nau@mailinator.com','o.n.l.i.nenetsmith@gmail.com','oldboy1864@hotmail.com','paulpurvis@inbox.com','wordprof@gmail.com','akinyuah@gmail.com','rdsmgs@gmail.com','wanderlust_wisdom@yahoo.com','Oldmanrobbc@gmail.com','jwt112@gmail.com','smithk780@gmail.com','unicosbooks@gmail.com','stuart@stuartwesselby.com','lotsawebsites@gmail.com','greg.simonds@gmail.com','penguin803@yahoo.com','wcather@outlook.com','jdscentral@gmail.com','jcastel13@aol.com','pmalone99@comcast.net','cool.kimsmith@gmail.com','nowchatallday@gmail.com','gdoctor3@yahoo.com','wendy112277@yahoo.com','lewisjeffreya@gmail.com','ogoimo@gmail.com','rita@ritafelton.com','tpmmrk50@gmail.com','nicedmdigital@gmail.com','tamika.bridgewater@ymail.com','Robf@dotcomecom.com','JohnBurrisJr@gmail.com','simplymakeitlookeasy@hotmail.com','mokh.tlf@gmail.com','mailpeejay@gmail.com','keith.hoodless@ymail.com','keithranney@gmail.com','anthonylamanna29@gmail.com','philtozer@philtozer.com','parees@talktalk.net','mrmoe20@gmail.com','michael.tschugg@yahoo.de','aem.win222@gmail.com','daniellopez76@hotmail.com','dferdinands@hotmail.com','merrickcars@gmail.com','ggeorgiev47@gmail.com','richard@bordertrader.com','simon.lymon@gmail.com','jag5000g@gmail.com','tahjmcvay@outlook.com','d6mith@googlemail.com','info@kingdommuzikgroup.com','Waconzy@live.com','plyons2012@gmail.com','kay@arava-enterprises.com','pedgaid1@gmail.com','0411cm@gmail.com','raj6000s@gmail.com','redvisionmusic@gmail.com','catchburgess@gmail.com','arco@prosperminds.co','dondodando2016@gmail.com','flfoo@yahoo.com','thomasrcoffee@gmail.com','benniejoe4@yahoo.com','janis@trbgolf.com','nikisha@aol.com','fcasalenuovo@ymail.com','howzej@gmail.com','artsbizmail@gmail.com','jtlimey@gmail.com','gfconexoes@gmail.com','browndaphney214@gmail.com','sharpde@infinatesolutions.co.uk','thedidyouknowagency@gmail.com','jbragg47@hotmail.com','ankur.14vicky+amitg@gmail.com','jermi10862@gmail.com','m_tamhane@yahoo.com','phdonmoney@gmail.com','healthyhairsociety@gmail.com','bk@austpromo.com.au','bk@onlinemarketingaust.com.au','cmc@cmclifetrends.com','lawrencesilverman5@gmail.com','sruiz1953@gmail.com','ron21287@gmail.com','tony07333392@gmail.com','hangeskes@gmail.com','OmniTechEnt@gmail.com','mk0081445@gmail.com','roywsmith@gmail.com','jeffreysigler@yahoo.com','kingdominsurance@aol.com','stonebri@verizon.net','jdmatus@yahoo.com','tgebreyes@gmail.com','instructor0214@gmail.com','shieldsbernard622@gmail.com','achos1331@gmail.com','reachashpre@gmail.com'];
		
        foreach($userData as $user){
			$getuser = $this->model->select_data( 'recdata', 'user_records', "recdata LIKE '%".$user."%'" );            
			$data = json_decode($getuser[0]['recdata'], true);

			echo "<pre>";print_r( $data['WP_BUYER_EMAIL']);
			die;
			// $listID = 'GUBNd';

			// $args = array(
			// 	'campaign' => array('campaignId'=>$listID),
			// 	'email' => $data['WP_BUYER_EMAIL'],
			// 	'name'  =>  $data['WP_BUYER_NAME'],
			// 	'dayOfCycle'=>0,
			// );                                                                

			// $data_string = json_encode($args);                                                                                   

			// $ch = curl_init('https://api.getresponse.com/v3/contacts');

			// curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
			// curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
			// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
			// curl_setopt($ch, CURLOPT_HTTPHEADER, array(    
			// 	'X-Auth-Token:api-key 7p55ps3l2j6rvww0e7xyi0ir94pzv6j5',                                                                      
			// 	'Content-Type: application/json',                                                                                
			// 	'Content-Length: ' . strlen($data_string))                                                                       
			// );

			// $result = curl_exec($ch);
            
        }
		echo "done";die;
    }
	
	
}