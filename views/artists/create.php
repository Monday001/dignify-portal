<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Artists $model */
$this->title = 'Register';
$this->params['breadcrumbs'][] = ['label' => 'Artists', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $model->acceptTerms = 0; ?>

<div class="site-login">
    <div class="wrapper">

        <div class="left">
            <div class="image-container">
             <?= Html::img('@web/images/teaser1.png', ['alt' => 'logo', 'class' => 'image1', 'width' => '140', 'height' => '170']); ?>
             <?= Html::img('@web/images/Flare.png', ['alt' => 'logo', 'class' => 'image2']); ?>
                         </div>
            <div class="teaser">
                <div class="teaser_header">
                    Your Content Market Place
                </div>
                <div class="teaser_line_holder">
                    <div class="teaser_line"></div>
                </div>
                <div class="teaser_summary">
                    The online platform that brings together creators and their audience.
                </div>

            </div>
        </div>

        <div class="right" style="padding: 350px 20px 70px 70px">
            <div class="center-column">
                <div style="margin-right: -15px;margin-left: -15px;">
                    <?= Html::img('@web/images/logo.png', ['alt' => 'logo', 'width' => '100', 'height' => '82']); ?>
                    <h1 style="margin-top: 40px; margin-bottom: 20px; font-size: 1.8rem;">Register to get started</h1>
                </div>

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

                    <?= $form->field($model, 'alias', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
                </div>

                <div class="artist_onboard_row">
                    <?= $form->field($model, 'email', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'phonenumber', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>
                </div>

                <div class="artist_onboard_row">
                    <?= $form->field($model, 'idNumber', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

                    <?= $form->field($model, 'kraPin', ['options' => ['class' => 'form-group artist_onboard_col']])->textInput(['maxlength' => true]) ?>

                </div>

                <label class="col-form-label mt-1" style="margin-left: -15px">Photos</label>
                <div class="artist_onboard_row mt-1">
                    <div class="image-upload mr-4">
                        <label for="artists-profileimagefile">
                            <div class="image-upload-label-holder">
                                <img id="preview_img_selfie" src="/images/upload_icon.png"/>
                                <div class="image-upload-label-title">
                                    Selfie
                                </div>
                            </div>
                        </label>
                        <input type="file" id="artists-profileimagefile" 
                               class="col-lg-9 form-control form-control-file" 
                               name="Artists[profileImageFile]" 
                               onchange="previewImage_Selfie(this);" 
                               aria-invalid="false">

                    </div>
                    
                    <div class="image-upload mr-4">
                        <label for="artists-idfrontimagefile">
                            <div class="image-upload-label-holder">
                                <img id="preview_img_idfront" src="/images/upload_icon.png"/>
                                <div class="image-upload-label-title">
                                    ID Front
                                </div>
                            </div>
                        </label>
                        <input type="file" id="artists-idfrontimagefile" 
                               class="col-lg-9 form-control form-control-file" 
                               name="Artists[idFrontImageFile]" 
                               onchange="previewImage_IdFront(this);" 
                               aria-invalid="false">

                    </div>
                    
                    <div class="image-upload  mr-4">
                        <label for="artists-idbackimagefile">
                            <div class="image-upload-label-holder">
                                <img id="preview_img_idback" src="/images/upload_icon.png"/>
                                <div class="image-upload-label-title">
                                    ID Back
                                </div>
                            </div>
                        </label>
                        <input type="file" id="artists-idbackimagefile" 
                               class="col-lg-9 form-control form-control-file" 
                               name="Artists[idBackImageFile]" 
                               onchange="previewImage_IdBack(this);" 
                               aria-invalid="false">

                    </div>

                    <?php
                    //echo $form->field($model, 'profileImageFile', ['options' => ['class' => 'form-group artist_onboard_col']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']);
                    //echo $form->field($model, 'idFrontImageFile', ['options' => ['class' => 'form-group artist_onboard_col']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']);
                    //echo $form->field($model, 'idBackImageFile', ['options' => ['class' => 'form-group artist_onboard_col']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']) 
                    ?>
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
                        <?= Html::submitButton('Register', ['class' => 'btn btn-primary btn-solution col-lg-4']) ?>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>

                <div class="" style="color:#999;margin-right: -15px;margin-left: -15px;margin-top: 10px">
                    Already have an account? <a href="/site/login"> Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
