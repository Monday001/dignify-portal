<?php

use app\models\Releases;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;
use \yii\bootstrap4\Modal;
use \yii\bootstrap4\ActiveForm;
use \yii\helpers\ArrayHelper;
?>
<div class="releases-index">

    <p style="margin-bottom: 30px">
        <?=
        Html::a('Add Album', ['create'], [
            'class' => 'btn btn-solution mb-3',
            'id' => 'btn-create-album',
            'data-toggle' => 'modal',
            'data-target' => '#your-modal',
        ])
        ?>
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
                    'label' => 'Cover Image',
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
//                     [
//                     'label' => 'Price',
//                     'attribute' => 'price',
//                     'format' => ['decimal', 2]
//                 ],
                    [
                        'label' => 'Price',
                        'value' => function ($model) {
                            return number_format($model->price, 2);
                        },
                        'format' => 'raw'
                    ],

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
                    'template' => '{content} {update} {deactivate}',
                    'buttons' => [
//                        'view' => function ($url, $model) {
//                            return Html::a('<span class="action_badge_outline action_badge_secondary_outline">View</span>', $url, [
//                                        'title' => Yii::t('app', 'View'),
//                            ]);
//                        },
                        'content' => function ($url, $model) {
                            $url = "/content/index?releaseid=" . $model->id . "&artistid=&title=" . $model->name;
                            return Html::a('<span class="action_badge_outline action_badge_secondary_outline">Content</span>', $url, [
                                'title' => Yii::t('app', 'Content'),
                                'data-pjax' => 0
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<span class="action_badge_outline action_badge_info_outline">Edit</span>', $url, [
                                        'title' => Yii::t('app', 'Edit'), 'data-pjax' => 0,
                            ]);
                        },
                        'deactivate' => function($url, Releases $model){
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

        <?php
        Modal::begin([
            'title' => 'Add Album',
            'headerOptions' => [
                'id' => 'modalHeader',
                'class' => 'modal-header-bar'
            ],
            'id' => 'modal-create-album',
            'size' => 'modal-md',
            'closeButton' => [
                'id' => 'close-button',
                'class' => 'close',
                'data-dismiss' => 'modal',
                'style' => 'display: none;'
            ],
        ]);
        ?>

<div class="modal-content-solution">
<?php
$categories = \app\models\ContentCategories::find()->where(['!=', 'parentId', 0])->orderBy('id')->asArray()->all();
$mediaTypes = app\models\MediaTypes::find()->orderBy('id')->asArray()->all();

$categoriesList = ArrayHelper::map($categories, 'id', 'name');
$mediaTypesList = ArrayHelper::map($mediaTypes, 'id', 'name');

$form = ActiveForm::begin([
            'id' => 'create-album-form',
            'action' => ['/releases/create'],
//                'method' => 'get',
            'options' => [
                'enctype' => 'multipart/form-data'
            ],
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'col-lg-5 col-form-label mr-lg-3'],
                'inputOptions' => ['class' => 'col-lg-8 form-control'],
                'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
            ],
        ]);
?>

    <div class="artist_onboard_row">
        <div class="artist_onboard_col mr-2" style="margin-left: 15px">
            <div class="artist_onboard_row mt-1">
                <div class="image-upload-modal mr-4">
                    <label for="releases-coverimagefile">
                        <div class="image-upload-label-holder">
                            <img id="preview_img_coverimage" src="/images/upload_icon.png"/>
                            <div class="image-upload-label-title">
                                Cover image
                            </div>
                        </div>
                    </label>
                    <input type="file" id="releases-coverimagefile" 
                           class="col-lg-9 form-control form-control-file" 
                           name="Releases[coverImageFile]" 
                           onchange="previewImage_CoverImage(this);" 
                           aria-invalid="false">

                </div>
            </div>
        </div>
        <div class="artist_onboard_col ml-3">
<?= $form->field($model, 'name', ['options' => ['class' => 'form-group']])->textInput(['maxlength' => true, 'class' => 'form-control form-control-modal']) ?>

<?= $form->field($model, 'price', ['options' => ['class' => 'form-group']])->textInput(['type' => 'number', 'maxlength' => true, 'class' => 'form-control form-control-modal']) ?>
        </div>
    </div>

    <div class="artist_onboard_row mt-4">
<?= $form->field($model, 'contentCategory', ['options' => ['class' => 'form-group artist_onboard_col mr-3']])->dropDownList($categoriesList, ['class' => 'form-control form-control-modal']) ?>

            <?= $form->field($model, 'mediaType', ['options' => ['class' => 'form-group artist_onboard_col ml-3']])->dropDownList($mediaTypesList, ['class' => 'form-control form-control-modal']) ?>

    </div>

    <div class="artist_onboard_row">
<?= $form->field($model, 'thankYouNote', ['options' => ['class' => 'form-group artist_onboard_col_70']])->textInput(['maxlength' => true, 'class' => 'form-control form-control-modal']) ?>

    </div>

    <div class="artist_onboard_row">
<?= $form->field($model, 'previewContentFile', ['options' => ['class' => 'form-group']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
    </div>

    <div class="artist_onboard_row mt-4">
        <?=
        Html::a('Cancel', ['#'], [
            'class' => 'btn btn-model-close col-lg-4 mr-4',
            'id' => 'btn-modal-close-create-album'
        ])
        ?>

<?= Html::submitButton('Proceed', ['class' => 'btn btn-solution col-lg-4', 'name' => 'login-button']) ?>
    </div>

        <?php ActiveForm::end(); ?>
</div>
        <?php Modal::end(); ?>
