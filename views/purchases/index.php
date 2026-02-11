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
$this->title = 'Purchases';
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
            'label' => 'Content',
            'value' => 'content.name' // Here it will look for the attribute `type` in the relation
            ],
            [
            'label' => 'Album',
            'value' => 'release.name' // Here it will look for the attribute `type` in the relation
            ],
            [
                'label' => 'Customer',
                'value' => 'customer.name' // Here it will look for the attribute `type` in the relation
            ],


            [
            'label' => 'Price',
            'value' => function ($model) {
            return number_format($model->price, 2);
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
