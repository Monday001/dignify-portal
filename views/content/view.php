<?php

use app\models\Content;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\widgets\DetailView;
use \yii\bootstrap4\ActiveForm;
use \yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Content $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Contents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="content-view">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'img',
                'format' => 'html',
                'label' => 'Cover Image',
                'value' => function ($data) {
                    return Html::img('@web/uploads/' . $data->coverImageUrl, ['width' => '30px']); // Adjust width if needed
                },
            ],
            'name',
            [
            'label' => 'Type',
            'attribute' => 'mediatype.name'
            ],
            'duration',
            'price',
            'totalPurchases',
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
            'dateInserted',
            'updatedBy',
            'dateUpdated',
        ],
    ]) ?>

    <p>
        <?= Html::a('Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

</div>
