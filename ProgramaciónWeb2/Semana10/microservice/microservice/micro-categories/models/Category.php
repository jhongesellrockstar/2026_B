<?php
namespace app\models;

use yii\db\ActiveRecord;

class Category extends ActiveRecord
{
    public static function tableName()
    {
        return 'categories';
    }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 100],
            [['status'], 'integer'],
        ];
    }

    public function fields()
    {
        return
        [   'id',
            'name',
            'description',
            'status',
            'created_at',
            'updated_at'
        ];
    }
}