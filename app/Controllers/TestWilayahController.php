<?php

namespace App\Controllers;

use App\Services\WilayahApiService;
use Throwable;

class TestWilayahController extends BaseController
{
    public function index()
    {
        try {
            $wilayah = new WilayahApiService();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Node 1 berhasil terhubung ke API Node 2',
                'data' => $wilayah->getProvinsi(),
            ]);
        } catch (Throwable $e) {
            return $this->response
                ->setStatusCode(502)
                ->setJSON([
                    'status' => false,
                    'message' => $e->getMessage(),
                ]);
        }
    }
}