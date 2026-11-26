<?php
namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\Response;
use app\models\Order;

class OrderController extends ActiveController
{
    public $modelClass = 'app\models\Order';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats'] = ['application/json' => Response::FORMAT_JSON];
        $behaviors['corsFilter'] = ['class' => \yii\filters\Cors::class];
        return $behaviors;
    }

    /**
     * INTEGRACIÓN NIVEL 1: Consume el MS-03 (Customers)
     */
    public function actionWithCustomer()
    {
        // 1. Obtener órdenes locales
        $orders = Order::find()->asArray()->all();

        // 2. Cliente HTTP apuntando a Customers (Puerto 8083)
        $client = new \yii\httpclient\Client(['baseUrl' => 'http://localhost:8083']);

        // 3. Integración
        foreach ($orders as &$order) {
            $response = $client->createRequest()
                ->setMethod('GET')
                ->setUrl('customers/' . $order['customer_id'])
                ->send();

            if ($response->isOk) {
                $customerData = $response->getData();
                $order['company_name'] = $customerData['company_name'] ?? 'Sin nombre';
                $order['contact_name'] = $customerData['contact_name'] ?? 'Sin contacto';
            } else {
                $order['company_name'] = 'Cliente no encontrado';
            }
        }

        return [
            'success' => true,
            'data' => $orders,
            'message' => 'Órdenes con datos de clientes integrados desde el MS-03'
        ];
    }
}