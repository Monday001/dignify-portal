<?php

use app\models\Content;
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

$this->title = $releasesModel->name;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="content-index" style="margin-top: 50px">


    <p style="margin-bottom: 30px">
        <?=
        Html::a('Add Content', ['create'], [
            'class' => 'btn btn-solution mb-3',
            'id' => 'btn-create-content',
            'data-toggle' => 'modal',
            'data-target' => '#your-modal',
        ])
        ?>
    </p>

    <?php Pjax::begin(); ?>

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
            'name',
            [
                'label' => 'Category',
                'value' => function ($data) {
                    return $data->category->name; // assuming you have a relation to the category
                }
            ],
                [
                'label' => 'Type',
                'value' => 'mediatype.name' // Here it will look for the attribute `type` in the relation
            ],
                [
                'class' => ActionColumn::className(),
                'header' => 'Action',
                'template' => '{delete}',
                'buttons' => [
                    'delete' => function($url, Content $model) {
                        $options = [
                            'data-confirm' => 'Please confirm#Are you sure you want to delete ' . $model->name,
                            'data-method' => 'post',
                        ];

                        return Html::a('<span class="action_badge_outline action_badge_danger_outline">Delete</span>', $url, $options);
                    }
                ]
            ],
        ],
    ]);
    ?>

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

    <?= $form->field($model, 'releaseId')->hiddenInput(['value' => $model->releaseId])->label(false); ?>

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

    <div class="artist_onboard_row mt-4">
        <?= $form->field($model, 'contentCategory', ['options' => ['class' => 'form-group artist_onboard_col mr-3']])->dropDownList($categoriesList, ['class' => 'form-control form-control-modal']) ?>

        <?= $form->field($model, 'mediaType', ['options' => ['class' => 'form-group artist_onboard_col ml-3']])->dropDownList($mediaTypesList, ['class' => 'form-control form-control-modal']) ?>

    </div>

    <div class="artist_onboard_row">
        <?= $form->field($model, 'contentFile', ['options' => ['class' => 'form-group']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
    </div>

    <div class="artist_onboard_row">
        <?= $form->field($model, 'previewContentFile', ['options' => ['class' => 'form-group']])->fileInput(['class' => 'col-lg-9 form-control form-control-file']); ?>
    </div>

    <label class="col-form-label mt-4" style="margin-left: -15px">Terms of Service</label>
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


    <div class="artist_onboard_row mt-4">
        <?=
        Html::a('Cancel', ['#'], [
            'class' => 'btn btn-model-close col-lg-4 mr-4',
            'id' => 'btn-modal-close-create-content'
        ])
        ?>

        <?= Html::submitButton('Proceed', ['class' => 'btn btn-solution col-lg-4', 'name' => 'login-button']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Modal::end(); ?>