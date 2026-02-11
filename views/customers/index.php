<?php

use app\models\Customers;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Customers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customers-index" style="margin-top: 90px">

    <?php Pjax::begin(); ?>
    <?php echo $this->render('_search', ['model' => $searchModel]) ?>
    <?=
    GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'filterPosition' => '',
        'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
            'name',
            'alias',
            'username',
            'idNumber',
                [
                'attribute' => 'status',
                'header' => 'Status',
                'contentOptions' => function($model, $key, $index, $column) {

                    if ($model->status == Constants::STATUS_ACTIVE)
                        return ['class' => 'column_status_success'];
                    else if ($model->status == Constants::STATUS_INACTIVE)
                        return ['class' => 'column_status_secondary'];
                    else if ($model->status == Constants::STATUS_USER_ON_OTP)
                        return ['class' => 'column_status_primary'];
                    else if ($model->status == Constants::STATUS_USER_BLOCKED)
                        return ['class' => 'column_status_danger'];
                    else
                        return ['class' => 'column_status_info'];
                },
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
                [
                'class' => ActionColumn::className(),
                'header' => 'Action',
                'template' => '{view} {deactivate}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        $url = "/orders/index?customerid=" . $model->id;
                        return Html::a('<span class="action_badge_outline action_badge_primary_outline">Orders</span>', $url, [
                                    'title' => Yii::t('app', 'Orders'),'data-pjax' => 0,
                        ]);
                    },
                    'deactivate' => function($url, Customers $model) {
                        $url = "/customers/togglestate?id=" . $model->id;
                        if ($model->status == Constants::STATUS_INACTIVE) {
                            $options = [
                                'data-confirm' => 'Please confirm#Are you sure you want to activate ' . $model->name,
                                'data-method' => 'post',
                            ];

                            return Html::a('<span class="action_badge_outline action_badge_info_outline">Activate</span>', $url, $options);
                        } else {
                            $options = [
                                'data-confirm' => 'Please confirm#Are you sure you want to deactivate ' . $model->name,
                                'data-method' => 'post',
                            ];

                            return Html::a('<span class="action_badge_outline action_badge_danger_outline">Deactivate</span>', $url, $options);
                        }
                    }
//                    'delete' => function($url, $model) use ($var) {
//                        $options = [
//                            'data-confirm' => 'Please confirm#Are you sure you want to delete this item?',
//                            'data-method' => 'post',
//                        ];
//                        return Html::a('<span class="btn-xs btn-danger">Delete</span>', $url, $options);
//                    }
                ]
            ],
        ],
    ]);
    ?>
    <?php Pjax::end(); ?>

</div>
