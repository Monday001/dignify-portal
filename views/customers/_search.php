<?php
use yii\widgets\ActiveForm;
?>

<div class="releases-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>
    
    <?= $form->field($model, 'name')->textInput(['maxlength' => 20, 'placeholder'=>'Search...', 'class' => 'form-control form-search-tab'])->label(false) ?>

    <input type="submit" style="display:none;">
    
    <?php ActiveForm::end(); ?>

</div>
