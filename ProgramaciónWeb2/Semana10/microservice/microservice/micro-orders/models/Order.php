<?php
namespace app\models;

use yii\db\ActiveRecord;

class Order extends ActiveRecord
{
    public static function tableName()
    {
        return 'orders';
    }

    public function rules()
    {
        return [
            [['customer_id', 'order_date'], 'required'],
            [['freight'], 'number'],
            [['status'], 'integer'],
            [['customer_id'], 'string', 'max' => 10],
        ];
    }
}