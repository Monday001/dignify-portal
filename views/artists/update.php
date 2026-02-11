<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Banks;

/** @var yii\web\View $this */
/** @var app\models\User $model */
$this->title = 'Update Artist';
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;


$banks = Banks::find()->orderBy('name')->asArray()->all();
// create an array of pairs ('id', 'name'):
$bankList = ArrayHelper::map($banks, 'id', 'name');

?>
<div class="user-create">

    <div class="user-form">

        <?php
        $form = ActiveForm::begin([
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'col-lg-5 col-form-label mr-lg-3'],
                        'inputOptions' => ['class' => 'col-lg-9 form-control'],
                        'errorOptions' => ['class' => 'col-lg-7 invalid-feedback d-block'],
                    ],
        ]);
        ?>

        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'name', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'alias', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

        </div>

        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'idNumber', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'kraPin', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

        </div>

        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'settlementBankEntityId', ['options' => ['class' => 'form-group artist_onboard_col']])->dropDownList($bankList) ?>

            <?= $form->field($model, 'settlementBankEntityAccount', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
        </div>

        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'settlementMpesaEntityNumber', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-primary btn-login col-lg-4 mt-5']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>
