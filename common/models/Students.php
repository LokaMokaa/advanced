<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "students".
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property float|null $height Рост в сантиметрах
 * @property string $birth_date
 * @property string $group_name Название учебной группы
 * @property float|null $average_score Средний балл от 0 до 5
 * @property float|null $scholarship Размер стипендии
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class Students extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'students';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['height', 'average_score'], 'default', 'value' => null],
            [['scholarship'], 'default', 'value' => 0.00],
            [['first_name', 'last_name', 'birth_date', 'group_name'], 'required'],
            [['height', 'average_score', 'scholarship'], 'number'],
            [['birth_date', 'created_at', 'updated_at'], 'safe'],
            [['first_name', 'last_name'], 'string', 'max' => 50],
            [['group_name'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'height' => 'Рост',
            'birth_date' => 'День Рождения',
            'group_name' => 'Группа',
            'average_score' => 'Средний балл',
            'scholarship' => 'Стипендия',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
        ];
    }

}
