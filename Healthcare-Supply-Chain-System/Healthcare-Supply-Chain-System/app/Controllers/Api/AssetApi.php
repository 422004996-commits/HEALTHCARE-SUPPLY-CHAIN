<?php

namespace App\Controllers\Api;

use App\Models\SupplyModel;
use CodeIgniter\RESTful\ResourceController;

class SupplyApi extends ResourceController
{
    // Define the model used by this API controller
    protected $modelName = SupplyModel::class;

    // Set JSON as the default response format
    protected $format = 'json';

    /* Retrieve all medical_supplies */
    public function index()
    {
        return $this->respond(
            $this->model->findAll()
        );
    }

    /* Retrieve a single supply by ID */
    public function show($id = null)
    {
        $data = $this->model->find($id);

        // Return 404 if supply does not exist
        if (!$data) {

            return $this->failNotFound(
                'Supply not found'
            );
        }

        return $this->respond($data);
    }

    /* Create a new supply record */
    public function create()
    {
        // Get JSON request payload
        $data = $this->request->getJSON(true);

        // Validate incoming JSON data
        if (!$data) {

            return $this->fail(
                'Invalid JSON data'
            );
        }

        // Prepare supply data for insertion
        $insertData = [

            'supply_name' => $data['supply_name'] ?? '',

            'category' => $data['category'] ?? '',

            'brand' => $data['brand'] ?? '',

            'serial_number' => $data['serial_number'] ?? '',

            // Default status if not provided
            'status' => $data['status'] ?? 'In Stock',

            'distributed_to' => $data['distributed_to'] ?? '',

            // Default purchase date is today's date
            'purchase_date' => $data['purchase_date'] ?? date('Y-m-d'),

            // Record creation timestamp
            'created_at' => date('Y-m-d H:i:s'),

            'updated_at' => null

        ];

        // Insert supply into database
        $this->model->insert($insertData);

        // Get newly inserted supply ID
        $insertID = $this->model->getInsertID();

        // Generate unique supply code (e.g. AST-00001)
        $supplyCode =
            'AST-' .
            str_pad(
                $insertID,
                5,
                '0',
                STR_PAD_LEFT
            );

        // Save generated supply code
        $this->model->update(
            $insertID,
            [
                'supply_code' => $supplyCode
            ]
        );

        return $this->respondCreated([

            'status' => 'success',

            'message' => 'Supply created successfully',

            'supply_code' => $supplyCode

        ]);
    }

    /* Update an existing supply */
    public function update($id = null)
    {
        // Check if supply exists
        $supply = $this->model->find($id);

        if (!$supply) {

            return $this->failNotFound(
                'Supply not found'
            );
        }

        // Get updated data from request
        $data = $this->request->getJSON(true);

        // Preserve existing values when no new value is provided
        $updateData = [

            'supply_name' =>
                $data['supply_name']
                ?? $supply['supply_name'],

            'category' =>
                $data['category']
                ?? $supply['category'],

            'brand' =>
                $data['brand']
                ?? $supply['brand'],

            'serial_number' =>
                $data['serial_number']
                ?? $supply['serial_number'],

            'status' =>
                $data['status']
                ?? $supply['status'],

            'distributed_to' =>
                $data['distributed_to']
                ?? $supply['distributed_to'],

            'purchase_date' =>
                $data['purchase_date']
                ?? $supply['purchase_date'],

            // Update modification timestamp
            'updated_at' =>
                date('Y-m-d H:i:s')

        ];

        // Save updated supply information
        $this->model->update(
            $id,
            $updateData
        );

        return $this->respond([

            'status' => 'success',

            'message' => 'Supply updated successfully'

        ]);
    }

    /* Delete an supply by ID */
    public function delete($id = null)
    {
        // Check if supply exists before deletion
        $supply = $this->model->find($id);

        if (!$supply) {

            return $this->failNotFound(
                'Supply not found'
            );
        }

        // Remove supply from database
        $this->model->delete($id);

        return $this->respond([

            'status' => 'success',

            'message' => 'Supply deleted successfully'

        ]);
    }
}