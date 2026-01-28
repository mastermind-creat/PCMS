<?php
/**
 * PettyCash Model
 * Handles fund allocations and balance
 */

require_once __DIR__ . '/../core/Model.php';

class PettyCash extends Model {
    protected $table = 'petty_cash_balance';
    
    /**
     * Get current balance information
     */
    public function getBalance() {
        $stmt = $this->query("SELECT * FROM {$this->table} LIMIT 1");
        return $stmt->fetch();
    }
    
    /**
     * Add funds (Top-up)
     */
    public function addFunds($amount, $description, $addedBy) {
        try {
            $this->beginTransaction();
            
            // Insert top-up record (trigger will handle balance update)
            $sql = "INSERT INTO petty_cash_topups (amount, description, added_by) VALUES (?, ?, ?)";
            $this->query($sql, [$amount, $description, $addedBy]);
            
            $this->commit();
            return true;
        } catch (Exception $e) {
            $this->rollback();
            return false;
        }
    }
    
    /**
     * Get top-up history
     */
    public function getTopupHistory() {
        $sql = "SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) as admin_name
                FROM petty_cash_topups t
                LEFT JOIN users u ON t.added_by = u.id
                ORDER BY t.created_at DESC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Reconcile balance from actual transaction records
     */
    public function syncBalance() {
        try {
            $this->beginTransaction();

            // 1. Get total disbursed from disbursements table
            $stmt = $this->query("SELECT COALESCE(SUM(amount), 0) as total FROM disbursements");
            $totalDisbursed = $stmt->fetch()['total'];

            // 2. Get total allocations from topups table (plus the initial 100k if not recorded in topups)
            $stmt = $this->query("SELECT COALESCE(SUM(amount), 0) as total FROM petty_cash_topups");
            $topups = $stmt->fetch()['total'];
            
            // Assume 100,000.00 is the hardcoded initial allocation if no topups exist or as a base
            $initialAllocation = 100000.00; 
            $totalAllocation = $initialAllocation + $topups;
            $currentBalance = $totalAllocation - $totalDisbursed;

            // 3. Update the master balance table
            $sql = "UPDATE {$this->table} 
                    SET total_allocation = ?, 
                        total_disbursed = ?, 
                        current_balance = ? 
                    WHERE id = 1";
            $this->query($sql, [$totalAllocation, $totalDisbursed, $currentBalance]);

            $this->commit();
            return [
                'total_allocation' => $totalAllocation,
                'total_disbursed' => $totalDisbursed,
                'current_balance' => $currentBalance
            ];
        } catch (Exception $e) {
            $this->rollback();
            return false;
        }
    }

    /**
     * Get financial analysis data
     */
    public function getFinancialAnalysis() {
        // 1. Monthly Trends (Last 6 months)
        $sql = "SELECT 
                DATE_FORMAT(disbursement_date, '%Y-%m') as month,
                SUM(amount) as total_amount
                FROM disbursements
                WHERE disbursement_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY month
                ORDER BY month ASC";
        $stmt = $this->query($sql);
        $trends = $stmt->fetchAll();

        // 2. Burn Rate Analysis (Last 30 days)
        $sql = "SELECT SUM(amount) as total FROM disbursements 
                WHERE disbursement_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $this->query($sql);
        $last30Days = $stmt->fetch()['total'] ?? 0;
        $dailyBurnRate = $last30Days / 30;

        // 3. Balance Remaining Analysis
        $balance = $this->getBalance();
        $daysRemaining = $dailyBurnRate > 0 ? floor($balance['current_balance'] / $dailyBurnRate) : 999;

        return [
            'trends' => $trends,
            'daily_burn_rate' => $dailyBurnRate,
            'days_remaining' => $daysRemaining,
            'last_30_days_total' => $last30Days
        ];
    }
}
