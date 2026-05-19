<?php

namespace App\Libraries;
use App\Models\Qdb;

class globalVariables
{   
    protected $model;
    public $site_name = SITE_NAME;
    public $site_logo = SITE_LOGO;
    public $site_primary_color   = '#0ED8D2';
    public $site_secondary_color = '#585C66';
    public $site_font_color = '#585C66;';

    public function __construct($config = null)
    {
        $this->model = model(Qdb::class);

        $agency_settings = '';
        // $agency_settings = $this->model->select_data( '*', 'agency_settings', ['user_id'=> session()->get('parentid')] );
        if( !empty($agency_settings) ){
            $this->site_name = $agency_settings[0]['site_name'];
            $this->site_logo = !empty($agency_settings[0]['site_logo']) ? $agency_settings[0]['site_logo'] : SITE_LOGO;
            $this->site_primary_color = $agency_settings[0]['primary_color'];
            $this->site_secondary_color = $agency_settings[0]['secondary_color'];
            $this->site_font_color = !empty($agency_settings[0]['font_color'])? $agency_settings[0]['font_color'] : '#585c66' ;
        }
    }

}