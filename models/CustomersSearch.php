<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Customers;
use app\controllers\Constants;

/**
 * ReleasesSearch represents the model behind the search form of `app\models\Releases`.
 */
class CustomersSearch extends Customers {

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id'], 'integer'],
                [['name'], 'safe']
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
        $query = Customers::find();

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
            '!=', 'status', Constants::STATUS_ARCHIVED
        ]);

        $query->andFilterWhere(
                ['or',
                        ['like', 'name', $this->name],
                        ['like', 'alias', $this->name],
                        ['like', 'username', $this->name]
                ]
        );

        return $dataProvider;
    }
}
