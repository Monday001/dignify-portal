<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Releases $model */

$this->title = 'Create Releases';
$this->params['breadcrumbs'][] = ['label' => 'Releases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="releases-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
