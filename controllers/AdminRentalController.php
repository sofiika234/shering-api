<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\Cors;
use yii\filters\auth\HttpBearerAuth;
use app\models\Rental;

class AdminRentalController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = ['class' => Cors::class];
        $behaviors['authenticator'] = ['class' => HttpBearerAuth::class];
        return $behaviors;
    }

    // GET /admin/rentals
    public function actionIndex()
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $query = Rental::find();
        $request = Yii::$app->request;

        if ($status = $request->get('status')) {
            $query->andWhere(['status' => $status]);
        }
        if ($userId = $request->get('user_id')) {
            $query->andWhere(['user_id' => $userId]);
        }
        if ($itemId = $request->get('item_id')) {
            $query->andWhere(['item_id' => $itemId]);
        }

        return $query->all();
    }

    // PATCH /admin/rentals/<id>
    public function actionUpdateStatus($id)
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model = Rental::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Заявка не найдена'];
        }

        $status = Yii::$app->request->post('status');
        if (!in_array($status, ['new', 'confirmed', 'cancelled', 'completed'])) {
            Yii::$app->response->setStatusCode(422);
            return ['error' => 'Недопустимый статус'];
        }

        $model->status = $status;
        $model->save(false);

        return $model;
    }
}