<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker;
?>

<div class="releases-search">

    <?php
    $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1
                ],
    ]);
    ?>

    <?= $form->field($model, 'releaseType')->hiddenInput(['value'=> $model->releaseType])->label(false); ?>
    
    <?= $form->field($model, 'artistId')->hiddenInput(['value'=> $model->artistId])->label(false); ?>

    <div class="soln-search-bar">
        <div class="form-search-date-picker-holder">
            <?=
            DatePicker::widget([
                'model' => $model,
                'attribute' => 'dateFrom',
                'options' => [
                    'placeholder' => 'Date from',
                    'autocomplete' => 'off',
                    'class' => 'form-control form-control-date-picker',
                    'style' => 'margin-right:20px'
                ],
                'type' => DatePicker::TYPE_RANGE,
                'attribute2' => 'dateTo',
                'options2' => [
                    'placeholder' => 'Date to',
                    'autocomplete' => 'off',
                    'class' => 'form-control form-control-date-picker',
                    'style' => 'margin-right:20px'
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd'
                ]
            ]);
            ?>
        </div>

        <div class="form-search-holder">
            <?= $form->field($model, 'name')->textInput(['maxlength' => 20, 'placeholder' => 'Search text..', 'class' => 'form-control form-control-date-picker'])->label(false) ?>
        </div>
        <div class="form-search-holder">
            <?= Html::submitButton('Filter', ['class' => 'btn btn-solution btn-search', 'name' => 'login-button']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
