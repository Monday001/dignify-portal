<?php

namespace app\controllers;

use Yii;
use app\models\Releases;
use app\models\ReleasesSearch;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * ReleasesController implements the CRUD actions for Releases model.
 */
class ReleasesController extends Controller {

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
     * Lists all Releases models.
     *
     * @return string
     */
    public function actionIndex($artistid = null) {
        $model = new Releases();
        $searchModelSongs = new ReleasesSearch();
        $searchModelAlbum = new ReleasesSearch();
        if ($artistid != null) {
            $searchModelSongs->artistId = $artistid;
            $searchModelAlbum->artistId = $artistid;
        }

        $searchModelSongs->releaseType = Constants::RELEASE_TYPE_SONG;
        $searchModelAlbum->releaseType = Constants::RELEASE_TYPE_ALBUM;

        $dataProviderSongs = $searchModelSongs->search($this->request->queryParams);
        $dataProviderAlbum = $searchModelAlbum->search($this->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModelSongs' => $searchModelSongs,
                    'searchModelAlbum' => $searchModelAlbum,
                    'dataProviderSongs' => $dataProviderSongs,
                    'dataProviderAlbum' => $dataProviderAlbum,
        ]);
    }

    /**
     * Displays a single Releases model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Releases model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate() {
        $releaseModel = new Releases();

        $releaseModel->load($this->request->post());

        $releaseModel->releaseType = Constants::RELEASE_TYPE_ALBUM;
        $releaseModel->artistId = Yii::$app->user->identity->artistId;
        $releaseModel->status = Constants::STATUS_INACTIVE;
        $releaseModel->insertedBy = Yii::$app->user->identity->id;
        $releaseModel->dateInserted = new \yii\db\Expression('NOW()');

        $releaseModel->previewContentFile = \yii\web\UploadedFile::getInstance($releaseModel, 'previewContentFile');
        $releaseModel->coverImageFile = \yii\web\UploadedFile::getInstance($releaseModel, 'coverImageFile');

        if ($releaseModel->previewContentFile == null || $releaseModel->coverImageFile == null) {
            Yii::$app->session->setFlash('error', "Please select photos");

            return Utils::displayReleasesPage();
        }

        if (!$releaseModel->save()) {
//            var_dump($releaseModel->errors);
//            die;
            Yii::$app->session->setFlash('error', "Sorry, an error occurred while creating album.");
            return Utils::displayReleasesPage();
        }

        if (!$releaseModel->uploadContent()) {
//            var_dump($releaseModel->errors);
//            die;
            Yii::$app->session->setFlash('error', "Sorry, an error occurred while creating album..");
            return Utils::displayReleasesPage();
        }

        $releaseModel->status = Constants::STATUS_ACTIVE;
        $releaseModel->save();

        $contentModel = new \app\models\Content();
        $contentModel->releaseId = $releaseModel->id;
        $contentModel->contentCategory = $releaseModel->contentCategory;
        $contentModel->contentType = Constants::CONTENT_TYPE_ALBUM_COVER_HOLDER;
        $contentModel->mediaType = $releaseModel->mediaType;
        $contentModel->name = $releaseModel->name;
        $contentModel->thankYouNote = $releaseModel->thankYouNote;

        $contentModel->coverImageUrl = $releaseModel->coverImageUrl;
        $contentModel->previewContentUrl = $releaseModel->previewContentUrl;

        $contentModel->price = 0;
        $contentModel->totalPurchases = 0;
        $contentModel->totalCommissions = 0;
        $contentModel->totalTaxes = 0;
        $contentModel->totalEarnings = 0;

        $contentModel->status = Constants::STATUS_ACTIVE;
        $contentModel->insertedBy = Yii::$app->user->identity->id;
        $contentModel->dateInserted = new \yii\db\Expression('NOW()');

        $contentModel->save();

        Yii::$app->session->setFlash('success', "Album added successfully. Now add songs");

        return Utils::displayCreateReleaseContentPage($releaseModel->id);
    }

    /**
     * Updates an existing Releases model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {

            // Handle file inputs
            $model->coverImageFile = UploadedFile::getInstance($model, 'coverImageFile');
            $model->previewContentFile = UploadedFile::getInstance($model, 'previewContentFile');

            // Validate and save the model
            if ($model->save()) {
                return $this->redirect(['index', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    /**
     * Deletes an existing Releases model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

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
     * Finds the Releases model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Releases the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = Releases::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}
