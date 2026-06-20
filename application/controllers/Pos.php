<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Pos_model');
    }

    public function index()
    {
        $data['products'] =
            $this->Pos_model->getProducts();

        $this->render(
            'pos/index',
            $data
        );
    }

    public function addToCart()
    {
        $product_id =
            $this->input->post('product_id');

        $product =
            $this->Pos_model
            ->getProduct($product_id);

        $cart =
            $this->session->userdata('cart');

        if(!$cart)
        {
            $cart = array();
        }

        if(isset($cart[$product_id]))
        {
            $cart[$product_id]['qty']++;
        }
        else
        {
            $cart[$product_id] = array(
                'product_id' => $product->product_id,
                'product_name' => $product->product_name,
                'price' => $product->selling_price,
                'qty' => 1
            );
        }

        $this->session->set_userdata(
            'cart',
            $cart
        );

        redirect('pos');
    }

    public function removeItem($id)
{
    $cart =
        $this->session->userdata('cart');

    unset($cart[$id]);

    $this->session->set_userdata(
        'cart',
        $cart
    );

    redirect('pos');
}

public function scanBarcode()
{
    $barcode = $this->input->post('barcode');

    $product = $this->Pos_model->getByBarcode($barcode);

    if(!$product)
    {
        $this->session->set_flashdata(
            'error',
            'Product not found.'
        );

        redirect('pos');
    }

    $cart = $this->session->userdata('cart');

    if(!$cart)
    {
        $cart = array();
    }

    if(isset($cart[$product->product_id]))
    {
        $cart[$product->product_id]['qty']++;
    }
    else
    {
        $cart[$product->product_id] = array(
            'product_id'   => $product->product_id,
            'product_name' => $product->product_name,
            'price'        => $product->selling_price,
            'qty'          => 1
        );
    }

    $this->session->set_userdata('cart',$cart);

    redirect('pos');
}

public function checkout()
{
    $result = $this->Pos_model->checkout();

    if($result)
    {
        $this->session->unset_userdata('cart');

        $this->session->set_flashdata(
            'success',
            'Sale completed successfully.'
        );
    }
    else
    {
        $this->session->set_flashdata(
            'error',
            'Insufficient payment.'
        );
    }

    redirect('pos');
}

public function clearCart()
{
    $this->session->unset_userdata('cart');

    redirect('pos');
}
}