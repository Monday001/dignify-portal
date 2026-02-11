<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Releases;
use app\controllers\Constants;

/**
 * ReleasesSearch represents the model behind the search form of `app\models\Releases`.
 */
class OrdersSearch extends Orders {

    public $dateFrom;
    public $dateTo;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id', 'customerId'], 'integer'],
                [['name', 'dateFrom', 'dateTo'], 'safe']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios() {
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
    public function search($params) {
        $query = Orders::find()
                ->leftJoin('customers', 'customers.id = orders.customerId')
                ->orderBy('orders.id DESC');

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

        $query->andFilterWhere([
            '!=', 'orders.status', Constants::STATUS_ARCHIVED
        ]);

        $query->andFilterWhere([
            'orders.customerId' => $this->customerId
        ]);

        //['between', 'date', "2014-12-31", "2015-02-31" ]
        if ($this->dateFrom != null) {
            $this->dateFrom = \app\controllers\Utils::convertToMysqlDate($this->dateFrom);
          
            $query->andFilterWhere(['>=', 'date(orders.dateInserted)',$this->dateFrom]);
        }
        if ($this->dateTo != null) {
            $this->dateTo = \app\controllers\Utils::convertToMysqlDate($this->dateTo);
            
            $query->andFilterWhere(['<=', 'date(orders.dateInserted)',$this->dateTo]);
        }

        $query->andFilterWhere(
                ['or',
                        ['like', 'orders.name', $this->name],
                        ['like', 'customers.name', $this->name]
                ]
        );

        return $dataProvider;
    }

}
