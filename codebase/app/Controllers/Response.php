<?php

namespace App\Controllers;
use App\Libraries\ActiveCampaign;

class Response extends BaseController
{		
    
	public function clearSessions(){
	    session_gc();
	}

	// jvzoo IPN
	public function ipn(){ 
		/**

	   *#######################

	   * JvZoo Product ID's

	   *#######################

	   * FE  			    - 418125
	   * FE Golden 			- 418125
	   * PRO      		    - 418419
	   * PRO Gold          	- 418419
	   * Max         		- 418421
	   * Max Gold   		- 418421
	   * Enterprise        	- 418423
	   * Enterprise Gold   	- 418423
	   * BizDomain 			- 418425
	   * DFY 				- 418427
	   * DFY Gold          	- 418427
	   * Agency     	    - 418429
	   * Reseller			- 418431
	   * White label       	- 418485
	   * VIP               	- wso_m6w3gj - removed
	   * Turbo             	- wso_mywm2t - removed
	   * Beast             	- wso_y98vj6 - removed
	   */ 
	   
	   if(isset($_POST['ccustemail']) && isset($_POST['cproditem'])) {

		   $this->model->put_data('user_records' , array('recdata'=>json_encode($_POST),'recemail'=>$_POST['ccustemail'],'recdate'=>date('Y-m-d H:i:s'),'product_id'=>$_POST['cproditem'],'event'=>'jvzoo'));   
	   
		   $userDetails = $this->model->get_data('users' , array('u_email' => $_POST['ccustemail'], 'u_parentid' => 0 ),'*');			

		   $is_fe = $is_fe_golden = $is_oto1 = $is_oto1_gold = $is_oto2 = $is_oto2_gold = $is_oto3 = $is_oto3_gold = $is_oto4 = $is_oto5 = $is_oto5_gold = $is_oto6 = $is_oto7 = $is_oto8 = $is_oto9 = $is_oto10 = $is_oto11 = 0;
  
		   $name = empty($_POST['ccustname'])? 'User' : $_POST['ccustname'];

		   if( $_POST['cproditem'] == '418125' ){
			   $is_fe = 1;
			   //$is_fe_golden = 1;
			   $prodName = SITE_NAME.' - Frontend';

		   } elseif( $_POST['cproditem'] == '418419' ){
			   $is_oto1 = 1;
			  // $is_oto1_gold = 1;
			   $prodName = SITE_NAME.' - PRO';

		   } elseif( $_POST['cproditem'] == '418421' ){
			   $is_oto2 = 1;
			  // $is_oto2_gold = 1;
			   $prodName = SITE_NAME.' - Max';

		   } elseif( $_POST['cproditem'] == '418423' ){
			   $is_oto3 = 1;
			   //$is_oto3_gold = 1;
			   $prodName = SITE_NAME.' - Enterprise';
		   
		   } elseif( $_POST['cproditem'] == '418425' ){
			   $is_oto4 = 1;
			   $prodName = SITE_NAME.' - SmartDomain';

		   } elseif( $_POST['cproditem'] == '418427' ){
			   $is_oto5 = 1;
			   //$is_oto5_gold = 1;
			   $prodName = SITE_NAME.' - DFY';

		   } elseif( $_POST['cproditem'] == '418429' ){
			   $is_oto6 = 1;				
			   $prodName = SITE_NAME.' - Agency';

		   } elseif( $_POST['cproditem'] == '418431' ){
			   $is_oto7 = 1;				
			   $prodName = SITE_NAME.' - Reseller';

		   } elseif( $_POST['cproditem'] == '418485' ){
			   $is_oto8 = 1;				
			   $prodName = SITE_NAME.' - White Label';

		   }


		   if(empty($userDetails)) { // NEW USER

			   $password = substr(md5(date('his')), 0, 8);

			   $user_details = array( 
				   'u_name' 			=> $name,
				   'u_email' 			=> $_POST['ccustemail'],
				   'u_password' 		=> md5($password),
				   'u_status' 			=> 1,
				   'u_type' 			=> 2,
				   'is_fe'				=> $is_fe,
				   'is_fe_golden'      => $is_fe_golden,
				   'is_oto1'			=> $is_oto1,
				   'is_oto1_gold'		=> $is_oto1_gold,
				   'is_oto2'			=> $is_oto2,
				   'is_oto2_gold'		=> $is_oto2_gold,
				   'is_oto3'			=> $is_oto3,
				   'is_oto3_gold'		=> $is_oto3_gold,
				   'is_oto4'			=> $is_oto4,
				   'is_oto5'			=> $is_oto5,
				   'is_oto5_gold'		=> $is_oto5_gold,
				   'is_oto6'			=> $is_oto6,
				   'is_oto7'			=> $is_oto7,
				   'is_oto8'			=> $is_oto8,
				   'is_oto9'			=> $is_oto9,
				   'is_oto10'			=> $is_oto10,
				   'is_oto11'			=> $is_oto11,
				   'u_purchaseddate' 	=> date('Y-m-d H:i:s'),
				   'u_planupdate_date' => date('Y-m-d H:i:s')
			   );

			   $this->model->put_data('users' , $user_details);   
			   
			   /* GetResponse */

			   $listID = 'GUBNd'; // AiSales List Token

			   $args = array(
				   'campaign' => array('campaignId'=>$listID),
				   'email' => $_POST['ccustemail'],
				   'name'  =>  $_POST['ccustname'],
				   'dayOfCycle'=>0,
			   );                                                                

			   $data_string = json_encode($args);                                                                                   

			   $ch = curl_init('https://api.getresponse.com/v3/contacts');

			   curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
			   curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
			   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
			   curl_setopt($ch, CURLOPT_HTTPHEADER, array(    
				   'X-Auth-Token:api-key 7p55ps3l2j6rvww0e7xyi0ir94pzv6j5',                                                                      
				   'Content-Type: application/json',                                                                                
				   'Content-Length: ' . strlen($data_string))                                                                       
			   );

			   $result = curl_exec($ch);

			   /* GetResponse */

			   
		   }else { // OLD USER

				if( $_POST['cproditem'] == '418125' ){
					$is_fe = 1;
					//$is_fe_golden = 1;				
				}else{
					$is_fe = $userDetails[0]['is_fe'];
					//$is_fe_golden = $userDetails[0]['is_fe_golden'];
				}
				
				if( $_POST['cproditem'] == '418419' ){
					$is_oto1 = 1;
					//$is_oto1_gold = 1;
				}else{
					$is_oto1 = $userDetails[0]['is_oto1'];
					//$is_oto1_gold = $userDetails[0]['is_oto1_gold'];
				}
			   
				if( $_POST['cproditem'] == '418421' ){
					$is_oto2 = 1;
					//$is_oto2_gold = 1;
				}else{
					$is_oto2 = $userDetails[0]['is_oto2'];
					//$is_oto2_gold = $userDetails[0]['is_oto2_gold'];
				}
			   
				if( $_POST['cproditem'] == '418423' ){
					$is_oto3 = 1;
					//$is_oto3_gold = 1;
				}else{
					$is_oto3 = $userDetails[0]['is_oto3'];
					//$is_oto3_gold = $userDetails[0]['is_oto3_gold'];
				}
			   
			    if( $_POST['cproditem'] == '418425' ){
				   $is_oto4 = 1;
				}else{
				   $is_oto4 = $userDetails[0]['is_oto4'];
				}
			   
				if( $_POST['cproditem'] == '418427' ){
					$is_oto5 = 1;
					//$is_oto5_gold = 1;
				}else{
					$is_oto5 = $userDetails[0]['is_oto5'];
					//$is_oto5_gold = $userDetails[0]['is_oto5_gold'];
				}

				if( $_POST['cproditem'] == '418429' )
					$is_oto6 = 1;				
				else
					$is_oto6 = $userDetails[0]['is_oto6'];				
				
				if( $_POST['cproditem'] == '418431' )
					$is_oto7 = 1;				
				else
					$is_oto7 = $userDetails[0]['is_oto7'];				
				
				if( $_POST['cproditem'] == '418485' )
					$is_oto8 = 1;				
				else
					$is_oto8 = $userDetails[0]['is_oto8'];				
			   
			   
		   
			   $uid = $userDetails[0]['u_id'];

			   $user_details = array( 
				   'u_status' 			=> 1,
				   'is_fe'				=> $is_fe,
				   'is_fe_golden'       => $is_fe_golden,
				   'is_oto1'			=> $is_oto1,
				   'is_oto1_gold'		=> $is_oto1_gold,
				   'is_oto2'			=> $is_oto2,
				   'is_oto2_gold'		=> $is_oto2_gold,
				   'is_oto3'			=> $is_oto3,
				   'is_oto3_gold'		=> $is_oto3_gold,
				   'is_oto4'			=> $is_oto4,
				   'is_oto5'			=> $is_oto5,
				   'is_oto5_gold'		=> $is_oto5_gold,
				   'is_oto6'			=> $is_oto6,
				   'is_oto7'			=> $is_oto7,
				   'is_oto8'			=> $is_oto8,
				   'is_oto9'			=> $is_oto9,
				   'is_oto10'			=> $is_oto10,
				   'is_oto11'			=> $is_oto11,
				   'u_planupdate_date' => date('Y-m-d H:i:s')
			   );

			   $password = "EXISTING password will work"; 
			   $this->model->set_data('users' , $user_details ,array('u_id' => $uid));

			   updateUserPreviousDomain($uid); // update previous added domain
			   
		   } 

		   $user_email = strtolower($_POST['ccustemail']);
		   
		   $body  = '<p>Hello '.$name.',</p>';
		   $body .= '<p>Thank you for buying - '.$prodName.'.</p>';
		   $body .= '<p> Here are your login details <br/> ';
		   $body .= 'Login URL : '.base_url('login').'<br/>';
		   $body .= 'Email     : '.$user_email.'<br/>';
		   $body .= 'Password  : '.$password.'<br/>';
		   if( isset( $user_details['u_apikey'] ) ){
			   $body .= '<p>Here is your purchase code for Ai Sales Store: '.$user_details['u_apikey'].' <br/> ';
		   }
		   $body .= '</p>';
		   $body .= '<p>You can change your password from your accounts page.</p>';
		   $body .= '<p>To your success.<br/>Team, '.SITE_NAME.'</p>';

		   sendUserEmailMandrill($user_email,'Product Access ['.SITE_NAME.']',$body);

	   }
	   else {
		   $this->model->put_data('user_records' , array('recdata'=>json_encode($_POST),'event'=>'Invalid'));
		   echo 'Ooops something went wrong.';
	   }
    }

