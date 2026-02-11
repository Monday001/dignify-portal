<?php

namespace app\controllers;

use Yii;
use app\models\OrderItems;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use app\models\PurchasesSearch;


class PurchasesController extends Controller
{
    /**
     * Displays the logged-in artist's purchases.
     *
     * @return string
     */
    public function actionIndex()
    {
        // Initialize the search model
        $searchModel = new PurchasesSearch();

        // Retrieve the logged-in artist's ID
        $artistId = Yii::$app->user->identity->artistId;

        if (!$artistId) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view this page.');
        }

        // Query to fetch purchases for the logged-in artist
        $query = OrderItems::find()
            ->alias('oi')
            ->joinWith(['content cnt', 'content.release r', 'order o', 'order.customer c'])
            ->where([
                'r.artistId' => $artistId, // Match logged-in artist ID
                'oi.status' => 1,
                'o.status' => 1,
            ])
            ->select([
                'cnt.name AS content_name',
                'r.name AS release_name',
                'cnt.price AS amount',
                'c.name AS customer_name',
                'oi.dateInserted',
            ]);

        // Setup data provider for pagination and sorting
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10, // Adjust page size if needed
            ],
        ]);

        // Render the index view
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}
