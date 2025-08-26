<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Common extends CI_Controller
{
    public function menu_list()
    {
        $url = './json_db/menu.json';
        $data = file_get_contents($url);
        $menu = json_decode($data); 
        simple_json_output($menu);
    }
    
    public function timeslot()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $resultpost = $this->auth_model->time_slot();
            simple_json_output($resultpost);
        }
    }
    
    public function place_reverse()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $lat = $params['lat'];
                $lng = $params['lng'];
                
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => 'https://revgeocode.search.hereapi.com/v1/revgeocode?at='.$lat.','.$lng.'&apiKey=uYwP1uPeR3gZDQO7ziHCQCo7lhAAxjlC3nKvxVmFmww',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'GET',
                ));
                
                $response = curl_exec($curl);
                curl_close($curl);
                $result=json_decode($response,true);
                $data=array();
                foreach($result['items'] as $list){
                    $data = $list['title'];
                }
                $resultpost = array(
                    'status' => 200,
                    'message' => 'success',
                    'data' => $data
                );
                simple_json_output($resultpost);
            }
        }
    }
    
    public function place_search()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $search  = urlencode($params['search']);
                
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => 'https://autosuggest.search.hereapi.com/v1/autosuggest?q='.$search.'&at=19.10393,72.86698&apiKey=uYwP1uPeR3gZDQO7ziHCQCo7lhAAxjlC3nKvxVmFmww',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'GET',
                ));
                
                $response = curl_exec($curl);
                curl_close($curl);
                $result=json_decode($response,true);
                $data=array();
                foreach($result['items'] as $list){
                    $data[] = array(
                        "title" => $list['title'],
                        "lat" => substr($list['position']['lat'], 0, 9),
                        "lng" => substr($list['position']['lng'], 0, 9),
                    );
                }
                $resultpost = array(
                    'status' => 200,
                    'message' => 'success',
                    'data' => $data
                );
                simple_json_output($resultpost);
            }
        }
    }
    
    public function state_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = '0';
                
                if ($user_id != '') {
                    $response = $this->location_model->state_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function city_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                $state_id = $params['state_id'];
                
                if ($user_id != '' && $state_id != '') {
                    $response = $this->location_model->city_list($user_id, $state_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    
    public function school_city()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->school_city($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function book_school_city()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->book_school_city($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function school_uniform()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->school_uniform($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function banks_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->banks_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    
    
    public function publisher_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->publisher_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
       
       
    
    public function board_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->board_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    
    public function grades_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->grades_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    
    public function brand_list()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->brand_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
   
    public function stationary_list(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                if ($user_id != '') {
                    $response = $this->common_model->stationary_list($user_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
   
    public function subject_list(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->subject_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
        
      
 
    public function category_by_parent(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                $parent_id = $params['parent_id'];
                
                if ($user_id != '' && $parent_id!='') {
                    $response = $this->common_model->category_by_parent($parent_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }    
    
    
    
    public function vendor_shipping_list(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->vendor_shipping_list($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }    
    
    
    public function school_text_book_category(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                if ($user_id != '') {
                    $response = $this->common_model->school_text_book_category($user_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }    
    
    public function note_book_category(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                if ($user_id != '') {
                    $response = $this->common_model->note_book_category($user_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    public function other_book_category(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                if ($user_id != '') {
                    $response = $this->common_model->other_book_category($user_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    public function uniform_category(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if (array_key_exists("cat_id",$params)){
                    $cat_id = $params['cat_id'];
                }
                else{
                    $cat_id = '';
                }
                
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                if ($user_id != '') {
                    $response = $this->common_model->uniform_category($user_id,$cat_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    public function educational_product_category(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
               
                
                if (array_key_exists("cat_id",$params)){
                    $cat_id = $params['cat_id'];
                }
                else{
                    $cat_id = '';
                }
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                if ($user_id != '') {
                    $response = $this->common_model->educational_product_category($user_id,$cat_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    public function shoes_category(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                
                if (array_key_exists("limit",$params)){
                    $limit = $params['limit'];
                }
                else{
                    $limit = '';
                }
                
                
                if ($user_id != '') {
                    $response = $this->common_model->shoes_category($user_id,$limit);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    
    
    public function header_search(){
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params  = json_decode(file_get_contents('php://input'), TRUE);
                $user_id = $params['user_id'];
                $keyword = $params['keyword'];
                
                if ($user_id != '') {
                    $response = $this->common_model->header_search($user_id,$keyword);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    } 
    
    public function dashboard_book_by_school()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->dashboard_book_by_school($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function dashboard_uniform_by_school()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->dashboard_uniform_by_school($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function complaint_category()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->complaint_category($user_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function complaint_category_details()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $user_id  = $params['user_id'];
                $complaint_id  = $params['complaint_id'];
                
                if ($user_id != '') {
                    $response = $this->common_model->complaint_category_details($user_id,$complaint_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function complaint_sub_category()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $category_id = $params['category_id'];
                
                if ($category_id != '') {
                    $response = $this->common_model->complaint_sub_category($category_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function get_sub_category()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $category_id = $params['category_id'];
                
                if ($category_id != '') {
                    $response = $this->common_model->get_sub_category($category_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
    public function get_order_status_by_payment()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method != 'POST') {
            json_output(400, array(
                'status' => 400,
                'message' => 'Bad request.'
            ));
        } else {
            $check_auth_client = $this->LoginModel->check_auth_client();
            if ($check_auth_client == true) {
                $params   = json_decode(file_get_contents('php://input'), TRUE);
                $payment_id = $params['payment_id'];
                
                if ($payment_id != '') {
                    $response = $this->common_model->get_order_status_by_payment($payment_id);
                    simple_json_output($response);
                } else {
                    json_output(400, array(
                        'status' => 400,
                        'message' => 'Enter Username or Password'
                    ));
                }
            }
        }
    }
    
      function paginate($url, $total_rows)
	{
		//initialize pagination
		$page = $this->security->xss_clean($this->input->get('page'));
		$per_page = $this->input->get('show', true);
		if (empty($page)) {
			$page = 0;
		}

		if ($page != 0) {
			$page = $page - 1;
		}

		if (empty($per_page)) {
			$per_page = 20;
		}
		$config['num_links'] = 4;
		$config['base_url'] = $url;
		$config['total_rows'] = $total_rows;
		$config['per_page'] = $per_page;
		$config['reuse_query_string'] = true;
		$this->pagination->initialize($config);

		return array('per_page' => $per_page, 'offset' => $page * $per_page);
	}
 
    
      public function product_sales_test() {
       // echo print_r($_GET); die;
        $page_data['page_name'] = "product_sales";
        $page_data['page_title'] = "Quiet Cool Electronics - AC Repair";
        $page_data['meta_description'] = "Quiet Cool Electronics";
        $page_data['meta_keyword'] = "Quiet Cool Electronics";
        
        $page_data['ac_type'] = $this->crud_model->ac_type_list();
        $page_data['brand_name'] = $this->crud_model->brand_list();
        $page_data['ac_ton'] = $this->crud_model->capacity_ac_list();
        $page_data['star'] = $this->crud_model->star_rating_list();
        
        $filter_data['date_range']    =  '';
    	$filter_data['keywords'] =  $this->input->get('keywords');
    	$filter_data['ac_type'] =  $this->input->get('ac_type');
    	
        $total_count =$this->crud_model->get_paginated_product_sales_count($filter_data);
        $page_data['total_count'] =$total_count;	  
        $pagination = $this->paginate(base_url(). 'home/product_sales',$total_count);
        $page_data['sales'] = $this->crud_model->get_paginated_product_sales($filter_data,$pagination['per_page'], $pagination['offset']);
        //echo $this->db->last_query();
        $page_data['cart_count'] = $this->crud_model->cart_count();
        if ($this->session->userdata('user_login') == true) {
        $page_data['states'] = $this->auth_model->state_list();
        $page_data['time_slot'] = $this->crud_model->current_time_slot();
        $this->session->set_userdata("razorpy_payment", 'Active');  
        $page_data['address_list'] = $this->auth_model->address_list($this->session->userdata('user_id'));
          //echo $this->db->last_query();
        } 
        
        $this->load->view('frontend/default/index', $page_data);
    }
    
    
}