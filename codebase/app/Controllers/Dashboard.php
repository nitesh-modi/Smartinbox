<?php

namespace App\Controllers;
use App\Libraries\Common_lib;

class Dashboard extends BaseController
{
	private $Common_lib;
	public function __construct(){
		$this->Common_lib = new Common_lib();
    }

    public function index(){
		// if(isset($_GET['test'])){
		// 	echo"<pre>";print_r(count(session()->get('plans')));die;
		// }

		$data['glbLib'] = $this->gblLib;

		$data['pageSpecificCSS'] = array('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css');
		$data['pageSpecificJS']  = array('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js', 'https://cdn.jsdelivr.net/momentjs/latest/moment.min.js', 'https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js');

		$data['page_data'] = array('page_title' => 'Dashboard', 'page_name' => 'u_dashboard');

		$data['total_domains'] = $this->model->count_all_results('id', array('user_id'=> session()->get('id')), 'domains');
		$data['total_emails']  = $this->model->count_all_results('id', array('user_id'=> session()->get('id')), 'emails');

        $data['domains_list'] = $this->model->select_data( '*', 'domains', ['user_id'=> session()->get('id')], array(0, 1), '', array('id', 'desc') );
		$data['emails_list']  = $this->model->select_data( '*', 'emails' , ['user_id'=> session()->get('id')], array(0, 1), '', array('id', 'desc') );

		$data['suggested_products'] = [];

		return view('common/header', $data)
		.view('users/dashboard')
		.view('common/footer');
	}

    public function domains(){

		$data['glbLib'] = $this->gblLib;

		$data['pageSpecificCSS'] = array();
		$data['pageSpecificJS']  = array();

		$data['page_data'] = array('page_title' => 'Domains', 'page_name' => 'u_domains');
		$data['domain_limit'] = getDomainCount(session()->get('plans'));
        $data['domains_list'] = $this->model->select_data( '*', 'domains', ['user_id'=> session()->get('id')] );

		return view('common/header', $data)
		.view('users/domain')
		.view('common/footer');
	}

	public function emails(){

		$data['glbLib'] = $this->gblLib;

		$data['pageSpecificCSS'] = array();
		$data['pageSpecificJS']  = array();

		$data['page_data'] = array('page_title' => 'Emails', 'page_name' => 'u_emails');

		$data['email_limit'] = getMailboxCount(session()->get('plans'));

        $data['emails_list']  = $this->model->select_data( '*', 'emails', ['user_id'=> session()->get('id')] );
        $data['domains_list'] = $this->model->select_data( '*', 'domains', ['user_id'=> session()->get('id')] );

		return view('common/header', $data)
		.view('users/emails')
		.view('common/footer');
	}

	public function profile(){

        $data = [];
        $data['glbLib'] = $this->gblLib;

		$data['pageSpecificCSS'] = array();
		$data['pageSpecificJS']  = array();

		$data['page_data'] = array('page_title' => 'Profile', 'page_name' => 'u_profile');

		$db = \Config\Database::connect(); // Connect to the database
		$builder = $db->table('u_plans');
		$plans_ar = session()->get('plans');

		$builder->whereIn('id', $plans_ar);
		$query = $builder->get();
		$u_plans = $query->getResultArray();

		$data['user_plans'] = $u_plans;

		$data['userDetails'] = $this->model->select_data( '*', 'users', ['u_id'=> session()->get('id')] );
		return view('common/header',$data)
		.view('users/profile')
		.view('common/footer');

    }

	public function domain_selling(){

		$data['glbLib'] = $this->gblLib;

		$data['pageSpecificCSS'] = array();
		$data['pageSpecificJS']  = array();

		$data['page_data'] = array('page_title' => 'Domain Selling', 'page_name' => 'domain_selling');
		$data['domainSellingData'] = $this->model->select_data( '*', 'domain_selling', ['user_id'=> session()->get('id')]);

		return view('common/header', $data)
		.view('users/domain_selling')
		.view('common/footer');
	}

	public function get_domain_details(){

		$data['pageSpecificCSS'] = array();
		$data['pageSpecificJS']  = array();

		$data['page_data'] = array('page_title' => 'Domain Details', 'page_name' => 'get_domain_details');
		$data['domainSellingData'] = $this->model->select_data( '*', 'domain_selling', ['user_id'=> session()->get('id')]);

		if(isset($_GET['search-domains']) && !empty($_GET['search-domains'])){
			$search_domain = $_GET['search-domains'];
			$api_key = "5e983d17781886e2d4669d";
			$url = "https://www.namesilo.com/api/getPrices?version=1&type=xml&key={$api_key}";

			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$response = curl_exec($ch);
			curl_close($ch);

			if ($response === FALSE) {
				die("Error fetching domain pricing data");
			}

			$xml = simplexml_load_string($response);

			if ($xml === FALSE) {
				die("Error parsing XML response");
			}
			// echo"<pre>";print_r($xml->reply->children());die;
			$DomainData = [];
			foreach ($xml->reply->children() as $tld => $priceData) {
				$domain = explode('.', $search_domain)[0];
				$extension = str_replace("_pricing", "", $tld); // Extract extension name
				$full_domain = $domain . '.' . $extension;
				$allExtension = ['com','online','xyz','one','org','art','click','blog','sbs','in','top','info','link','shop','life'];
				if($extension != 'code' || $extension != 'details'){
					if(in_array($extension, $allExtension)){
						$register_price = (string) $priceData->registration;
						$buy_link = "https://www.namesilo.com/domain/search-domains?rid=&query=".urlencode($full_domain)."&x=21&y=12&tlds=com+online+xyz+one+org+art+click+blog+sbs+in+top+info+link+shop+life";
						$DomainData[] = [
							'domain' => $full_domain,
							'extension' => $extension,
							'register_price' => $register_price,
							'buy_link' => $buy_link
						];					
					}
				}
			}
			$data['domainData'] = $DomainData;
			$data['domainName'] = $search_domain;
			// echo"<pre>";print_r($data['domainData']);die;
		}

		return view('landing_page', $data);
	}

	public function whitelabel(){
		if( !checkPlans( session()->get('plans'), [13] ) ){
			return redirect()->back();
		}

		$data['glbLib'] = $this->gblLib;

		$data['pageSpecificCSS'] = array();
		$data['pageSpecificJS']  = array();

		$data['page_data'] = array('page_title' => 'White Label', 'page_name' => 'whitelabel');
		// $data['domainSellingData'] = $this->model->select_data( '*', 'domain_selling', ['user_id'=> session()->get('id')]);

		return view('common/header', $data)
		.view('users/whitelabel')
		.view('common/footer');
	}



}

