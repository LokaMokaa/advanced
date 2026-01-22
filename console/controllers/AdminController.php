<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use common\models\User;

class AdminController extends Controller
{
    /**
     * Создание администратора
     * @param string $username Логин
     * @param string $email Email
     * @param string $password Пароль
     */
    public function actionCreate($username, $email, $password)
    {
        // Проверяем, существует ли уже пользователь с таким username или email
        $existingUser = User::find()->where(['or', ['username' => $username], ['email' => $email]])->one();
        
        if ($existingUser) {
            echo "Ошибка: Пользователь с таким логином или email уже существует.\n";
            return 1;
        }
        
        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->role = User::ROLE_ADMIN;
        $user->setPassword($password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();
        
        if ($user->save()) {
            echo "Администратор успешно создан!\n";
            echo "ID: {$user->id}\n";
            echo "Имя: {$user->username}\n";
            echo "Email: {$user->email}\n";
            echo "Роль: " . $user->getRoleName() . "\n";
            return 0;
        } else {
            echo "Ошибка при создании администратора:\n";
            foreach ($user->errors as $attribute => $errors) {
                foreach ($errors as $error) {
                    echo "- {$attribute}: {$error}\n";
                }
            }
            return 1;
        }
    }
    
    /**
     * Список всех администраторов
     */
    public function actionList()
    {
        $admins = User::find()->where(['role' => User::ROLE_ADMIN])->all();
        
        if (empty($admins)) {
            echo "Администраторы не найдены.\n";
            return;
        }
        
        echo "Список администраторов:\n";
        echo "------------------------\n";
        foreach ($admins as $admin) {
            echo "ID: {$admin->id}\n";
            echo "Имя: {$admin->username}\n";
            echo "Email: {$admin->email}\n";
            echo "Создан: {$admin->created_at}\n";
            echo "------------------------\n";
        }
    }
    
    /**
     * Назначить пользователю роль администратора
     * @param int $userId ID пользователя
     */
    public function actionPromote($userId)
    {
        $user = User::findOne($userId);
        
        if (!$user) {
            echo "Пользователь с ID {$userId} не найден.\n";
            return 1;
        }
        
        if ($user->isAdmin()) {
            echo "Пользователь {$user->username} уже является администратором.\n";
            return 1;
        }
        
        $user->role = User::ROLE_ADMIN;
        
        if ($user->save()) {
            echo "Пользователь {$user->username} (ID: {$user->id}) теперь администратор.\n";
            return 0;
        } else {
            echo "Ошибка при назначении роли:\n";
            foreach ($user->errors as $errors) {
                foreach ($errors as $error) {
                    echo "- {$error}\n";
                }
            }
            return 1;
        }
    }
    
    /**
     * Убрать роль администратора
     * @param int $userId ID пользователя
     */
    public function actionDemote($userId)
    {
        $user = User::findOne($userId);
        
        if (!$user) {
            echo "Пользователь с ID {$userId} не найден.\n";
            return 1;
        }
        
        if (!$user->isAdmin()) {
            echo "Пользователь {$user->username} не является администратором.\n";
            return 1;
        }
        
        // Не позволяем снять админку с себя
        if ($user->id == 1) { // или проверка по текущему пользователю
            echo "Нельзя снять роль администратора с первого администратора.\n";
            return 1;
        }
        
        $user->role = User::ROLE_USER;
        
        if ($user->save()) {
            echo "Пользователь {$user->username} (ID: {$user->id}) больше не администратор.\n";
            return 0;
        } else {
            echo "Ошибка при изменении роли:\n";
            foreach ($user->errors as $errors) {
                foreach ($errors as $error) {
                    echo "- {$error}\n";
                }
            }
            return 1;
        }
    }
}