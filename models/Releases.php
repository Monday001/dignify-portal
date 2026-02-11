<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "releases".
 *
 * @property int $id
 * @property int $releaseType
 * @property int $artistId
 * @property int $contentCategory
 * @property int $mediaType
 * @property string $name
 * @property string $duration
 * @property float|null $price
 * @property int|null $itemsCount
 * @property string $coverImageUrl
 * @property string $previewContentUrl
 * @property string $thankYouNote
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class Releases extends \yii\db\ActiveRecord {

    public $coverImageFile;
    public $previewContentFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'releases';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['releaseType', 'artistId', 'contentCategory', 'name', 'dateInserted'], 'required'],
                [['releaseType', 'artistId', 'itemsCount', 'insertedBy', 'updatedBy'], 'integer'],
                [['price'], 'number'],
                [['dateInserted', 'dateUpdated'], 'safe'],
                [['name', 'coverImageUrl', 'previewContentUrl', 'thankYouNote'], 'string', 'max' => 200],
                [['duration'], 'string', 'max' => 10],
                [['previewContentFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'mp4, mp3'],
                [['coverImageFile'], 'file', 'extensions' => 'png, jpg, jpeg, webp, svg, psd'],
                [['mediaType'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'releaseType' => 'Type',
            'artistId' => 'Artist',
            'name' => 'Title',
            'duration' => 'Duration',
            'price' => 'Price',
            'itemsCount' => 'Items Count',
            'coverImageUrl' => 'Cover Image Url',
            'previewContentUrl' => 'Preview Content Url',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
            'previewContentFile' => 'Content preview',
            'coverImageFile' => 'Cover image',
            'contentCategory' => 'Category',
            'mediaType' => 'Type',
            'thankYouNote' => 'Thank you note',
        ];
    }

    public function getContents() {
        return $this->hasMany(Content::className(), ['releaseId' => 'id']);
    }

    public function getTotalPurchases() {
        return $this->getContents()->sum('totalPurchases');
    }

    public function getArtist() {
        return $this->hasOne(Artists::className(), ['id' => 'artistId']);
    }

    public function getMediatype() {
        return $this->hasOne(MediaTypes::className(), ['id' => 'mediaType']);
    }

    public function getContenttype() {
        return $this->hasOne(ContentTypes::className(), ['id' => 'contentType']);
    }

    public function getCategory() {
        return $this->hasOne(ContentCategories::className(), ['id' => 'contentCategory']);
    }

    public function uploadImage()
    {
        if ($this->validate()) {
            if ($this->coverImageFile) {
                $filePath = 'uploads/' . $this->coverImageFile->baseName . '.' . $this->coverImageFile->extension;
                $this->coverImageFile->saveAs($filePath);
                $this->coverImageUrl = $filePath; // Save the file path in the database
                return true;
            }
        }
        return false;
    }

    public function uploadContent() {
        $dateNow = date("YmdHis");

        // If the model is new, save it first to generate the ID
        if ($this->isNewRecord) {
            $this->save(false); // Skip validation because it's already done
        }

        if ($this->previewContentFile != null) {
            $this->previewContentUrl = "album_preview_" . $this->id . '_' . $dateNow . '.' . $this->previewContentFile->extension;
            self::uploadContentFile($this->previewContentFile, $this->previewContentUrl);
            $this->save();
        }

        if ($this->coverImageFile != null) {

            // Delete old image if present
            if (!empty($this->coverImageUrl)) {
                @unlink(self::uploadPath() . $this->coverImageUrl);
            }

            // Upload new cover image
            $this->coverImageUrl = "album_cover_" . $this->id . '_' . $dateNow . '.' . $this->coverImageFile->extension;
            self::uploadContentFile($this->coverImageFile, $this->coverImageUrl);
            $this->save();
        }

        return true;
    }

   public function beforeSave($insert)
   {
       if (parent::beforeSave($insert)) {

           $dateNow = date("YmdHis");

           // Check if a new preview content file is uploaded
           if ($this->previewContentFile) {
               $this->previewContentUrl = "album_preview_" . $this->id . '_' . $dateNow . '.' . $this->previewContentFile->extension;
               self::uploadContentFile($this->previewContentFile, $this->previewContentUrl);
           }

           // Check if a new cover image file is uploaded
           if ($this->coverImageFile) {
               // Delete old image if present
               if (!empty($this->coverImageUrl)) {
                   @unlink(self::uploadPath() . $this->coverImageUrl);
               }
               $this->coverImageUrl = "album_cover_" . $this->id . '_' . $dateNow . '.' . $this->coverImageFile->extension;
               self::uploadContentFile($this->coverImageFile, $this->coverImageUrl);
           }

           return true;
       }

       return false;
   }

    public function uploadContentFile($contentFile, $contentFilename) {
        if ($this->validate()) {
            $filePath = self::uploadPath() . $contentFilename;
            $status = $contentFile->saveAs($filePath, false);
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
