<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Releases $model */

$this->title = 'Update Releases: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Releases', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="releases-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
