<?php

namespace App\Controllers;

use App\Models\SupplyModel;
use CodeIgniter\I18n\Time;

class MedicalSupplies extends BaseController
{
    public function initController(
        $request,
        $response,
        $logger
    ) {
        parent::initController($request, $response, $logger);

        // ✅ Proper auth check for CI4
        if (!session()->get('isLoggedIn')) {
            header('Location: /login');
            exit();
        }
    }

    /* Display all medical_supplies */
    public function index()
    {
        $model = new SupplyModel();

        $data['medical_supplies'] = $model
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('medical_supplies/index', $data);
    }

    public function store()
    {
        $rules = [
            'supply_name' => 'required|min_length[2]',
            'category' => 'required',
            'brand' => 'required',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = new SupplyModel();

        $model->insert([
            'supply_code' => 'TEMP-' . strtoupper(substr(uniqid(), -6)),
            'supply_name' => $this->request->getPost('supply_name'),
            'category' => $this->request->getPost('category'),
            'brand' => $this->request->getPost('brand'),
            'serial_number' => 'SN-' . strtoupper(substr(uniqid(), -8)),
            'purchase_date' => Time::now('Asia/Manila')->toDateTimeString(),
            'distributed_to' => $this->request->getPost('distributed_to'),
            'status' => $this->request->getPost('status'),
            'created_at' => Time::now('Asia/Manila')->toDateTimeString(),
            'updated_at' => null
        ]);

        $insertID = $model->getInsertID();

        $supplyCode = 'AST-' . str_pad($insertID, 5, '0', STR_PAD_LEFT);

        $model->update($insertID, [
            'supply_code' => $supplyCode
        ]);

        return redirect()->to('/medical_supplies')
            ->with('success', 'Supply added successfully');
    }

    public function update($id)
    {
        $model = new SupplyModel();

        if (!$model->find($id)) {
            return redirect()->back()->with('error', 'Supply not found');
        }

        $rules = [
            'supply_name' => 'required|min_length[2]',
            'category' => 'required',
            'brand' => 'required',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'supply_name' => $this->request->getPost('supply_name'),
            'category' => $this->request->getPost('category'),
            'brand' => $this->request->getPost('brand'),
            'serial_number' => $this->request->getPost('serial_number'),
            'purchase_date' => Time::now('Asia/Manila')->toDateTimeString(),
            'distributed_to' => $this->request->getPost('distributed_to'),
            'status' => $this->request->getPost('status'),
            'updated_at' => Time::now('Asia/Manila')->toDateTimeString()
        ]);

        return redirect()->back()->with('success', 'Supply updated successfully');
    }

    public function delete($id)
    {
        $model = new SupplyModel();

        if (!$model->find($id)) {
            return redirect()->back()->with('error', 'Supply not found');
        }

        $model->delete($id);

        return redirect()->back()->with('success', 'Supply deleted successfully');
    }

    public function view($id)
    {
        $model = new SupplyModel();

        $data['supply'] = $model->find($id);

        if (!$data['supply']) {
            return redirect()->to('/medical_supplies')
                ->with('error', 'Supply not found');
        }

        return view('medical_supplies/view', $data);
    }
}