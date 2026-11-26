<?php
namespace app\models;

use yii\db\ActiveRecord;

class Product extends ActiveRecord
{
    public static function tableName()
    {
        return 'products';
    }

    public function rules()
    {
        return [
            [['name', 'category_id'], 'required'],
            [['price'], 'number'],
            [['category_id'], 'integer'],
            [['name'], 'string', 'max' => 150],
        ];
    }

    public function fields()
    {
        return [
            'id',
            'name',
            'price',
            'category_id',
            'created_at',
            'updated_at',
        ];
    }
}