<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "artists".
 *
 * @property int $id
 * @property string $name
 * @property string $alias
 * @property string $email
 * @property int|null $idType
 * @property string $idNumber
 * @property string $kraPin
 * @property string $phonenumber
 * @property string|null $dob
 * @property string|null $gender
 * @property string|null $settlementMpesaEntityNumber
 * @property int|null $settlementBankEntityId
 * @property string|null $settlementBankEntityNumber
 * @property string|null $settlementBankEntityName
 * @property string|null $settlementBankEntityAccount
 * @property string|null $idBackImageUrl
 * @property string|null $idFrontImageUrl
 * @property string|null $profileImageUrl
 * @property int|null $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class Artists extends \yii\db\ActiveRecord {
    public $profileImageFile;
    public $idFrontImageFile;
    public $idBackImageFile;
    
    public $acceptTerms = false;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'artists';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'alias', 'email', 'idNumber', 'kraPin', 'phonenumber', 'dateInserted'], 'required'],
            [['idType', 'settlementBankEntityId', 'status', 'insertedBy', 'updatedBy'], 'integer'],
            [['dateInserted', 'dateUpdated'], 'safe'],
            [['name', 'alias', 'email', 'dob', 'profileImageUrl', 'idBackImageUrl', 'idFrontImageUrl'], 'string', 'max' => 200],
            [['idNumber', 'kraPin', 'phonenumber'], 'string', 'max' => 32],
            [['gender'], 'string', 'max' => 10],
            [['settlementMpesaEntityNumber', 'settlementBankEntityNumber', 'settlementBankEntityAccount'], 'integer'],
            [['settlementBankEntityName'], 'string', 'max' => 200],
            [['profileImageFile', 'idFrontImageFile', 'idBackImageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp, svg, psd'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'alias' => 'Alias',
            'email' => 'Email',
            'idType' => 'Id Type',
            'idNumber' => 'Id Number',
            'kraPin' => 'Kra Pin',
            'phonenumber' => 'Phonenumber',
            'dob' => 'Dob',
            'gender' => 'Gender',
            'settlementMpesaEntityNumber' => 'Settlement Mpesa Number',
            'settlementBankEntityId' => 'Settlement Bank',
            'settlementBankEntityNumber' => 'Bank Code',
            'settlementBankEntityAccount' => 'Bank Account',
            'idBackImageUrl' => 'Id Back Image Url',
            'idFrontImageUrl' => 'Id Front Image Url',
            'profileImageUrl' => 'Profile Image Url',
            'status' => 'Status',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
            'profileImageFile' => 'Selfie',
            'idFrontImageFile' => 'ID Front',
            'idBackImageFile' => 'ID Back',
            'acceptTerms' => 'Terms of Service',
        ];
    }

    public function getBalance() {
        return $this->hasOne(ArtistBalances::className(), ['artistId' => 'id']);
    }

    public function uploadPhotos() {
        $dateNow = date("YmdHis");
        if ($this->profileImageFile != null) {
            $this->profileImageUrl = $this->id . '_' . $dateNow . '_profile' . '.' . $this->profileImageFile->extension;
            self::uploadPhoto($this->profileImageFile, $this->profileImageUrl);
            $this->save();
        }

        if ($this->idFrontImageFile != null) {
            $this->idFrontImageUrl = $this->id . '_' . $dateNow . '_idf' . '.' . $this->idFrontImageFile->extension;
            self::uploadPhoto($this->idFrontImageFile, $this->idFrontImageUrl);
            $this->save();
        }

        if ($this->idBackImageFile != null) {
            $this->idBackImageUrl = $this->id . '_' . $dateNow . '_idb' . '.' . $this->idBackImageFile->extension;
            self::uploadPhoto($this->idBackImageFile, $this->idBackImageUrl);
            $this->save();
        }

        return true;
    }

    public function uploadPhoto($imageFile, $imageFilename) {
        if ($this->validate()) {
            $filePath = self::uploadPath() . $imageFilename;
            $status = $imageFile->saveAs($filePath, false);
            return $status;
        } else {
            var_dump($this->errors);
            die;
            return false;
        }
    }

    public function uploadPath() {
        return 'uploads/'; //Url::to('@web/uploads/');//'/Users/abelmasai/ssm/ssm_apps/solutionke/portal/basic/uploads/'
    }
}