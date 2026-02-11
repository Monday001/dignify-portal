<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Content;
use app\controllers\Constants;

/**
 * ReleasesSearch represents the model behind the search form of `app\models\Releases`.
 */
class ContentSearch extends Content {

    public $artistId;
    public $dateFrom;
    public $dateTo;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['id', 'artistId', 'releaseId'], 'integer'],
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
        $query = Content::find()
                ->leftJoin('releases', 'releases.id = content.releaseId')
                ->leftJoin('artists', 'artists.id = releases.artistId')
                ->orderBy('content.id DESC');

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

        $query->andFilterWhere([
            '!=', 'content.status', Constants::STATUS_ARCHIVED
        ]);
        $query->andFilterWhere([
            '!=', 'content.contentType', Constants::CONTENT_TYPE_ALBUM_COVER_HOLDER
        ]);

        if ($this->artistId != null) {
            $query->andFilterWhere([
                'releases.artistId' => $this->artistId
            ]);
        }

        if ($this->releaseId != null) {
            $query->andFilterWhere([
                'releaseId' => $this->releaseId
            ]);
        }
        
        //['between', 'date', "2014-12-31", "2015-02-31" ]
        if ($this->dateFrom != null) {
            $this->dateFrom = \app\controllers\Utils::convertToMysqlDate($this->dateFrom);
          
            $query->andFilterWhere(['>=', 'date(content.dateInserted)',$this->dateFrom]);
        }
        if ($this->dateTo != null) {
            $this->dateTo = \app\controllers\Utils::convertToMysqlDate($this->dateTo);
            
            $query->andFilterWhere(['<=', 'date(content.dateInserted)',$this->dateTo]);
        }

        $query->andFilterWhere(
                ['or',
                        ['like', 'content.name', $this->name],
                        ['like', 'releases.name', $this->name],
                        ['like', 'artists.name', $this->name]
                ]
        );

        return $dataProvider;
    }

}
