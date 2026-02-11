<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */

/** @var app\models\LoginForm $model */
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Login';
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
                <div style="margin-right: -15px;margin-left: -15px; margin-top: -50px;">
                    <?= Html::img('@web/images/logo.png', ['alt' => 'logo', 'width' => '82', 'height' => '82']); ?>
                    <h1 style="margin-top: 0; font-weight: 550; font-size: 26px;">DIGNIFY</h1>
                    <h1 style="margin-top: 40px; margin-bottom: 20px; font-weight: 550; font-size: 34px;">Boring in the past</h1>
                    <h1 style="margin-top: -15px; margin-bottom: 20px; font-weight: 550; font-size: 34px;">We Bring you all <span style="color: #F9AE10;">New!</span></h1>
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

                <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                <div class=""; style="font-size: 13px; margin-right: 190px; margin-bottom: -28px; text-align: right;">
                    <a href="/user/resetpassword" style="color:#F9AE10">Forgot Password?</a>
                </div>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <?=
                $form->field($model, 'rememberMe')->checkbox([
                    'template' => "<div class=\"col-lg-3 custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                    'labelOptions' => ['style' => 'width: 200px; display: inline-block;'],
                ])
                ?>

                <div class="form-group">
                    <div style="margin-right: -15px;margin-left: -15px;">
                        <?= Html::submitButton('Login', ['class' => 'btn btn-primary btn-solution col-lg-4', 'name' => 'login-button']) ?>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>

                <div class="" style=" margin-right: -15px;margin-left: -15px;margin-top: 10px">
                    Don't have an account? <a href="/artists/create" style="color:#F9AE10"> Sign up</a>
                </div>
            </div>
        </div>
    </div>
</div>
