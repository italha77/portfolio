<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Your own constructor code
        $this->load->database();
        $this->load->library('session');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }
	

    public function index() {
        if ($this->session->userdata('admin_login')) {
            redirect(site_url('admin'), 'refresh');
        }elseif ($this->session->userdata('user_login')) {
            redirect(site_url('user'), 'refresh');
        }else {
          redirect(site_url(), 'refresh');
        }        
    }
	
	public function login_page() {  
	    if ($this->session->userdata('user_login')) {
            redirect(site_url('user'), 'refresh');
        }
		
        $page_data['page_tab'] = "";
        $page_data['page_name'] = "login_page";
        $page_data['page_title'] = "Login | Rahman Foundation";
        $page_data['meta_description'] = "Rahman Foundation";
        $page_data['meta_keyword'] = "Rahman Foundation";
        $this->load->view('frontend/default/index', $page_data);
     }  
    
    
     public function account_post() {
        $name = html_escape($this->input->post('name'));
        $phone  = html_escape($this->input->post('mobile'));
        $email  = html_escape($this->input->post('email'));
        
        if (!$this->auth_model->is_unique_email($email)) {
			echo json_encode(array('status' => 400, 'message' => 'This Email-ID Already Available in Rahman Foundation'));	
		}
			
        //is mobile unique
		elseif (!$this->auth_model->is_unique_mobile($phone)) {
			echo json_encode(array('status' => 400, 'message' => 'This Phone Number Already Available in Rahman Foundation'));	
		}
	      
        elseif (!preg_match("/^[a-zA-Z ]*$/", $name)) {
			echo json_encode(array('status' => 400, 'message' => 'Only letters and white space allowed in Name'));	
        }
        
      else {
        $user_id = $this->auth_model->register();
            
        if($user_id){
            echo json_encode(array('status' => 200, 'message' => 'Success','ref_id'=>$user_id));
            }
        else{
            echo json_encode(array('status' => 400, 'message' => 'Error! There is an error while registration!')); 
        }
      }   
    }
    

    
    public function account_verify() {
        $ref_id  = html_escape($this->input->post('ref_id'));
        $otp  = html_escape($this->input->post('otp'));
        if($otp==''){
          echo json_encode(array('status' => 400, 'message' => 'Error! Enter OTP!'));	 
        }
        elseif($ref_id==''){
          echo json_encode(array('status' => 400, 'message' => 'Error! Enter OTP!'));	  
        }
        
      else {
            $user_id = $this->auth_model->register_verify($otp,$ref_id);
           
        }
    } 
    

    public function login_check() {
        $mobile = $this->input->post('mobile');
        
		if($mobile!=''){
			$response = $this->auth_model->mobile_login_check($mobile);
			$result = json_decode($response, TRUE);  
				
			if ($result['status']==200) {
				echo json_encode(array('status' => 200, 'message' => 'Success', 'ref_id' => $result['ref_id']));
			}
			else if ($result['status']==401) {
				echo json_encode(array('status' => 401, 'message' => $result['message']));
			}
			else {
				echo json_encode(array('status' => 400, 'message' => $result['message']));
			}
		}
		else{
			echo json_encode(array('status' => 400, 'message' => 'Please enter mobile number'));
		} 
    } 

    
    public function login_verify() {
        $ref_id  = html_escape($this->input->post('ref_id'));
        $otp  = html_escape($this->input->post('otp'));
        $redirect_url = $this->input->post('redirect_url');
        
        if($otp==''){
          echo json_encode(array('status' => 400, 'message' => 'Error! Enter OTP!'));	 
        }
        elseif($ref_id==''){
          echo json_encode(array('status' => 400, 'message' => 'Error! Enter OTP!'));	  
        }
        
      else {
            $response = $this->auth_model->login_verify($otp,$ref_id);
            $result = json_decode($response, TRUE);  
          	if ($result['status']==200) {
				$data=$result['data'];
				if($data['user_role_type'] == 'ngo'){
				    $username = $this->auth_model->get_ngo_name_by_id($data['user_id']);
				}else{
				    $username = $data['name'];
				}
				
				$this->session->set_userdata('user_id', $data['user_id']);
				$this->session->set_userdata('name',  $username);
				$this->session->set_userdata('email', $data['email']);
				$this->session->set_userdata('mobile',  $data['phone']);
				$this->session->set_userdata('user_role',  $data['user_role_type']);
				$this->session->set_userdata('created_at',  $data['created_at']);
				$this->session->set_userdata('avatar',  $data['avatar']);
				$this->session->set_userdata('role', 'user');
				$this->session->set_userdata('user_login', '1');
				$this->session->set_userdata('is_super', '0');
				if(!empty($redirect_url) && $redirect_url!=''){
				 $redirect=site_url($redirect_url);
				}
				else{
				 $redirect=$this->agent->referrer();
				}
				echo json_encode(array('status' => 200, 'message' => 'Success','url'=>$redirect));
			}
			else {
				echo json_encode(array('status' => 400, 'message' => $result['message']));
			}  
           
        }
    } 
	
    public function resend_otp() {
        $ref_id  = html_escape($this->input->post('ref_id'));
        
		if($ref_id!=''){
			$response = $this->auth_model->resend_otp($ref_id);
			$result = json_decode($response, TRUE); 
			if ($result['status']==200) {
				echo json_encode(array('status' => 200, 'message' => $result['message']));
			}			
			else {
				echo json_encode(array('status' => 400, 'message' => $result['message']));
			}
		}
		else{
			echo json_encode(array('status' => 400, 'message' => 'Please enter mobile number'));
		} 
    } 


    public function login_post() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        
        $redirect_url = $this->input->post('redirect_url');
        
		if($username!='' && $password!=''){
			$response = $this->auth_model->login_check($username,$password);
			$result = json_decode($response, TRUE);  
				
			if ($result['status']==200) {
				$data=$result['data'];
				$this->session->set_userdata('user_id', $data['user_id']);
				$this->session->set_userdata('name',  $data['first_name'].' '.$data['last_name']);
				$this->session->set_userdata('email', $data['email']);
				$this->session->set_userdata('mobile',  $data['phone']);
				$this->session->set_userdata('slug',  $data['slug']);
				$this->session->set_userdata('created_at',  $data['created_at']);
				$this->session->set_userdata('avatar',  $data['avatar']);
				$this->session->set_userdata('role', 'user');
				$this->session->set_userdata('user_login', '1');
				$this->session->set_userdata('is_super', '0');
				if(!empty($redirect_url) && $redirect_url!=''){
				 $redirect=site_url($redirect_url);
				}
				else{
				 $redirect=$this->agent->referrer();
				}
				echo json_encode(array('status' => 200, 'message' => 'Success','url'=>$redirect));
			}
			else {
				echo json_encode(array('status' => 400, 'message' => $result['message']));
			}
		}
		else{
			echo json_encode(array('status' => 400, 'message' => 'Please enter username & password'));
		} 
    } 

    public function logout($from = "") {
        //destroy sessions of specific userdata. We've done this for not removing the cart session
        $this->session_destroy();
        redirect(site_url(), 'refresh');
    }

    public function session_destroy() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('role_id');
        $this->session->unset_userdata('is_super');
        $this->session->unset_userdata('is_root');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('mobile');
        $this->session->unset_userdata('avatar');
        $this->session->unset_userdata('slug');
        $this->session->unset_userdata('created_at');
        $this->session->unset_userdata('role');
        $this->session->unset_userdata('user_login');
      
    }
	
	
	

    public function forgot_post() {
        $username = $this->input->post('username');      
        $response = $this->auth_model->forgot_post($username);  
        echo $response;
    }
	 
    
    public function forgot_verify() {
        $ref_id  = html_escape($this->input->post('ref_id'));
        $otp  = html_escape($this->input->post('otp'));
        $password  = html_escape($this->input->post('password'));
        $cpassword  = html_escape($this->input->post('confirm_password'));
        if($otp==''){
          echo json_encode(array('status' => 400, 'message' => 'Error! Enter OTP!'));	 
        }
        elseif($ref_id==''){
          echo json_encode(array('status' => 400, 'message' => 'Error! Enter OTP!'));	  
        }
		elseif ($password!=$cpassword) {
			echo json_encode(array('status' => 400, 'message' => 'Error! Password mismatch!'));	
		}        
      else {
            $user_id = $this->auth_model->forgot_verify($otp, $ref_id, $password);
           
        }
    } 
    

    
     public function referrel_code_checker() {
        $referrel_code= $this->input->post('referrel_code');
        $response = $this->auth_model->referrel_code_checker($referrel_code);
        echo $response;	  
    } 
    
}
