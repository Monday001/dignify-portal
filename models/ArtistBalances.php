<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "artistBalances".
 *
 * @property int $id
 * @property int $artistId
 * @property float|null $balance
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class ArtistBalances extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'artistBalances';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['artistId', 'dateInserted'], 'required'],
                [['artistId', 'status', 'insertedBy', 'updatedBy'], 'integer'],
                [['balance'], 'number'],
                [['dateInserted', 'dateUpdated'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'artistId' => 'Artist ID',
            'balance' => 'Balance',
            'status' => 'Status',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
    
    public function getArtist() {
        return $this->hasOne(Artists::className(), ['id' => 'artistId']);
    }
}
