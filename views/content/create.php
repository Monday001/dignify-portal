<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Artists $model */
$this->title = 'Add Content';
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
                    'options' => ['enctype' => 'multipart/form-data'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'col-lg-5 col-form-label mr-lg-3'],
                        'inputOptions' => ['class' => 'col-lg-9 form-control'],
                        'errorOptions' => ['class' => 'col-lg-7 invalid-feedback d-block'],
                    ],
                        ]
        );
        ?>

        <div class="artist_onboard_row">
            <?= $form->field($model, 'name', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'price', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['type' => 'number', 'maxlength' => true]) ?>
        </div>

        <div class="artist_onboard_row">
            <?= $form->field($model, 'contentCategory', ['options' => ['class' => 'form-group artist_onboard_col']])->dropDownList($categoriesList) ?>

            <?= $form->field($model, 'mediaType', ['options' => ['class' => 'form-group artist_onboard_col']])->dropDownList($mediaTypesList) ?>
        </div>

        <div class="artist_onboard_row">
            <?= $form->field($model, 'contentFile', ['options' => ['class' => 'form-group artist_onboard_col']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
            <?= $form->field($model, 'previewContentFile', ['options' => ['class' => 'form-group artist_onboard_col']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
        </div>

        <div class="artist_onboard_row">
            <?= $form->field($model, 'thankYouNote', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
        </div>

        <label class="col-form-label mt-1" style="margin-left: -15px">Cover Image</label>
        <div class="artist_onboard_row mt-1">
            <div class="image-upload mr-4">
                <label for="content-coverimagefile">
                    <div class="image-upload-label-holder">
                        <img id="preview_img_coverimage" src="/images/upload_icon.png"/>
                        <div class="image-upload-label-title">
                            Cover image
                        </div>
                    </div>
                </label>
                <input type="file" id="content-coverimagefile" 
                       class="col-lg-9 form-control form-control-file" 
                       name="Content[coverImageFile]" 
                       onchange="previewImage_CoverImage(this);" 
                       aria-invalid="false">

            </div>
        </div>

        <label class="col-form-label mt-4" style="margin-left: -15px">Terms of Service</label>
        <div class="terms_indemnify_holder_row mt-1">
            <ol style="padding: 10px 10px 0 30px">
                <li>I indemnify Solution from any claim, damages, or piracy claim.</li>
                <li>Where I’ve used content or IP from another artist, I have sorted out with that artist. </li>
                <li>I indemnify Solution from any claim, damages, or piracy claim.</li>
            </ol>
        </div>

        <div class="artist_onboard_row mt-4">
            <?=
            $form->field($model, 'acceptTerms')->checkbox([
                'template' => "<div class=\"col-lg-3 custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                'label' => 'I accept the <a href="https://tendepay.com/privacy_policy" target="_blank">Terms of Service</a>',
                'uncheck' => 0
            ])
            ?>
        </div>

        <div class="form-group mt-3">
            <div style="margin-right: -15px;margin-left: -15px;">
                <?= Html::submitButton('Submit', ['class' => 'btn btn-primary btn-solution col-lg-4']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
