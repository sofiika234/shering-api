<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\Cors;
use yii\filters\auth\HttpBearerAuth;
use app\models\Category;

class CategoryController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = ['class' => Cors::class];
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index'],
        ];
        return $behaviors;
    }

    public function actionIndex()
    {
        return Category::find()->all();
    }

    public function actionCreate()
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model = new Category();
        $model->load(Yii::$app->request->post(), '');

        if ($model->save()) {
            Yii::$app->response->setStatusCode(201);
            return $model;
        }

        Yii::$app->response->setStatusCode(422);
        return ['error' => ['code' => 422, 'message' => 'Validation error', 'errors' => $model->getErrors()]];
    }
}