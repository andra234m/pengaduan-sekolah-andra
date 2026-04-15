<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $allowedFields = ['key_name', 'value'];

    public function getValue($key)
    {
        $row = $this->where('key_name', $key)->first();
        return $row ? $row['value'] : null;
    }

    public function setValue($key, $value)
    {
        $row = $this->where('key_name', $key)->first();
        if ($row) {
            return $this->update($row['id'], ['value' => $value]);
        } else {
            return $this->insert(['key_name' => $key, 'value' => $value]);
        }
    }
}