<?php

namespace app\models;

use yii\db\ActiveRecord;

class Rental extends ActiveRecord
{
    public static function tableName()
    {
        return 'rentals';
    }

    public function rules()
    {
        return [
            [['user_id', 'item_id', 'from_date', 'to_date', 'quantity'], 'required'],
            [['user_id', 'item_id', 'quantity'], 'integer'],
            [['from_date', 'to_date'], 'date', 'format' => 'php:Y-m-d'],
            [['quantity'], 'integer', 'min' => 1],
            [['status'], 'in', 'range' => ['new', 'confirmed', 'cancelled', 'completed']],
            [['status'], 'default', 'value' => 'new'],
            [['created_at'], 'integer'],
        ];
    }

    public function getItem()
    {
        return $this->hasOne(Item::class, ['id' => 'item_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}