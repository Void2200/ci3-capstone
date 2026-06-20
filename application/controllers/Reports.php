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

        $this->render('reports/daily_sales', $data);
    }

    public function inventory_report()
    {
        $data['inventory'] =
            $this->Reports_model->inventoryReport();

        $this->render('reports/inventory_report', $data);
    }

    public function low_stock()
    {
        $data['products'] =
            $this->Reports_model->lowStock();

        $this->render('reports/low_stock', $data);
    }

    public function shift_report()
    {
        $data['shifts'] =
            $this->Reports_model->shiftReport();

        $this->render('reports/shift_report', $data);
    }
}