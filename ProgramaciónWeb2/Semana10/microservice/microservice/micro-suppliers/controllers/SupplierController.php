<?php
namespace app\controllers;

use yii\rest\ActiveController;
use yii\web\Response;

class SupplierController extends ActiveController
{
    public $modelClass = 'app\models\Supplier';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
        ];

        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];

        return $behaviors;
    }
}