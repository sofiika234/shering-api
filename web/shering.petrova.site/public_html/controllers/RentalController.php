<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\Cors;
use yii\filters\auth\HttpBearerAuth;
use app\models\Rental;
use app\models\Item;

class RentalController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = ['class' => Cors::class];
        $behaviors['authenticator'] = ['class' => HttpBearerAuth::class];
        return $behaviors;
    }

    // GET /rentals
    public function actionIndex()
    {
        return Rental::find()->where(['user_id' => Yii::$app->user->id])->all();
    }

    // GET /rentals/<id>
    public function actionView($id)
    {
        $model = Rental::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Заявка не найдена'];
        }
        if ($model->user_id != Yii::$app->user->id && Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }
        return $model;
    }

    // POST /rentals
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new Rental();

        $model->user_id = Yii::$app->user->id;
        $model->item_id = $request->post('item_id');
        $model->from_date = $request->post('from_date');
        $model->to_date = $request->post('to_date');
        $model->quantity = $request->post('quantity');
        $model->status = 'new';
        $model->created_at = time();

        // Проверка дат
        if (strtotime($model->to_date) <= strtotime($model->from_date)) {
            Yii::$app->response->setStatusCode(422);
            return ['error' => 'Дата окончания должна быть больше даты начала'];
        }

        // Проверка пересечения бронирований
        $overlap = Rental::find()
            ->where(['item_id' => $model->item_id])
            ->andWhere(['!=', 'status', 'cancelled'])
            ->andWhere(['<', 'from_date', $model->to_date])
            ->andWhere(['>', 'to_date', $model->from_date])
            ->exists();

        if ($overlap) {
            Yii::$app->response->setStatusCode(422);
            return ['error' => 'Вещь уже арендована на выбранные даты'];
        }

        if ($model->save()) {
            Yii::$app->response->setStatusCode(201);
            return $model;
        }

        Yii::$app->response->setStatusCode(422);
        return ['error' => ['code' => 422, 'message' => 'Validation error', 'errors' => $model->getErrors()]];
    }

    // PUT/PATCH /rentals/<id>
    public function actionUpdate($id)
    {
        $model = Rental::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Заявка не найдена'];
        }
        if ($model->user_id != Yii::$app->user->id && Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model->load(Yii::$app->request->post(), '');
        if ($model->save()) {
            return $model;
        }

        Yii::$app->response->setStatusCode(422);
        return ['error' => ['code' => 422, 'message' => 'Validation error', 'errors' => $model->getErrors()]];
    }

    // DELETE /rentals/<id>
    public function actionDelete($id)
    {
        $model = Rental::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Заявка не найдена'];
        }
        if ($model->user_id != Yii::$app->user->id && Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model->delete();
        Yii::$app->response->setStatusCode(204);
        return null;
    }
}