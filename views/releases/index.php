<?php

use app\models\Releases;
use \app\controllers\Constants;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\bootstrap4\Tabs;
use yii\bootstrap\ActiveForm;

$this->title = 'Releases';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="releases-index">
<?=
Tabs::widget([
    'items' => [
            [
            'label' => 'Albums',
            'content' => $this->render('index_tab1', ['model' => $model,'dataProvider' => $dataProviderAlbum, 'searchModel' => $searchModelAlbum]),
            'headerOptions' => ['class'=>'tab-content-header'],
            'active' => true
        ],
            [
            'label' => 'Songs',
            'headerOptions' => ['class'=>'tab-content-header'],
            'content' => $this->render('index_tab2', ['dataProvider' => $dataProviderSongs, 'searchModel' => $searchModelSongs]),
        ],
]]);
?>
</div>
