<?php
defined('BASEPATH') OR exit('No direct script access allowed');
if (!function_exists('pr')) :

    function pr($val) {
        echo '<pre>';
        print_r($val);
        echo '</pre>';
    }
endif;
