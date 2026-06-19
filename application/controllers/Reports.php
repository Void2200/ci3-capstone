<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Reports_model');
    }

    public function index()
    {
        $this->render('reports/index');
    }

    public function daily_sales()
    {
        $data['sales'] =
            $this->Reports_model->dailySales();

        $this->load->view(
            'reports/daily_sales',
            $data
        );
    }

    public function inventory_report()
    {
        $data['inventory'] =
            $this->Reports_model->inventoryReport();

        $this->load->view(
            'reports/inventory_report',
            $data
        );
    }

    public function low_stock()
    {
        $data['products'] =
            $this->Reports_model->lowStock();

        $this->load->view(
            'reports/low_stock',
            $data
        );
    }
}