<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    public function index()
    {
        $model = new SettingModel();
        if ($this->request->getMethod() === 'post') {
            $data = [
                'transaction_fee' => $this->request->getPost('transaction_fee')
            ];
            foreach ($data as $key => $value) {
                $model->setValue($key, $value);
            }
            return redirect()->to('/admin/settings')->with('success', 'Settings updated successfully');
        }
        $data['fee'] = $model->getValue('transaction_fee');
        return view('admin/settings', $data);
    }
}