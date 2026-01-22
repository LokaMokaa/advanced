<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\behaviors\TimestampBehavior;
use yii\base\Exception;

class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_DELETED = 0, STATUS_INACTIVE = 9, STATUS_ACTIVE = 10;
    const ROLE_USER = 'user', ROLE_ADMIN = 'admin';
    
    public $password, $password_repeat;

    public static function tableName() { return '{{%user}}'; }

    public function rules()
    {
        return [
            [['username', 'email'], 'required', 'unique'],
            ['email', 'email'],
            ['role', 'default', 'value' => self::ROLE_USER],
            ['role', 'in', 'range' => [self::ROLE_USER, self::ROLE_ADMIN]],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => array_keys(self::getStatuses())],
            [['password', 'password_repeat'], 'required', 'on' => ['register', 'create']],
            ['password', 'string', 'min' => 6, 'on' => ['register', 'create', 'changePassword']],
            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
        ];
    }

    public function behaviors()
    {
        return [[
            'class' => TimestampBehavior::class,
            'value' => fn() => date('Y-m-d H:i:s')
        ]];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) $this->generateAuthKey();
            if (!empty($this->password)) $this->setPassword($this->password);
            return true;
        }
        return false;
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new Exception('Метод findIdentityByAccessToken не реализован');
    }

    public function getId() { return $this->getPrimaryKey(); }
    public function getAuthKey() { return $this->auth_key; }
    public function validateAuthKey($authKey) { return $this->getAuthKey() === $authKey; }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken() { $this->password_reset_token = null; }

    public static function findByPasswordResetToken($token)
    {
        return !static::isPasswordResetTokenValid($token) ? null :
            static::findOne(['password_reset_token' => $token, 'status' => self::STATUS_ACTIVE]);
    }

    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) return false;
        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'] ?? 3600;
        return $timestamp + $expire >= time();
    }

    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByVerificationToken($token)
    {
        return static::findOne(['verification_token' => $token, 'status' => self::STATUS_INACTIVE]);
    }

    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function isAdmin() { return $this->role === self::ROLE_ADMIN; }
    public function isActive() { return $this->status === self::STATUS_ACTIVE; }

    public static function getStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'Активен',
            self::STATUS_INACTIVE => 'Неактивен',
            self::STATUS_DELETED => 'Удален',
        ];
    }

    public static function getRoles()
    {
        return [
            self::ROLE_USER => 'Пользователь',
            self::ROLE_ADMIN => 'Администратор',
        ];
    }

    public function getStatusName()
    {
        return self::getStatuses()[$this->status] ?? 'Неизвестно';
    }

    public function getRoleName()
    {
        return self::getRoles()[$this->role] ?? 'Неизвестно';
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['register'] = ['username', 'email', 'password', 'password_repeat'];
        $scenarios['create'] = ['username', 'email', 'password', 'password_repeat', 'role', 'status'];
        $scenarios['update'] = ['username', 'email', 'role', 'status'];
        $scenarios['changePassword'] = ['password', 'password_repeat'];
        $scenarios['profile'] = ['username', 'email'];
        return $scenarios;
    }
}