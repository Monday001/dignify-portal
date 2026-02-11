<?php

use app\models\User;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index" style="margin-top: 50px">

    <p>
        <?= Html::a('Add User', ['create'], ['class' => 'btn btn-solution']) ?>
    </p>


    <?php Pjax::begin(); ?>
    <?php echo $this->render('_search', ['model' => $searchModel]) ?>
    <?=
    GridView::widget([
        'dataProvider' => $ourdataprovider,
        'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
           // 'id',
            'name',
                [
                'attribute' => 'userType',
                'header' => 'Type',
                'value' => function(User $model) {

                    if ($model->userType == Constants::USER_TYPE_ARTIST)
                        return "Artist";
                    else if ($model->userType == Constants::USER_TYPE_ADMIN)
                        return "Admin";
                    else
                        return "";
                },
            ],
            'username',
            'phonenumber',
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
                'template' => '{update} {deactivate}',
                'buttons' => [
//                    'view' => function ($url, $model) {
//                        return Html::a('<span class="btn-xs btn-primary">Edit</span>', $url, [
//                                    'title' => Yii::t('app', 'Edit'),
//                        ]);
//                    },
                    'update' => function ($url, $model) {
                        return Html::a('<span class="action_badge_outline action_badge_primary_outline">Edit</span>', $url, [
                                    'title' => Yii::t('app', 'Edit'),
                        ]);
                    },
                    'deactivate' => function($url, User $model) {
                        $url = "/user/toggleuserstate?id=" . $model->id;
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

                            return Html::a('<span class="action_badge_outline action_badge_info_outline">Deactivate</span>', $url, $options);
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
