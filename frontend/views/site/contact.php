<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Контакты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">
    <h1><?= Html::encode($this->title) ?></h1>
    
<p> Вы здесь можете ознакомиться с нашим преподавательским составом</p>


 <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-3 text-center">
                <h2>Директор</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://avatars.mds.yandex.net/i?id=b6bae8e8ce5e178247861902cf5f89718fe6d739-16309777-images-thumbs&n=13',
                        [
                            'class' => 'img-fluid rounded',
                            'style' => 'width: 100%; height:auto; max-width:400px;'
                        ]) ?>
                </div>
                <p><a>Губалева Ирина Викторовна</a></p>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>Зам.Директора</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://avatars.mds.yandex.net/i?id=c855812826719ede7f7dcb0fbf4a868c957d8bbf-16874757-images-thumbs&n=13',
                        [
                            'class' => 'img-fluid rounded',
                            'style' => 'max-width: 100%; height:auto; max-width:400px;'
                        ]) ?>
                </div>
                <p><a>Бруханова Екатерина Дмитриевна</a></p>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>Соц.педагог</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://avatars.mds.yandex.net/i?id=4e9b127b0d943360178bb0762b692a5a7f91f6f4-5628335-images-thumbs&n=13',
                        [
                            'class' => 'img-fluid rounded',
                            'style' => 'max-width: 100%; height:auto; max-width:400px;'
                        ]) ?>
                </div>
                <p><a>Туманов Алексей Сергеевич</a></p>
            </div>
        </div> 

        <div class="row"> 
            <div class="col-lg-4 mb-3 text-center">
                <h2>Психолог</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://avatars.mds.yandex.net/i?id=7235d9febc62606f0abcdade44b6d332dacbae1a-16314617-images-thumbs&n=13',
                        [
                            'class' => 'img-fluid rounded',
                            'style' => 'max-width: 100%; height:auto; max-width:400px;'
                        ]) ?>
                </div><p><a> Абрамов Кирилл Тимурович</a></p>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>Заведующий дневным отделением</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://avatars.mds.yandex.net/i?id=0bc2a6e5744303f4c2b587b1b314867e2c43c3a7-5210344-images-thumbs&n=13',
                        [
                            'class' => 'img-fluid rounded',
                            'style' => 'width:100%; height:auto; max-width:400px;'
                        ]) ?>
                </div>
                <p><a>Шевченко Инна Александровна</a></p>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>Методист</h2>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://avatars.mds.yandex.net/i?id=fbc1e51d0e763872789c290b7ddde2d417060d20b0863933-11402455-images-thumbs&n=13',
                        [
                            'class' => 'img-fluid rounded',
                            'style' => 'width:100%; height:auto; max-width:400px;'
                        ]) ?>
                </div>
                <p><a>Шалунов Игорь Генадьевич</a></p>
            </div>
        </div> 
     </div>
</div>