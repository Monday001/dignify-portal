<?php

namespace app\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use \app\models\Artists;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\ChangeOtpForm;
use app\models\ResetPassword;
use yii\filters\AccessControl;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller {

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
                        'actions' => ['changeotp','resetpassword'],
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
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex() {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'ourdataprovider' => $dataProvider
        ]);
    }

    /**
     * Displays a single User model.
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
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate() {
        $model = new User();

        if ($this->request->isPost) {
//         echo "</pre>";
//         print_r($this->request->post());die;
            if ($model->load($this->request->post())) {
                $username = trim($model->email);
                $password = "" . Utils::generatePassword();
                $saltedPassword = Utils::saltPassword($password, $username);
                $hashedPassword = Utils::hashPassword($saltedPassword);

                $model->userType = Constants::USER_TYPE_ADMIN;
                $model->username = $model->email;
                $model->authKey = $password; //Delete
                $model->password = $hashedPassword;

                $model->phonenumber = Utils::formatPhoneNumber($model->phonenumber);
                $model->status = Constants::STATUS_USER_ON_OTP;
                $model->dateInserted = new \yii\db\Expression('NOW()');
                $model->insertedBy = Yii::$app->user->identity->id;

                if ($model->save()) {
                    return $this->redirect(['index']);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    public function actionChangeotp($username) {
        $username = trim($username);
        $model = new ChangeOtpForm();
        if ($model->load(Yii::$app->request->post()) && $model->changeOtp($username)) {
            Yii::$app->session->setFlash('success', "Password changed. Please login to proceed");

            return Utils::displayLoginPage();
        }

        $model->username = $username;
        $model->password = '';
        return $this->render('change_otp', [
                    'model' => $model,
        ]);
    }

    public function actionResetpassword() {
        $model = new ResetPassword();
        if ($model->load(Yii::$app->request->post())) {
            $userModel = $model->resetPassword();

            if ($userModel) {
                Yii::$app->session->setFlash('success', "Reset successful. OTP sent to your phone.");

                return Utils::displayChangeOtpPage($userModel->username);
            }
        }

        $model->email = '';
        return $this->render('reset_password', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($this->request->isPost && $motpodel->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $model = $this->findModel($id);

        if ($model != null) {
            $model->status = Constants::STATUS_ARCHIVED;
            $model->save();

            if ($model->artistId != null && $model->artistId != 0) {
                $artistModel = Artists::findOne(['id' => $model->artistId]);
                if ($artistModel != null) {
                    $artistModel->status = Constants::STATUS_ARCHIVED;
                    $artistModel->save();
                }
            }
        } else {
            Yii::$app->session->setFlash('error', "Action could not be performed.");
        }

        return $this->redirect(['index']);
    }

    public function actionToggleuserstate($id) {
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

            if ($model->artistId != null && $model->artistId != 0) {
                $artistModel = Artists::findOne(['id' => $model->artistId]);
                if ($artistModel != null) {
                    $artistModel->status = $newStatus;
                    $artistModel->save();
                }
            }
        } else {
            Yii::$app->session->setFlash('error', "Action could not be performed.");
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}