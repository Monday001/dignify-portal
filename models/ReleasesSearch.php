<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Releases;
use app\controllers\Constants;

/**
 * ReleasesSearch represents the model behind the search form of `app\models\Releases`.
 */
class ReleasesSearch extends Releases {
    public $dateFrom;
    public $dateTo;
    
    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id', 'releaseType', 'artistId', 'itemsCount', 'status', 'insertedBy', 'updatedBy'], 'integer'],
                [['name','dateFrom','dateTo'], 'safe'],
                [['price'], 'number'],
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
        $query = Releases::find()
                ->leftJoin('artists', 'artists.id = releases.artistId')
                ->orderBy('releases.id DESC');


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
            '!=', 'releases.status', Constants::STATUS_ARCHIVED
        ]);
        $query->andFilterWhere([
            'releases.releaseType' => $this->releaseType
        ]);

        //echo  $this->artistId; die;
        // grid filtering conditions
        $query->andFilterWhere([
            'artistId' => $this->artistId
        ]);

        //['between', 'date', "2014-12-31", "2015-02-31" ]
        if ($this->dateFrom != null) {
            $this->dateFrom = \app\controllers\Utils::convertToMysqlDate($this->dateFrom);
          
            $query->andFilterWhere(['>=', 'date(releases.dateInserted)',$this->dateFrom]);
        }
        if ($this->dateTo != null) {
            $this->dateTo = \app\controllers\Utils::convertToMysqlDate($this->dateTo);
            
            $query->andFilterWhere(['<=', 'date(releases.dateInserted)',$this->dateTo]);
        }
        
        $query->andFilterWhere(
                ['or',
                        ['like', 'releases.name', $this->name],
                        ['like', 'artists.name', $this->name]
                ]
        );

        return $dataProvider;
    }
}
