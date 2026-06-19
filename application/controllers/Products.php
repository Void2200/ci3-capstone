<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Product_model');
    }

    public function index()
    {
        $data['products'] = $this->Product_model->getAll();

        $this->render('products/index', $data);
    }

    public function create()
    {
        if($this->input->post())
        {
            $data = array(
    'product_name'  => $this->input->post('product_name'),
    'category_id'   => $this->input->post('category_id'),
    'supplier_id'   => $this->input->post('supplier_id'),
    'cost_price'    => $this->input->post('cost_price'),
    'selling_price' => $this->input->post('selling_price'),
    'description'   => $this->input->post('description'),
    'status'        => $this->input->post('status')
    );

    $this->Product_model->insert($data);

    $product_id = $this->db->insert_id();

    $barcode = 'PRD'.str_pad(
    $product_id,
    8,
    '0',
    STR_PAD_LEFT
    );

    $this->Product_model->update(
    $product_id,
    array('barcode' => $barcode)
    );

    redirect('products');
        }

        $data['categories'] = $this->Product_model->getCategories();
        $data['suppliers'] = $this->Product_model->getSuppliers();

        $this->load->view('products/create',$data);
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'barcode'       => $this->input->post('barcode'),
                'product_name'  => $this->input->post('product_name'),
                'category_id'   => $this->input->post('category_id'),
                'supplier_id'   => $this->input->post('supplier_id'),
                'cost_price'    => $this->input->post('cost_price'),
                'selling_price' => $this->input->post('selling_price'),
                'description'   => $this->input->post('description'),
                'status'        => $this->input->post('status')
            ];

            $this->Product_model->update($id,$data);

            redirect('products');
        }

        $data['product'] = $this->Product_model->getById($id);
        $data['categories'] = $this->Product_model->getCategories();
        $data['suppliers'] = $this->Product_model->getSuppliers();

        $this->load->view('products/edit',$data);
    }

    public function delete($id)
    {
        $this->Product_model->delete($id);

        redirect('products');
    }
}