<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* CodeIgniter
*
* An open source application development framework for PHP 5.1.6 or newer
*
* @package		CodeIgniter
* @author		ExpressionEngine Dev Team
* @copyright	Copyright (c) 2008 - 2011, EllisLab, Inc.
* @license		http://codeigniter.com/user_guide/license.html
* @link		http://codeigniter.com
* @since		Version 1.0
* @filesource
*/

if ( ! function_exists('slugify'))
{
    function slugify($text) {
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        //$text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
    }
}

if ( ! function_exists('get_video_extension'))
{
    // Checks if a video is youtube, vimeo or any other
    function get_video_extension($url) {
        if (strpos($url, '.mp4') > 0) {
            return 'mp4';
        } elseif (strpos($url, '.webm') > 0) {
            return 'webm';
        } else {
            return 'unknown';
        }
    }
}

if ( ! function_exists('ellipsis'))
{
    // Checks if a video is youtube, vimeo or any other
    function ellipsis($long_string, $max_character = 30) {
        $short_string = strlen($long_string) > $max_character ? substr($long_string, 0, $max_character)."..." : $long_string;
        return $short_string;
    }
}

// Human readable time
if ( ! function_exists('readable_time_for_humans')){
    function readable_time_for_humans($duration) {
        if ($duration) {
            $duration_array = explode(':', $duration);
            $hour   = $duration_array[0];
            $minute = $duration_array[1];
            $second = $duration_array[2];
            if ($hour > 0) {
                $duration = $hour.' '.get_phrase('hr').' '.$minute.' '.get_phrase('min');
            }elseif ($minute > 0) {
                if ($second > 0) {
                    $duration = ($minute+1).' '.get_phrase('min');
                }else{
                    $duration = $minute.' '.get_phrase('min');
                }
            }elseif ($second > 0){
                $duration = $second.' '.get_phrase('sec');
            }else {
                $duration = '00:00';
            }
        }else {
            $duration = '00:00';
        }
        return $duration;
    }
}

if ( ! function_exists('trimmer'))
{
    function trimmer($text) {
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
    }
}

// RANDOM NUMBER GENERATOR FOR ELSEWHERE
if (! function_exists('random')) {
  function random($length_of_string) {
    // String of all alphanumeric character
    $str_result = '0123456789';

    // Shufle the $str_result and returns substring
    // of specified length
    return substr(str_shuffle($str_result), 0, $length_of_string);
  }
}

//generate unique id
if (!function_exists('generate_unique_id')) {
	function generate_unique_id()
	{
		$id = uniqid("", TRUE);
		$id = str_replace(".", "-", $id);
		return $id . "-" . rand(10000000, 99999999);
	}
}

//generate short unique id
if (!function_exists('generate_short_unique_id')) {
	function generate_short_unique_id()
	{
		$id = uniqid("", TRUE);
		return str_replace(".", "-", $id);
	}
}

//generate order number
if (!function_exists('generate_transaction_number')) {
	function generate_transaction_number()
	{
		$transaction_number = uniqid("", TRUE);
		return str_replace(".", "-", $transaction_number);
	}
}


if ( ! function_exists('get_phrase'))
{
    function get_phrase($phrase = '') {
        $key = strtolower(preg_replace('/\s+/', '_', $phrase));
        $langArray[$key] = ucwords(str_replace('_', ' ', $key));
        return $langArray[$key];
    }
}        


	if(!function_exists('get_ref_no')){
		function get_ref_no()
		{
        	 
		$ci =& get_instance();
		return $ci->crud_model->get_ref_no();
	
		}
	}	




