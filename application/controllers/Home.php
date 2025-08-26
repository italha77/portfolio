<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        /*cache control*/
        date_default_timezone_set('Asia/Kolkata');
        $this->load->model('crud_model');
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
            $per_page = 6;
        }
        $config['num_links'] = 4;
        $config['base_url'] = $url;
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $per_page;
        $config['reuse_query_string'] = true;
        $this->pagination->initialize($config);
        return array('per_page' => $per_page, 'offset' => $page * $per_page);
    }

    public function index()
    {
        $page_data['page_name'] = "home";
        $page_data['page_title'] = "Allshore Dynamics Pvt. Ltd. | Home";
        $page_data['meta_description'] = "Allshore Dynamics Pvt. Ltd.";
        $page_data['meta_keyword'] = "Allshore Dynamics Pvt. Ltd.";
        $this->load->view('frontend/default/index', $page_data);
    }
}