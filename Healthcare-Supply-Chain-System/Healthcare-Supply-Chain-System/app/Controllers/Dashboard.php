<?php

namespace App\Controllers;

use App\Models\SupplyModel;

class Dashboard extends BaseController
{
    /* Display dashboard statistics and recent medical_supplies */
    public function index()
    {
        // Ensure that only authenticated users can access the dashboard
        if (!session()->get('isLoggedIn')) {

            return redirect()->to('/login');
        }

        $model = new SupplyModel();

        // Get total number of medical_supplies
        $data['totalMedical Supplies'] = $model->countAll();

        // Count medical_supplies currently in_stock
        $data['in_stockMedical Supplies'] = $model
            ->where('status', 'In Stock')
            ->countAllResults();

        // Count medical_supplies distributed to users
        $data['distributedMedical Supplies'] = $model
            ->where('status', 'Distributed')
            ->countAllResults();

        // Count expired medical_supplies
        $data['expiredMedical Supplies'] = $model
            ->where('status', 'Expired')
            ->countAllResults();

        // Count medical_supplies under maintenance
        $data['maintenanceMedical Supplies'] = $model
            ->where('status', 'Maintenance')
            ->countAllResults();

        // Retrieve the 5 most recently added medical_supplies
        $data['recentMedical Supplies'] = $model
            ->orderBy('id', 'DESC')
            ->findAll(5);

        return view('dashboard/index', $data);
    }
}