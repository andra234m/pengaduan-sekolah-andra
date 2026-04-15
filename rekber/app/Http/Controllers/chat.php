<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ConversationModel;

class Chat extends BaseController
{
    public function index($transaction_id)
    {
        $model = new ConversationModel();
        $data['messages'] = $model->where('transaction_id', $transaction_id)->orderBy('created_at', 'ASC')->findAll();
        $data['transaction_id'] = $transaction_id;
        return view('chat/index', $data);
    }

    public function send()
    {
        $model = new ConversationModel();
        $data = [
            'transaction_id' => $this->request->getPost('transaction_id'),
            'user_id' => session()->get('user_id'),
            'message' => $this->request->getPost('message')
        ];
        $model->insert($data);
        return redirect()->to('/chat/' . $data['transaction_id']);
    }
}