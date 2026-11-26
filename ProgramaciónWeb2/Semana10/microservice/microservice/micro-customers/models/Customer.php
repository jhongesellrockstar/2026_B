<?php
namespace app\models;

use yii\db\ActiveRecord;

class Customer extends ActiveRecord
{
    public static function tableName()
    {
        return 'customers';
    }

    public static function primaryKey()
    {
        return ['customer_id'];
    }

    public function rules()
    {
        return [
            [['customer_id', 'company_name'], 'required'],
            [['customer_id'], 'string', 'max' => 10],
            [['company_name'], 'string', 'max' => 150],
            [['contact_name'], 'string', 'max' => 100],
            [['country'], 'string', 'max' => 50],
            [['phone'], 'string', 'max' => 30],
            [['status'], 'integer'],
        ];
    }
}