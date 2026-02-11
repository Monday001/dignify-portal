<?php

use app\models\OrderItems;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Order Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-items-index" style="margin-top: 50px">

    <?php Pjax::begin(); ?>

    <?=
    GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                 [
                 'label' => 'Tittle',
                 'value' => function ($model) {
                     return $model->name;
                 },
                 'format' => 'raw'
                 ],
                [
                'label' => 'Release',
                'value' => 'content.release.name' // Here it will look for the attribute `type` in the relation
                ],
                [
                'label' => 'Content',
                'value' => 'content.name' // Here it will look for the attribute `type` in the relation
                ],
//                 [
//                 'label' => 'Artist',
//                 'value' => 'content.release.artist.name' // Here it will look for the attribute `type` in the relation
//             ],
                [
                'label' => 'Amount',
                'attribute' => 'amount',
                'format' => ['decimal', 2]
                ],
                [
                            'attribute' => 'dateInserted',
                            'format' => 'raw', // To display custom formatted values
                            'value' => function ($model) {
                                // Assuming `created_at` is stored as a timestamp or in UTC
                                $dateTime = new \DateTime($model->dateInserted, new \DateTimeZone('UTC')); // Adjust if not in UTC
                                $dateTime->setTimezone(new \DateTimeZone('Africa/Nairobi')); // Set your desired time zone
                                return $dateTime->format('d-m-Y H:i:s T'); // Format with time zone
                            },
                ],
//                 [
//                     'attribute' => 'dateInserted',
//                     'format' => ['datetime', 'php:d M Y H:i A']
//                 ]
                ]
    ]);
    ?>
    <?php Pjax::end(); ?>

</div>
