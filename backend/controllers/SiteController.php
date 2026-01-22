<?php

namespace backend\controllers;

use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */

public function beforeAction($action)
{
    if (parent::beforeAction($action)) {
        // Разрешаем доступ к login и error без проверки
        if (in_array($action->id, ['login', 'error'])) {
            return true;
        }
        
        // Проверяем авторизацию
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
        
        // Проверяем роль
        if (!Yii::$app->user->identity->isAdmin()) {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Доступ в административную часть запрещен');
            return $this->redirect(['site/login']);
        }
        
        return true;
    }
    
    return false;
}

// Упрощаем behaviors()
public function behaviors()
{
    return [
        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => [
                'logout' => ['post'],
            ],
        ],
    ];
}

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
