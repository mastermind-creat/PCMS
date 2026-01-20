<?php
/**
 * Category Model
 */

require_once __DIR__ . '/../core/Model.php';

class Category extends Model {
    protected $table = 'categories';
    
    /**
     * Get all active categories
     */
    public function getActiveCategories() {
        return $this->all('name', 'ASC');
    }
    
    /**
     * Get categories with request count
     */
    public function getCategoriesWithRequestCount() {
        $sql = "SELECT c.*, COUNT(pcr.id) as request_count, COALESCE(SUM(pcr.amount), 0) as total_amount
                FROM {$this->table} c
                LEFT JOIN petty_cash_requests pcr ON c.id = pcr.category_id
                GROUP BY c.id
                ORDER BY c.name ASC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}
