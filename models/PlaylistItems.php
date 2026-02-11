<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "playlistItems".
 *
 * @property int $id
 * @property int $playlistId
 * @property int $contentId
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class PlaylistItems extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'playlistItems';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['playlistId', 'contentId', 'dateInserted'], 'required'],
            [['playlistId', 'contentId', 'insertedBy', 'updatedBy'], 'integer'],
            [['dateInserted', 'dateUpdated'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'playlistId' => 'Playlist ID',
            'contentId' => 'Content ID',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
    
    public function getPlaylist() {
        return $this->hasOne(Playlists::className(), ['id' => 'playlistId']);
    }
}
