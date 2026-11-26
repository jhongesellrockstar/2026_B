<?php
namespace app\models;

use yii\db\ActiveRecord;

class Supplier extends ActiveRecord
{
    public static function tableName()
    {
        return 'suppliers';
    }

    public function rules()
    {
        return [
            [['company_name'], 'required'],
            [['company_name'], 'string', 'max' => 150],
            [['contact_name'], 'string', 'max' => 100],
            [['country'], 'string', 'max' => 50],
            [['phone'], 'string', 'max' => 30],
            [['status'], 'integer'],
        ];
    }
}