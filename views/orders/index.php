<?php

use app\models\Orders;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Orders';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="orders-index" style="margin-top: 50px">

    <?php Pjax::begin(); ?>
    <?php echo $this->render('_search', ['model' => $searchModel]) ?>
    <?=
    GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'filterPosition' => '',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
            'label' => 'Customer',
            'value' => 'customer.name' // Here it will look for the attribute `type` in the relation
            ],
            [
            'label' => 'Items Count',
            'value' => function ($model) {
                return $model->itemsCount;
            },
            'format' => 'raw'
            ],

            [
            'label' => 'Total Amount',
            'value' => function ($model) {
            return number_format($model->totalAmount, 2);
            },
            'format' => 'raw'
            ],
           [
           'label' => 'Date',
           'value' => function ($model) {
               return date('d M Y', strtotime($model->dateInserted));
           },
           'format' => 'raw'
           ],
            [
            'attribute' => 'status',
            'header' => 'Status',
            'contentOptions' => function($model, $key, $index, $column) {

                if ($model->status == Constants::STATUS_ORDER_SUCCESS)
                    return ['class' => 'column_status_success'];
                else if ($model->status == Constants::STATUS_ORDER_NEW)
                    return ['class' => 'column_status_secondary'];
                else if ($model->status == Constants::STATUS_ORDER_PENDING)
                    return ['class' => 'column_status_primary'];
                else if ($model->status == Constants::STATUS_ORDER_FAILED)
                    return ['class' => 'column_status_danger'];
                else
                    return ['class' => 'column_status_info'];
            },
            'value' => function($model) {

                if ($model->status == Constants::STATUS_ORDER_SUCCESS)
                    return "Success";
                else if ($model->status == Constants::STATUS_ORDER_NEW)
                    return "New";
                else if ($model->status == Constants::STATUS_ORDER_PENDING)
                    return "Pending";
                else if ($model->status == Constants::STATUS_ORDER_FAILED)
                    return "Failed";
                else
                    return "";
            },
            ],
            [
            'class' => ActionColumn::className(),
            'header' => 'Action',
            'template' => '{view}',
            'buttons' => [
                'view' => function ($url, $model) {
                    $url = "/order-items/index?orderid=" . $model->id;
                    return Html::a('<span class="action_badge_outline action_badge_danger_outline">View</span>', $url, [
                                'title' => Yii::t('app', 'Releases'), 'data-pjax' => 0,
                    ]);
                },
            ]
            ],
        ],
    ]);
    ?>
    <?php Pjax::end(); ?>

</div>
