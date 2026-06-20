<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos_model extends CI_Model {

    public function getProducts()
    {
        return $this->db
            ->where('status','Active')
            ->get('products')
            ->result();
    }

    public function getProduct($id)
    {
        return $this->db
            ->where('product_id',$id)
            ->get('products')
            ->row();
    }

    public function getByBarcode($barcode)
    {
    return $this->db
        ->where('barcode', $barcode)
        ->get('products')
        ->row();
    }

    public function checkout()
    {
        $cart =
            $this->session->userdata('cart');

        if(empty($cart))
        {
            return;
        }

        $total = 0;

        foreach($cart as $item)
        {
            $stock = $this->db
        ->where('product_id', $item['product_id'])
        ->where('branch_id', 1)
        ->get('branch_inventory')
        ->row();

    if(!$stock)
    {
        return false;
    }

    if($stock->stock_quantity < $item['qty'])
    {
        return false;
    }
        }

        $sale = array(
            'invoice_no' =>
                'INV'.time(),

            'branch_id' => 1,

            'user_id' =>
                $this->session
                ->userdata('user_id'),

            'total_amount' => $total,

            'payment_amount' => $total,

            'change_amount' => 0,

            'transaction_date' => date('Y-m-d H:i:s')
        );

        $this->db->insert(
            'sales',
            $sale
        );

        $sale_id =
            $this->db->insert_id();

        foreach($cart as $item)
        {
            $detail = array(
        'sale_id'    => $sale_id,
        'product_id' => $item['product_id'],
        'stock_quantity'   => $item['qty'],
        'unit_price' => $item['price'],
        'subtotal'   => (
        $item['price']
        *
        $item['qty']
        )
    );

            $this->db->insert(
                'sale_details',
                $detail
            );

            $this->db->set(
                'stock_quantity',
                'stock_quantity - '.$item['qty'],
                FALSE
            );

            $this->db->where(
                'product_id',
                $item['product_id']
            );

            $this->db->where(
                'branch_id',
                1
            );

            $this->db->update(
                'branch_inventory'
            );
        }
    }
}