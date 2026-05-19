<?php

namespace App\Libraries;

class Common_lib
{   
    public $APIRequestLimit = 999;

    function curlRequest($url, $method, $data, $headers){  
		// extract($param);
		$curl = curl_init();
		$curlArr = [
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => $method,
			CURLOPT_HTTPHEADER => $headers,
		];
		if(isset($data) && $data != ''){
			if(is_array($data)){
				$data = json_encode($data);
			}
			
			$curlArr[CURLOPT_POSTFIELDS] = $data;
		}
	   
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

    public function get_request($url, $headers=array())
    {
        // Get cURL resource
        $curl = curl_init();
        // Set some options - we are passing in a useragent too here
        if( !empty($headers) ){
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => 1,
                CURLOPT_URL => $url,
                // CURLOPT_USERAGENT => USER_AGENT,
                CURLOPT_HTTPHEADER => $headers
            ]);
        }else{
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => 1,
                CURLOPT_URL => $url,
                // CURLOPT_USERAGENT => USER_AGENT
            ]);
        }
        // Send the request & save response to $resp
        $resp = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if($http_status == 404){
            return json_encode(array('error' => 1, 'error_description' => 'Request Error: 404'));
        }
        
        if($http_status != 200){
            $error = 'Request Error:' . curl_error($curl);
            return json_encode(array('error' => 1, 'error_description' => $error));
        }

        // Close request to clear up some resources
        curl_close($curl);

        return $resp;
    }

    public function getDefaultThemeSettings(){
        $themeSettings = [
            "theme_settings" => [
                "theme_color" => "#0ed8d2",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#444d54"
                ]
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#0ed8d2",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#0ed8d2",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
				"ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        return $themeSettings;
        
    }

    public function getThemesSettingsById($theme_id){

        // style 1
        $themeSettings[1] = [
            "theme_settings" => [
                "theme_color" => "#0ed8d2",
                "heading_color" => "#172A51",
                "ans_text_color" => "#444d54",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#444d54"
                ],
                "variation_class" => '',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#0ed8d2",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#0ed8d2",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 2
        $themeSettings[2] = [
            "theme_settings" => [
                "theme_color" => "#1A72F4",
                "heading_color" => "#172A51",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#ffffff"
                ],
                "variation_class" => 'widgets_variation2',
                "chat_vector" => true,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#1A72F4",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#1A72F4",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 3
        $themeSettings[3] = [
            "theme_settings" => [
                "theme_color" => "#FF2E55",
                "heading_color" => "#172A51",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#2C4059"
                ],
                "variation_class" => 'widgets_variation3',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#FF2E55",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#FF2E55",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 4
        $themeSettings[4] = [
            "theme_settings" => [
                "theme_color" => "#B455FF",
                "heading_color" => "#3A2A46",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#3A2A46"
                ],
                "variation_class" => 'widgets_variation4',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#B455FF",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#B455FF",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];
        
        // style 5
        $themeSettings[5] = [
            "theme_settings" => [
                "theme_color" => "#FFA438",
                "heading_color" => "#2C4059",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#2C4059"
                ],
                "variation_class" => 'widgets_variation5',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#FFA438",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#FFA438",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 6
        $themeSettings[6] = [
            "theme_settings" => [
                "theme_color" => "#742DDD",
                "heading_color" => "#3A2A46",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#3A2A46"
                ],
                "variation_class" => 'widgets_variation6',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#742DDD",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#742DDD",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 7
        $themeSettings[7] = [
            "theme_settings" => [
                "theme_color" => "#0AA7FF",
                "heading_color" => "#3A2A46",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#ffffff"
                ],
                "variation_class" => 'widgets_variation7',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#0AA7FF",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#0AA7FF",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 8
        $themeSettings[8] = [
            "theme_settings" => [
                "theme_color" => "#FF43BF",
                "heading_color" => "#3A2A46",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#3A2A46"
                ],
                "variation_class" => 'widgets_variation8',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#FF43BF",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#FF43BF",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 9
        $themeSettings[9] = [
            "theme_settings" => [
                "theme_color" => "#BCD235",
                "heading_color" => "#3A2A46",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#ffffff"
                ],
                "variation_class" => 'widgets_variation9',
                "chat_vector" => true,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#BCD235",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#BCD235",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 10
        $themeSettings[10] = [
            "theme_settings" => [
                "theme_color" => "#764CB9",
                "heading_color" => "#2C4059",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#2C4059"
                ],
                "variation_class" => 'widgets_variation10',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#764CB9",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#764CB9",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        // style 11
        $themeSettings[11] = [
            "theme_settings" => [
                "theme_color" => "#FFB35C",
                "heading_color" => "#3A2A46",
                "ans_text_color" => "#ffffff",
                "border_color" => "#ECE8FB",
                "font" => [
                    "family" => "Manrope",
                    "style" => "Bold",
                    "color" => "#3A2A46"
                ],
                "variation_class" => 'widgets_variation11',
                "chat_vector" => false,
            ],
            "widget_button_settings" => [
                "text" => "Click Here",
                "background_color" => "#FFB35C",
                "text_color" => "#ffffff",
                "icon" => "",  // Replace this with the actual URL or file path for the icon
                "border" => [
                    "color" => "#FFB35C",
                    "size" => "0"
                ],
                "placement" => "btm_right",
            ],
            "page_settings" => [
				"icon" => "",
				"bg_type" => "color",
				"bg_color" => "#f8f8fd",
				"bg_image" => "",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
            "welcome_message" => "Hello, I'm {avatar name}, and I'll help you find the best product_denotion based on your requirements",
            "avatar" => [
                "selected_avatar" => "2"
            ],
            "opt_in_form" => [
                "enabled" => false,
                "display_position" => "at_ending"
            ],
            "autoresponder" => [
                "service" => "Active Campaign",
                "list" => "My List"
            ]
        ];

        

        return isset($themeSettings[$theme_id]) ? $themeSettings[$theme_id] : $themeSettings[1];
        
    }

    public function getSinglePageThemesSettingsById($page_theme_id){

        // style 1
        $themeSettings[1] = [
            "page_settings" => [
				"icon" => "",
				"pm_color" => "#0ED8D2",
				"bg_type" => "image",
				"bg_color" => "#f8f8fd",
				"bg_image" => "assets/images/widgets/bg_img/style1_bg.jpg",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#585C66",
				"btn_text_color" => "#ffffff",
			],
        ];

        // style 2
        $themeSettings[2] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#E126FF",
				"bg_type" => "color",
				"bg_color" => "#0D0E22",
				"bg_image" => "",
                "ans_bg_color" => "#171C35",
				"ans_text_color" => "#ffffff",
				"btn_text_color" => "#ffffff",
			],
        ];

        // style 3
        $themeSettings[3] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#6070FF",
				"bg_type" => "color",
				"bg_color" => "#E3E3FF",
				"bg_image" => "",
                "ans_bg_color" => "#EBEDFF",
				"ans_text_color" => "#172A51",
				"btn_text_color" => "#ffffff",
			],
        ];

        // style 4
        $themeSettings[4] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#0BC4FF",
				"bg_type" => "image",
				"bg_color" => "#0D0E22",
				"bg_image" => "assets/images/widgets/bg_img/style4_bg.jpg",
                "ans_bg_color" => "#CBE9FF",
				"ans_text_color" => "#172A51",
				"btn_text_color" => "#ffffff",
			],
        ];
        
        // style 5
        $themeSettings[5] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#00FFE0",
				"bg_type" => "image",
				"bg_color" => "#0D0E22",
				"bg_image" => "assets/images/widgets/bg_img/style5_bg.jpg",
                "ans_bg_color" => "#412965",
				"ans_text_color" => "#ffffff",
				"btn_text_color" => "#222222",
			],
        ];

        // style 6
        $themeSettings[6] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#FF8F0B",
				"bg_type" => "image",
				"bg_color" => "#0D0E22",
				"bg_image" => "assets/images/widgets/bg_img/style6_bg.jpg",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#172A51",
				"btn_text_color" => "#ffffff",
			],
        ];

        // style 7
        $themeSettings[7] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#0BFFFF",
				"bg_type" => "image",
				"bg_color" => "#0D0E22",
				"bg_image" => "assets/images/widgets/bg_img/style7_bg.jpg",
                "ans_bg_color" => "#ffffff",
				"ans_text_color" => "#172A51",
				"btn_text_color" => "#172A51",
			],
        ];

        // style 8
        $themeSettings[8] = [
            "page_settings" => [
				"icon" => "",
                "pm_color" => "#FF367E",
				"bg_type" => "image",
				"bg_color" => "#0D0E22",
				"bg_image" => "assets/images/widgets/bg_img/style8_bg.jpg",
                "ans_bg_color" => "rgba(255, 255, 255, 0.1)",
				"ans_text_color" => "#ffffff",
				"btn_text_color" => "#ffffff",
			],
        ];

        return isset($themeSettings[$page_theme_id]) ? $themeSettings[$page_theme_id] : $themeSettings[1];
        
    }

    public function singlePageThemePrimarySettings($page_theme_id){
        // style 1
        $themeSettings[1] = [ 'primary_color' => '#0ED8D2', 'font_color'    => '#172A51', 'bg_img' => 'assets/images/widgets/bg_img/style1_bg.jpg' ];
        $themeSettings[2] = [ 'primary_color' => '#E126FF', 'font_color'    => '#ffffff', 'bg_img' => '' ];
        $themeSettings[3] = [ 'primary_color' => '#6070FF', 'font_color'    => '#172A51', 'bg_img' => '' ];
        $themeSettings[4] = [ 'primary_color' => '#0BC4FF', 'font_color'    => '#172A51', 'bg_img' => 'assets/images/widgets/bg_img/style4_bg.jpg' ];
        $themeSettings[5] = [ 'primary_color' => '#00FFE0', 'font_color'    => '#ffffff', 'bg_img' => 'assets/images/widgets/bg_img/style5_bg.jpg' ];
        $themeSettings[6] = [ 'primary_color' => '#FF8F0B', 'font_color'    => '#172A51', 'bg_img' => 'assets/images/widgets/bg_img/style6_bg.jpg' ];
        $themeSettings[7] = [ 'primary_color' => '#0BFFFF', 'font_color'    => '#ffffff', 'bg_img' => 'assets/images/widgets/bg_img/style7_bg.jpg' ];
        $themeSettings[8] = [ 'primary_color' => '#FF367E', 'font_color'    => '#ffffff', 'bg_img' => 'assets/images/widgets/bg_img/style8_bg.jpg' ];

        return isset($themeSettings[$page_theme_id]) ? $themeSettings[$page_theme_id] : $themeSettings[1];
        
    }

    public function getSettingsAsPerTheme($themeSetting, $theme_id){
        $theme_root_css = '';

        $font_family = '"Manrope", sans-serif';
        foreach (VED_FONT_FAMILIES as $k1 => $v1) {
            if( $theme_setting['theme_settings']['font']['family'] == $v1['label'] ){
                $font_family = $v1['value'];
            }
        }

        if( $theme_id == 1 ){
            $theme_root_css = ':root {
                --widget-white-color: #ffffff;
                --widget-secondary-color: #585C66;
                /* widget primary color */
                --widget-color: '.$theme_setting['theme_settings']['theme_color'] .';
                --widget-heading-color: #172A51;
                /* widget question text color */
                --widget-questions-text-color: '.$theme_setting['theme_settings']['font']['color'] .';
                /* widget ans text color */
                --widget-ans-text-color: #444d54;
                --widget-border: #ECE8FB;
                /* widget button color */
                --widget-btn-color: '.$theme_setting['widget_button_settings']['background_color'] .';
                /* widget button bordor color */
                --widget-btn-border: '.$theme_setting['widget_button_settings']['border']['color'] .';
                /* widget button text color */
                --widget-btn-text-color: '.$theme_setting['widget_button_settings']['text_color'] .';
                --widget-primary-gradient: linear-gradient(180deg, #1BEAE4 0%, var(--primary-color) 100%);
                --widget-transition: all 0.3s;
                --widget-font: '.$font_family .';
                --widget-font-style: normal;
            }';
        }else
        if( $theme_id == 2 ){
            $theme_root_css = ':root {
                --widget-white-color: #ffffff;
                --widget-secondary-color: #585C66;
                /* widget primary color */
                --widget-color: '.$theme_setting['theme_settings']['theme_color'] .';
                --widget-heading-color: #172A51;
                /* widget question text color */
                --widget-questions-text-color: '.$theme_setting['theme_settings']['font']['color'] .';
                /* widget ans text color */
                --widget-ans-text-color: #444d54;
                --widget-border: #ECE8FB;
                /* widget button color */
                --widget-btn-color: '.$theme_setting['widget_button_settings']['background_color'] .';
                /* widget button bordor color */
                --widget-btn-border: '.$theme_setting['widget_button_settings']['border']['color'] .';
                /* widget button text color */
                --widget-btn-text-color: '.$theme_setting['widget_button_settings']['text_color'] .';
                --widget-primary-gradient: linear-gradient(180deg, #1BEAE4 0%, var(--primary-color) 100%);
                --widget-transition: all 0.3s;
                --widget-font: '.$font_family .';
                --widget-font-style: normal;
            }';
        }
    }

}