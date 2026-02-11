<?php

use app\models\Artists;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Artists';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="artists-index" style="margin-top: 50px">

    <?php Pjax::begin(); ?>
    <?php echo $this->render('_search', ['model' => $searchModel]) ?>
    <?=
    GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
            'name',
            'alias',
            'phonenumber',
                [
                'label' => 'Balance',
                'attribute' => 'balance.balance',
                'format' => ['decimal', 2]
            ],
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
                'template' => '{releases} {content} {withdraws} {view} {update} {deactivate}',
                'buttons' => [
                    'releases' => function ($url, $model) {
                        $url = "/releases/index?artistid=" . $model->id;
                        return Html::a('<span class="action_badge_outline action_badge_danger_outline">Releases</span>', $url, [
                                    'title' => Yii::t('app', 'Releases'), 'data-pjax' => 0,
                        ]);
                    },
                    'content' => function ($url, $model) {
                        $url = "/content/index?artistid=" . $model->id . "&title=" . $model->name;
                        return Html::a('<span class="action_badge_outline action_badge_primary_outline">Content</span>', $url, [
                                    'title' => Yii::t('app', 'Content'), 'data-pjax' => 0,
                        ]);
                    },
                    'withdraws' => function ($url, $model) {
                        $url = "/withdraws/index?artistid=" . $model->id;
                        return Html::a('<span class="action_badge_outline action_badge_info_outline">Statement</span>', $url, [
                                    'title' => Yii::t('app', 'Statement'), 'data-pjax' => 0,
                        ]);
                    },
                    'view' => function ($url, $model) {
                        return Html::a('<span class="action_badge_outline action_badge_warning_outline">View</span>', $url, [
                                    'title' => Yii::t('app', 'View'), 'data-pjax' => 0,
                        ]);
                    },
                    'update' => function ($url, $model) {
                        return Html::a('<span class="action_badge_outline action_badge_secondary_outline">Edit</span>', $url, [
                                    'title' => Yii::t('app', 'Edit'),
                        ]);
                    },
                    'deactivate' => function($url, Artists $model){
                        $url = "/artists/togglestate?id=" . $model->id;
                        if ($model->status == Constants::STATUS_INACTIVE) {
                            $options = [
                                'data-confirm' => 'Please confirm#Are you sure you want to activate ' . $model->name,
                                'data-method' => 'post',
                            ];

                            return Html::a('<span class="action_badge_outline action_badge_success_outline">Activate</span>', $url, $options);
                        } else {
                            $options = [
                                'data-confirm' => 'Please confirm#Are you sure you want to deactivate ' . $model->name,
                                'data-method' => 'post',
                            ];

                            return Html::a('<span class="action_badge_outline action_badge_success_outline">Deactivate</span>', $url, $options);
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
