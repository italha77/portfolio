<?php defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller']                        = 'home/index';
$route['404_override']                              = '';
$route['translate_uri_dashes']                      = FALSE;

$route['about']                                    = 'home/about_us'; 
$route['current-projects']                                    = 'home/current_projects'; 
$route['facilities-infrastructure']                  = 'home/facilities_infrastructure'; 
$route['our-strategies']                            = 'home/strategic'; 
$route['services']                                  = 'home/services'; 
$route['projects']                                  = 'home/projects'; 
$route['marine-support']                                  = 'home/marine_support'; 

$route['workforce-resource']                         ='home/workforce_resource'; 
$route['fabrication-manpower']                       = 'home/fabrication_manpower';
$route['contact']                                   = 'home/contact_us';