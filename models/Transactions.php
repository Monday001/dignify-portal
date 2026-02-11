<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "transactions".
 *
 * @property int $id
 * @property int $artistId
 * @property int $relatedTransactionId
 * @property int $customerId
 * @property int $transactionType
 * @property int $orderId
 * @property int $contentId
 * @property int $bankId
 * @property string $entityNumber
 * @property int $entityName
 * @property string $accountRef
 * @property float|null $amount
 * @property float|null $charge
 * @property float|null $artistBalance
 * @property string $message
 * @property string $authCode
 * @property int $status
 * @property string $statusMessage
 * @property string $paymentRef
 * @property string $paymentDate
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class Transactions extends \yii\db\ActiveRecord {

    public $enteredAuthCode;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'transactions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['transactionType'], 'required'],
                [['artistId', 'relatedTransactionId', 'transactionType', 'status', 'insertedBy', 'updatedBy', 'transactionType'], 'integer'],
                [['amount','charge'], 'number'],
                [['dateInserted', 'dateUpdated'], 'safe'],
                [['accountRef'], 'string', 'max' => 60],
                [['statusMessage', 'message', 'paymentRef', 'paymentDate'], 'string', 'max' => 200],
                [['enteredAuthCode'], 'string', 'max' => 60],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'artistId' => 'Artist ID',
            'transactionType' => 'Widthdraw Type',
            'entityNumber' => 'Payment Entity',
            'accountRef' => 'Account Ref',
            'amount' => 'Amount',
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
    
    public function getOrder() {
        return $this->hasOne(Orders::className(), ['id' => 'orderId']);
    }

    public function getCustomer() {
        return $this->hasOne(Customers::className(), ['id' => 'customerId']);
    }

    public function getBank() {
        return $this->hasOne(Banks::className(), ['id' => 'bankId']);
    }

    public function getType() {
        return $this->hasOne(TransactionTypes::className(), ['id' => 'transactionType']);
    }

}
