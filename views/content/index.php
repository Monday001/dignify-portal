<?php

use app\models\Content;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use \yii\bootstrap4\Modal;
use \yii\bootstrap4\ActiveForm;
use \yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Content';
if ($subTitle != null):
    $this->title = $subTitle . ' Content';
else:
    $this->title = 'Content';
endif;
$this->params['breadcrumbs'][] = $this->title;
$fileExtension = pathinfo($ContentUrl, PATHINFO_EXTENSION);
$this->registerCssFile(Yii::getAlias('@web/css/mediaelementplayer.css'));
$this->registerJsFile(Yii::getAlias('@web/js/mediaelement.js'), [
    'depends' => [\yii\web\JqueryAsset::class],
    'position' => \yii\web\View::POS_END // Ensure it loads at the end of the body
]);
?>
<div class="content-index" style="margin-top: 50px">
    <?php Pjax::begin(); ?>

    <?php if ($subTitle != null): // Only show the button when $subTitle is not null ?>
    <p style="margin-bottom: 30px">
        <?=
        Html::a('Add Content', '#', [
            'class' => 'btn btn-solution mb-3',
            'id' => 'btn-create-content',
            'data-toggle' => 'modal',
            'data-target' => '#modal-create-content',
            'data-release-id' => $model->releaseId
        ])
        ?>
    </p>
    <?php endif; ?>

    <?php echo $this->render('_search', ['model' => $searchModel]) ?>

    <?php if (Yii::$app->user->identity->userType == Constants::USER_TYPE_ADMIN): ?>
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
                    'attribute' => 'name',
                    ],
                    [
                    'label' => 'Type',
                    'attribute' => 'mediatype.name'
                    ],
                    [
                        'value' => function ($model) {
                            return number_format($model->price, 2);
                        },
                        'format' => 'raw',
                    ],
                        [
                        'label' => 'No of Purchases',
                        'attribute' => 'purchases',

                    ],
                    [
                    'label' => 'Earnings',
                    'attribute' => 'totalEarnings',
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
                    'template' => '{deactivate}',
                    'buttons' => [
                        'deactivate' => function($url, Content $model) {
                            $url = "/content/togglestate?id=" . $model->id;
                            if ($model->status == Constants::STATUS_INACTIVE) {
                                $options = [
                                    'data-confirm' => 'Please confirm#Are you sure you want to activate ' . $model->name,
                                    'data-method' => 'post',
                                ];

                                return Html::a('<span class="action_badge_outline action_badge_primary_outline">Activate</span>', $url, $options);
                            } else {
                                $options = [
                                    'data-confirm' => 'Please confirm#Are you sure you want to deactivate ' . $model->name,
                                    'data-method' => 'post',
                                ];

                                return Html::a('<span class="action_badge_outline action_badge_primary_outline">Deactivate</span>', $url, $options);
                            }
                        }
                    ]
                ],
            ],
        ]);
        ?>
    <?php else: ?>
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
                    'format' => 'raw',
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
                   [
                       'label' => 'No of Purchases',
                       'value' => function ($model) {
                           return $model->totalPurchases;
                       },
                       'format' => 'raw'
                   ],
                   [
                       'label' => 'Earnings',
                       'value' => function ($model) {
                           return number_format($model->totalEarnings, 2);
                       },
                       'format' => 'raw'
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
                       'view' => function ($url, $model) {
                           return Html::a('<span class="action_badge_outline action_badge_info_outline">View</span>', $url, [
                                       'title' => Yii::t('app', 'View'),
                           ]);
                       },
                        'update' => function ($url, $model) {
                            return Html::a('<span class="action_badge_outline action_badge_info_outline">Edit</span>', $url, [
                                        'title' => Yii::t('app', 'Edit'), 'data-pjax' => 0,
                            ]);
                        },
                        'deactivate' => function($url, Content $model){
                            $url = "/content/togglestate?id=" . $model->id;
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
                    ]
                ],
            ],
        ]);
        ?>
    <?php endif; ?>

    <?php Pjax::end(); ?>
</div>

<?php
Modal::begin([
    'title' => 'Add Content',
    'headerOptions' => [
        'id' => 'modalHeader',
        'class' => 'modal-header-bar'
    ],
    'id' => 'modal-create-content',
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
                'id' => 'create-content-form',
                'action' => ['/content/post-release-content'],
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

    <?= $form->field($model, 'releaseId')->hiddenInput(['id' => 'releaseId'])->label(false); ?>

    <div class="artist_onboard_row">
        <div class="artist_onboard_col mr-2" style="margin-left: 15px">
            <div class="artist_onboard_row mt-1">
                <div class="image-upload-modal mr-4">
                    <label for="content-coverimagefile">
                        <div class="image-upload-label-holder">
                            <img id="preview_img_coverimage" src="/images/upload_icon.png"/>
                            <div class="image-upload-label-title">
                                Cover image
                            </div>
                        </div>
                    </label>
                    <input type="file" id="content-coverimagefile"
                           class="col-lg-9 form-control form-control-file"
                           name="Content[coverImageFile]"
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

    <div class="artist_onboard_row mt-3">
        <?= $form->field($model, 'contentCategory', ['options' => ['class' => 'form-group artist_onboard_col mr-3']])->dropDownList($categoriesList, ['class' => 'form-control form-control-modal']) ?>

        <?= $form->field($model, 'mediaType', ['options' => ['class' => 'form-group artist_onboard_col ml-3']])->dropDownList($mediaTypesList, ['class' => 'form-control form-control-modal']) ?>
    </div>

    <div class="artist_onboard_row">
        <?= $form->field($model, 'contentFile', ['options' => ['class' => 'form-group']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
    </div>

    <div class="artist_onboard_row">
        <?= $form->field($model, 'previewContentFile', ['options' => ['class' => 'form-group']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
    </div>

    <label class="col-form-label mt-2" style="margin-left: -15px">Terms of Service</label>
    <div class="terms_indemnify_holder_row mt-1" style="width: 95%">
        <ol style="padding: 10px 10px 0 30px">
            <li>I indemnify Solution from any claim, damages, or piracy claim.</li>
            <li>Where I’ve used content or IP from another artist, I have sorted out with that artist. </li>
            <li>I indemnify Solution from any claim, damages, or piracy claim.</li>
        </ol>
    </div>

    <!-- Adding the accept terms checkbox -->
    <div class="artist_onboard_row mt-3">
        <div class="form-check">
            <?= $form->field($model, 'acceptTerms', [
                'template' => "{input} {label}\n{error}",
                'options' => ['class' => 'form-group']
            ])->checkbox([
                'class' => 'form-check-input',
                'label' => 'I accept the <a href="https://tendepay.com/privacy_policy" target="_blank">Terms of Service</a>',
                'uncheck' => 0
            ], false) ?>
        </div>
    </div>


    <div class="artist_onboard_row mt-3">
        <?=
        Html::a('Cancel', ['#'], [
            'class' => 'btn btn-model-close col-lg-4 mr-4',
            'id' => 'btn-modal-close-create-content'
        ])
        ?>

        <?= Html::submitButton('Save', ['class' => 'btn btn-solution col-lg-4', 'name' => 'login-button']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Modal::end(); ?>
