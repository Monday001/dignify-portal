<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Transactions;
use app\controllers\Constants;

/**
 * ReleasesSearch represents the model behind the search form of `app\models\Releases`.
 */
class TransactionsSearch extends Transactions {

    public $name;
    public $dateFrom;
    public $dateTo;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id', 'artistId'], 'integer'],
                [['name','dateFrom','dateTo'], 'safe']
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
        $query = Transactions::find()
                ->leftJoin('artists', 'artists.id = transactions.artistId')
                ->leftJoin('customers', 'customers.id = transactions.customerId')
                ->leftJoin('content', 'content.id = transactions.contentId')
                ->leftJoin('banks', 'banks.id = transactions.bankId')
                ->leftJoin('transactionTypes', 'transactionTypes.id = transactions.transactionType')
                ->orderBy('transactions.id DESC');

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
                'artistId' => Yii::$app->user->identity->artistId
            ]);
        }

        $query->andFilterWhere([
            '!=', 'transactions.status', Constants::STATUS_ARCHIVED
        ]);

        $query->andFilterWhere([
                    '!=', 'transactions.status', Constants::STATUS_FAILURE
                ]);

        $query->andFilterWhere([
                            '!=', 'transactions.status', Constants::STATUS_INACTIVE
                        ]);

        $query->andFilterWhere([
            'transactions.artistId' => $this->artistId
        ]);
        
        //['between', 'date', "2014-12-31", "2015-02-31" ]
        if ($this->dateFrom != null) {
            $this->dateFrom = \app\controllers\Utils::convertToMysqlDate($this->dateFrom);
          
            $query->andFilterWhere(['>=', 'date(transactions.dateInserted)',$this->dateFrom]);
        }
        if ($this->dateTo != null) {
            $this->dateTo = \app\controllers\Utils::convertToMysqlDate($this->dateTo);
            
            $query->andFilterWhere(['<=', 'date(transactions.dateInserted)',$this->dateTo]);
        }

        $query->andFilterWhere(
                ['or',
                        ['like', 'transactions.entityNumber', $this->name],
                        ['like', 'transactions.entityName', $this->name],
                        ['like', 'transactions.accountRef', $this->name],
                        ['like', 'transactions.amount', $this->name],
                        ['like', 'transactions.status', $this->name],
                        ['like', 'artists.name', $this->name],
                        ['like', 'customers.name', $this->name],
                        ['like', 'content.name', $this->name],
                        ['like', 'banks.name', $this->name],
                        ['like', 'transactionTypes.name', $this->name]
                ]
        );

        return $dataProvider;
    }

}
