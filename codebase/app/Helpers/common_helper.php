<?php
function sendUserEmailMandrill($to='', $subject = '', $body = '',$fromname='Smartinbox'){
    $tos[] = array(
    'email' => $to,
    'name' => '',
    'type' => 'to'
    );
    $message = array(
    'html' => $body,	
    'subject' => $subject,
    'from_email' => 'info@smartinbox.co.in',
    'from_name' => $fromname,
    'to' =>$tos,
    ); 	   
    $POSTFIELDS = array(
    'key' => 'md-E9iWxfU-RG7Kc3SbE-ovAQ', // 'md-oqVXrMUI1F3qND5ony4kZg',
    'message' => $message
    );
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://mandrillapp.com/api/1.0/messages/send.json');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($POSTFIELDS));

    $headers = array();
    $headers[] = 'Content-Type: application/x-www-form-urlencoded';
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

function send_mail_smtp( $htmldata, $mail, $data, $attachments = array(), $replaces = array() ){
	try{
		

        $to_ar = explode('(', $mail['email']);
		if (!isset($to_ar[0]) || !isset($to_ar[1])){

        }

        $email = \Config\Services::email();
        $email->setTo(rtrim($to_ar[1],")"));
        $email->setFrom($data['from_email'], $data['from_name']);
        
        $email->setSubject($mail['subject']);
        $email->setMessage($htmldata);
        if ($email->send()) 
		{
            return 'Email successfully sent';
        } 
		else 
		{
            $data = $email->printDebugger(['headers']);
            return false;
        }
	
	}catch(Exception $e){
		return false;	
	}
} 

function send_mail_smtp_1( $subject, $htmldata, $to, $sender_details ){
	try{
        
        $strSesFromName = $sender_details['user_name'];
		$strSesFromEmail = $sender_details['user_email'];

        $to_ar = explode('(', $to);
		if (!isset($to_ar[0]) || !isset($to_ar[1]))
			return ['status' => 'error', 'message' => 'Please provide valid email format e.g. name (user@mail.com) '];

        $email = \Config\Services::email();
        $email->setTo(rtrim($to_ar[1],")"));
        $email->setFrom($strSesFromEmail, $strSesFromName);
        
        $email->setSubject($subject);
        $email->setMessage($htmldata);
        if ($email->send()) 
		{
            return ['status' => 'success', 'message' => 'Mail Sent Successfully', 'redirect' => 'reload'];
        } 
		else 
		{
            $data = $email->printDebugger(['headers']);
            return ['status' => 'success', 'message' => 'Something went wrong Please try again later'];
            
            // return false;
        }
	
	}catch(Exception $e){
		return false;	
        return ['status' => 'success', 'message' => 'Something went wrong Please try again later'];
	}
} 

function generateString($len=8){
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
    $randomString = ''; 
  
    for ($i = 0; $i < $len; $i++) { 
        $index = rand(0, strlen($characters) - 1); 
        $randomString .= $characters[$index]; 
    } 
  
    return $randomString;
}

function getImageExtension($imgName='a.jpg'){
    $temp = explode('.',$imgName);
    $temp = array_reverse($temp);
    return '.'.$temp[0];
}

function withoutext( $filename ){
    $withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $filename);
    return $withoutExt;
}

function slugify($text){
	
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) {
      return 'n-a';
    }
    return $text;
}

function encryptPostUrl($url){
    $url = strrev($url);
    $ciphering = "AES-128-CTR";
    $options = 0;
    return openssl_encrypt($url, $ciphering,ENCRYPTION_KEY, $options, ENCRYPTION_IV);
}

function decryptPostUrl($url){
    $ciphering = "AES-128-CTR";
    $options = 0;
    $url = openssl_decrypt ($url, $ciphering,ENCRYPTION_KEY , $options, ENCRYPTION_IV);
    return strrev($url);
}

