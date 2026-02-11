<?php

use app\models\Content;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Content $model */
/** @var yii\widgets\ActiveForm $form */


$mediaTypes = app\models\MediaTypes::find()->orderBy('id')->asArray()->all();
$mediaTypesList = ArrayHelper::map($mediaTypes, 'id', 'name');
?>

<div class="content-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="col-3">
    <?= Html::img(
        file_exists(Yii::getAlias('@webroot/uploads/' . $model->coverImageUrl)) ? '@web/uploads/' . $model->coverImageUrl : '@web/images/img.png',
        [
            'alt' => 'Cover Image',
            'height' => '100',
            'style' => 'border-radius: 15px; margin-bottom: 5px; cursor: pointer;',
            'onclick' => 'document.getElementById("cover-image-input").click();' // Trigger file input
        ]
    ); ?>

    <!-- Hidden file input for uploading a new profile image -->
    <?= $form->field($model, 'coverImageFile', ['template' => '{input}{error}'])->fileInput([
        'id' => 'cover-image-input',
        'style' => 'display: none;', // Hide the input by default
        'onchange' => 'previewImage(this);'
    ]) ?>
    </div>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'mediaType', ['options' => ['class' => 'form-group artist_onboard_col']])->dropDownList($mediaTypesList) ?>

    <?= $form->field($model, 'duration')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'totalPurchases')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'insertedBy')->textInput() ?>

    <?= $form->field($model, 'dateInserted')->textInput() ?>

    <?= $form->field($model, 'updatedBy')->textInput() ?>

    <?= $form->field($model, 'dateUpdated')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

  <!-- JavaScript to preview the selected image -->
  <script>
  function previewImage(input) {
      if (input.files && input.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
              // Replace the src of the profile image with the new one
              document.querySelector('img[alt="Cover Image"]').src = e.target.result;
          };
          reader.readAsDataURL(input.files[0]); // Convert to base64 string
      }
  }
  </script>
