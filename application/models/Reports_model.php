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

    public function shiftReport($date = null)
    {
        $date = $date ?? date('Y-m-d');

        $this->db->select('
            users.fullname AS cashier_name,
            branches.branch_name,
            COUNT(sales.sale_id) AS transactions,
            SUM(sales.total_amount) AS total_sales,
            MIN(sales.transaction_date) AS shift_start,
            MAX(sales.transaction_date) AS shift_end
        ');

        $this->db->from('sales');
        $this->db->join('users', 'users.user_id = sales.user_id');
        $this->db->join('branches', 'branches.branch_id = sales.branch_id', 'left');
        $this->db->where('DATE(sales.transaction_date)', $date);
        $this->db->group_by('sales.user_id');
        $this->db->order_by('total_sales', 'DESC');

        return $this->db->get()->result();
    }
}