function checkPlans($plans_ar, $checkwhat){
    if( empty($plans_ar) ){
        $plans_ar = [];
    }
    $check_plans = array_intersect($plans_ar, $checkwhat);
    if( !empty($check_plans) )
        return true;
    return false;
} 

function checkOnlyFE($plans_ar){
    if( count( $plans_ar ) == 1 && $plans_ar[0] == '1' ){
        return true;
    }
    return false;
}

function getDomainCount($userPlans) {
    $defaultDomainCount = 1;

    // Define the plan-to-domain mapping
    $planDomainMapping = [
        1 => 1,   // FE
        2 => 1,   // OTO1 Pro
        3 => 1,   // OTO1 Pro Gold
        4 => 5,   // OTO2 Max
        5 => 10,  // OTO2 Max Gold
        6 => 10,  // OTO3 Enterprise
        7 => 100,  // OTO3 Enterprise Gold
        14 => 1,  // FE Golden
    ];

    $maxDomainCount = $defaultDomainCount;

    // Prioritize plans in reverse order
    $prioritizedPlans = [7, 6, 5, 4, 3, 2, 14, 1]; // Prioritize OTO3 first, then OTO2, etc.

    foreach ($prioritizedPlans as $planId) {
        if (checkPlans($userPlans, [$planId])) {
            $maxDomainCount = $planDomainMapping[$planId];
            break; // Stop once the first matching plan is found
        }
    }

    return $maxDomainCount;
}

function getMailboxCount($userPlans) {
    $defaultMailboxCount = 1;
    $planMailboxMapping = [
        1 => 1,   // FE
        2 => 5,   // OTO1 Pro
        3 => 5,   // OTO1 Pro Gold
        4 => 50,   // OTO2 Max
        5 => 50,   // OTO2 Max Gold
        6 => 100,  // OTO3 Enterprise
        7 => 1000, // OTO3 Enterprise Gold
        14 => 1,  // FE Gold
    ];

    $maxMailboxCount = $defaultMailboxCount;

    // Prioritize last OTO access (e.g., OTO3 in this case)
    $prioritizedPlans = [7, 6, 5, 4, 3, 2, 14, 1]; // Reverse order to prioritize OTO3 first

    foreach ($prioritizedPlans as $planId) {
        if (checkPlans($userPlans, [$planId])) {
            $maxMailboxCount = $planMailboxMapping[$planId];
            break; // Stop once the first matching plan is found
        }
    }

    return $maxMailboxCount;
}

function getDomainCountOld($userPlans) {
    $defaultDomainCount = 1;

    // Define the plan-to-domain mapping
    $planDomainMapping = [
        1 => 1,   // FE
        2 => 1,   // OTO1
        3 => 100, // OTO2
        4 => 10,  // OTO3
        14 => 1,  // FE Golden
    ];

    $maxDomainCount = $defaultDomainCount;

    foreach ($planDomainMapping as $planId => $domainCount) {
        if (checkPlans($userPlans, [$planId]) && $domainCount > $maxDomainCount) {
            $maxDomainCount = $domainCount;
        }
    }

    return $maxDomainCount;
}

function getMailboxCountOld($userPlans) {
    $defaultMailboxCount = 1;
    $planMailboxMapping = [
        1 => 1,   // FE
        2 => 5,   // OTO1
        3 => 1,  // OTO2
        4 => 100,  // OTO3
        14 => 1,   // FE Golden
    ];

    $maxMailboxCount = $defaultMailboxCount;
    foreach ($planMailboxMapping as $planId => $mailboxCount) {
        if (checkPlans($userPlans, [$planId]) && $mailboxCount > $maxMailboxCount) {
            $maxMailboxCount = $mailboxCount;
        }
    }

    return $maxMailboxCount;
}


