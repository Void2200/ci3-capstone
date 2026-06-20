<?php
class Dashboard_model extends CI_Model {

    public function total_products()
    {
        return $this->db->count_all('products');
    }

    public function total_categories()
    {
        return $this->db->count_all('categories');
    }

    public function total_suppliers()
    {
        return $this->db->count_all('suppliers');
    }

    public function total_branches()
    {
        return $this->db->count_all('branches');
    }

    public function total_warehouses()
    {
        return $this->db->count_all('warehouses');
    }

    public function low_stock_count()
    {
        $this->db->where('stock_quantity <= reorder_level');
        return $this->db->count_all_results('branch_inventory');
    }

    public function expiring_products()
    {
        $this->db->where('expiration_date <=', date('Y-m-d', strtotime('+30 days')));
        return $this->db->count_all_results('product_batches');
    }

    // ✅ FIXED
    public function today_sales()
    {
        $this->db->select_sum('total_amount');
        $this->db->from('sales');
        $this->db->where('DATE(transaction_date)', date('Y-m-d'));

        $query = $this->db->get()->row();

        return $query->total_amount ?? 0;
    }

    // 🔴 FIXED (was incorrect logic before)
    public function monthly_sales()
    {
        $this->db->select_sum('total_amount');
        $this->db->from('sales');
        $this->db->where('MONTH(transaction_date)', date('m'));
        $this->db->where('YEAR(transaction_date)', date('Y'));

        $query = $this->db->get()->row();

        return $query->total_amount ?? 0;
    }
}