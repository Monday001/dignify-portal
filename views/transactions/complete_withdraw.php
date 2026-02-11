<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \yii\helpers\ArrayHelper;

$this->title = $transactionTitle;
$this->params['breadcrumbs'][] = ['label' => 'Artists', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$categories = \app\models\ContentCategories::find()->where(['!=', 'parentId', 0])->orderBy('id')->asArray()->all();
$mediaTypes = app\models\MediaTypes::find()->orderBy('id')->asArray()->all();

$categoriesList = ArrayHelper::map($categories, 'id', 'name');
$mediaTypesList = ArrayHelper::map($mediaTypes, 'id', 'name');
?>

<div class="content-create">
    <div class="content-form" style="margin-left: 15px; margin-right: 15px">

        <?= \app\widgets\Alert::widget() ?>

        <?php
        $form = ActiveForm::begin([
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'col-lg-8 col-form-label-authcode mr-lg-3'],
                        'inputOptions' => ['class' => 'col-lg-9 form-control'],
                        'errorOptions' => ['class' => 'col-lg-7 invalid-feedback d-block'],
                    ],
                        ]
        );
        ?>
        
        <div class="terms_indemnify_holder_row mt-1" style="width: 35%; padding: 20px 20px; background: #ced4da;font-size: 1.0em;color: #212529">
            <?= $transactionDetails; ?>
        </div>

        <div class="artist_onboard_row mr-5 mt-5">
            <?= $form->field($model, 'enteredAuthCode', ['options' => ['class' => 'form-group artist_onboard_col', 'style'=>'width: 48%']])->textInput(['maxlength' => true])->label("Enter code received on sms") ?>
        </div>

        <div class="form-group mt-4">
            <div style="margin-right: -15px;margin-left: -15px;">
                <?= Html::submitButton('Submit', ['class' => 'btn btn-primary btn-solution col-lg-4']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
