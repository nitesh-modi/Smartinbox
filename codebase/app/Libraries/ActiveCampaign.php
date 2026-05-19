<?php 

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;

class ActiveCampaign
{
    protected $apiUrl;
    protected $apiKey;
    protected $client;

    public function __construct()
    {
        $this->apiUrl = 'https://freedombuilders.api-us1.com'; // Replace with your API URL
        $this->apiKey = '96a7e1825109269164f61d440af4538ae86375bbeee341f82b5be7e837a4178290820e1d'; // Replace with your API key
        // $this->apiUrl = 'https://pixelnx48715.activehosted.com'; // Replace with your API URL
        // $this->apiKey = '4d83777b42ceb30741d7ab79ed5b1b6cabe777cbd6abaf3b7808a65fc13375136a1ce920'; // Replace with your API key

        $this->client = \Config\Services::curlrequest();
    }

    public function addContact($email, $firstName = '', $lastName = '')
    {
        $url = $this->apiUrl . '/api/3/contacts';

        $data = [
            'contact' => [
                'email' => $email,
                'firstName' => $firstName,
                'lastName' => $lastName,
                'tags'                     => 'api',
				'p[1]'                   => $listID,
            ]
        ];

        $headers = [
            'Api-Token' => $this->apiKey,
            'Content-Type' => 'application/json'
        ];

        $response = $this->client->post($url, [
            'headers' => $headers,
            'json' => $data
        ]);

        if ($response->getStatusCode() === 201) {
            $responseData = json_decode($response->getBody(), true);
            return $responseData['contact']['id'];
        }

        return false;
    }

    public function addTagToContact($contactId, $tagId)
    {
        $url = $this->apiUrl . '/api/3/contactTags';

        $data = [
            'contactTag' => [
                'contact' => $contactId,
                'tag' => $tagId
            ]
        ];

        $headers = [
            'Api-Token' => $this->apiKey,
            'Content-Type' => 'application/json'
        ];

        $response = $this->client->post($url, [
            'headers' => $headers,
            'json' => $data
        ]);

        return $response->getStatusCode() === 201;
    }

    public function addContactAndTag($email, $tagId, $firstName = '', $lastName = '')
    {
        // Step 1: Add Contact
        $contactId = $this->addContact($email, $firstName, $lastName);

        if ($contactId) {
            // Step 2: Add Tag to the Contact
            return $this->addTagToContact($contactId, $tagId);
        }

        return false;
    }
    
    public function addContactToList($email, $list_id = 1, $firstName = '', $lastName = ''){
        $result = array('error'=>'We were unable to add Subcribers to the list. Please try again in 15 minutes.');
		$url = $this->apiUrl;
		$api_key = $this->apiKey;
		$listID = $list_id;

		$params = array(
			'api_key'      => $api_key,
			'api_action'   => 'contact_add',
			'api_output'   => 'json'
		);

		if (!empty($firstName))
		{
			$fname = $firstName;
		}
		else {
			$fname = '';
		}

		$post = array(
			'email'                    => $email,
			'first_name'               => $fname,
			'tags'                     => 'api',
			'p[1]'                   => $listID,
			'status[1]'              => 1,
			'instantresponders[123]' => 1
		);

		$query = "";
		foreach( $params as $key => $value ) $query .= $key . '=' . urlencode($value) . '&';
		$query = rtrim($query, '& ');

		$data = "";
		foreach( $post as $key => $value ) $data .= $key . '=' . urlencode($value) . '&';
		$data = rtrim($data, '& ');

		$url = rtrim($url, '/ ');

		$api = $url . '/admin/api.php?' . $query;

		$request = curl_init($api);
		curl_setopt($request, CURLOPT_HEADER, 0);
		curl_setopt($request, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($request, CURLOPT_POSTFIELDS, $data);
		curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);
		$response = (string)curl_exec($request);
		curl_close($request);

		/* if ( $response ) {
			$results = json_decode($response);
			if( $results->result_code != 0) {
				$result = array('success'=>'Added to the list successfully.');
			}
		} */
		
// 		print_r($result) ;
    }
}
