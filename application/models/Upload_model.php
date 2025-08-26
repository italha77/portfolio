<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//include image resize library
include APPPATH . "third_party/image-resize/ImageResize.php";
include APPPATH . "third_party/image-resize/ImageResizeException.php";

use \Gumlet\ImageResize;
use \Gumlet\ImageResizeException;

class Upload_model extends CI_Model
{
	//upload temp image
	public function upload_temp_image($file_name)
	{
		if (isset($_FILES[$file_name])) {
			if (empty($_FILES[$file_name]['name'])) {
				return null;
			}
		}
		$config['upload_path'] = './uploads/temp/';
		$config['allowed_types'] = 'gif|jpg|jpeg|png';
		$config['max_size'] = 10000;
		$config['file_name'] = 'img_temp_' . generate_unique_id();
		$this->load->library('upload', $config);

		if ($this->upload->do_upload($file_name)) {
			$data = array('upload_data' => $this->upload->data());
			if (isset($data['upload_data']['full_path'])) {
				return $data['upload_data']['full_path'];
			}
			return null;
		} else {
			return null;
		}
	}


	public function sign_image_upload($path,$file)
	{
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 70;
			$image->crop(200, 100, true);
			$new_path = 'uploads/sign/' . $file . '.jpg';
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);
			//add watermark
			return $new_path;
		} catch (ImageResizeException $e) {
			return null;
		}
	}

   //product default image upload
	public function project_image_upload($path, $folder)
	{
		try {
			$logo = new ImageResize($path);
			$logo->quality_jpg = 70;
			$logo->resizeToHeight(60);
			$new_name = generate_unique_id() . '.jpg';
			$new_path = $folder . $new_name;
			$logo->save(FCPATH . $new_path, IMAGETYPE_JPEG);	
			return $new_path;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
	
	public function amenities_icon_upload($path, $folder)
	{
		try {
			$icon = new ImageResize($path);
			$icon->quality_jpg = 70;
			$icon->resizeToHeight(60);
			$new_name = generate_unique_id() . '.jpg';
			$new_path = $folder . $new_name;
			$icon->save(FCPATH . $new_path, IMAGETYPE_JPEG);	
			return $new_path;
		} catch (ImageResizeException $e) {
			return null;
		}
	}

	//digital file upload
	public function projects_file_upload($input_name, $file_name)
	{
	
		$config['upload_path'] = './uploads/brochure/';
		$config['allowed_types'] = '*';
		$config['file_name'] = $file_name;
		$this->load->library('upload', $config);

		if ($this->upload->do_upload($input_name)) {
			$data = array('upload_data' => $this->upload->data());
			if (isset($data['upload_data']['full_path'])) {
				return true;
			}
			return null;
		} else {
			return null;
		}
	}

	//product default image upload

		//product default image upload
	public function image_upload($path, $folder){
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 70;
			$image->resizeToHeight(800);
			$new_name = generate_unique_id() . '.jpg';
			$new_path = $folder . $new_name;
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);	
			return $new_path;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
	public function image_thumbnail_upload($path, $folder,$file_name)
	{
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 70;
			$image->resizeToHeight(600);
			$new_path = 'uploads/' . $folder . '/' . $file_name;
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);
			return $new_path;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
	public function image_user_upload($path, $folder,$file_name)
	{
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 70;
			$image->resizeToHeight(300);
			$new_path = 'uploads/' . $folder . '/' . $file_name;
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);
			return $new_path;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
	public function video_upload($file_name)
	{
		$allowed_types = array('mp4', 'MP4', 'webm', 'WEBM');
		if (!$this->check_file_mime_type($file_name, $allowed_types)) {
			return false;
		}
		$config['upload_path'] = 'uploads/lesson_files/videos/';
		$config['allowed_types'] = '*';
		$config['file_name'] = 'video_' . generate_unique_id();
		$this->load->library('upload', $config);

		if ($this->upload->do_upload($file_name)) {
			$data = array('upload_data' => $this->upload->data());
			if (isset($data['upload_data']['full_path'])) {
				return $data['upload_data']['file_name'];
			}
			return null;
		} else {
			return null;
		}
	}
	
	
	
	public function check_file_mime_type($file_name, $allowed_types)
	{
		if (!isset($_FILES[$file_name])) {
			return false;
		}
		if (empty($_FILES[$file_name]['name'])) {
			return false;
		}
		$ext = pathinfo($_FILES[$file_name]['name'], PATHINFO_EXTENSION);
		if (in_array($ext, $allowed_types)) {
			return true;
		}
		return false;
	}	
	
	//delete temp image
	public function delete_temp_image($path)
	{
		if (file_exists($path)) {
			@unlink($path);
		}
	}
	
	
	
	
	public function product_default_image_upload($path, $folder)
	{
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 80;
			$image->resizeToHeight(500);
			$new_name = 'img_x_500' . generate_unique_id() . '.jpg';
			$new_path = 'uploads/' . $folder . '/' . $new_name;
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);
	
			return $new_name;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
	public function gallery_default_image_upload($path, $folder)
	{
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 85;
			$image->resizeToHeight(500);
			$new_name = 'img_x500_' . generate_unique_id() . '.jpg';
			$new_path = 'uploads/' . $folder . '/' . $new_name;
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);
	
			return $new_name;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
	public function fundraisers_image_upload($path, $uploadable_file)
	{ 
	    $uploadPath = './uploads/fundraisers/';
		try {
			$image = new ImageResize($path);
			$image->quality_jpg = 70;
			$image->resizeToHeight(700);
			$new_name =  $uploadable_file;
			$new_path = $uploadPath . $new_name;
			$image->save(FCPATH . $new_path, IMAGETYPE_JPEG);
	
			return $new_name;
		} catch (ImageResizeException $e) {
			return null;
		}
	}
	
}
