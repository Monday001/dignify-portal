<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customerAuth".
 *
 * @property int $id
 * @property int $customerId
 * @property string|null $authCode
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class CustomerAuth extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customerAuth';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customerId', 'dateInserted'], 'required'],
            [['customerId', 'status', 'insertedBy', 'updatedBy'], 'integer'],
            [['authCode'], 'string'],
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
            'authCode' => 'Auth Code',
            'status' => 'Status',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
}
