<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\Cors;
use yii\filters\auth\HttpBearerAuth;
use app\models\Item;
use app\models\Rental;

class ItemController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // CORS
        $behaviors['corsFilter'] = [
            'class' => Cors::class,
        ];

        // Аутентификация по Bearer-токену для всех действий, кроме index/view (просмотр доступен гостям)
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'view'],
        ];

        return $behaviors;
    }

    // GET /items
    public function actionIndex()
    {
        $query = Item::find()->where(['status' => 'published']);

        // Фильтры
        $request = Yii::$app->request;

        if ($category = $request->get('category')) {
            $query->andWhere(['category_id' => $category]);
        }
        if ($condition = $request->get('condition')) {
            $query->andWhere(['condition' => $condition]);
        }
        if ($priceFrom = $request->get('price_from')) {
            $query->andWhere(['>=', 'price', $priceFrom]);
        }
        if ($priceTo = $request->get('price_to')) {
            $query->andWhere(['<=', 'price', $priceTo]);
        }

        return $query->all();
    }

    // GET /items/<id>
    public function actionView($id)
    {
        $item = Item::findOne($id);
        if (!$item) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Вещь не найдена'];
        }
        return $item;
    }

    // POST /items
    public function actionCreate()
    {
        $model = new Item();
        $model->load(Yii::$app->request->post(), '');
        $model->owner_id = Yii::$app->user->id;
        $model->status = 'moderation';
        $model->created_at = time();

        if ($model->save()) {
            Yii::$app->response->setStatusCode(201);
            return $model;
        }

        Yii::$app->response->setStatusCode(422);
        return [
            'error' => [
                'code' => 422,
                'message' => 'Validation error',
                'errors' => $model->getErrors(),
            ],
        ];
    }

    // PUT/PATCH /items/<id>
    public function actionUpdate($id)
    {
        $model = Item::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Вещь не найдена'];
        }

        // Изменять может только владелец или админ
        if ($model->owner_id != Yii::$app->user->id && Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model->load(Yii::$app->request->post(), '');
        if ($model->save()) {
            return $model;
        }

        Yii::$app->response->setStatusCode(422);
        return [
            'error' => [
                'code' => 422,
                'message' => 'Validation error',
                'errors' => $model->getErrors(),
            ],
        ];
    }

    // DELETE /items/<id>
    public function actionDelete($id)
    {
        $model = Item::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Вещь не найдена'];
        }

        if ($model->owner_id != Yii::$app->user->id && Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model->delete();
        Yii::$app->response->setStatusCode(204);
        return null;
    }
}