<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */

/** @var app\models\LoginForm $model */
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Change OTP';
$this->params['breadcrumbs'][] = $this->title;
?>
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

        <div class="right">
            <div class="center-column">
                <div style="margin-right: -15px;margin-left: -15px;">
                    <?= Html::img('@web/images/logo.png', ['alt' => 'logo', 'width' => '100', 'height' => '82']); ?>
                    <h1 style="margin-top: 40px; margin-bottom: 20px; font-size: 1.8rem;">Change OTP</h1>
                </div>
                
                <?= \app\widgets\Alert::widget() ?>
                
                <?php
                $form = ActiveForm::begin([
                            'id' => 'login-form',
                            'layout' => 'horizontal',
                            'fieldConfig' => [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'col-lg-5 col-form-label mr-lg-3'],
                                'inputOptions' => ['class' => 'col-lg-8 form-control'],
                                'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                            ],
                ]);
                ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <?= $form->field($model, 'newPassword')->passwordInput() ?>

                <?= $form->field($model, 'confirmPassword')->passwordInput() ?>

                <div class="form-group">
                    <div style="margin-right: -15px;margin-left: -15px;">
                        <?= Html::submitButton('Submit', ['class' => 'btn btn-primary btn-login col-lg-4', 'name' => 'login-button']) ?>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
