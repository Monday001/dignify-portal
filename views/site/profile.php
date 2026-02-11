<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use \app\controllers\Constants;

$this->title = 'Profile';
$this->params['breadcrumbs'][] = ['label' => 'Artists', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="user-create">
    <div class="user-view">

        <!-- Profile Images Row -->
        <div class="row mb-5 justify-content-between">
            <div class="col-3 text-center">
                <?= Html::img(
                    file_exists(Yii::getAlias('@webroot/uploads/' . $model->profileImageUrl)) ? '@web/uploads/' . $model->profileImageUrl : '@web/images/img.png',
                    ['alt' => 'Profile Image', 'height' => '160', 'style' => 'border-radius: 15px; margin-bottom: 5px;']
                ); ?>
                <h6 style="margin-top: 5px;">Profile</h6>
            </div>
            <div class="col-3 text-center">
                <?= Html::img(
                    file_exists(Yii::getAlias('@webroot/uploads/' . $model->idFrontImageUrl)) ? '@web/uploads/' . $model->idFrontImageUrl : '@web/images/img.png',
                    ['alt' => 'ID Front', 'height' => '160', 'style' => 'border-radius: 15px; margin-bottom: 5px;']
                ); ?>
                <h6 style="margin-top: 5px;">ID Front</h6>
            </div>
            <div class="col-3 text-center">
                <?= Html::img(
                    file_exists(Yii::getAlias('@webroot/uploads/' . $model->idBackImageUrl)) ? '@web/uploads/' . $model->idBackImageUrl : '@web/images/img.png',
                    ['alt' => 'ID Back', 'height' => '160', 'style' => 'border-radius: 15px; margin-bottom: 5px;']
                ); ?>
                <h6 style="margin-top: 5px;">ID Back</h6>
            </div>
        </div>

        <!-- Personal Information Section -->
        <h3>Personal Information</h3>
        <div class="artist_onboard_row" >
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>Name</label>
                <!-- Read-only input field -->
                <?= Html::textInput('name', Html::encode($model->name), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>Alias</label>
                <!-- Read-only input field -->
                <?= Html::textInput('alias', Html::encode($model->alias), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
        </div>

        <div class="artist_onboard_row">
            <div class="form-group artist_onboard_col" style="margin-right: 15px; margin-left: 15px;">
                <label>Email</label>
                <!-- Read-only input field for email -->
                <?= Html::textInput('email', Html::encode($model->email), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>Gender</label>
                <!-- Read-only input field for gender -->
                <?= Html::textInput('gender', Html::encode($model->gender), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
        </div>

        <div class="artist_onboard_row" >
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>ID Number</label>
                <!-- Read-only input field -->
                <?= Html::textInput('idNumber', Html::encode($model->idNumber), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>KRA PIN</label>
                <!-- Read-only input field -->
                <?= Html::textInput('kraPin', Html::encode($model->kraPin), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
        </div>

        <div class="artist_onboard_row" >
<div class="form-group artist_onboard_col" style="margin-right: 15px; margin-left: 15px;">
    <label>Date of Birth</label>
    <!-- Display formatted date for dob in read-only field -->
    <?= Html::textInput(
        'dob',
        $model->dob ? Yii::$app->formatter->asDate($model->dob, 'php:d M Y') : '', // Formats for display
        ['class' => 'form-control', 'readonly' => true]
    ) ?>
</div>
        <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
            <label>Status</label>
            <!-- Read-only input field for status -->
            <?= Html::textInput('status', Html::encode([0 => 'Inactive', 1 => 'Active', 2 => 'Pending'][$model->status] ?? 'Unknown'), ['class' => 'form-control', 'readonly' => true]) ?>
        </div>
        </div>

        <div class="artist_onboard_row" >
         <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px; width: 485px;">
             <label>Date Created</label>
             <!-- Read-only input field for date inserted -->
             <?= Html::textInput('dateInserted', Yii::$app->formatter->asDatetime($model->dateInserted, 'php:d M Y'), ['class' => 'form-control', 'readonly' => true]) ?>
         </div>
        </div>

        <!-- Account Information Section -->
        <h3 style="margin-top: 30px;">Account Information</h3>
        <div class="artist_onboard_row" >
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>Settlement Bank</label>
                <!-- Read-only input field -->
                <?= Html::textInput('settlementBankEntityName', Html::encode($model->settlementBankEntityName), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px;">
                <label>Bank Account</label>
                <!-- Read-only input field -->
                <?= Html::textInput('settlementBankEntityAccount', Html::encode($model->settlementBankEntityAccount), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
        </div>

        <div class="artist_onboard_row" >
            <div class="form-group artist_onboard_col" style="margin-right: 15px;margin-left: 15px; width: 485px;">
                <label>Mpesa Number</label>
                <!-- Read-only input field -->
                <?= Html::textInput('settlementMpesaEntityNumber', Html::encode($model->settlementMpesaEntityNumber), ['class' => 'form-control', 'readonly' => true]) ?>
            </div>
        </div>
    </div>
    <div class="form-group">
        <?= Html::a('Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-login col-lg-4 mt-5']) ?>
    </div>
</div>

