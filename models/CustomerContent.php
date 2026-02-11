<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customerContent".
 *
 * @property int $id
 * @property int $orderId
 * @property int $customerId
 * @property int $contentId
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class CustomerContent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customerContent';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customerId', 'contentId', 'orderId', 'dateInserted'], 'required'],
            [['customerId', 'contentId', 'orderId', 'insertedBy', 'updatedBy'], 'integer'],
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
            'customerId' => 'Customer ID',
            'contentId' => 'Content ID',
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
