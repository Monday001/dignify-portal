<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "content".
 *
 * @property int $id
 * @property int $featured
 * @property int $releaseId
 * @property int $contentCategory
 * @property int $contentType
 * @property int $mediaType
 * @property string $name
 * @property string $coverImageUrl
 * @property string $contentUrl
 * @property string $previewContentUrl
 * @property string $duration
 * @property float|null $price
 * @property float|null $totalPurchases
 * @property float|null $totalCommissions
 * @property float|null $totalTaxes 
 * @property float|null $totalEarnings
 * @property int $views
 * @property int $likes
 * @property int $purchases
 * @property int $status
 * @property int|null $insertedBy
 * @property string $dateInserted
 * @property int|null $updatedBy
 * @property string $dateUpdated
 */
class Content extends \yii\db\ActiveRecord {

    public $contentFile;
    public $previewContentFile;
    public $coverImageFile;
    public $thankYouNote;
    public $acceptTerms = false;
    public $totalCount;
    public $purchaseCount;
    public $viewsCount;
    public $likesCount;
    
    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'content';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['releaseId', 'contentType', 'contentCategory', 'mediaType', 'name','price', 'dateInserted'], 'required'],
                [['releaseId', 'contentType', 'mediaType', 'insertedBy', 'updatedBy', 'views', 'likes'], 'integer'],
                [['price', 'totalPurchases', 'totalCommissions', 'totalTaxes', 'totalEarnings'], 'number'],
                [['dateInserted', 'dateUpdated'], 'safe'],
                [['name', 'coverImageUrl', 'previewContentUrl', 'thankYouNote'], 'string', 'max' => 200],
                [['duration'], 'string', 'max' => 10],
                [['contentFile', 'previewContentFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'mp4, mp3'],
                [['coverImageFile'], 'file', 'extensions' => 'png, jpg, jpeg, webp, svg, psd'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'contentType' => 'Content Type',
            'contentCategory' => 'Category',
            'mediaType' => 'Media type',
            'name' => 'Title',
            'coverImageUrl' => 'Cover Image',
            'previewContentUrl' => 'Preview Content Url',
            'ContentUrl' => 'Content Url',
            'duration' => 'Duration',
            'insertedBy' => 'Inserted By',
            'dateInserted' => 'Date Inserted',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
            'contentFile' => 'Content',
            'previewContentFile' => 'Content preview',
            'coverImageFile' => 'Cover Image',
            'thankYouNote' => 'Thank you note'
        ];
    }

    public function getRelease() {
        return $this->hasOne(Releases::className(), ['id' => 'releaseId']);
    }
    
    public function getMediatype() {
        return $this->hasOne(MediaTypes::className(), ['id' => 'mediaType']);
    }
    
    public function getContenttype() {
        return $this->hasOne(ContentTypes::className(), ['id' => 'contentType']);
    }

    public function getCategory()
    {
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

        if ($this->contentFile != null) {
            $this->contentUrl = "content_" . $this->id . '_' . $dateNow . '.' . $this->contentFile->extension;
            self::uploadContentFile($this->contentFile, $this->contentUrl);
            $this->save();
        }

        if ($this->previewContentFile != null) {
            $this->previewContentUrl = "preview_" . $this->id . '_' . $dateNow . '.' . $this->previewContentFile->extension;
            self::uploadContentFile($this->previewContentFile, $this->previewContentUrl);
            $this->save();
        }

        if ($this->coverImageFile != null) {

            // Delete old image if present
            if (!empty($this->coverImageUrl)) {
                @unlink(self::uploadPath() . $this->coverImageUrl);
            }

        Yii::info("image deleted");

            // Upload new cover image
            $this->coverImageUrl = "cover_" . $this->id . '_' . $dateNow . '.' . $this->coverImageFile->extension;
            self::uploadContentFile($this->coverImageFile, $this->coverImageUrl);
            $this->save();
        }

        return true;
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
