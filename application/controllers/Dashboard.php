<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

         $this->load->model('Dashboard_model');

        if(!$this->session->userdata('logged_in'))
        {
            redirect('auth');
        }

        if ($this->session->userdata('role') != 'admin')
        {
            show_error('Unauthorized Access', 403);
        }
    }

    public function index()
    {
        $data['total_products']    = $this->Dashboard_model->total_products();
        $data['total_categories']  = $this->Dashboard_model->total_categories();
        $data['total_suppliers']   = $this->Dashboard_model->total_suppliers();
        $data['total_branches']    = $this->Dashboard_model->total_branches();
        $data['total_warehouses']  = $this->Dashboard_model->total_warehouses();

        $data['low_stock']         = $this->Dashboard_model->low_stock_count();
        $data['expiring_products'] = $this->Dashboard_model->expiring_products();

        $data['today_sales']       = $this->Dashboard_model->today_sales();
        $data['monthly_sales']     = $this->Dashboard_model->monthly_sales();
        
        $this->render('dashboard/index', $data);
        
    }
    
   
}