function autoLeadEncryptor($action, $string){
    $output = false;
    $encrypt_method = "AES-256-CBC";
    //pls set your unique hashing key
    $secret_key = 'autoleadfindr';
    $secret_iv = 'autoleadfindr@12345#';

    // hash
    $key = hash('sha256', $secret_key);

    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    //do the encyption given text/string/number
    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } else if ($action == 'decrypt') {
        //decrypt the given text/string/number
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }
    return $output;
}

function createAutoleadFindrUser($email = '', $name = 'User'){
    if( $email != '' ){

        $data = array(
            'ccustemail' => $email,
            'cproditem' => '409573',
            'ccustname' => $name,
        );

        $url = 'https://autoleadfindr.com/AiSalesIpn/createUserFromExternalSrc';

        $curl = curl_init();
        $curlArr = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => [],
        ];
        $isNotEncoded = 1;
        if(isset($data) && $data != ''){
            if(is_array($data) && !isset($isNotEncoded)){
                $data = json_encode($data);
            }
            
            $curlArr[CURLOPT_POSTFIELDS] = $data;
        }
        // echo"<pre>";
        // print_r($curlArr);
        
        curl_setopt_array($curl, $curlArr);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        if ($err) {
            return $err;
        } else {
            return $response; 
        }
    }
}

function plansCheckArrayGet($user_id){

    $modal = new \App\Models\Qdb;
    
    $fields  = $modal->aggregate_data('u_plans' , 'db_col' , 'GROUP_CONCAT', array('activated' => 1));
    $plan_ar = $modal->select_data($fields, 'users', array('u_id' => $user_id ));
    $plan_ar_1 = []; 
    $i = 1;
    if( !empty( $plan_ar ) )
        foreach ($plan_ar[0] as $k => $v) {
            if( $v ) $plan_ar_1[] = $i;
            $i++; 
        }
    return $plan_ar_1;
}

