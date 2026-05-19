<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Models\DBfile;
use App\Models\Qdb;
use App\Libraries\globalVariables;




/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    protected $session;
    protected $model;
    protected $qdb;
    protected $nonce;
    protected $gblLib;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();
        $this->session = \Config\Services::session();
        $this->model = new DBfile();
        $this->qdb = new Qdb();
        $this->gblLib = new globalVariables();

        $this->nonce = bin2hex(random_bytes(16));

        // $this->response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        // $this->response->setHeader('Access-Control-Allow-Origin', base_url());
        
        
        if( isset($_SESSION['id']) ){
		    $usertbl_data = $this->model->get_data( 'users' , array('u_id'=> $_SESSION['id']) , 'u_id,u_email,u_planupdate_date' );
            
            if( empty($usertbl_data) ){
                $this->session->destroy();
		        return redirect()->to(base_url());
            }
        }
        
    }
}
