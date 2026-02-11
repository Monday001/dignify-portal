<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Withdraws $model */

$this->title = 'Create Withdraws';
$this->params['breadcrumbs'][] = ['label' => 'Withdraws', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="withdraws-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
