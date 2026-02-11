<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Orders;
use app\models\OrderItems;
use app\models\Releases;
use app\models\Content;

/**
 * PurchasesSearch represents the model behind the search form for logged-in artists' purchases.
 */
class PurchasesSearch extends Orders
{
    public $customerId;
    public $content_name;
    public $release_name;
    public $amount;
    public $customer_name;
    public $dateFrom;
    public $dateTo;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'customerId', 'orderId', 'releaseId', 'contentId', 'status', 'insertedBy', 'updatedBy'], 'integer'],
            [['content_name', 'release_name', 'customer_name'], 'string'],
            [['amount'], 'number'],
            [['name','dateFrom', 'dateTo'], 'safe'], // `safe` is used for fields without specific validation rules
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // Bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        // Base query to fetch purchases
        $query = OrderItems::find()
            ->alias('oi')
            ->joinWith(['content cnt', 'content.release r', 'order o', 'order.customer c'])
            ->select([
                'cnt.name AS content_name',
                'r.name AS release_name',
                'cnt.price AS amount',
                'c.name AS customer_name',
                'oi.dateInserted',
            ]);

        // Add conditions that should always apply
        $artistId = Yii::$app->user->identity->artistId;
        if (!$artistId) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view this page.');
        }
        $query->andWhere([
            'r.artistId' => $artistId,
            'oi.status' => 1,
            'o.status' => 1,
        ]);

        // Create ActiveDataProvider
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        // Load search parameters
        $this->load($params);

        if (!$this->validate()) {
            // If validation fails, return empty results
            $query->where('0=1');
            return $dataProvider;
        }

        if (Yii::$app->user->identity->userType != Constants::USER_TYPE_ADMIN) {
            $query->andFilterWhere([
            'releases.artistId' => Yii::$app->user->identity->artistId
            ]);
        }

        // Apply filtering conditions
        $query->andFilterWhere(['like', 'cnt.name', $this->content_name])
            ->andFilterWhere(['like', 'r.name', $this->release_name])
            ->andFilterWhere(['like', 'c.name', $this->customer_name])
            ->andFilterWhere(['=', 'cnt.price', $this->amount]);

        if ($this->dateFrom != null) {
            $this->dateFrom = \app\controllers\Utils::convertToMysqlDate($this->dateFrom);
            $query->andFilterWhere(['>=', 'date(oi.dateInserted)', $this->dateFrom]);
        }

        if ($this->dateTo != null) {
            $this->dateTo = \app\controllers\Utils::convertToMysqlDate($this->dateTo);
            $query->andFilterWhere(['<=', 'date(oi.dateInserted)', $this->dateTo]);
        }

        return $dataProvider;
    }
}
