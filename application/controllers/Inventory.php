<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Inventory_model');
    }

    public function index()
    {
        redirect('inventory/warehouse_inventory');
    }

    public function warehouse_inventory()
    {
        $data['inventory'] =
            $this->Inventory_model->getWarehouseInventory();

        $this->render(
            'inventory/warehouse_inventory',
            $data
        );
    }

    public function branch_inventory()
    {
        $data['inventory'] =
            $this->Inventory_model->getBranchInventory();

        $this->render(
            'inventory/branch_inventory',
            $data
        );
    }

    public function receive_stock()
    {
        if($this->input->post())
        {
            $this->Inventory_model->receiveStock();

            redirect('inventory/warehouse');
        }

        $data['products'] =
            $this->Inventory_model->getProducts();

        $data['warehouses'] =
            $this->Inventory_model->getWarehouses();

        $this->render(
            'inventory/receive_stock',
            $data
        );
    }

    public function transfer_stock()
    {
        if($this->input->post())
        {
            $this->Inventory_model->transferStock();

            redirect('inventory/branch');
        }

        $data['products'] =
            $this->Inventory_model->getProducts();

        $data['warehouses'] =
            $this->Inventory_model->getWarehouses();

        $data['branches'] =
            $this->Inventory_model->getBranches();

        $this->render(
            'inventory/transfer_stock',
            $data
        );
    }
}