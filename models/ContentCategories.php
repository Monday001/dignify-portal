<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contentCategories".
 *
 * @property int $id
 * @property int|null $parentId
 * @property string $name
 * @property int $status
 * @property string|null $contentCategoriesImageUrl
 */
class ContentCategories extends \yii\db\ActiveRecord
{
    public $contentCategoriesImageFile; // File attribute

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contentCategories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parentId', 'status'], 'integer'],
            [['name'], 'required'],
            [['name', 'contentCategoriesImageUrl'], 'string', 'max' => 200],
            [['contentCategoriesImageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp, svg, psd'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parentId' => 'Parent ID',
            'name' => 'Name',
            'status' => 'Status',
            'contentCategoriesImageUrl' => 'Content Categories Image Url',
        ];
    }

    /**
     * Upload and save the content category image.
     */
    public function uploadPhoto()
    {
        $dateNow = date("YmdHis");

        if ($this->contentCategoriesImageFile != null) {
            $this->contentCategoriesImageUrl = $this->id . '_' . $dateNow . '_category' . '.' . $this->contentCategoriesImageFile->extension;
            self::uploadImageFile($this->contentCategoriesImageFile, $this->contentCategoriesImageUrl);
            $this->save();
        }

        return true;
    }

    /**
     * Upload the image file to the server.
     *
     * @param yii\web\UploadedFile $imageFile
     * @param string $imageFilename
     * @return bool
     */
    protected function uploadImageFile($imageFile, $imageFilename)
    {
        if ($this->validate()) {
            $filePath = self::uploadPath() . $imageFilename;
            return $imageFile->saveAs($filePath, false);
        } else {
            var_dump($this->errors);
            die;
            return false;
        }
    }

    /**
     * Return the upload path for images.
     *
     * @return string
     */
    public static function uploadPath()
    {
        return 'uploads/'; // Adjust the path as needed
    }
}

