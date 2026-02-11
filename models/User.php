<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;
use app\controllers\Utils;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property int|null $artistId
 * @property int|null $userType
 * @property string $username
 * @property string $password
 * @property string|null $authKey
 * @property string|null $accessToken
 * @property int|null $loginTries
 * @property string $name
 * @property string $email
 * @property string $phonenumber
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['artistId', 'status', 'insertedBy', 'updatedBy'], 'integer'],
                [['userType', 'username', 'password', 'name', 'email', 'phonenumber', 'dateInserted'], 'required'],
                [['password', 'accessToken'], 'string'],
                [['dateInserted', 'dateUpdated'], 'safe'],
                [['username', 'authKey', 'name', 'email'], 'string', 'max' => 200],
                [['phonenumber'], 'string', 'max' => 32],
                [['email'], 'email'],
                [['email', 'phonenumber'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'artistId' => 'Artist ID',
            'username' => 'Username',
            'password' => 'Password',
            'authKey' => 'Auth Key',
            'accessToken' => 'Access Token',
            'name' => 'Name',
            'email' => 'Email',
            'phonenumber' => 'Phonenumber',
            'status' => 'Status',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id) {
        return static::findOne($id);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null) {
        return static::findOne(['accessToken' => $token]);
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username) {
        return User::findOne(['username' => $username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId() {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey() {
        return $this->authKey;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey) {
        return $this->authKey === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password) {

        $hashedPassword = $this->password;

        if (Yii::$app->getSecurity()->validatePassword($password, $hashedPassword)) {
            return true;
        } else {
            return false;
        }
    }

}