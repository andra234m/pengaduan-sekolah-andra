<?php

public function instructions($transaction_id)
{
    $model = new TransactionModel();
    $paymentModel = new PaymentModel();
    $data['transaction'] = $model->find($transaction_id);
    $data['payment'] = $paymentModel->find($data['transaction']['payment_method_id']);
    return view('transaction/instructions', $data);
}