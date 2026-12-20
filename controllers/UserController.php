<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\Cors;
use yii\filters\auth\HttpBearerAuth;
use app\models\User;

class UserController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // CORS
        $behaviors['corsFilter'] = [
            'class' => Cors::class,
        ];

        // Аутентификация по Bearer-токену. Регистрация и логин доступны без токена.
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['register', 'login'],
        ];

        return $behaviors;
    }

    // POST /register
    public function actionRegister()
    {
        $request = Yii::$app->request;

        // Проверка длины пароля
        $password = $request->post('password');
        if (strlen($password) < 6) {
            Yii::$app->response->setStatusCode(422);
            return [
                'error' => [
                    'code' => 422,
                    'message' => 'Validation error',
                    'errors' => ['password' => ['Пароль должен быть не менее 6 символов']],
                ],
            ];
        }

        $model = new User();

        $model->first_name = $request->post('first_name');
        $model->last_name = $request->post('last_name');
        $model->phone = $request->post('phone');
        $model->document_number = $request->post('document_number');
        $model->password_hash = Yii::$app->security->generatePasswordHash($password);
        $model->auth_key = Yii::$app->security->generateRandomString();
        $model->role = 'user';
        $model->is_blocked = 0;
        $model->created_at = time();

        if ($model->save()) {
            Yii::$app->response->setStatusCode(204);
            return null;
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

    // POST /login
    public function actionLogin()
    {
        $request = Yii::$app->request;
        $phone = $request->post('phone');
        $password = $request->post('password');

        $user = User::findOne(['phone' => $phone]);

        if ($user && Yii::$app->security->validatePassword($password, $user->password_hash)) {
            if ($user->is_blocked) {
                Yii::$app->response->setStatusCode(403);
                return ['error' => 'Пользователь заблокирован'];
            }

            $user->access_token = Yii::$app->security->generateRandomString();
            $user->save(false);

            Yii::$app->response->setStatusCode(200);
            return ['data' => ['token' => $user->access_token]];
        }

        Yii::$app->response->setStatusCode(401);
        return [
            'error' => [
                'code' => 401,
                'message' => 'Unauthorized',
                'errors' => ['phone' => 'Неверный номер телефона или пароль'],
            ],
        ];
    }

    // GET /users (только админ)
    public function actionIndex()
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }
        return User::find()->all();
    }

    // PATCH /users/<id> (только админ)
    public function actionUpdate($id)
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model = User::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Пользователь не найден'];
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

    // DELETE /users/<id> (только админ)
    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->response->setStatusCode(403);
            return ['error' => 'Доступ запрещён'];
        }

        $model = User::findOne($id);
        if (!$model) {
            Yii::$app->response->setStatusCode(404);
            return ['error' => 'Пользователь не найден'];
        }

        $model->delete();
        Yii::$app->response->setStatusCode(204);
        return null;
    }
}