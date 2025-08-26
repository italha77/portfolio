<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Crud_model extends CI_Model
{
 
    function __construct() 
    {
        parent::__construct();
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }
    
    public function add_contact_us(){
		$resultpost = array(
    		"status" => 200,
    		"message" => 'Thank You!',
    		"url" => site_url('contact-us'),
    	);
		
	    $data=array();
	    $page = html_escape($this->input->post('page'));
	    
		$data['name'] = html_escape($this->input->post('name'));
		$data['email'] = html_escape($this->input->post('email'));
		$data['subject'] = html_escape($this->input->post('subject'));
		$data['mobile'] = html_escape($this->input->post('mobile'));
		$data['message'] = html_escape($this->input->post('message'));
		
		if($page == 'contact_us'){
            $moblie_or_subject = '<p align="justify"><b>Mobile: </b>'.$data['mobile'].'</p>
                                  <p align="justify"><b>For: </b>'.get_phrase($page).'</p>';
        }else{
            $moblie_or_subject = '<p align="justify"><b>Mobile: </b>'.$data['subject'].'</p>
                                  <p align="justify"><b>For: </b>'.get_phrase($page).'</p>';
        }
		
        $user_msg='<font face="Tahoma" size="2" color="#000000">
               <h2>Enquiry from ZMT Advisory site</h2><br>
               <p align="justify"> <b>Name :</b> '.$data['name'].'</p>
               <p align="justify"> <b>Email :</b> '.$data['email'].'</p>
               
               '.$moblie_or_subject.'
               
               <p align="justify"> <b>Message : </b>'.$data['message'].'</p>
               <p align="justify">Warm Regards,<br>ZMT Advisory<br></p>
            </font>';
            
        $user_email='zmtadvisory@hotmail.com';
        $email_subject='Contact Enquiry';
        $this->send_simple_mail($user_msg,$user_email,$email_subject);
		return simple_json_output($resultpost);
	}
	
	public function send_simple_mail($user_msg,$user_email,$email_subject) {       
    $this->load->library('email');   
	  
	$config['protocol']    = 'smtp';
	$config['smtp_host']    = 'mail.finexfurn.com';
	$config['smtp_crypto'] = 'tls'; // or html
	$config['smtp_port']    = '587';
	$config['smtp_timeout'] = '30';
	$config['smtp_user']    = 'noreply@zmtadvisory.com';
	$config['smtp_pass']    = 'Indian@3221';
	$config['charset']    = 'utf-8';
	$config['newline']    = "\r\n";
	$config['mailtype'] = 'html'; // or html
	$this->email->initialize($config);

    $this->email->to($user_email);
   
    $this->email->from('noreply@zmtadvisory.com', 'ZMT Advisory');
    $this->email->subject($email_subject);  
    $message = '<div> '.$user_msg.'</div>';        
    $this->email->message($message);
    $this->email->send();
	return true;
    }
	
}