	// warriorplus IPN
    public function ipn_wp(){
         /**

        *#######################

        * JvZoo Product ID's

        *#######################

		* FE  			    - wso_qjl2vt
        * FE Golden 		- wso_t735zg
        * PRO      		    - wso_wz7l0p
        * PRO Gold          - wso_wfbvnj
        * Max         		- wso_mk1832
        * Max Gold   		- wso_b02lvs
        * Enterprise        - wso_jx4l7p
        * Enterprise Gold   - wso_hsc3g5
		* BizDomain 		- wso_cc5p9x
        * DFY 				- wso_jcdw1p
        * DFY Gold          - wso_qhsf8w
        * Agency     	    - wso_kn6p55
        * Reseller			- wso_f45s0z
        * White label       - wso_pdqvnj
        * VIP               - wso_m6w3gj
		* Turbo             - wso_mywm2t
		* Beast             - wso_y98vj6
        */ 
		
        if(isset($_POST['WP_BUYER_EMAIL']) && isset($_POST['WP_ITEM_NUMBER'])) {

			$this->model->put_data('user_records' , array('recdata'=>json_encode($_POST),'recemail'=>$_POST['WP_BUYER_EMAIL'],'recdate'=>date('Y-m-d H:i:s'),'product_id'=>$_POST['WP_ITEM_NUMBER'],'event'=>'warriorplus'));   
		
			$userDetails = $this->model->get_data('users' , array('u_email' => $_POST['WP_BUYER_EMAIL'], 'u_parentid' => 0 ),'*');			

			$is_fe = $is_fe_golden = $is_oto1 = $is_oto1_gold = $is_oto2 = $is_oto2_gold = $is_oto3 = $is_oto3_gold = $is_oto4 = $is_oto5 = $is_oto5_gold = $is_oto6 = $is_oto7 = $is_oto8 = $is_oto9 = $is_oto10 = $is_oto11 = 0;
   

            $name = empty($_POST['WP_BUYER_NAME'])? 'User' : $_POST['WP_BUYER_NAME'];

			if( $_POST['WP_ITEM_NUMBER'] == 'wso_qjl2vt' ){
				$is_fe = 1;
				$prodName = SITE_NAME.' - Frontend';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_t735zg' ){
				$is_fe_golden = 1;
				$prodName = SITE_NAME.' - FE Golden';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_wz7l0p' ){
				$is_oto1 = 1;
				$prodName = SITE_NAME.' - PRO';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_wfbvnj' ){
				$is_oto1_gold = 1;
				$prodName = SITE_NAME.' - PRO Gold';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_mk1832' ){
				$is_oto2 = 1;
				$prodName = SITE_NAME.' - Max';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_b02lvs' ){
				$is_oto2_gold = 1;
				$prodName = SITE_NAME.' - Max Gold';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_jx4l7p' ){
				$is_oto3 = 1;
				$prodName = SITE_NAME.' - Enterprise';
			
			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_hsc3g5' ){
				$is_oto3_gold = 1;
				$prodName = SITE_NAME.' - Enterprise Gold';
			
			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_cc5p9x' ){
				$is_oto4 = 1;
				$prodName = SITE_NAME.' - BizDomain';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_jcdw1p' ){
				$is_oto5 = 1;
				$prodName = SITE_NAME.' - DFY';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_qhsf8w' ){
				$is_oto5_gold = 1;
				$prodName = SITE_NAME.' - DFY Gold';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_kn6p55' ){
				$is_oto6 = 1;				
				$prodName = SITE_NAME.' - Agency';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_f45s0z' ){
				$is_oto7 = 1;				
				$prodName = SITE_NAME.' - Reseller';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_pdqvnj' ){
				$is_oto8 = 1;				
				$prodName = SITE_NAME.' - White Label';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_m6w3gj' ){
				$is_oto9 = 1;				
				$prodName = SITE_NAME.' - VIP';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_mywm2t' ){
				$is_oto10 = 1;				
				$prodName = SITE_NAME.' - Turbo';

			} elseif( $_POST['WP_ITEM_NUMBER'] == 'wso_y98vj6' ){
				$is_oto11 = 1;				
				$prodName = SITE_NAME.' - Beast Edition';
			} 


			if(empty($userDetails)) { // NEW USER

				$password = substr(md5(date('his')), 0, 8);

				$user_details = array( 
					'u_name' 			=> $name,
					'u_email' 			=> $_POST['WP_BUYER_EMAIL'],
					'u_password' 		=> md5($password),
					'u_status' 			=> 1,
					'u_type' 			=> 2,
					'is_fe'				=> $is_fe,
					'is_fe_golden'      => $is_fe_golden,
					'is_oto1'			=> $is_oto1,
					'is_oto1_gold'		=> $is_oto1_gold,
					'is_oto2'			=> $is_oto2,
					'is_oto2_gold'		=> $is_oto2_gold,
					'is_oto3'			=> $is_oto3,
					'is_oto3_gold'		=> $is_oto3_gold,
					'is_oto4'			=> $is_oto4,
					'is_oto5'			=> $is_oto5,
					'is_oto5_gold'		=> $is_oto5_gold,
					'is_oto6'			=> $is_oto6,
					'is_oto7'			=> $is_oto7,
					'is_oto8'			=> $is_oto8,
					'is_oto9'			=> $is_oto9,
					'is_oto10'			=> $is_oto10,
					'is_oto11'			=> $is_oto11,
					'u_purchaseddate' 	=> date('Y-m-d H:i:s'),
					'u_planupdate_date' => date('Y-m-d H:i:s')
				);

				$this->model->put_data('users' , $user_details);   
				
				/* GetResponse */

				$listID = 'GUBNd'; // AiSales List Token

				$args = array(
					'campaign' => array('campaignId'=>$listID),
					'email' => $_POST['WP_BUYER_EMAIL'],
					'name'  =>  $_POST['WP_BUYER_NAME'],
					'dayOfCycle'=>0,
				);                                                                

				$data_string = json_encode($args);                                                                                   

				$ch = curl_init('https://api.getresponse.com/v3/contacts');

				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
				curl_setopt($ch, CURLOPT_HTTPHEADER, array(    
					'X-Auth-Token:api-key 7p55ps3l2j6rvww0e7xyi0ir94pzv6j5',                                                                      
					'Content-Type: application/json',                                                                                
					'Content-Length: ' . strlen($data_string))                                                                       
				);

				$result = curl_exec($ch);

				/* GetResponse */

				
			}else { // OLD USER

				if( $_POST['WP_ITEM_NUMBER'] == 'wso_qjl2vt' )
					$is_fe = 1;				
				else
					$is_fe = $userDetails[0]['is_fe'];
					
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_t735zg' )
					$is_fe_golden = 1;
				else
					$is_fe_golden = $userDetails[0]['is_fe_golden'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_wz7l0p' )
					$is_oto1 = 1;
				else
					$is_oto1 = $userDetails[0]['is_oto1'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_wfbvnj' )
					$is_oto1_gold = 1;
				else
					$is_oto1_gold = $userDetails[0]['is_oto1_gold'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_mk1832' )
					$is_oto2 = 1;
				else
					$is_oto2 = $userDetails[0]['is_oto2'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_b02lvs' )
					$is_oto2_gold = 1;
				else
					$is_oto2_gold = $userDetails[0]['is_oto2_gold'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_jx4l7p' )
					$is_oto3 = 1;
				else
					$is_oto3 = $userDetails[0]['is_oto3'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_hsc3g5' )
					$is_oto3_gold = 1;
				else
					$is_oto3_gold = $userDetails[0]['is_oto3_gold'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_cc5p9x' )
					$is_oto4 = 1;
				else
					$is_oto4 = $userDetails[0]['is_oto4'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_jcdw1p' )
					$is_oto5 = 1;
				else
					$is_oto5 = $userDetails[0]['is_oto5'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_qhsf8w' )
					$is_oto5_gold = 1;
				else
					$is_oto5_gold = $userDetails[0]['is_oto5_gold'];
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_kn6p55' )
					$is_oto6 = 1;				
				else
					$is_oto6 = $userDetails[0]['is_oto6'];				
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_f45s0z' )
					$is_oto7 = 1;				
				else
					$is_oto7 = $userDetails[0]['is_oto7'];				
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_pdqvnj' )
					$is_oto8 = 1;				
				else
					$is_oto8 = $userDetails[0]['is_oto8'];				
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_m6w3gj' )
					$is_oto9 = 1;				
				else
					$is_oto9 = $userDetails[0]['is_oto9'];				
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_mywm2t' )
					$is_oto10 = 1;				
				else
					$is_oto10 = $userDetails[0]['is_oto10'];				
				
				if( $_POST['WP_ITEM_NUMBER'] == 'wso_y98vj6' )
					$is_oto11 = 1;
				else
					$is_oto11 = $userDetails[0]['is_oto11'];
			
				$uid = $userDetails[0]['u_id'];

				$user_details = array( 
					'u_status' 			=> 1,
					'is_fe'				=> $is_fe,
					'is_fe_golden'      => $is_fe_golden,
					'is_oto1'			=> $is_oto1,
					'is_oto1_gold'		=> $is_oto1_gold,
					'is_oto2'			=> $is_oto2,
					'is_oto2_gold'		=> $is_oto2_gold,
					'is_oto3'			=> $is_oto3,
					'is_oto3_gold'		=> $is_oto3_gold,
					'is_oto4'			=> $is_oto4,
					'is_oto5'			=> $is_oto5,
					'is_oto5_gold'		=> $is_oto5_gold,
					'is_oto6'			=> $is_oto6,
					'is_oto7'			=> $is_oto7,
					'is_oto8'			=> $is_oto8,
					'is_oto9'			=> $is_oto9,
					'is_oto10'			=> $is_oto10,
					'is_oto11'			=> $is_oto11,
					'u_planupdate_date' => date('Y-m-d H:i:s')
				);

				$password = "EXISTING password will work"; 
                $this->model->set_data('users' , $user_details ,array('u_id' => $uid));

				updateUserPreviousDomain($uid); // update previous added domain
				
			} 

			$user_email = strtolower($_POST['WP_BUYER_EMAIL']);
            
			$body  = '<p>Hello '.$name.',</p>';
			$body .= '<p>Thank you for buying - '.$prodName.'.</p>';
			$body .= '<p> Here are your login details <br/> ';
            $body .= 'Login URL : '.base_url('login').'<br/>';
            $body .= 'Email     : '.$user_email.'<br/>';
            $body .= 'Password  : '.$password.'<br/>';
			if( isset( $user_details['u_apikey'] ) ){
				$body .= '<p>Here is your purchase code for Ai Sales Store: '.$user_details['u_apikey'].' <br/> ';
			}
            $body .= '</p>';
            $body .= '<p>You can change your password from your accounts page.</p>';
			$body .= '<p>To your success.<br/>Team, '.SITE_NAME.'</p>';

			sendUserEmailMandrill($user_email,'Product Access ['.SITE_NAME.']',$body);

		}
		else {
			$this->model->put_data('user_records' , array('recdata'=>json_encode($_POST),'event'=>'Invalid'));
            echo 'Ooops something went wrong.';
        }
    }
    
    private function checkValidAJAX(){
		if( !isset($_POST) )
			die('Unauthorize Access!!');
	}

	public function test(){
		$resp = createAutoleadFindrUser( 'just@mailinator.com',  'just');
		print_r($resp);
	}

	public function test_mail_b(){
		$user_email = 'nitesh.modi@pixelnx.com';
		$name = "Test Name";
		$prodName = "Test prod";
		$password = "123456";

		$body  = '<p>Hello '.$name.',</p>';
		$body .= '<p>Thank you for buying - '.$prodName.'.</p>';
		$body .= '<p> Here are your login details <br/> ';
		$body .= 'Login URL : '.base_url('login').'<br/>';
		$body .= 'Email     : '.$user_email.'<br/>';
		$body .= 'Password  : '.$password.'<br/>';
		$body .= '</p>';
		$body .= '<p>You can change your password from your accounts page.</p>';
		$body .= '<p>To your success.<br/>Team, '.SITE_NAME.'</p>';

		$resp = sendUserEmailMandrill($user_email,'Product Access ['.SITE_NAME.']',$body);
		print_r($resp);die;
	}	
	
	
}