<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use \app\controllers\Constants;

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Artists', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="artists-view">
    <div class="row mb-5">
        <div class="col-3">
            <?= Html::img('@web/uploads/' . $model->profileImageUrl, ['alt' => 'logo', 'height' => '160']); ?>
        </div>
        <div class="col-3">
            <?= Html::img('@web/uploads/' . $model->idFrontImageUrl, ['alt' => 'logo', 'height' => '160']); ?>
        </div>
        <div class="col-3">
            <?= Html::img('@web/uploads/' . $model->idBackImageUrl, ['alt' => 'logo', 'height' => '160']); ?>
        </div>
    </div>

    <?=
    DetailView::widget([
        'model' => $model,
        'attributes' => [
            'name',
            'alias',
            'email:email',
                [
                'attribute' => 'idType',
                'header' => 'ID Type',
                'value' => function($model) {

                    if ($model->status == Constants::ID_TYPE_NATIONAL_ID)
                        return "National ID";
                    else if ($model->status == Constants::STATUS_INACTIVE)
                        return "Passport";
                    else
                        return "";
                },
            ],
            'idNumber',
            'kraPin',
            'phonenumber',
            'dob',
            'gender',
                [
                'attribute' => 'status',
                'header' => 'Status',
                'value' => function($model) {

                    if ($model->status == Constants::STATUS_ACTIVE)
                        return "Active";
                    else if ($model->status == Constants::STATUS_INACTIVE)
                        return "Inactive";
                    else if ($model->status == Constants::STATUS_USER_ON_OTP)
                        return "OTP";
                    else if ($model->status == Constants::STATUS_USER_BLOCKED)
                        return "Blocked";
                    else
                        return "";
                },
            ],
            'insertedBy',
                [
                'label' => 'Date',
                'attribute' => 'dateInserted',
                'format' => ['datetime', 'php:d M Y H:i A']
            ],
            'updatedBy',
                [
                'label' => 'Date',
                'attribute' => 'dateUpdated',
                'format' => ['datetime', 'php:d M Y H:i A']
            ],
        ],
    ])
    ?>

</div>
