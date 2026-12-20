<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            [['first_name', 'last_name', 'phone', 'document_number', 'password_hash'], 'required'],
            [['first_name', 'last_name'], 'string', 'max' => 150],
            [['phone'], 'string', 'min' => 10, 'max' => 50],
            [['document_number'], 'string', 'length' => 10],
            [['phone', 'document_number'], 'unique'],
            [['role'], 'in', 'range' => ['user', 'admin']],
            [['is_blocked'], 'boolean'],
            [['created_at'], 'integer'],
        ];
    }

    // Скрываем эти поля при отдаче JSON
    public function fields()
    {
        return [
            'id', 'first_name', 'last_name', 'phone', 'document_number',
            'role', 'is_blocked', 'created_at'
        ];
    }

    // Методы IdentityInterface для работы с Bearer-токеном
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }
}
