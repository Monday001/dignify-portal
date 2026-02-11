<?php

use app\models\Transactions;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;


/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Statements';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="withdraws-index" style="margin-top: 50px">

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
                    'label' => 'Date',
                    'value' => function ($model) {
                        return date('d M Y', strtotime($model->dateInserted));
                    },
                    'format' => 'raw'
                ],

               [
                   'label' => 'Amount',
                   'value' => function ($model) {
                       return number_format($model->amount, 2);
                   },
                   'format' => 'raw'
               ],

                [
                'attribute' => 'transactionType',
                'header' => 'Channel',
                'value' => function(Transactions $model) {

                    if ($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA)
                        return "Mpesa";
                    else if ($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK)
                        return "Bank";
                    else
                        return "";
                    },
                ],
                [
                'attribute' => 'entityNumber',
                'header' => 'Ref',
                'value' => function(Transactions $model) {

                    if ($model->transactionType == Constants::TRANSACTION_TYPE_PURCHASE_CONTENT) {
                        return $model->entityName != null && trim($model->entityName) !== "" ? $model->entityName . " (" . $model->entityNumber . ")" : $model->entityNumber;
                    } else if ($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
                        return $model->entityName != null && trim($model->entityName) !== "" ? $model->entityName . " (" . $model->entityNumber . ")" : $model->entityNumber;
                    } else if ($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
                        return $model->entityName != null && trim($model->entityName) !== "" ? $model->entityName . " (" . $model->accountRef . ")" : $model->entityNumber . " (" . $model->accountRef . ")";
                    } else {
                        return $model->message;
                    }
                },
                ],
                [
                'label' => 'Destination',
                'value' => 'artist.phonenumber' // Here it will look for the attribute `type` in the relation
                ],
               [
                   'label' => 'Balance',
                   'value' => function ($model) {
                       return number_format($model->artistBalance, 2);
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
                    else if ($model->status == Constants::STATUS_TRANSACTION_INITIATED)
                        return ['class' => 'column_status_secondary'];
                    else if ($model->status == Constants::STATUS_QUEUED_FOR_PROCESSING)
                        return ['class' => 'column_status_primary'];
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
                    else if ($model->status == Constants::STATUS_TRANSACTION_INITIATED)
                        return "Pending";
                    else if ($model->status == Constants::STATUS_QUEUED_FOR_PROCESSING)
                        return "Processing";
                    else
                        return "";
                },
            ]
        ],
    ]);
    ?>
    <?php Pjax::end(); ?>

</div>

