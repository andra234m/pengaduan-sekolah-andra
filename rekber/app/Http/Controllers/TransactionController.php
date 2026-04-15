<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\PaymentModel;

class Transaction extends BaseController
{
    public function create()
    {
        $paymentModel = new PaymentModel();
        $data['payments'] = $paymentModel->where('is_active', 1)->findAll();
        return view('transaction/create', $data);
    }

    public function store()
    {
        $model = new TransactionModel();
        $data = [
            'buyer_id' => session()->get('user_id'),
            'seller_id' => $this->request->getPost('seller_id'),
            'amount' => $this->request->getPost('amount'),
            'fee' => $this->calculateFee($this->request->getPost('amount')),
            'total_amount' => $this->request->getPost('amount') + $this->calculateFee($this->request->getPost('amount')),
            'payment_method_id' => $this->request->getPost('payment_method_id'),
            'status' => 'pending'
        ];
        $model->insert($data);
        return redirect()->to('/transaction/instructions/' . $model->getInsertID());
    }

    private function calculateFee($amount)
    {
        $settingModel = new \App\Models\SettingModel();
        $feePercentage = $settingModel->getValue('transaction_fee') ?? 0;
        return $amount * ($feePercentage / 100);
    }
}