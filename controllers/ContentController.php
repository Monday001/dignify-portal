<?php

namespace app\controllers;

use Yii;
use \app\models\Releases;
use app\models\Content;
use app\models\ContentSearch;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * ContentController implements the CRUD actions for Content model.
 */
class ContentController extends Controller {

    /**
     * @inheritDoc
     */
    public function behaviors() {
        return array_merge(
                parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                        [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
                ]
        );
    }

    /**
     * Lists all Content models.
     *
     * @return string
     */
    public function actionIndex($releaseid = null, $artistid = null, $title = null) {
//        $query = Content::find()->where(['!=', 'status', Constants::STATUS_ARCHIVED]);
//        $query->andWhere(['!=', 'contentType', Constants::CONTENT_TYPE_ALBUM_COVER_HOLDER]);

        $searchModel = new ContentSearch();
        if ($artistid != null) {
            $searchModel->artistId = $artistid;
        }
        if ($releaseid != null) {
            $searchModel->releaseId = $releaseid;
        }

        $releasesModel = Releases::findOne($releaseid);
        $model = new Content();
        if ($releasesModel !== null) {

            Yii::info("Release ID retrieved: " . $releaseid, __METHOD__);
            $model->releaseId = $releasesModel->id;
        }

      // Retrieve content URL from $model
        $ContentUrl = $model->contentUrl ?? ''; // Ensure it has a default value

        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'subTitle' => $title,
                    'ContentUrl' => $ContentUrl
        ]);
    }

    /**
     * Displays a single Content model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        $model = $this->findModel($id);
        $contentUrl = $model->contentUrl;

    return $this->render('view', [
        'model' => $this->findModel($id),
        'contentUrl' => $contentUrl,
    ]);
    }

     /**
     * Creates a new Content model.
     *
     * @return string|\yii\web\Response
     */
    public function actionCreate() {
        $model = new Content();

        try {
            if ($this->request->isPost) {
                if ($model->load($this->request->post())) {

                    $acceptTerms = $this->request->post()["Content"]["acceptTerms"];
                    if (!$acceptTerms) {
                        Yii::$app->session->setFlash('error', "Please accept the Terms of Service to proceed");

                        return $this->render('create', [
                                    'model' => $model,
                        ]);
                    }

                    //Handle file uploads
                    $model->contentFile = UploadedFile::getInstance($model, 'contentFile');
                    $model->previewContentFile = UploadedFile::getInstance($model, 'previewContentFile');
                    $model->coverImageFile = UploadedFile::getInstance($model, 'coverImageFile');

                    if (!$model->coverImageFile || !$model->contentFile || !$model->previewContentFile) {
                        Yii::$app->session->setFlash('error', "Please upload all required files.");
                        return $this->render('create', [
                            'model' => $model,
                        ]);
                    }

                    //Create Release Model
                    $releaseModel = new Releases();
                    $releaseModel->releaseType = Constants::RELEASE_TYPE_SONG;
                    $releaseModel->artistId = Yii::$app->user->identity->artistId;
                    $releaseModel->contentCategory = $model->contentCategory;
                    $releaseModel->mediaType = $model->mediaType;
                    $releaseModel->name = $model->name;
                    $releaseModel->price = $model->price;
                    $releaseModel->itemsCount = 1;
                    $releaseModel->thankYouNote = $model->thankYouNote;
                    $releaseModel->status = Constants::STATUS_INACTIVE;
                    $releaseModel->insertedBy = Yii::$app->user->identity->id;
                    $releaseModel->dateInserted = new \yii\db\Expression('NOW()');

                    if (!$releaseModel->save()) {
                        Yii::$app->session->setFlash('error', "An error occurred while adding release");
                        return $this->render('create', [
                                    'model' => $model,
                        ]);
                    }

                    // Set additional Content attributes
                    $model->releaseId = $releaseModel->id;
                    $model->contentType = Constants::CONTENT_TYPE_SINGLE_SONG;
                    $model->totalPurchases = 0;
                    $model->totalCommissions = 0;
                    $model->totalTaxes = 0;
                    $model->totalEarnings = 0;
                    $model->status = Constants::STATUS_INACTIVE;
                    $model->insertedBy = Yii::$app->user->identity->id;
                    $model->dateInserted = new \yii\db\Expression('NOW()');

                    // Save Content model and handle file upload
                if ($model->save() && $model->uploadContent()) {
                    // Update release with uploaded content details
                    $model->status = Constants::STATUS_ACTIVE;
                    $model->save();

                    $releaseModel->coverImageUrl = $model->coverImageUrl;
                    $releaseModel->previewContentUrl = $model->previewContentUrl;
                    $releaseModel->status = Constants::STATUS_ACTIVE;
                    $releaseModel->save();

                    Yii::$app->session->setFlash('success', "Content added successfully");
                    return Utils::displayContentPage();
                } else {
                    Yii::$app->session->setFlash('error', "An error occurred while saving content.");
                }
            } else {
                $model->loadDefaultValues();
            }
          }
        } catch (\Exception $ex) {
            Yii::$app->session->setFlash('error', "An error occurred: " . $ex->getMessage());
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    public function actionCreateReleaseContent($releaseid) {
        $releasesModel = Releases::findOne($releaseid);
        $model = new Content();
        $searchModel = new ContentSearch();  //added this
        $model->releaseId = $releasesModel->id;
        $model->contentCategory = $releasesModel->contentCategory;
        $model->mediaType = $releasesModel->mediaType;
        $query = Content::find()->where(['releaseId' => $releaseid]);
        $query->andWhere(['!=', 'contentType', Constants::CONTENT_TYPE_ALBUM_COVER_HOLDER]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
                /*
                  'pagination' => [
                  'pageSize' => 50
                  ],
                  'sort' => [
                  'defaultOrder' => [
                  'id' => SORT_DESC,
                  ]
                  ],
                 */
        ]);

        return $this->render('create_release_content', [
                    'model' => $model,
                    'releasesModel' => $releasesModel,
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel,
        ]);
    }

    public function actionPostReleaseContent() {
        $model = new Content();

//        try {
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $releaseId = $model->releaseId;
                $model->contentType = Constants::CONTENT_TYPE_ALBUM_SONG;
                $model->totalPurchases = 0;
                $model->totalCommissions = 0;
                $model->totalTaxes = 0;
                $model->totalEarnings = 0;

                $model->status = Constants::STATUS_INACTIVE;
                $model->insertedBy = Yii::$app->user->identity->id;
                $model->dateInserted = new \yii\db\Expression('NOW()');

                $model->contentFile = \yii\web\UploadedFile::getInstance($model, 'contentFile');
                $model->previewContentFile = \yii\web\UploadedFile::getInstance($model, 'previewContentFile');
                $model->coverImageFile = \yii\web\UploadedFile::getInstance($model, 'coverImageFile');

                if ($model->contentFile == null || $model->previewContentFile == null || $model->coverImageFile == null) {
                    Yii::$app->session->setFlash('error', "Please select photos");

                    return Utils::displayCreateReleaseContentPage($model->releaseId);
                }

                if (!$model->save()) {
//                    var_dump($model->errors);
//                    die;
                    Yii::$app->session->setFlash('error', "An error occurred while adding content");

                    return Utils::displayCreateReleaseContentPage($model->releaseId);
                }

                if (!$model->uploadContent()) {
                    Yii::$app->session->setFlash('error', "We could not upload content files");

                    return Utils::displayCreateReleaseContentPage($model->releaseId);
                }

                $model->status = Constants::STATUS_ACTIVE;
                $model->save();

                Yii::$app->session->setFlash('success', "Added successfully");

                return Utils::displayCreateReleaseContentPage($model->releaseId);
            } else {
                $errors = ""; //var_dump($model->errors);
                Yii::error("errors saving artist: " . $errors);

                //Yii::$app->session->setFlash('error', "We could not process your request.");
            }
        } else {
            return Utils::displayReleasesPage();
        }
    }

    /**
     * Updates an existing Content model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            // Handle file uploads during update
            $model->coverImageFile = UploadedFile::getInstance($model, 'coverImageFile');
            $model->contentFile = UploadedFile::getInstance($model, 'contentFile');
            $model->previewContentFile = UploadedFile::getInstance($model, 'previewContentFile');

            if ($model->save() && $model->uploadContent()) {
                return $this->redirect(['index', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', "An error occurred while updating content.");
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Content model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
public function actionDelete($id) {
    $content = Content::findOne([
        'id' => $id,
        'insertedBy' => Yii::$app->user->identity->id,
    ]);

    if ($content) {
        $content->delete();
    }

    // Redirect to the index page after successful deletion
    return $this->redirect(['index']);
}


    public function actionTogglestate($id) {
        $model = $this->findModel($id);


        if ($model != null) {
            $newStatus;
            if ($model->status == Constants::STATUS_INACTIVE) {
                $newStatus = Constants::STATUS_ACTIVE;
            } else {
                $newStatus = Constants::STATUS_INACTIVE;
            }

            $model->status = $newStatus;

            $model->save();

//            var_dump($model->errors);die;
        } else {
            Yii::$app->session->setFlash('error', "Action could not be performed.");
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the Content model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Content the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = Content::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}
