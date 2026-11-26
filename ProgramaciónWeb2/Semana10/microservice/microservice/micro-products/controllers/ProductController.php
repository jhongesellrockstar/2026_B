<?php
namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\Response;
use app\models\Product;

class ProductController extends ActiveController
{
    public $modelClass = 'app\models\Product';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats'] = ['application/json' => Response::FORMAT_JSON];
        $behaviors['corsFilter'] = ['class' => \yii\filters\Cors::class];
        return $behaviors;
    }

 
    public function actionWithCategory()
    {
    
        $products = Product::find()->asArray()->all();

        $client = new \yii\httpclient\Client(['baseUrl' => 'http://localhost:8081']);

   
        foreach ($products as &$product) {
           
            $response = $client->createRequest()
                ->setMethod('GET')
                ->setUrl('categories/' . $product['category_id'])
                ->send();

            if ($response->isOk) {
                $categoryData = $response->getData();
                $product['category_name'] = $categoryData['name'] ?? 'Sin nombre';
            } else {
                $product['category_name'] = 'Categoría no encontrada';
            }
        }

        return [
            'success' => true,
            'data' => $products,
            'message' => 'Productos con información de categorías obtenidas por API'
        ];
    }
}