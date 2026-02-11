<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Withdraws $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="withdraws-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'artistId')->textInput() ?>

    <?= $form->field($model, 'widthdrawType')->textInput() ?>

    <?= $form->field($model, 'destination')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'accountRef')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->textInput() ?>

    <?= $form->field($model, 'insertedBy')->textInput() ?>

    <?= $form->field($model, 'dateInserted')->textInput() ?>

    <?= $form->field($model, 'updatedBy')->textInput() ?>

    <?= $form->field($model, 'dateUpdated')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
