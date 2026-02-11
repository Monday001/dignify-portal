<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orderItems".
 *
 * @property int $id
 * @property int $orderId
 * @property int $releaseId
 * @property int $contentId
 * @property float|null $amount
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class OrderItems extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orderItems';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['orderId', 'releaseId', 'contentId', 'dateInserted'], 'required'],
            [['orderId', 'releaseId', 'contentId', 'insertedBy', 'updatedBy'], 'integer'],
            [['amount'], 'number'],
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
            'orderId' => 'Order ID',
            'releaseId' => 'Release ID',
            'contentId' => 'Content ID',
            'amount' => 'Amount',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
    
    public function getOrder() {
        return $this->hasOne(Orders::className(), ['id' => 'orderId']);
    }
    
    public function getContent() {
        return $this->hasOne(Content::className(), ['id' => 'contentId']);
    }
    
    public function getRelease() {
        return $this->hasOne(Releases::className(), ['id' => 'releaseId']);
    }
}
