<?php
/** 
 * @var yii\web\View $this 
 */

use yii\helpers\Html;

$this->title = 'О техникуме';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="lead mb-4">
        Специальности, на которые можно поступить в нашем техникуме.
    </p>

    <div class="container">
        <!-- Первый ряд специальностей -->
        <div class="row">
            <!-- Специальность 1 -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">18.02.09 Переработка нефти и газа</h3>
                        
                        <div class="my-3">
                            <?= Html::img(
                                'https://avatars.mds.yandex.net/i?id=83f9956df870885c697800bb8f72c46f_l-15405986-images-thumbs&n=33&w=1623&h=1081',
                                [
                                    'class' => 'img-fluid rounded',
                                    'alt' => 'Переработка нефти и газа',
                                    'style' => 'max-width: 100%; height: auto;'
                                ]
                            ) ?>
                        </div>
                        
                        <p class="card-text">
                            Подготовка специалистов для нефтегазовой отрасли
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Специальность 2 -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">09.02.07 Информационные системы и программирование</h3>
                        
                        <div class="my-3">
                            <?= Html::img(
                                'https://avatars.mds.yandex.net/i?id=9161bc0612af817d048856b8e4a1e7c8_l-4579614-images-thumbs&n=13',
                                [
                                    'class' => 'img-fluid rounded',
                                    'alt' => 'Информационные системы и программирование',
                                    'style' => 'max-width: 100%; height: auto;'
                                ]
                            ) ?>
                        </div>
                        
                        <p class="card-text">
                            Программисты, системные администраторы, IT-специалисты
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Специальность 3 -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">
                            13.02.13 Техническая эксплуатация и обслуживание электрического и электромеханического оборудования
                        </h3>
                        
                        <div class="my-3">
                            <?= Html::img(
                                'https://avatars.mds.yandex.net/get-altay/12838938/2a000001915ea9b15c34ee4a4bb52fc4ff28/orig',
                                [
                                    'class' => 'img-fluid rounded',
                                    'alt' => 'Техническая эксплуатация электрооборудования',
                                    'style' => 'max-width: 100%; height: auto;'
                                ]
                            ) ?>
                        </div>
                        
                        <p class="card-text">
                            Электромонтеры, электромеханики, специалисты по обслуживанию
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Второй ряд специальностей -->
        <div class="row mt-4">
            <!-- Специальность 4 -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">
                            15.02.17 Монтаж, техническое обслуживание, эксплуатация и ремонт промышленного оборудования
                        </h3>
                        
                        <div class="my-3">
                            <?= Html::img(
                                'https://avatars.mds.yandex.net/i?id=8a821623d244c7675f11fa425a2bcd803bd1d4a2-16507318-images-thumbs&n=13',
                                [
                                    'class' => 'img-fluid rounded',
                                    'alt' => 'Ремонт промышленного оборудования',
                                    'style' => 'max-width: 100%; height: auto;'
                                ]
                            ) ?>
                        </div>
                        
                        <p class="card-text">
                            Техники-механики, наладчики, ремонтники промышленного оборудования
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Специальность 5 -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">18.02.14 Химическая технология производства химических соединений</h3>
                        
                        <div class="my-3">
                            <?= Html::img(
                                'https://avatars.mds.yandex.net/i?id=d1a381bea7dfd66f1bea36494338c2893a0086c7-11518590-images-thumbs&n=13',
                                [
                                    'class' => 'img-fluid rounded',
                                    'alt' => 'Химическая технология',
                                    'style' => 'max-width: 100%; height: auto;'
                                ]
                            ) ?>
                        </div>
                        
                        <p class="card-text">
                            Лаборанты-аналитики, технологи химического производства
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Специальность 6 -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="card-title h5">
                            21.02.03 Сооружение и эксплуатация газонефтепроводов и газонефтехранилищ
                        </h3>
                        
                        <div class="my-3">
                            <?= Html::img(
                                'https://avatars.mds.yandex.net/i?id=e2829e6a01552366119e7d23aeef1dad_l-9152303-images-thumbs&ref=rim&n=13&w=2500&h=1667',
                                [
                                    'class' => 'img-fluid rounded',
                                    'alt' => 'Газонефтепроводы и газонефтехранилища',
                                    'style' => 'max-width: 100%; height: auto;'
                                ]
                            ) ?>
                        </div>
                        
                        <p class="card-text">
                            Специалисты по строительству и обслуживанию трубопроводов
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>