<?php

use yii\helpers\Html;
use \yii\bootstrap4\Modal;
use \yii\bootstrap4\ActiveForm;
use \yii\helpers\ArrayHelper;
use \app\controllers\Constants;

$this->title = 'Dashboard';
?>
<div class="site-index" style="padding-bottom: 40px">

    <div class="body-content">

        <div class="row dashboard-balances-row">
            <div class="col-lg-4 dashboard-earnings-col">
                <h3>Net Earnings</h3>
                <h2>KES <?= number_format($earnings['earnings'], 2) ?></h2>
                <div class="row mt-4">
                    <div class="col-lg-4">
                        <h4>Sales</h4>
                        <h4><?= number_format($earnings['sales'], 2) ?></h4>
                    </div>
                    <div class="col-lg-4">
                        <h4>Commissions</h4>
                        <h4><?= number_format($earnings['commissions'], 2) ?></h4>
                    </div>
                    <div class="col-lg-4">
                        <h4>Taxes</h4>
                        <h4><?= number_format($earnings['taxes'], 2) ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 dashboard-totals-col">
                <div class="row dashboard-totals-col-item">
                    <div class="dashboard-totals-col-item-total">
                        <h3>Total Uploads</h3>
                        <h4><?= number_format($content['created']) ?></h4>
                    </div>
                    <div class="dashboard-totals-col-item-total">
                        <h3>Purchased</h3>
                        <h4><?= number_format($content['purchased']) ?></h4>
                    </div>
                </div>
                <div class="row dashboard-totals-col-item mt-3">
                    <div class="dashboard-totals-col-item-total">
                        <h3>Total Views</h3>
                        <h4 style="color: #F4002F"><?= number_format($content['views']) ?></h4>
                    </div>
                    <div class="dashboard-totals-col-item-total-right">
                        <h3>Total Likes</h3>
                        <h4 style="color: #F4002F"><?= number_format($content['likes']) ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 dashboard-balances-col">
                <h3>Balance</h3>
                <h2>KES <?= number_format($account['balance'], 2) ?></h2>
                <div class="row mt-3">
                    <div class="col-lg-6">
                        <?=
                        Html::a(
                            Html::tag('h4', 'Withdraw Mpesa', ['style' => 'margin: 0; padding: 10px 0; color: black;']), // Button text in <h4>
                            ['create'],
                            [
                                'class' => 'btn btn-solution mb-3',
                                'id' => 'btn-withdraw-mpesa',
                                'data-toggle' => 'modal',
                                'data-target' => '#your-modal',
                            ]
                        )
                        ?>
                    </div>
                    <div class="col-lg-6">
                        <?=
                        Html::a(
                            Html::tag('h4', 'Withdraw Bank', ['style' => 'margin: 0; padding: 10px 0; color: black;']), // Button text in <h4>
                            ['create'],
                            [
                                'class' => 'btn btn-solution mb-3',
                                'id' => 'btn-withdraw-bank',
                                'data-toggle' => 'modal',
                                'data-target' => '#your-modal',
                                'style' => 'display: block; text-align: center;', // Optional styling for alignment
                            ]
                        )
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row dashboard-stats-row">
    <div class="col-lg-4 dashboard-stats-col">
        <h2>Top Genres</h2>
        <?php $i = 1; ?>
        <?php foreach (array_slice($topGenres, 0, 5) as $genre) { ?>
            <div class="dashboard-stats-item">
                <div class="dashboard-stats-item-bullet">
                    <?= $i++ ?>
                </div>
                <div class="dashboard-stats-item-icon">
                    <img src="/images/icon_stats.png" width="30" height="30" alt="">
                </div>
                <div class="dashboard-stats-item-title">
                    <?= $genre['name'] ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="col-lg-4 dashboard-stats-col">
        <h2>Top Songs</h2>
        <?php $i = 1; ?>
        <?php foreach (array_slice($topContent, 0, 5) as $content) { ?>
            <div class="dashboard-stats-item">
                <div class="dashboard-stats-item-bullet">
                    <?= $i++ ?>
                </div>
                <div class="dashboard-stats-item-icon">
                    <img src="/images/icon_stats.png" width="30" height="30" alt="">
                </div>
                <div class="dashboard-stats-item-title">
                    <?= $content['name'] ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="col-lg-4 dashboard-stats-col">
        <h2>Top Trends</h2>
        <?php $i = 1; ?>
        <?php foreach (array_slice($topContent, 0, 5) as $content) { ?>
            <div class="dashboard-stats-item">
                <div class="dashboard-stats-item-bullet">
                    <?= $i++ ?>
                </div>
                <div class="dashboard-stats-item-icon">
                    <img src="/images/icon_stats.png" width="30" height="30" alt="">
                </div>
                <div class="dashboard-stats-item-title">
                    <?= $content['name'] ?>
                </div>
            </div>
        <?php } ?>
    </div>

    </div>
</div>

<?php
Modal::begin([
    'title' => 'Withdraw to M-PESA',
    'headerOptions' => [
        'id' => 'modalHeader',
        'class' => 'modal-header-bar'
    ],
    'id' => 'modal-withdraw-mpesa',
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
    <div>
        <?php
        $form = ActiveForm::begin([
                    'id' => 'withdraw-mpesa-form',
                    'action' => ['/transactions/withdraw'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'col-lg-5 col-form-label mr-lg-3'],
                        'inputOptions' => ['class' => 'col-lg-8 form-control'],
                        'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                    ],
        ]);
        ?>

        <?= $form->field($transactionModel, 'artistId')->hiddenInput(['value' => Yii::$app->user->identity->artistId])->label(false); ?>
        <?= $form->field($transactionModel, 'transactionType')->hiddenInput(['value' => Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA])->label(false); ?>

        <?= $form->field($transactionModel, 'entityNumber', ['options' => ['class' => 'form-group col-lg-10', 'style' => 'margin: 0 auto']])->textInput(['value' => $artistModel->settlementMpesaEntityNumber, 'readonly'=> false, 'class' => 'form-control form-control-modal'])->label("Recipient Number") ?>

        <?= $form->field($transactionModel, 'amount', ['options' => ['class' => 'form-group col-lg-10', 'style' => 'margin: 24px auto']])->textInput(['type' => 'number', 'maxlength' => true, 'class' => 'form-control form-control-modal']) ?>

        <div class="artist_onboard_row mt-5" style="justify-content: center;margin-left: 0">
            <?=
            Html::a('Cancel', ['#'], [
                'class' => 'btn btn-model-close col-lg-4 mr-3',
                'id' => 'btn-modal-close-withdraw-mpesa'
            ])
            ?>

            <?= Html::submitButton('Proceed', ['class' => 'btn btn-solution col-lg-4 ml-3', 'name' => 'login-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php Modal::end(); ?>

<?php
Modal::begin([
    'title' => 'Withdraw to Bank',
    'headerOptions' => [
        'id' => 'modalHeader',
        'class' => 'modal-header-bar'
    ],
    'id' => 'modal-withdraw-bank',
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
    <div>
        <?php
        $bankDetails = $artistModel->settlementBankEntityName." (".$artistModel->settlementBankEntityAccount.")";

        $form = ActiveForm::begin([
                    'id' => 'withdraw-bank-form',
                    'action' => ['/transactions/withdraw'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'col-lg-5 col-form-label mr-lg-3'],
                        'inputOptions' => ['class' => 'col-lg-8 form-control'],
                        'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                    ],
        ]);
        ?>

        <?= $form->field($transactionModel, 'artistId')->hiddenInput(['value' => Yii::$app->user->identity->artistId])->label(false); ?>
        <?= $form->field($transactionModel, 'transactionType')->hiddenInput(['value' => Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK])->label(false); ?>

        <?= $form->field($transactionModel, 'entityNumber', ['options' => ['class' => 'form-group col-lg-10', 'style' => 'margin: 0 auto']])->textInput(['value' => $bankDetails, 'readonly'=> true, 'class' => 'form-control form-control-modal'])->label("Recipient Number") ?>

        <?= $form->field($transactionModel, 'amount', ['options' => ['class' => 'form-group col-lg-10', 'style' => 'margin: 24px auto']])->textInput(['type' => 'number', 'maxlength' => true, 'class' => 'form-control form-control-modal']) ?>

        <div class="artist_onboard_row mt-5" style="justify-content: center;margin-left: 0">
            <?=
            Html::a('Cancel', ['#'], [
                'class' => 'btn btn-model-close col-lg-4 mr-3',
                'id' => 'btn-modal-close-withdraw-bank'
            ])
            ?>

            <?= Html::submitButton('Proceed', ['class' => 'btn btn-solution col-lg-4 ml-3', 'name' => 'login-button']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php Modal::end(); ?>
