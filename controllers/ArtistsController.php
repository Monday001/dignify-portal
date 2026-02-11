<?php

namespace app\controllers;

use Yii;
use app\models\Artists;
use \app\models\ArtistBalances;
use app\models\ArtistsSearch;
use app\models\User;
use \app\models\Banks;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * ArtistsController implements the CRUD actions for Artists model.
 */
class ArtistsController extends Controller {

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
                        'actions' => ['create'],
                        'roles' => ['?'],
                    ],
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
     * Lists all Artists models.
     *
     * @return string
     */
    public function actionIndex() {
        $searchModel = new ArtistsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);

//        $dataProvider = new ActiveDataProvider([
//            //'query' => Content::find()->leftJoin('artists', 'artists.id = content.artistId'),
//            'query' => Artists::find()->where(['!=', 'status', Constants::STATUS_ARCHIVED]),
//                /*
//                  'pagination' => [
//                  'pageSize' => 50
//                  ],
//                  'sort' => [
//                  'defaultOrder' => [
//                  'id' => SORT_DESC,
//                  ]
//                  ],
//                 */
//        ]);
//
//        return $this->render('index', [
//                    'dataProvider' => $dataProvider,
//        ]);
    }

    /**
     * Displays a single Artists model.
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
     * Creates a new Artists model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate() {
        $model = new Artists();

        try {
            if ($this->request->isPost) {
                if ($model->load($this->request->post())) {

                    $acceptTerms = $this->request->post()["Artists"]["acceptTerms"];
                    if (!$acceptTerms) {
                        Yii::$app->session->setFlash('error', "Please accept the Terms of Service to proceed");

                        return $this->render('create', [
                                    'model' => $model,
                        ]);
                    }

                    $model->phonenumber = Utils::formatPhoneNumber($model->phonenumber);

                    $model->idType = Utils::getIdType($model->idNumber);
                    $model->status = Constants::STATUS_ACTIVE;
                    $model->insertedBy = 0;
                    $model->dateInserted = new \yii\db\Expression('NOW()');

                    $model->profileImageFile = \yii\web\UploadedFile::getInstance($model, 'profileImageFile');
                    $model->idFrontImageFile = \yii\web\UploadedFile::getInstance($model, 'idFrontImageFile');
                    $model->idBackImageFile = \yii\web\UploadedFile::getInstance($model, 'idBackImageFile');

                    if ($model->profileImageFile == null || $model->idFrontImageFile == null || $model->idBackImageFile == null) {
                        Yii::$app->session->setFlash('error', "Please select photos");

                        return $this->render('create', [
                                    'model' => $model,
                        ]);
                    }

                    if ($model->save()) {
                        $artistBalance = new ArtistBalances();
                        $artistBalance->artistId = $model->id;
                        $artistBalance->balance = 0;

                        $artistBalance->status = Constants::STATUS_ACTIVE;
                        $artistBalance->insertedBy = 0;
                        $artistBalance->dateInserted = new \yii\db\Expression('NOW()');

                        $artistBalance->save();


                        //Now create user;

                        $username = trim($model->email);
                        $password = "" . Utils::generatePassword();
                        $saltedPassword = Utils::saltPassword($password, $username);
                        $hashedPassword = Utils::hashPassword($saltedPassword);

                        $userModel = new User();
                        $userModel->userType = Constants::USER_TYPE_ARTIST;
                        $userModel->username = $model->email;
                        $userModel->authKey = $password; //Delete
                        $userModel->password = $hashedPassword;

                        $userModel->artistId = $model->id;
                        $userModel->username = $model->email;
                        $userModel->email = $model->email;
                        $userModel->name = $model->name;
                        $userModel->phonenumber = $model->phonenumber;
                        $userModel->status = Constants::STATUS_USER_ON_OTP;
                        $userModel->insertedBy = 0;
                        $userModel->dateInserted = new \yii\db\Expression('NOW()');

                        if (!$userModel->save()) {
                            Yii::error("User creation failed: " . json_encode($userModel->errors));
                            Yii::$app->session->setFlash('error', "An error occurred while creating your profile");
                            return $this->render('create', ['model' => $model]);
                        }


//                         if (!$userModel->save()) {
// //                        var_dump($userModel->errors);

// //                        die;
//                             Yii::$app->session->setFlash('error', "An error occurred while creating your profile");
//                         }

                        $message = "Password reset: " . $password;
                        \app\controllers\Utils::sendSms($userModel->phonenumber, $message);

                        if (!$model->uploadPhotos()) {
                            Yii::$app->session->setFlash('error', "We could not upload photos");
                        }

                        Yii::$app->session->setFlash('success', "Your profile has been created. Please change the OTP sent your phone");

                        return Utils::displayChangeOtpPage($userModel->username);
                    } else {
                        $errors = ""; //var_dump($model->errors);
                        Yii::error("errors saving artist: " . $errors);

                        //Yii::$app->session->setFlash('error', "We could not process your request.");
                    }
                }
            } else {
                $model->loadDefaultValues();
            }
        } catch (\Exception $ex) {
            Yii::$app->session->setFlash('error', "We could not process your request::" . $ex->getMessage());
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing Artists model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->idType = Utils::getIdType($model->idNumber);

            if ($model->settlementBankEntityId != null) {
                $artistBank = Banks::findOne($model->settlementBankEntityId);

                $model->settlementBankEntityName = $artistBank->name;
            }

            if ($model->save()) {
                $userModel = User::findOne(['artistId' => $model->id]);

                $userModel->name = $model->name;
                $userModel->save();

                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Artists model.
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

            $userModel = User::findOne(['artistId' => $model->id]);

            $userModel->status = $newStatus;
            $userModel->save();
        } else {
            Yii::$app->session->setFlash('error', "Action could not be performed.");
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the Artists model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Artists the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = Artists::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}