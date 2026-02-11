<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Banks;
use kartik\date\DatePicker;
/** @var yii\web\View $this */
/** @var app\models\User $model */
$this->title = 'Edit Profile';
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

        <div class="col-3 text-center">
            <!-- Profile Image with onclick event to trigger file input -->
            <?= Html::img(
                file_exists(Yii::getAlias('@webroot/uploads/' . $model->profileImageUrl)) ? '@web/uploads/' . $model->profileImageUrl : '@web/images/img.png',
                [
                    'alt' => 'Profile Image',
                    'height' => '160',
                    'style' => 'border-radius: 15px; margin-bottom: 5px; cursor: pointer;',
                    'onclick' => 'document.getElementById("profile-image-input").click();' // Trigger file input
                ]
            ); ?>
            <h6 style="margin-top: 5px;">Profile</h6>

            <!-- Hidden file input for uploading a new profile image -->
            <?= $form->field($model, 'profileImageFile', ['template' => '{input}{error}'])->fileInput([
                'id' => 'profile-image-input',
                'style' => 'display: none;', // Hide the input by default
                'onchange' => 'previewImage(this);'
            ]) ?>
        </div>

        <h3>Personal Information</h3>
        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'name', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'alias', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
        </div>

        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'email', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'gender', ['options' => ['class' => 'form-group artist_onboard_col']])->dropDownList
                     ([
                        'Male' => 'Male',
                        'Female' => 'Female',
                        'Other' => 'Other'
                     ],
                     ['prompt' => 'Select Gender'])
                ?>
        </div>

        <div class="artist_onboard_row" style="margin-right: 5px; margin-left: 5px;">
            <?= $form->field($model, 'phonenumber', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

   <?= $form->field($model, 'dob', [
           'options' => ['class' => 'form-group artist_onboard_col']
       ])->widget(DatePicker::classname(), [
           'options' => [
               'placeholder' => 'Select date of birth',
               'autocomplete' => 'off',
               'class' => 'form-control form-control-date-picker' // Matching class
           ],
           'pluginOptions' => [
               'autoclose' => true,
               'format' => 'yyyy-mm-dd', // Matching format for consistency
               'todayHighlight' => true,
           ]
       ])
   ?>

        </div>

        <div class="artist_onboard_row" style="margin-right: 5px;margin-left: 5px;">
            <?= $form->field($model, 'idNumber', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'kraPin', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

        </div>

        <!-- Account Information Section -->
        <h3 style="margin-top: 30px;">Account Information</h3>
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

<!-- JavaScript to preview the selected image -->
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Replace the src of the profile image with the new one
            document.querySelector('img[alt="Profile Image"]').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]); // Convert to base64 string
    }
}
</script>
