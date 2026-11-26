<?php
namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\Response;
use app\models\OrderDetail;

class OrderDetailController extends ActiveController
{
    public $modelClass = 'app\models\OrderDetail';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats'] = ['application/json' => Response::FORMAT_JSON];
        $behaviors['corsFilter'] = ['class' => \yii\filters\Cors::class];
        return $behaviors;
    }

    /**
     * INTEGRACIÓN NIVEL 1 (Doble): Consume MS-02 (Products) y MS-04 (Orders)
     */
    public function actionWithDetails()
    {
        // 1. Obtener los detalles locales
        $details = OrderDetail::find()->asArray()->all();

        // 2. Configurar los dos clientes HTTP
        $clientProducts = new \yii\httpclient\Client(['baseUrl' => 'http://localhost:8082']);
        $clientOrders = new \yii\httpclient\Client(['baseUrl' => 'http://localhost:8084']);

        // 3. Recorrer cada detalle e integrar datos
        foreach ($details as &$detail) {
            
            // A. Consumir API de Products para obtener el nombre
            $resProd = $clientProducts->createRequest()
                ->setMethod('GET')
                ->setUrl('products/' . $detail['product_id'])
                ->send();
                
            if ($resProd->isOk) {
                $productData = $resProd->getData();
                $detail['product_name'] = $productData['name'] ?? 'Producto sin nombre';
            } else {
                $detail['product_name'] = 'Producto no encontrado';
            }

            // B. Consumir API de Orders para obtener la fecha
            $resOrd = $clientOrders->createRequest()
                ->setMethod('GET')
                ->setUrl('orders/' . $detail['order_id'])
                ->send();
                
            if ($resOrd->isOk) {
                $orderData = $resOrd->getData();
                $detail['order_date'] = $orderData['order_date'] ?? 'Fecha desconocida';
            } else {
                $detail['order_date'] = 'Orden no encontrada';
            }
        }

        return [
            'success' => true,
            'data' => $details,
            'message' => 'Detalles integrados con Productos (8082) y Órdenes (8084)'
        ];
    }
}