function folder_exist($folder)
{
    $path = realpath($folder);
    if($path !== false AND is_dir($path))
        return $path;

    return false;
}

  function sendToAutoResponder($user_email,$user_name,$w_id,$type){
    $CI =& get_instance();
    $web_res = $CI->DBfile->get_data('website',array('w_id'=>$w_id),$type.',w_userid');
    $w_list_data = $web_res[0][$type] != '' ? json_decode($web_res[0][$type],true) : array();

    if(!empty($w_list_data)){
        if( $w_list_data['ar'] != '' && $w_list_data['ar'] != '0' && $w_list_data['listid'] != '' && $w_list_data['listid'] != '0' )
        {
            $res = $CI->DBfile->get_data('autoresponder',array('m_id' => $web_res[0]['w_userid'], 'mkey' => 'autoresponder'));
            $data = (array) json_decode( $res[0]['value'] );
            if(!empty($data[$w_list_data['ar']])){

                $_POST['email'] = $user_email;
                $_POST['listid'] = $w_list_data['listid'];
                $_POST['name'] = $user_name;

                $api = (array) $data[$w_list_data['ar']];
                $pathArr = explode('application',__DIR__);
                require_once $pathArr[0].'application/controllers/subscriber/subscriber.php';
                $objlist = new subscriber();
                $response = $objlist->switch_responder($api, 'subsCribe', $w_list_data['ar'] );
            }
        }
    }
  }

  function getUniqueCommaSepratedString($string1, $string2, $remove_value){
        $array1 	= explode(",", rtrim( $string1 ));
        $array2 	= explode(",", rtrim( $string2 ));
        $unique_ar  = array_unique( array_merge($array1,$array2) );
        if( $remove_value != false && ($key = array_search($remove_value, $unique_ar)) !== false )
            unset($unique_ar[$key]);
        $final_str  = implode( ",", $unique_ar );
        return ltrim( rtrim( $final_str , ','), ',' );
  }

  function getAiResponse($inputText='', $openAIKey){
    if($inputText != "") {
        $msg = array(array(
            "role" => "user",
            "content" => $inputText,
        ));
        $model = "gpt-4o-mini";
        $args = array(
            "model" => $model,
            "messages"=> $msg,
            "temperature"=>0.2,
            "n"=>1
        );
        $url = 'https://api.openai.com/v1/chat/completions';
                                                                        
        $data_string = json_encode($args);  
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                       
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                         
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer '.$openAIKey.'',
        'Content-Type: application/json'
        ));
        $result = curl_exec($ch);
        $response = json_decode($result,true);
        // return $response;
        if(isset($response['choices'])){
            $content   = trim($response['choices'][0]['message']['content']);
            // $finalData = json_decode($content,true);
            // return $finalData;
            $content   = extractJsonStringData($content);
            $finalData = json_decode($content,true);
            return $finalData;
            // return str_replace('"', '', trim($response['choices'][0]['message']['content']));
        }
        else
            return ['bot_msg_resp' => 400,  'page_msg_resp'=> '400'];
    }
    else
        return ['bot_msg_resp' => 401,  'page_msg_resp'=> '401'];
    die();
  }
   function extractJsonStringData($str) {
        $regex = '/```json([\s\S]*?)```/';
        preg_match($regex, $str, $match);
        //print_r($match);
        return isset($match[1]) ? trim($match[1]) : null;
    }

    function htmlToPlainText($str){
        $str = str_replace('&nbsp;', ' ', $str);
        $str = html_entity_decode($str, ENT_QUOTES | ENT_COMPAT , 'UTF-8');
        $str = html_entity_decode($str, ENT_HTML5, 'UTF-8');
        $str = html_entity_decode($str);
        $str = htmlspecialchars_decode($str);
        $str = strip_tags($str);

        return $str;
    }

    function limit_text($text, $limit, $read_more_meta = '') {
        if (str_word_count($text, 0) > $limit) {
            $words = str_word_count($text, 2);
            $pos   = array_keys($words);
            $text  = substr($text, 0, $pos[$limit]) .( $read_more_meta != '' ? '<a '.$read_more_meta.' >Read More...</a>' : '');
        }
        return $text ;
    }
  
    function gettimedifference($time){
        $lastDate = new DateTime($time);
        $currentDate = new DateTime(date('Y-m-d H:i:s'));
        $interval = $currentDate->diff($lastDate);
        $str = '';
        if( $interval->y != 0 )
        $str = $interval->y.' year(s) ago';
        elseif( $interval->m != 0 )
        $str = $interval->m.' month(s) ago';
        elseif( $interval->d != 0 )
        $str = $interval->d.' day(s) ago';
        elseif( $interval->h != 0 )
        $str = $interval->h.' hour(s) ago';
        elseif( $interval->i != 0 )
        $str = $interval->i.' minute(s) ago';
        elseif( $interval->s != 0 )
        $str = $interval->s.' second(s) ago';
        else
        $str = 'Just Now';
    
        return $str;
    }

    function convertTimeToSeconds($number, $type){
        $number = (int)$number;
        $type = (int)$type;
        if($number == 0)
            return 0;
        if( $type == 0 ){
            $number = $number * 60;
        }else if( $type == 1 ){
            $number = $number * 60 * 60;
        }else if( $type == 2 ){
            $number = $number * 60 * 60 * 24;
        }
        return $number;
    }

    function is_ssl_exists($websiteUrl){
        $orignal_parse = parse_url($websiteUrl, PHP_URL_HOST);
        $get = stream_context_create(array("ssl" => array("capture_peer_cert" => TRUE)));
        $read = @stream_socket_client("ssl://" . $orignal_parse . ":443", $errno, $errstr , 30, STREAM_CLIENT_CONNECT, $get);
        if( $read != '' ){
            $cert = stream_context_get_params($read);
            $certinfo = openssl_x509_parse($cert['options']['ssl']['peer_certificate']);
            if (isset($certinfo) && !empty($certinfo)) {
                if ( isset($certinfo['name']) && !empty($certinfo['name']) && isset($certinfo['issuer']) && !empty($certinfo['issuer']) ) {
                    return true;
                }
                return false;
            }
        }
        return false;
    }

    
    //** Check URL exist or not **//
    function is_url_exist($websiteUrl){
        $headers = @get_headers($websiteUrl);
        if( $headers && strpos($headers[0], '404') )
            return false;
        else
            return true;
    }

    //** Check URL exist or not **//
    function is_wp_config_accessible($websiteUrl){ 
        $headers = @get_headers($websiteUrl);
        if( $headers && strpos($headers[0], '403') )
            return false;
        else
            return true;
    }

    function searchArray($array, $key, $value, $type = '') {
        if( $type == '' || $type == 0 || $type == 7 ){
            foreach ($array as $element) {
                if (isset($element[$key]) && $element[$key] == $value && $element['active_status'] == 1) {
                    return true;
                }
            }
            return false;
        }else{
            return false;
        }
    }

    function getMainContentText($url) {
        // Fetch the HTML content of the webpage
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36");
    
        // Get the HTML content
        $html = curl_exec($ch);
        curl_close($ch);
        
        if ($html === false || empty( $html )) {
            echo json_encode( ['status' => 'error', 'message' => 'Invalid website url', 'redirect' => ''] );exit;
        }
    
        // Suppress warnings in case of malformed HTML
        libxml_use_internal_errors(true);
    
        // Load HTML into DOMDocument
        $dom = new DOMDocument();
        $dom->loadHTML($html);
    
        // Create XPath object
        $xpath = new DOMXPath($dom);
    
        // Remove unwanted elements by tag
        $tagsToRemove = ['script', 'style', 'svg', 'link', 'noscript'];
        foreach ($tagsToRemove as $tag) {
            $elements = $dom->getElementsByTagName($tag);
            while ($elements->length > 0) {
                $elements->item(0)->parentNode->removeChild($elements->item(0));
            }
        }
    
        // Remove elements by class or ID that commonly contain icons or menus
        $classesToRemove = ['icon', 'menu', 'nav'];  // Adjust these class names as necessary
        foreach ($classesToRemove as $className) {
            $elements = $xpath->query("//*[contains(@class, '$className')]");
            foreach ($elements as $element) {
                $element->parentNode->removeChild($element);
            }
        }
    
        // Extract the main content area (adjust based on site structure)
        $mainContent = $xpath->query("//body | //article | //div")->item(0);

        $textContent = $mainContent ? $mainContent->textContent : "";

        // Clean up whitespace (remove extra spaces, tabs, newlines)
        $cleanedText = preg_replace('/\s+/', ' ', $textContent);  // Replace multiple whitespace with a single space
        $cleanedText = trim($cleanedText);  // Remove leading and trailing whitespace
        
        if( empty( $cleanedText ) ){
            return getWebsiteTextContent( $url );
        }
        
        return $cleanedText;
        
        // Extract and return text content
        return $mainContent ? trim($mainContent->textContent) : "";
    }
    
    function getWebsiteIcon($url){

		$domain = parse_url($url, PHP_URL_HOST);
		$logo = "http://www.google.com/s2/favicons?domain=".$domain."&sz=32";

		$ch = curl_init($logo);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		curl_exec($ch);

		if (curl_errno($ch)) {
			// An error occurred
			// echo json_encode( "cURL error: " . curl_error($ch));
			return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsIAAA7CARUoSoAAAAANSURBVBhXY/j///9/AAn7A/0FQ0XKAAAAAElFTkSuQmCC';

		} else {
			// Get the final redirected URL
			$redirectUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
		}

		curl_close($ch);

		$file_contents = '';
		try {
			$file_contents = file_get_contents($redirectUrl);
		} catch (\Throwable $th) {
			return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsIAAA7CARUoSoAAAAANSURBVBhXY/j///9/AAn7A/0FQ0XKAAAAAElFTkSuQmCC';
		}
		
		return 'data:image/x-icon;base64,'.base64_encode( $file_contents );
	}

    function getURLContent($url){
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36");
		$html = curl_exec($ch);
		curl_close($ch);
		$dom = new DOMDocument();
		if( $html == "" || $html == null )
			return "";
		
		@$dom->loadHTML($html);
		$text = getTextFromElement($dom->documentElement);
		$text = preg_replace("/(^[\r<br>]*|[\r<br>]+)[\s\t]*[\r<br>]+/", " ", $text);
		$text = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", " ", $text);
		return $text;
	}

    function getWebsiteTextContent($url) {
        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
        // Get the HTML content
        $html = curl_exec($ch);
        curl_close($ch);
    
        if ($html === false) {
            return "Could not retrieve content.";
        }
    
        // Load HTML into DOMDocument
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
    
        // Remove JavaScript, jQuery, and CSS elements
        $tagsToRemove = ['script', 'style'];
        foreach ($tagsToRemove as $tag) {
            $elements = $dom->getElementsByTagName($tag);
            while ($elements->length > 0) {
                $elements->item(0)->parentNode->removeChild($elements->item(0));
            }
        }
    
        // Get all text content
        $textContent = $dom->textContent;
    
        // Further clean up jQuery-related content from inline scripts (e.g., $(...) or jQuery(...))
        $textContent = preg_replace('/\$\((.*?)\);/', '', $textContent);  // Remove any $(...) patterns
        $textContent = preg_replace('/jQuery\((.*?)\);/', '', $textContent); // Remove any jQuery(...) patterns
    
        // Clean up whitespace and formatting
        $textContent = preg_replace('/\s+/', ' ', $textContent); // Reduce multiple spaces to single space
        $textContent = trim($textContent); // Trim leading and trailing whitespace
    
        return $textContent;
    }

	function getTextFromElement($element) {
		$text = '';
		if ($element->nodeType == XML_TEXT_NODE) {
			$text .= $element->wholeText;
		} else {
			foreach ($element->childNodes as $child) {
				$text .= getTextFromElement($child);
			}
		}
		return $text;
	}

    function generateGUID() {
        if (function_exists('com_create_guid')) {
            return trim(com_create_guid(), '{}');
        }
    
        // Fallback if com_create_guid is not available
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), // 32 bits
            mt_rand(0, 0xffff),                    // 16 bits
            mt_rand(0, 0x0fff) | 0x4000,           // 16 bits, the 4 most significant bits are 0100
            mt_rand(0, 0x3fff) | 0x8000,           // 16 bits, the 2 most significant bits are 10
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff) // 48 bits
        );
    }

    function getTestimonialImagesByProductId($product_id = 0){

        $modal = new \App\Models\Qdb;
        
        $product_testimonials = $modal->select_data('*', 'temp_image_uploads', array('prod_id' => $product_id ));
        return $product_testimonials;
    }

    function deleteFolder($folderPath) {
        if (!is_dir($folderPath)) {
            return false; // Not a directory
        }
    
        $items = array_diff(scandir($folderPath), ['.', '..']); // Get all items except . and ..
        foreach ($items as $item) {
            $itemPath = $folderPath . DIRECTORY_SEPARATOR . $item;
            if (is_dir($itemPath)) {
                deleteFolder($itemPath); // Recursively delete subdirectories
            } else {
                if( file_exists($itemPath) ){
                    unlink($itemPath); // Delete files
                }
            }
        }
    
        return rmdir($folderPath); // Delete the now-empty folder
    }

    function last_query(){
        // Print the last executed query
        $db = \Config\Database::connect();
        echo $db->getLastQuery();die();
    }

    function getDkimKey($domain=''){
        $key = '';
		if($domain){
            $Common_lib = new \App\Libraries\Common_lib();

            $url = MAILCOW_API_URL."api/v1/get/dkim/".$domain;
            $method = "GET";
            $headers = [
                'accept: application/json',
                'X-API-Key: '.MAILCOW_API_KEY
            ];
    
            $response = $Common_lib->curlRequest($url, $method, $data=[], $headers);
            $response = json_decode($response, true);
            if(!empty($response) && isset($response['dkim_txt'])){
                $key =  $response['dkim_txt'];
            }
        }
        return $key;
    }

    function updateUserPreviousDomain($userId = ''){
        $resp = [];
        try {
            $model      = new \App\Models\Qdb();
            $Common_lib = new \App\Libraries\Common_lib();
            if(isset($userId) && !empty($userId)){
        
                $domainData = $model->select_data( 'id,user_id,created_mailbox,mailboxes,domain,description', 'domains', ['user_id'=> $userId ] );
                if(!empty($domainData)){

                    $userPlans      = plansCheckArrayGet($userId);
                    
                    $no_of_mailbox  = getMailboxCount($userPlans);
                    // print_r($userPlans);
                    // echo "<br>";
                    // print_r($no_of_mailbox);die;
                    $url = MAILCOW_API_URL."api/v1/edit/domain";
                    $method = "POST";
                    $headers = [
                        'accept: application/json',
                        'Content-Type: application/json',
                        'X-API-Key: '.MAILCOW_API_KEY
                    ];
        
                    foreach($domainData as $domain){
                        $data = [
                                    "attr"=> [
                                        "active"=> "1",
                                        "aliases"=> "400", //Max. aliases
                                        "backupmx"=> "0",
                                        "defquota"=> "1024", //Default mailbox quota
                                        //"description"=> isset($_POST['description']) ? $_POST['description'] : "",
                                        "mailboxes"=> $no_of_mailbox, //isset($_POST['mailboxes']) ? $_POST['mailboxes'] : "10", // Max. possible mailboxes
                                        "maxquota"=> "1024", //Max. quota per mailbox (MiB)
                                        "quota"=> (1024 * (int)$no_of_mailbox), //"1024", // Domain quota
                                        "tags"=> [
                                            "tag1",
                                            "tag2"
                                        ]
                                    ],
                                    "items"=> $domain['domain']
                                ];
                        
                        $response = $Common_lib->curlRequest($url, $method, $data, $headers);
                        
                        $response = json_decode($response, true);
                        if(!isset($response[0])){
                            $dkim_key  = getDkimKey($domain['domain']);
                            $iarray = array(
                                //'description'   => $data['attr']['description'],
                                'mailboxes'     => $data['attr']['mailboxes'],
                                'maxquota'      => $data['attr']['maxquota'],
                                'dkim_key'      => $dkim_key,
                                'date_updated'  => date('Y-m-d H:i:s'),
                            );
                            $model->set_data('domains', $iarray , array('id'=>$domain['id'], 'user_id'=>$domain['user_id']) );
        
                            $resp[$domain['domain']]['response'] = $response;
                            $resp[$domain['domain']]['message'] = 'Domain updated successfully';
                            $resp[$domain['domain']]['status']   = 'success';
                        }else if(isset($response[0]) && $response[0]['type'] == "danger" ){
                            $resp[$domain['domain']]['response'] = $response;
                            $resp[$domain['domain']]['message'] = isset($response[0]['msg']) ? $response[0]['msg'] : 'Something went wrong';
                            $resp[$domain['domain']]['status']  = 'error';
                        }else{
                            $resp[$domain['domain']]['response'] = $response;
                            $resp[$domain['domain']]['message'] = 'Something went wrong';
                            $resp[$domain['domain']]['status'] = 'error';
                        }
                    }
        
                }else{
                    $resp['message'] = 'Domain details not found';
                    $resp['status'] = 'error';
                }
            
            }else{
                $resp['message'] = 'User id is required';
                $resp['status']  = 'error';
            }
        } catch (Exception $e) {
            $resp['message'] = $e->getMessage();
            $resp['status']  = 'error';
        }
        return json_encode($resp);die();
    }


?>