if (!function_exists('get_time_difference')) {
 function get_time_difference($timestamp){  
  date_default_timezone_set("Asia/Kolkata");         
  $time_ago        = strtotime($timestamp);
  $current_time    = time();
  $time_difference = $current_time - $time_ago;
  $seconds         = $time_difference;
  
  $minutes = round($seconds / 60); // value 60 is seconds  
  $hours   = round($seconds / 3600); //value 3600 is 60 minutes * 60 sec  
  $days    = round($seconds / 86400); //86400 = 24 * 60 * 60;  
  $weeks   = round($seconds / 604800); // 7*24*60*60;  
  $months  = round($seconds / 2629440); //((365+365+365+365+366)/5/12)*24*60*60  
  $years   = round($seconds / 31553280); //(365+365+365+365+366)/5 * 24 * 60 * 60
                
  if ($seconds <= 60){
    return "Just Now";
  } else if ($minutes <= 60){
    if ($minutes == 1){
      return "one minute ago";
    } else {
      return "$minutes minutes ago";
    }

  } else if ($hours <= 24){
    if ($hours == 1){
      return "an hour ago";
    } else {
      return "$hours hrs ago";
    }
  } else if ($days <= 7){
    if ($days == 1){
      return "yesterday";
    } else {
      return "$days days ago";
    }
  } else if ($weeks <= 4.3){
    if ($weeks == 1){
      return "a week ago";
    } else {
      return "$weeks weeks ago";
    }
  } else if ($months <= 12){
    if ($months == 1){
      return "a month ago";
    } else {
      return "$months months ago";
    }
  } else {    
    if ($years == 1){
      return "one year ago";
    } else {
      return "$years years ago";
    }
  }
}

 
}


if (!function_exists('initials')) {
 function initials($name){  
     $name=strtoupper($name);
    //prefixes that needs to be removed from the name
    $remove = ['.', 'MRS', 'MISS', 'MS', 'MASTER', 'DR', 'MR'];
    $nameWithoutPrefix=str_replace($remove," ",$name);

  $words = explode(" ", $nameWithoutPrefix);

//this will give you the first word of the $words array , which is the first name
 $firtsName = reset($words); 

//this will give you the last word of the $words array , which is the last name
 $lastName  = end($words);

 $f1= substr($firtsName,0,1); // this will echo the first letter of your first name
 $f2= substr($lastName ,0,1); // this will echo the first letter of your last name
 
 return $f1.$f2;
 }
}



	if(!function_exists('get_unread_pending_approval')){
		function get_unread_pending_approval()
		{
        	 
		$ci =& get_instance();
		return $ci->crud_model->get_unread_pending_approval();
	
		}
	}	
	
	

if (!function_exists('rupees_word')) {
function rupees_word($number) {
    $number = abs($number);
    $no = round($number);
    $decimal = round($number - ($no = floor($number)), 2) * 100;    
    $digits_length = strlen($no);    
    $i = 0;
    $str = array();
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety');
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;            
            $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
        } else {
            $str [] = null;
        }  
    }
    
    $Rupees = implode(' ', array_reverse($str));
    if($decimal<20){ $paise = ($decimal) ? "And  " . ($words[$decimal - $decimal]) ." " .($words[$decimal])." Paise" : '';  }
    else{  $paise = ($decimal) ? "And  " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])." Paise" : '';   }
    return ($Rupees ? 'Rupees ' . $Rupees : '') . $paise . " Only";
}
}



if (!function_exists('generate_string')) {
function generate_string($strength = 16) {
    
    $input = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $input_length = strlen($input);
    $random_string = '';
    for($i = 0; $i < $strength; $i++) {
        $random_character = $input[mt_rand(0, $input_length - 1)];
        $random_string .= $random_character;
    }
 
    return $random_string;
}
}

if (!function_exists('test_input')) {
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
}

if (!function_exists('password_generate')) {
function password_generate($chars) {
   $data = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz';
   return substr(str_shuffle($data), 0, $chars);
}
}


	if(!function_exists('get_referrel_code_generate')){
		function get_referrel_code_generate()
		{
        	 
		$ci =& get_instance();
		return $ci->auth_model->get_referrel_code_generate();
	
		}
	}	
	

if(!function_exists('time_elapsed_string')){
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;
 
    $string = array(
        'y' => 'Year',
        'm' => 'Month',
        'w' => 'Week',
        'd' => 'Day',
        'h' => 'Hour',
        'i' => 'Min',
        's' => 'Sec',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full)
        $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' Ago' : 'Just now';
}
}

