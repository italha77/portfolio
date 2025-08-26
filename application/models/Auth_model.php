<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model{

     
       public function send_sms($message_user, $sender_mobile,$template){
        //Account details
        $username = 'taubah';
        $password = 'Incompleteis12';
        $senderid = 'RAHMNF';
        $template = $template;
        $number   = $sender_mobile;
        $message  = urlencode($message_user);
		
		$url = 'http://vas.gsmash.com/api.php?username='.$username.'&password='.$password.'&route=1&sender='.$senderid. '&mobile[]='.$sender_mobile.'&message[]='.$message.'&templateid='.$template. '';
		
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return true;
    }
   
    public function send_wati_sms($sender_mobile,$wati_array){
	    $sender_mobile = '+91'.$sender_mobile;		
		$payload=json_encode($wati_array);
		$curl = curl_init();

		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://live-server-2614.wati.io/api/v1/sendTemplateMessage?whatsappNumber='.$sender_mobile,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>$payload,
		CURLOPT_HTTPHEADER => array(
		'Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJhZGEzNGY5Yi05ODAwLTQ5NjUtYWNjZC1mMzI1YzZlZWNhMjIiLCJ1bmlxdWVfbmFtZSI6InVzYW1hQHJhaG1hbmZvdW5kYXRpb24uaW4iLCJuYW1laWQiOiJ1c2FtYUByYWhtYW5mb3VuZGF0aW9uLmluIiwiZW1haWwiOiJ1c2FtYUByYWhtYW5mb3VuZGF0aW9uLmluIiwiYXV0aF90aW1lIjoiMDgvMDEvMjAyMiAxMTowOTozNiIsImRiX25hbWUiOiIyNjE0IiwiaHR0cDovL3NjaGVtYXMubWljcm9zb2Z0LmNvbS93cy8yMDA4LzA2L2lkZW50aXR5L2NsYWltcy9yb2xlIjoiQURNSU5JU1RSQVRPUiIsImV4cCI6MjUzNDAyMzAwODAwLCJpc3MiOiJDbGFyZV9BSSIsImF1ZCI6IkNsYXJlX0FJIn0.osJCGaq-lKcl8BtApusyo3rKHHdbSYbOzkjjYkGrTWo',
		'Content-Type: application/json'
		),
		));

		$response = curl_exec($curl);
		 curl_close($curl);
		//echo $response;	  
        return true;
    }
	//get user by id
	public function get_user($id){   
	    $this->db->select('id, user_role_type, name, phone, email, password, avatar, created_at, updated_at, otp, pan, is_active, ngo_status');
		$this->db->where('id', $id);
		$query = $this->db->get('users');
		return $query->row_array();
	}
	

	public function get_user_by_id($id){    
	   $query = $this->db->query("SELECT id, user_role_type, name, phone, email, password, avatar, created_at, updated_at, otp, pan, is_active, ngo_status FROM users WHERE id = '$id'");   
	  return $query->row_array();
	}
	

	//get user by email
	public function get_user_by_email($email){
		$this->db->select('id');
		$this->db->where('email', $email);
		$this->db->where('is_active', '1');
		$query = $this->db->get('users');
		return $query->row();
	}


	//get user by mobile
	public function get_user_by_mobile($mobile_number){ 
     	$this->db->select('id');
		$this->db->where('phone', $mobile_number);
		$this->db->where('is_active', '1');
		$query = $this->db->get('users');
		return $query->row();
	}
	//check if email is unique
	public function is_unique_email($email, $user_id = 0){
		$user = $this->auth_model->get_user_by_email($email);

		//if id doesnt exists
		if ($user_id == 0) {
			if (empty($user)) {
				return true;
			} else {
				return false;
			}
		}

		if ($user_id != 0) {
			if (!empty($user) && $user->id != $user_id) {
				//email taken
				return false;
			} else {
				return true;
			}
		}
	}
	
	
	
	//check if email is unique
	public function is_unique_mobile($mobile_number, $user_id = 0){
		$user = $this->auth_model->get_user_by_mobile($mobile_number);

		//if id doesnt exists
		if ($user_id == 0) {
			if (empty($user)) {
				return true;
			} else {
				return false;
			}
		}

		if ($user_id != 0) {
			if (!empty($user) && $user->id != $user_id) {
				//email taken
				return false;
			} else {
				return true;
			}
		}
	}


	//get user by email
	public function get_volunteer_by_email($email){
		$this->db->select('id');
		$this->db->where('email', $email);
		$query = $this->db->get('oc_volunteer');
		return $query->row();
	}	
	
	public function get_temp_volunteer_by_id($id){
		$this->db->select('id,resend_otp');
		$this->db->where('id', $id);
		$query = $this->db->get('temp_oc_volunteer');
		return $query->row();
	}


	//get user by mobile
	public function get_volunteer_by_mobile($mobile_number){ 
     	$this->db->select('id');
		$this->db->where('mobile', $mobile_number);
		$query = $this->db->get('oc_volunteer');
		return $query->row();
	}

	public function is_volunteer_unique_email($email, $user_id = 0){
		$user = $this->auth_model->get_volunteer_by_email($email);

		//if id doesnt exists
		if ($user_id == 0) {
			if (empty($user)) {
				return true;
			} else {
				return false;
			}
		}

		if ($user_id != 0) {
			if (!empty($user) && $user->id != $user_id) {
				//email taken
				return false;
			} else {
				return true;
			}
		}
	}
	
	public function check_volunteer_resend($id){
		$user = $this->auth_model->get_temp_volunteer_by_id($id);
		if ($user->resend_otp >= 3) {		
			return false;
		} else {
			return true;
		}
	}
	
	public function get_temp_ngo_by_id($id){
		$this->db->select('id,resend_otp');
		$this->db->where('id', $id);
		$query = $this->db->get('temp_ngo_registration');
		return $query->row();
	}
	
	public function check_ngo_resend($id){
		$user = $this->auth_model->get_temp_ngo_by_id($id);
		if ($user->resend_otp>= 3) {		
			return false;
		} else {
			return true;
		}
	}
	
	//check if email is unique
	public function is_volunteer_unique_mobile($mobile_number, $user_id = 0){
		$user = $this->auth_model->get_volunteer_by_mobile($mobile_number);

		//if id doesnt exists
		if ($user_id == 0) {
			if (empty($user)) {
				return true;
			} else {
				return false;
			}
		}

		if ($user_id != 0) {
			if (!empty($user) && $user->id != $user_id) {
				//email taken
				return false;
			} else {
				return true;
			}
		}
	}




	//get user by slug
	public function get_user_by_slug($slug)
	{
		$this->db->where('slug', $slug);
		$query = $this->db->get('users');
		return $query->row();
	}	
		//generate uniqe slug
	public function generate_uniqe_slug($username)
	{
		$slug = str_slug($username);
		if (!empty($this->get_user_by_slug($slug))) {
			$slug = str_slug($username . "-1");
			if (!empty($this->get_user_by_slug($slug))) {
				$slug = str_slug($username . "-2");
				if (!empty($this->get_user_by_slug($slug))) {
					$slug = str_slug($username . "-3");
					if (!empty($this->get_user_by_slug($slug))) {
						$slug = str_slug($username . "-" . uniqid());
					}
				}
			}
		}
		return $slug;
	}



	public function register(){
	   $mobile= html_escape($this->input->post('mobile'));
	   $query = $this->db->query("SELECT id FROM `temp_user` WHERE phone ='$mobile'");
       if ($query->num_rows() > 0) {
           $this->db->where('phone', $mobile);
           $this->db->delete('temp_user');  
        }

		$data['name'] =html_escape($this->input->post('name'));
		$data['phone'] = $mobile;
		$data['email'] = $this->input->post('email');
		//$data['password'] = html_escape($this->input->post('password'));
		$data['created_at'] = date('Y-m-d H:i:s');
	
		if ($this->db->insert('temp_user', $data)) {
			$last_id = $this->db->insert_id();
            $otp = $this->auth_model->generatePIN();
            if($otp!=''){
                $message_user= $otp.' is your OTP / verification code for Signup on Rahman Foundation.';
                $template='1207164242682193037';
                $this->auth_model->send_sms($message_user,$mobile,$template);
            
                $data_otp['otp'] = $otp;
                $this->db->where('id', $last_id);
                $this->db->update('temp_user', $data_otp);
             
		    	return $last_id;
            }
            else{
                return false;
            }
			
		} else {
			return false;
		}
	}
	

    public function register_verify($otp,$ref_id){
        $query = $this->db->get_where('temp_user', array('id' => $ref_id, 'otp!=' => '0', 'otp' => $otp));
        $count = $query->num_rows();
        
        if($count>0){
        $info=$query->row_array();
  
        $name         = ucfirst($info["name"]);
        $email        = $info["email"];
        $phone        = $info["phone"];
        //$password= sha1($info["password"]);
        $created_at = date('Y-m-d H:i:s');
      
        $username=$name;
    	
        $data = array(
          "name"=> $name,
          "email"=> $email,
          "phone"=> $phone,
          "created_at"=> $created_at,
          "updated_at"=> $created_at,
          "is_active"=> '1',
          );
                 
      	$insert=$this->db->insert('users', $data);
        $user_id = $this->db->insert_id();
      
        if($insert){
            $message_user=  'Dear '.$name.',
            Greetings from Rahman Foundation!
            Thank you for successfully registering and volunteering for social causes.';
            $template='1207164242693939432';
            $this->auth_model->send_sms($message_user,$mobile,$template);
            
		
			$avatar=base_url()."uploads/avatar/default.svg";	
			
            $this->session->set_userdata('user_id', $user_id);
			$this->session->set_userdata('name',  $name);
			$this->session->set_userdata('email', $email);
			$this->session->set_userdata('mobile',  $phone);
			$this->session->set_userdata('created_at',  $created_at);
			$this->session->set_userdata('avatar',  $avatar);
			$this->session->set_userdata('role', 'user');
			$this->session->set_userdata('user_login', '1');
			$this->session->set_userdata('is_super', '0');
            
            
           	//delete in temp
           	$this->db->where('id', $ref_id);
            $this->db->delete('temp_user');
           // $this->session->set_flashdata('flash_message', get_phrase('account_registered_successfully!'));
            $redirect=site_url();
         	header('Content-Type: application/json');
          	echo json_encode(array('status' => 200,'message' => 'success','url' => $redirect)); 
        }
        else{
         	header('Content-Type: application/json');
          	echo json_encode(array('status' => 400,'message' => "Email already registered")); 
         }
    	}
    	else{
    	  header('Content-Type: application/json');
    	  echo json_encode(array('status' => 400, 'message' => 'Wrong OTP Code'));   
    	} 
    }
    

	public function generatePIN($digits = 5){
        $i = 0; //counter
        $pin = ""; 
        while($i < $digits){
            $pin .= mt_rand(0, 9);
            $i++; 
        }
        return $pin;
	} 
    
 
   
    
    public function mobile_login_check($mobile){
        $resultpost = array();
        $mobile = trim($mobile);
		
     	if($mobile!=''){
	     $query = $this->db->query("SELECT id,is_active FROM users WHERE (phone='$mobile') limit 1");  
       
       if ($query->num_rows() > 0) { 
        $info=$query->row_array();
        if($info['is_active']==1){
           $user_id=$info['id'];
           $date=date("Y-m-d h:i:s A");
            
           $reset_data = array('otp'=>'');
           $this->db->where('id', $user_id);
           $this->db->update('users', $reset_data); 
           
            $otp = $this->auth_model->generatePIN();
            
            $data = array(
               'otp'        => $otp,
            );
           $this->db->where('id', $user_id);
           if ($this->db->update('users', $data)) {
            $message_user= $otp.' is your OTP / verification code for Signup on Rahman Foundation.';
            $template='1207164242682193037';
            $this->auth_model->send_sms($message_user,$mobile,$template);
	        return json_encode(array('status' => 200, 'message' => '','ref_id'=>$user_id));
          
           }
           else{
			return json_encode(array('status' => 400, 'message' => 'OTP issue!'));	
               
           }
           
           }
           else{
			return json_encode(array('status' => 400, 'message' => 'Your account is temporarily suspended!'));	
           }
		 }
		else {
			return json_encode(array('status' => 401, 'message' => 'Entered Mobile Number not found, kindly create new account!'));	
		}
		
		}
		else {
			return json_encode(array('status' => 400, 'message' => 'Enter Correct Mobile Number'));	
		}
    }
      
    
    public function login_verify($otp,$ref_id){
        $query = $this->db->get_where('users', array('id' => $ref_id, 'otp!=' => '0', 'otp' => $otp));
        $count = $query->num_rows();
        
        if($count>0){
            $info=$query->row_array();
            $user_id=$info['id'];
            $date=date("Y-m-d h:i:s A");
            $avatar_=$info['avatar'];
			if($avatar_!=''){
			  $avatar=base_url().$avatar_;
			}
			else{
			  $avatar=base_url()."uploads/avatar/default.svg";
			}
		   
            $resultpost = array(
               'user_id'    => $user_id, 
               'user_role_type'  => $info['user_role_type'],
               'name'		=> $info['name'],
               'email'      => $info['email'],
               'phone'      => $info['phone'],
               'created_at' => $info['created_at'],
               'avatar'     => $avatar,
            );
           
	       return json_encode(array('status' => 200, 'message' => '','data' =>$resultpost));
    	}
    	else{
    	  header('Content-Type: application/json');
    	  return json_encode(array('status' => 400, 'message' => 'Wrong OTP Code'));   
    	} 
    }  
    
    public function get_ngo_name_by_id($user_id){
        $query = $this->db->query("SELECT org_name FROM ngo_registration WHERE (user_id = '$user_id') limit 1");  
        if($query->num_rows() > 0){
            $row = $query->row_array();
            return $row['org_name'];
        }else{
            return '';
        }
    }  
    
    public function login_check($username,$password){
        $resultpost = array();
        $USER_NAME = trim($username);
        $USER_PASSWORD = sha1($password);
		
		if($USER_PASSWORD!='' && $USER_PASSWORD!=''){
		$query = $this->db->query("SELECT id,avatar,name,email,phone,created_at FROM users WHERE 'user_role_type' != 'superadmin' AND (email = '$USER_NAME' || mobile='$USER_NAME') AND password = '$USER_PASSWORD' and is_active='1' limit 1");  
       
       if ($query->num_rows() > 0) { 
            $info=$query->row_array();
            $user_id=$info['id'];
            $date=date("Y-m-d h:i:s A");  
			$avatar_=$info['avatar'];
			if($avatar_!=''){
			  $avatar=base_url().$avatar_;
			}
			else{
			  $avatar=base_url()."uploads/avatar/default.svg";
			}
		   
           
            $resultpost = array(
               'user_id'    => $user_id, 
               'name'       => $info['name'],
               'email'      => $info['email'],
               'mobile'      => $info['phone'],
               'created_at' => $info['created_at'],
               'avatar' => $avatar,
            );
           
	       return json_encode(array('status' => 200, 'message' => '','data' =>$resultpost));
		 }
		else {
			return json_encode(array('status' => 400, 'message' => 'Enter Correct E-Mail ID or mobile Number & Password'));	
		}
		
		}
		else {
			return json_encode(array('status' => 400, 'message' => 'Enter Correct E-Mail ID or mobile Number & Password'));	
		}
    }
     

    
    public function forgot_post($username){ 
        $resultpost = array();
       $query = $this->db->query("SELECT user_id,mobile FROM IB_Users WHERE (email = '$username' || mobile='$username') AND is_active='1'");  			
       if ($query->num_rows() > 0) { 
            $info=$query->row_array();
            $user_id=$info['user_id']; 
            $mobile=$info['mobile']; 
		    $response=$this->auth_model->mobile_requested_otp($mobile);
            $res=json_decode($response, TRUE); 
        
            if($res['otp']!=''){
                $data_otp['otp'] = $res['otp'];
                $this->db->where('user_id', $user_id);
                $update=$this->db->update('IB_Users', $data_otp); 
				$sql=$this->db->last_query();				
				if($update){					
	            return json_encode(array('status' => 200, 'message' => '', 'ref_id' => $username));
				}
				else{
	            return json_encode(array('status' => 400, 'message' => "Error"));
					
				}
             }
            else{
			  return json_encode(array('status' => 400, 'message' => 'Enter Correct Registered E-Mail ID'));	
            }        
                  
		 }
		else {
			return json_encode(array('status' => 400, 'message' => 'Enter Correct Registered E-Mail ID'));	
		}
    }
     
	 
	
    public function forgot_verify($otp,$username,$password){		
	    $query = $this->db->query("SELECT user_id,mobile FROM IB_Users WHERE (email = '$username' || mobile='$username') AND 
		(otp!='0' AND otp='$otp') AND is_active='1'");  		
        $count = $query->num_rows();
        
        if($count>0){
        $info=$query->row_array();  
        $user_id= $info['user_id'];
        $user_password= sha1($password);       
	   
	    $data['password'] =  $user_password;
        $this->db->where('user_id', $user_id);
        $update=$this->db->update('IB_Users', $data); 
        
        if($update){
           	//delete in temp
			$data2['otp'] =  '0';
			$this->db->where('user_id', $user_id);
			$this->db->update('IB_Users', $data2); 
            $redirect=site_url('login');
         	header('Content-Type: application/json');
          	echo json_encode(array('status' => 200,'message' => 'success','url' => $redirect)); 
        }
        else{
         	header('Content-Type: application/json');
          	echo json_encode(array('status' => 400,'message' => "Error! While updating password, contact for support associative!")); 
         }
    	}
    	else{
    	  header('Content-Type: application/json');
    	  echo json_encode(array('status' => 400, 'message' => 'Wrong OTP Code'));   
    	} 
    }
     
     
    public function get_user_address($id) {
        $resultdata = array();
        $query = $this->db->query("SELECT name,address,state,city,pincode,landmark,lattitude,longitude,mobile,email FROM `address` WHERE id='$id' ORDER BY id desc");
        if (!empty($query)) {
               $item=$query->row_array(); 
                $resultdata = array(
                    "name" => $item['name'],
                    "address" => $item['address'],
                    "state" => $this->auth_model->get_state_name($item['state']),
                    "city" => $this->auth_model->get_city_name($item['city']),
                    "pincode" => $item['pincode'],
                    "landmark" => $item['landmark'],
                    "lattitude" => $item['lattitude'],
                    "longitude" => $item['longitude'],
                    "contact_number" => $item['mobile'],
                    "email" => $item['email'],
                );
            
        }
        return $resultdata;
    }
    
    public function address_list($id)
	{   
	    $this->db->select('a.*');
	    //$this->db->select('a.*,cities.name as city_name,states.name as state_name');
		//$this->db->join('cities', 'cities.id = a.city');
		//$this->db->join('states', 'states.id = a.state');
		$this->db->where('a.user_id', $id);
		$this->db->order_by('a.id', 'desc');
		$query = $this->db->get('address as a');
		return $query->result_array();
	}
       
   public function get_state_name($id)
    {
        $this->db->where('states.id', $id);
        $query = $this->db->get('states');
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql->name;
        }
        else{
         return '';
        }
    }
    
    public function get_city_name($id)
    {
        $this->db->where('cities.id', $id);
        $query = $this->db->get('cities');
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql->name;
        }
        else{
         return '';
        }
    }


     
     public function state_list()
    {
        $query = $this->db->query("SELECT * FROM states order by name");
        $count = $query->num_rows();
        $data  = array();
        foreach ($query->result_array() as $row) {
            $id   = $row['id'];
            $name = $row['name'];
            
            $data[] = array(
                "id" => $id,
                "name" => $name
            );
        }
    
        return $data;
    }
      
     
     public function city_list($state_id)
    {
        $query = $this->db->query("SELECT * FROM cities WHERE state_id='$state_id' order by name");
        $count = $query->num_rows();
        $data  = array();
        foreach ($query->result_array() as $row) {
            $id   = $row['id'];
            $name = $row['name'];
            
            $data[] = array(
                "id" => $id,
                "name" => $name
            );
        }
    
        return $data;
    }
  
    public function address_by_id($id)
	{   
	    $this->db->select('*');
		$this->db->where('id', $id);
		$query = $this->db->get('address');
		return $query->row_array();
	}
	
  
      public function get_fundraiser_name($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('oc_fundraisers');
        if($query->num_rows()>0){
         $sql= $query->row();
         return $sql->title;
        }
        else{
         return '';
        }
    } 	
	
   public function resend_otp($ref_id){
        $query = $this->db->select('phone,otp')->get_where('users', array('id' => $ref_id));
        $count = $query->num_rows();        
        if($count>0){
            $info=$query->row_array();
            $otp=$info['otp'];
            $mobile=$info['phone'];
            $message_user= $otp.' is your OTP / verification code for Signup on Rahman Foundation.';
            $template='1207164242682193037';
            $this->auth_model->send_sms($message_user,$mobile,$template);			
	        return json_encode(array('status' => 200, 'message' => 'OTP Sent Successfully!'));
    	}
    	else{
    	  header('Content-Type: application/json');
    	  return json_encode(array('status' => 400, 'message' => 'Alert, there is some issue!'));   
    	} 
    }

     
		public function send_simple_mail($user_msg,$user_email,$email_subject) {   
			$this->load->library('email');   
		$config['protocol']     = 'smtp';
			$config['smtp_host']    = 'smtp.zoho.in';
		$config['smtp_crypto']  = 'ssl'; // or html
		$config['smtp_port']    = '465';
		$config['smtp_timeout'] = '30';
		$config['smtp_user']    = 'dharmesh@webwork.co.in';
		$config['smtp_pass']    = 'Indian@3221';
		$config['charset']      = 'utf-8';
		$config['newline']      = "\r\n";
		$config['mailtype'] = 'html'; // or html
		$this->email->initialize($config);
	
			$this->email->to($user_email);
			//$this->email->bcc('thakurd558@gmail.com');
			$this->email->from('dharmesh@webwork.co.in', 'webwork');
			$this->email->subject($email_subject);  
			$message = '<div> '.$user_msg.'</div>';        
			$this->email->message($message);
			$this->email->send();
		//return true;
			echo $this->email->print_debugger();
			}	
	
		//delete temp image
	public function delete_temp_image($path){
		if (file_exists($path)) {
			@unlink($path);
		}
	}
	
	
	
	
}
