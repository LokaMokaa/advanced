<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "teachers".
 *
 * @property int $id
 * @property string $last_name Фамилия
 * @property string $first_name Имя
 * @property string|null $middle_name Отчество
 * @property string $birth_date Дата рождения
 * @property string $position Должность
 * @property int $work_experience Стаж работы (лет)
 * @property string $phone Телефон
 * @property string $email Электронная почта
 * @property string|null $created_at Дата создания записи
 */
class Teachers extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'teachers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['middle_name'], 'default', 'value' => null],
            [['last_name', 'first_name', 'birth_date', 'position', 'work_experience', 'phone', 'email'], 'required'],
            [['birth_date', 'created_at'], 'safe'],
            [['work_experience'], 'integer'],
            [['last_name', 'first_name', 'middle_name'], 'string', 'max' => 50],
            [['position', 'email'], 'string', 'max' => 100],
            [['phone'], 'string', 'max' => 20],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'last_name' => 'Фамилия',
            'first_name' => 'Имя',
            'middle_name' => 'Отчество',
            'birth_date' => 'День рождения',
            'position' => 'Специальность',
            'work_experience' => 'Опыт работы',
            'phone' => 'Телефон',
            'email' => 'Почта',
            'created_at' => 'Создано',
        ];
    }

}