if (!function_exists('price_format_decimal')) {
	function price_format_decimal($price)
	{
		return number_format($price, 2, ".", "");
	}
}


if (!function_exists('avatar_url')) {
	function avatar_url($user_id,$avatar="")
	{
		if($user_id<'196998'){
			  if(file_exists($avatar)) {
				return "https://points.iamon.in/";	
			  }
			  else{
				return "https://iamon.in/";	
				  
			  }
		}
		else{
		 return "https://points.iamon.in/";	
		}
		
	}   
}



if ( ! function_exists('getExtension'))
{
    function getExtension($str) {
         $i = strrpos($str, ".");
        if (!$i) {
            return "";
        }
        
        $l   = strlen($str) - $i;
        $ext = substr($str, $i + 1, $l);
        return $ext;
    }
}

//delete file from server
if (!function_exists('delete_file_from_server')) {
	function delete_file_from_server($path)
	{
		$full_path = FCPATH . $path;
		if (strlen($path) > 15 && file_exists($full_path)) {
			@unlink($full_path);
		}
	}
}


//generate slug
if (!function_exists('str_slug')) {
	function str_slug($text)
	{
	    $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        //$text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
	}
}

if (!function_exists('admin_url')) {
	function admin_url()
	{
		return 'https://webwork.co.in/quietcool_admin/';
	}
}



if (!function_exists('currentUrl')) {
function currentUrl( $trim_query_string = false ) {
    $pageURL = (isset( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] == 'on') ? "//" : "//";
    $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    if( ! $trim_query_string ) {
        return $pageURL;
    } else {
        $url = explode( '?', $pageURL );
        return $url[0];
    }
}
}

if (!function_exists('clean')) {
function clean($string = false ) {
   return preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
}
}

if (!function_exists('discount')) {
function discount($base_price,$offer_price) {
    
    // Calculating discount
    $total = $base_price;
    $discount = $base_price - $offer_price;
  
    $percentage_discount = ($discount / $total) * 100;
    $final = $total * (1-($percentage_discount / 100));

    printf('%.2f%%', $percentage_discount);
    
    
    
}
}
//check auth
if (!function_exists('limit_text')) {
	function limit_text($string,$len)
	{

	$r =$string;
	$data=(strlen($r) > $len) ? substr($r,0,$len-2).'...' : $r;
	return $data;
	
	}
}

if (!function_exists('get_short_name')) {
	function get_short_name($string)
	{
	    $words = preg_split("/\s+/", $string);
        $acronym = "";
        foreach ($words as $w) {
          $acronym .= $w[0];
        }
		return $acronym;
	}
}

if (!function_exists('muc_url')) {
	function muc_url()
	{
		return 'http://localhost/final-portfolio/';
	}
}

if (!function_exists('get_percentage')) {
	function get_percentage($num_amount,$num_total)
	{
	  $count1 = $num_amount / $num_total;
      $count2 = $count1 * 100;
      $count = number_format($count2, 0);
      return $count;
	}
}
if (!function_exists('indian_price')) {
function indian_price($price){
    $price=(int) $price;
    $explrestunits = "" ;
    if(strlen($price)>3){
        $lastthree = substr($price, strlen($price)-3, strlen($price));
        $restunits = substr($price, 0, strlen($price)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i<sizeof($expunit); $i++){
            // creates each of the 2's group and adds a comma to the end
            if($i==0)
            {
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            }else{
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $price;
    }
    return $thecash;
 }
}

//check auth
if (!function_exists('main_url')) {
	function main_url($url=""){
	return "http://localhost/final-portfolio/".$url;
  }
}
//check auth
if (!function_exists('org_url')) {
	function org_url($url=""){
		return "https://rahmanfoundation.org/".$url;
	}
}


if (!function_exists('file_url')) {
	function file_url(){
		return "/var/www/html/rahmanfoundation/";
	}
}


// ------------------------------------------------------------------------
/* End of file common_helper.php */
/* Location: ./system/helpers/common.php */
