<?php

use app\models\Releases;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;
?>
<div class="releases-index">

    <p style="margin-bottom: 30px">
        <?= Html::a('Add Song', ['/content/create'], ['class' => 'btn btn-solution tab-content-action-button mb-3']) ?>
    </p>

    <div style="margin-top: 20px">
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
                    'attribute' => 'img',
                    'format' => 'html',
                    'label' => 'Cover',
                    'value' => function ($data) {

                        return Html::img('@web/uploads/' . $data['coverImageUrl'], ['width' => '20px']);
                    },
                ],
                 [
                 'label' => 'Tittle',
                 'value' => function ($model) {
                     return $model->name;
                 },
                 'format' => 'raw'
             ],
                    [
                    'label' => 'Type',
                    'attribute' => 'mediatype.name'
                    ],
                    [
                        'label' => 'Price',
                        'value' => function ($model) {
                            return number_format($model->price, 2);
                        },
                        'format' => 'raw'
                    ],

//                     [
//                     'label' => 'Price',
//                     'attribute' => 'price',
//                     'format' => ['decimal', 2]
//                     ],
                    [
                    'label' => 'No of Purchases',
                      'value' => function ($model) {
                          return $model->getTotalPurchases();
                      },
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
                    'template' => '{view} {update} {deactivate}',
                    'buttons' => [
//                         'content' => function ($url, $model) {
//                             $url = "/content/index?releaseid=" . $model->id . "&artistid=&title=" . $model->name;
//                             return Html::a('<span class="action_badge_outline action_badge_secondary_outline">Content</span>', $url, [
//                                 'title' => Yii::t('app', 'Content'),
//                                 'data-pjax' => 0
//                             ]);
//                         },
                       'view' => function ($url, $model) {
                           return Html::a('<span class="action_badge_outline action_badge_secondary_outline">View</span>', $url, [
                                       'title' => Yii::t('app', 'View'),
                           ]);
                       },
                        'update' => function ($url, $model) {
                            return Html::a('<span class="action_badge_outline action_badge_info_outline">Edit</span>', $url, [
                                        'title' => Yii::t('app', 'Edit'), 'data-pjax' => 0,
                            ]);
                        },
                        'deactivate' => function($url, Releases $model) {
                            $url = "/releases/togglestate?id=" . $model->id;
                            if ($model->status == Constants::STATUS_INACTIVE) {
                                $options = [
                                    'data-confirm' => 'Please confirm#Are you sure you want to activate ' . $model->name,
                                    'data-method' => 'post',
                                ];

                                return Html::a('<span class="action_badge_outline action_badge_secondary_outline">Activate</span>', $url, $options);
                            } else {
                                $options = [
                                    'data-confirm' => 'Please confirm#Are you sure you want to deactivate ' . $model->name,
                                    'data-method' => 'post',
                                ];

                                return Html::a('<span class="action_badge_outline action_badge_secondary_outline">Deactivate</span>', $url, $options);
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
</div>
