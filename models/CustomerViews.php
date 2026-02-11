<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customerViews".
 *
 * @property int $id
 * @property int $customerId
 * @property int $contentId
 * @property int $views
 * @property int|null $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class CustomerViews extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customerViews';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customerId', 'contentId', 'dateInserted'], 'required'],
            [['customerId', 'contentId', 'views', 'status', 'insertedBy', 'updatedBy'], 'integer'],
            [['dateInserted', 'dateUpdated'], 'safe'],
            [['contentId', 'customerId'], 'unique', 'targetAttribute' => ['contentId', 'customerId']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'customerId' => 'Customer ID',
            'contentId' => 'Content ID',
            'status' => 'Status',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
    
    public function getCustomer() {
        return $this->hasOne(Customers::className(), ['id' => 'customerId']);
    }
    
    public function getContent() {
        return $this->hasOne(Content::className(), ['id' => 'contentId']);
    }
}
