<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OperationsModel extends CI_Model {

    public function getActiveServices() {
        return $this->db->select('p.id, p.product_name, p.pricing_type, p.pricing_unit, p.price, p.discount_price, p.base_cost, p.moq, c.category_name')
                        ->from('products p')
                        ->join('categories c', 'c.id = p.category_id', 'left')
                        ->where('p.status', 1)
                        ->order_by('p.product_name', 'ASC')
                        ->get()
                        ->result();
    }

    public function calculateServicePrice($serviceId, $qty, $widthM = 0, $heightM = 0, $addonPrice = 0) {
        $service = $this->db->where('id', (int)$serviceId)->get('products')->row();
        if (!$service) {
            return null;
        }

        $qty = max(1, (int)$qty);
        $unitPrice = (!empty($service->discount_price) && (float)$service->discount_price > 0)
            ? (float)$service->discount_price
            : (float)$service->price;

        if ($service->pricing_type === 'tiered') {
            $tiers = $this->db->where('product_id', $service->id)
                              ->order_by('min_qty', 'DESC')
                              ->get('product_tier_prices')
                              ->result();
            foreach ($tiers as $t) {
                $min = (int)$t->min_qty;
                $max = (int)$t->max_qty;
                if ($qty >= $min && ($max === 0 || $qty <= $max)) {
                    $unitPrice = (float)$t->price;
                    break;
                }
            }
        }

        $areaFactor = 1.0;
        if (($service->pricing_unit ?? 'piece') === 'sqm' && (float)$widthM > 0 && (float)$heightM > 0) {
            $areaFactor = (float)$widthM * (float)$heightM;
        }

        $totalAmount = ($unitPrice * $areaFactor * $qty) + (float)$addonPrice;
        $estCost     = ((float)($service->base_cost ?? 0) * $areaFactor * $qty);

        return [
            'service_name'    => $service->product_name,
            'pricing_unit'    => $service->pricing_unit ?? 'piece',
            'unit_price'      => round($unitPrice, 2),
            'total_amount'    => round($totalAmount, 2),
            'production_cost' => round($estCost, 2),
        ];
    }

    public function addSale($data) {
        $this->db->insert('daily_sales', $data);
        return $this->db->insert_id();
    }

    public function getSaleWithNames($saleId) {
        return $this->db->select('s.*, u.name AS creator_name, u.role_id AS creator_role_id, d.name AS designer_name')
                        ->from('daily_sales s')
                        ->join('tbl_users u', 'u.id = s.created_by', 'left')
                        ->join('tbl_users d', 'd.id = s.assigned_designer_id', 'left')
                        ->where('s.id', (int)$saleId)
                        ->get()
                        ->row();
    }

    public function getSales($monthYyyyMm, $userId, $roleId) {
        $this->db->select('s.*, u.name AS creator_name, u.role_id AS creator_role_id, d.name AS designer_name')
                 ->from('daily_sales s')
                 ->join('tbl_users u', 'u.id = s.created_by', 'left')
                 ->join('tbl_users d', 'd.id = s.assigned_designer_id', 'left')
                 ->where("DATE_FORMAT(s.sale_date, '%Y-%m') =", $monthYyyyMm);

        if ((int)$roleId !== 1) {
            $this->db->group_start()
                     ->where('s.created_by', (int)$userId)
                     ->or_where('s.assigned_designer_id', (int)$userId)
                     ->group_end();
        }

        return $this->db->order_by('s.sale_date', 'DESC')
                        ->order_by('s.id', 'DESC')
                        ->get()
                        ->result();
    }

    public function updateSaleStatus($saleId, $jobStatus, $paymentStatus, $userId, $roleId) {
        $sale = $this->db->where('id', (int)$saleId)->get('daily_sales')->row();
        if (!$sale) return false;

        if ((int)$roleId !== 1 && (int)$sale->created_by !== (int)$userId && (int)$sale->assigned_designer_id !== (int)$userId) {
            return false; // RBAC ownership check
        }

        $allowedJob = ['pending', 'designing', 'printing', 'completed', 'cancelled'];
        $allowedPay = ['paid', 'partial', 'unpaid'];
        $update = [];
        if (in_array($jobStatus, $allowedJob, true)) $update['job_status'] = $jobStatus;
        if (in_array($paymentStatus, $allowedPay, true)) $update['payment_status'] = $paymentStatus;
        if (empty($update)) return false;

        return $this->db->where('id', (int)$saleId)->update('daily_sales', $update);
    }

    public function getMonthlySummary($monthYyyyMm, $userId, $roleId) {
        $today = date('Y-m-d');

        // Today's sales
        $this->db->select('COALESCE(SUM(total_amount),0) AS rev, COUNT(*) AS cnt')
                 ->from('daily_sales')
                 ->where('sale_date', $today)
                 ->where('job_status !=', 'cancelled');
        if ((int)$roleId !== 1) {
            $this->db->group_start()->where('created_by', (int)$userId)->or_where('assigned_designer_id', (int)$userId)->group_end();
        }
        $todayRow = $this->db->get()->row();

        // Monthly sales
        $this->db->select('COALESCE(SUM(total_amount),0) AS rev, COALESCE(SUM(production_cost),0) AS cost, COUNT(*) AS cnt')
                 ->from('daily_sales')
                 ->where("DATE_FORMAT(sale_date, '%Y-%m') =", $monthYyyyMm)
                 ->where('job_status !=', 'cancelled');
        if ((int)$roleId !== 1) {
            $this->db->group_start()->where('created_by', (int)$userId)->or_where('assigned_designer_id', (int)$userId)->group_end();
        }
        $monthRow = $this->db->get()->row();

        $summary = [
            'today_revenue'   => (float)($todayRow->rev ?? 0),
            'today_jobs'      => (int)($todayRow->cnt ?? 0),
            'monthly_revenue' => (float)($monthRow->rev ?? 0),
            'monthly_jobs'    => (int)($monthRow->cnt ?? 0),
        ];

        // Financial breakdown (Admin only)
        if ((int)$roleId === 1) {
            $dailyExp = (float)($this->db->select('COALESCE(SUM(amount),0) AS total')
                ->where("DATE_FORMAT(expense_date, '%Y-%m') =", $monthYyyyMm)
                ->where('expense_type', 'daily')
                ->get('expenses')->row()->total ?? 0);

            $recExp = (float)($this->db->select('COALESCE(SUM(amount),0) AS total')
                ->where("DATE_FORMAT(expense_date, '%Y-%m') =", $monthYyyyMm)
                ->where('expense_type', 'monthly_recurring')
                ->where('is_recurring_template', 0)
                ->get('expenses')->row()->total ?? 0);

            $prodCost      = (float)($monthRow->cost ?? 0);
            $totalExpenses = $dailyExp + $recExp;
            $netCost       = $prodCost + $totalExpenses;
            $netProfit     = $summary['monthly_revenue'] - $netCost;

            $summary['production_cost']    = $prodCost;
            $summary['daily_expenses']     = $dailyExp;
            $summary['recurring_expenses'] = $recExp;
            $summary['total_expenses']     = $totalExpenses;
            $summary['net_cost']           = $netCost;
            $summary['net_profit']         = $netProfit;
        }

        return $summary;
    }

    public function getStaffPerformance($monthYyyyMm) {
        return $this->db->select('u.id, u.name, u.user_name, u.role_id, COUNT(s.id) AS total_jobs, COALESCE(SUM(s.total_amount),0) AS total_revenue, COALESCE(SUM(s.production_cost),0) AS total_cost')
                        ->from('tbl_users u')
                        ->join('daily_sales s', "s.created_by = u.id AND DATE_FORMAT(s.sale_date, '%Y-%m') = " . $this->db->escape($monthYyyyMm) . " AND s.job_status != 'cancelled'", 'left')
                        ->where('u.status', 1)
                        ->group_by('u.id')
                        ->order_by('total_revenue', 'DESC')
                        ->get()
                        ->result();
    }

    public function getExpenses($monthYyyyMm) {
        return $this->db->select('e.*, u.name AS recorded_by_name')
                        ->from('expenses e')
                        ->join('tbl_users u', 'u.id = e.recorded_by', 'left')
                        ->where("DATE_FORMAT(e.expense_date, '%Y-%m') =", $monthYyyyMm)
                        ->where('e.is_recurring_template', 0)
                        ->order_by('e.expense_date', 'DESC')
                        ->order_by('e.id', 'DESC')
                        ->get()
                        ->result();
    }

    public function getRecurringTemplates() {
        return $this->db->where('is_recurring_template', 1)
                        ->order_by('title', 'ASC')
                        ->get('expenses')
                        ->result();
    }

    public function addExpense($data) {
        $this->db->insert('expenses', $data);
        return $this->db->insert_id();
    }

    public function applyRecurringForMonth($monthYyyyMm, $recordedBy) {
        $templates = $this->getRecurringTemplates();
        $applied = 0;
        $targetDate = $monthYyyyMm . '-01';
        foreach ($templates as $tpl) {
            $exists = $this->db->where('title', $tpl->title)
                               ->where('expense_type', 'monthly_recurring')
                               ->where('is_recurring_template', 0)
                               ->where("DATE_FORMAT(expense_date, '%Y-%m') =", $monthYyyyMm)
                               ->count_all_results('expenses');
            if ($exists === 0) {
                $this->db->insert('expenses', [
                    'title'                 => $tpl->title,
                    'category'              => $tpl->category,
                    'expense_type'          => 'monthly_recurring',
                    'amount'                => $tpl->amount,
                    'expense_date'          => $targetDate,
                    'is_recurring_template' => 0,
                    'notes'                 => 'Auto-applied recurring monthly expense',
                    'recorded_by'           => (int)$recordedBy,
                ]);
                $applied++;
            }
        }
        return $applied;
    }

    public function deleteExpense($id) {
        return $this->db->where('id', (int)$id)->delete('expenses');
    }
}
