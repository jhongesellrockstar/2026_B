<?php
namespace app\models;

use yii\db\ActiveRecord;

class OrderDetail extends ActiveRecord
{
    public static function tableName()
    {
        return 'order_details';
    }

    public function rules()
    {
        return [
            [['order_id', 'product_id', 'unit_price'], 'required'],
            [['order_id', 'product_id', 'quantity'], 'integer'],
            [['unit_price'], 'number'],
            [['status'], 'integer'],
        ];
    }
}