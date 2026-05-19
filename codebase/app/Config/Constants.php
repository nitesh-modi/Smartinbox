<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 |
 | This defines the default Namespace that is used throughout
 | CodeIgniter to refer to the Application directory. Change
 | this constant to change the namespace that all application
 | classes should use.
 |
 | NOTE: changing this will require manually modifying the
 | existing namespaces of App\* namespaced-classes.
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 |
 | The path that Composer's autoload file is expected to live. By default,
 | the vendor folder is in the Root directory, but you can customize that here.
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 |
 | Provide simple ways to work with the myriad of PHP functions that
 | require information to be in seconds.
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2_592_000);
defined('YEAR')   || define('YEAR', 31_536_000);
defined('DECADE') || define('DECADE', 315_360_000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 |
 | Used to indicate the conditions under which the script is exit()ing.
 | While there is no universal standard for error codes, there are some
 | broad conventions.  Three such conventions are mentioned below, for
 | those who wish to make use of them.  The CodeIgniter defaults were
 | chosen for the least overlap with these conventions, while still
 | leaving room for others to be defined in future versions and user
 | applications.
 |
 | The three main conventions used for determining exit status codes
 | are as follows:
 |
 |    Standard C/C++ Library (stdlibc):
 |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
 |       (This link also contains other GNU-specific conventions)
 |    BSD sysexits.h:
 |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
 |    Bash scripting:
 |       http://tldp.org/LDP/abs/html/exitcodes.html
 |
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0);        // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1);          // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3);         // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4);   // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5);  // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7);     // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8);       // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9);      // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125);    // highest automatically-assigned error code

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_LOW instead.
 */
define('EVENT_PRIORITY_LOW', 200);

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_NORMAL instead.
 */
define('EVENT_PRIORITY_NORMAL', 100);

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_HIGH instead.
 */
define('EVENT_PRIORITY_HIGH', 10);

/**
 * Custom Constants
 */
define('JS_VRN','0.3.3');
define('CSS_VRN','0.1.9');
define('IMG_VRN','0.0.2');

define('SITENAME','Smartinbox');
define('SITE_NAME','Smartinbox');
define('SITE_LOGO','assets/images/auth/logo.png');
define('C_APPNAME','Smartinbox');

define('ENCRYPTION_IV','1246548865454231'); // Any random number of 16 characters
define('ENCRYPTION_KEY','URLEncryptorForWebifyApp');

define('SEARCH_KEY','73739197110a73144b652547e8d234cc_ODU4NDE');

define('DEFAULT_PROFILE_PIC','assets/images/user.png');


// Support Settings
define('SUPPORT_AGENT_ID',1);

defined('AVATAR_ARRAY') OR define('AVATAR_ARRAY', array('Jane', 'Jane', 'Hank', 'Henry', 'Jessi', 'Amelia', 'Mike', 'Olivia', 'Arthur'));

defined('VED_FONT_FAMILIES') OR define('VED_FONT_FAMILIES', array(
	array('value' => '"Lato", sans-serif', 'label' => 'Lato'),
	array('value' => '"Manrope", sans-serif', 'label' => 'Manrope'),
	array('value' => '"Raleway", sans-serif', 'label' => 'Raleway'),
	array('value' => '"Roboto", sans-serif', 'label' => 'Roboto'),
	array('value' => '"Ubuntu", sans-serif', 'label' => 'Ubuntu'),
	array('value' => '"Oxygen", sans-serif', 'label' => 'Oxygen'),
	array('value' => '"Oswald", sans-serif', 'label' => 'Oswald'),
	array('value' => '"Alfa Slab One", sans-serif', 'label' => 'Alfa Slab One'),
	array('value' => '"Arima", system-ui', 'label' => 'Arima Madurai'),
	array('value' => '"Baloo Bhaina 2", sans-serif', 'label' => 'Baloo Bhaina'),
	array('value' => '"Fredoka", sans-serif', 'label' => 'Fredoka One'),
	array('value' => '"Lobster", sans-serif', 'label' => 'Lobster'),
	array('value' => '"Passion One", sans-serif', 'label' => 'Passion One'),
	array('value' => '"Patrick Hand", cursive', 'label' => 'Patrick Hand'),
	array('value' => '"Rock Salt", cursive', 'label' => 'Rock Salt'),
	array('value' => '"Cabin", sans-serif', 'label' => 'Cabin'),
	array('value' => '"Overpass", sans-serif', 'label' => 'Overpass'),
	array('value' => '"Source Code Pro", monospace', 'label' => 'Source Code Pro'),
	// array('value' => '"Coiny", system-ui', 'label' => 'Coiny'),
	array('value' => '"Rubik", sans-serif', 'label' => 'Rubik'),
	array('value' => '"Fjalla One", sans-serif', 'label' => 'Fjalla One'),
	// array('value' => '"Concert One", sans-serif', 'label' => 'Concert One'),
	array('value' => '"Abril Fatface", serif', 'label' => 'Abril Fatface'),
	array('value' => '"Cormorant Garamond", serif', 'label' => 'Cormorant Garamond'),
	array('value' => '"Varela Round", sans-serif', 'label' => 'Varela Round'),
	array('value' => '"Vollkorn", serif', 'label' => 'Vollkorn'),
	array('value' => '"Glass Antiqua", cursive', 'label' => 'Glass Antiqua'),
	array('value' => '"Permanent Marker", cursive', 'label' => 'Permanent Marker'),
	array('value' => '"Rufina", serif', 'label' => 'Rufina'),
	array('value' => '"Dosis", sans-serif', 'label' => 'Dosis'),
	array('value' => '"Anton", sans-serif', 'label' => 'Anton'),
	array('value' => '"Josefin Sans", sans-serif', 'label' => 'Josefin Sans'),
	array('value' => '"Josefin Slab", serif', 'label' => 'Josefin Slab'),
	array('value' => '"Exo 2", sans-serif', 'label' => 'Exo 2'),
	array('value' => '"Merriweather", serif', 'label' => 'Merriweather'),
	array('value' => '"Montserrat", sans-serif', 'label' => 'Montserrat'),
	array('value' => '"Montserrat Alternates", sans-serif', 'label' => 'Montserrat Alternates'),
	array('value' => '"Catamaran", sans-serif', 'label' => 'Catamaran')
));


define('MAILCOW_API_URL','https://mail.smartinbox.co.in/');
define('MAILCOW_API_KEY','1392B2-FFCC99-D6886B-008065-7FE37F');