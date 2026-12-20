<?php

namespace app\models;

use yii\db\ActiveRecord;

class Item extends ActiveRecord
{
    public static function tableName()
    {
        return 'items';
    }

    public function rules()
    {
        return [
            [['owner_id', 'category_id', 'title', 'condition', 'quantity', 'price'], 'required'],
            [['title'], 'string', 'max' => 150],
            [['condition'], 'string', 'max' => 50],
            [['quantity'], 'integer', 'min' => 1, 'max' => 100],
            [['price'], 'number', 'min' => 0],
            [['description'], 'string', 'max' => 1000],
            [['photo_path'], 'string', 'max' => 255],
            [['status'], 'in', 'range' => ['moderation', 'published', 'archived']],
            [['created_at'], 'integer'],
        ];
    }

    // Связь с владельцем
    public function getOwner()
    {
        return $this->hasOne(User::class, ['id' => 'owner_id']);
    }

    // Связь с категорией
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }
}
