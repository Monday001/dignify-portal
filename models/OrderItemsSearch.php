<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\OrderItems;
use app\controllers\Constants;

/**
 * OrderItemsSearch represents the model behind the search form of `app\models\OrderItems`.
 */
class OrderItemsSearch extends OrderItems
{
    $artistId = 'null';
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'orderId', 'releaseId', 'contentId', 'status', 'insertedBy', 'updatedBy'], 'integer'],
            [['amount'], 'number'],
            [['dateInserted', 'dateUpdated'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = OrderItems::find()
                ->leftJoin('content', 'content.id = orderItems.contentId')
                ->leftJoin('releases', 'releases.id = content.releaseId')
                ->orderBy('orderItems.id DESC');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        if (Yii::$app->user->identity->userType != Constants::USER_TYPE_ADMIN) {
            $query->andFilterWhere([
                'releases.artistId' => Yii::$app->user->identity->artistId
            ]);
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'orderId' => $this->orderId,
            'releaseId' => $this->releaseId,
            'contentId' => $this->contentId,
            'amount' => $this->amount,
            'status' => $this->status,
            'insertedBy' => $this->insertedBy,
            'dateInserted' => $this->dateInserted,
            'updatedBy' => $this->updatedBy,
            'dateUpdated' => $this->dateUpdated,
        ]);

        return $dataProvider;
    }
}
