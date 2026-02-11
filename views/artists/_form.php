<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Artists $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="artists-form">
    
    <?= \app\widgets\Alert::widget() ?>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'alias')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'idNumber')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'kraPin')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phonenumber')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'profileImageFile')->fileInput() ?>
    
    <?= $form->field($model, 'idFrontImageFile')->fileInput() ?>
    
    <?= $form->field($model, 'idBackImageFile')->fileInput() ?>
    
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
