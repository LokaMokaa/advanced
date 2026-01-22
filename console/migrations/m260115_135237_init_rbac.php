<?php

use yii\db\Migration;

/**
 * Class m260115_000002_init_rbac
 */
class m260115_000002_init_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // Удаляем старые данные
        $auth->removeAll();

        // Создаем роли
        $user = $auth->createRole('user');
        $user->description = 'Обычный пользователь';
        $auth->add($user);

        $admin = $auth->createRole('admin');
        $admin->description = 'Администратор';
        $auth->add($admin);

        // Наследование: admin наследует права user
        $auth->addChild($admin, $user);

        // Создаем разрешения
        $viewAdminPanel = $auth->createPermission('viewAdminPanel');
        $viewAdminPanel->description = 'Просмотр админ панели';
        $auth->add($viewAdminPanel);

        $manageUsers = $auth->createPermission('manageUsers');
        $manageUsers->description = 'Управление пользователями';
        $auth->add($manageUsers);

        $manageContent = $auth->createPermission('manageContent');
        $manageContent->description = 'Управление контентом';
        $auth->add($manageContent);

        // Назначаем разрешения ролям
        $auth->addChild($admin, $viewAdminPanel);
        $auth->addChild($admin, $manageUsers);
        $auth->addChild($admin, $manageContent);
        
        // Для user можно добавить базовые разрешения
        $editOwnProfile = $auth->createPermission('editOwnProfile');
        $editOwnProfile->description = 'Редактировать свой профиль';
        $auth->add($editOwnProfile);
        $auth->addChild($user, $editOwnProfile);

        // Назначаем роль admin первому пользователю (с id=1)
        $auth->assign($admin, 1);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
        
        return true;
    }
}