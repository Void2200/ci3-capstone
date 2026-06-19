<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports_model extends CI_Model {

    public function dailySales()
    {
        return $this->db
            ->where(
                'DATE(transaction_date)',
                date('Y-m-d')
            )
            ->get('sales')
            ->result();
    }

    public function inventoryReport()
    {
        $this->db->select('
            products.product_name,
            branch_inventory.stock_quantity
        ');

        $this->db->from(
            'branch_inventory'
        );

        $this->db->join(
            'products',
            'products.product_id =
            branch_inventory.product_id'
        );

        return $this->db->get()->result();
    }

    public function lowStock()
    {
        $this->db->select('
            products.product_name,
            branch_inventory.stock_quantity,
            branch_inventory.reorder_level
        ');

        $this->db->from(
            'branch_inventory'
        );

        $this->db->join(
            'products',
            'products.product_id =
            branch_inventory.product_id'
        );

        $this->db->where(
            'stock_quantity <= reorder_level'
        );

        return $this->db->get()->result();
    }
}