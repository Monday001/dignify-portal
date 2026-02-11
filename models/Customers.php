<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "customers".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $name
 * @property string $alias
 * @property int|null $idType
 * @property string|null $idNumber
 * @property string|null $kraPin
 * @property string|null $dob
 * @property string|null $gender
 * @property string|null $photoUrl
 * @property string|null $fcmToken
 * @property int|null $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class Customers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'password', 'name', 'alias', 'dateInserted'], 'required'],
            [['password','fcmToken'], 'string'],
            [['idType', 'status', 'insertedBy', 'updatedBy'], 'integer'],
            [['dateInserted', 'dateUpdated'], 'safe'],
            [['username', 'name', 'alias', 'photoUrl'], 'string', 'max' => 200],
            [['dob', 'gender'], 'string', 'max' => 32],
            // KRA PIN validation: starts with P/G, 8 digits, optional suffix
            ['kraPin', 'match', 'pattern' => '/^[A]\d{8}(\/\d{4})?$/', 'message' => 'Invalid KRA PIN format.'],

            // ID Number validation: exactly 8 digits
            ['idNumber', 'match', 'pattern' => '/^\d{8}$/', 'message' => 'ID Number must be exactly 8 digits.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'password' => 'Password',
            'name' => 'Name',
            'alias' => 'Alias',
            'idType' => 'Id Type',
            'idNumber' => 'Id Number',
            'kraPin' => 'Kra Pin',
            'dob' => 'Dob',
            'gender' => 'Gender',
            'status' => 'Status',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }
}
