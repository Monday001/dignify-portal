<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders".
 *
 * @property int $id
 * @property int $customerId
 * @property int $artistId
 * @property int $orderType
 * @property string $name
 * @property string $paymentRef
 * @property float|null $totalAmount
 * @property int|null $itemsCount
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class Orders extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customerId', 'name', 'dateInserted'], 'required'],
            [['customerId', 'artistId', 'itemsCount','orderType', 'insertedBy', 'updatedBy'], 'integer'],
            [['totalAmount'], 'number'],
            [['dateInserted', 'dateUpdated'], 'safe'],
            [['name'], 'string', 'max' => 200],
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
            'name' => 'Name',
            'totalAmount' => 'Total Amount',
            'itemsCount' => 'Items Count',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
    
    public function getCustomer() {
        return $this->hasOne(Customers::className(), ['id' => 'customerId']);
    }
}
