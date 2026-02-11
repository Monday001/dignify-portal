<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use \app\models\ArtistBalances;
use \app\models\Content;
use \app\models\Transactions;
use \app\models\Artists;
use \app\models\Banks;
use \app\models\User;
use yii\web\NotFoundHttpException;

class SiteController extends Controller {

    /**
     * {@inheritdoc}
     */
    public function behaviors() {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                        [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions() {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex() {
        if (Yii::$app->user->isGuest) {
            return Utils::displayLoginPage();
        }
        
        $transactionModel = new Transactions();
        
        $artistBalance = ArtistBalances::findOne(['artistId' => Yii::$app->user->identity->artistId]);

        $contentTotals = Content::find()
                        ->where(['insertedBy' => Yii::$app->user->identity->id])
                        ->andWhere(['<>', 'status', Constants::STATUS_ARCHIVED])
                        ->andWhere(['<>', 'contentType', Constants::CONTENT_TYPE_ALBUM_COVER_HOLDER])
                        ->select(
                                [
                                    'count(*) as totalCount',
//                                     'COUNT(CASE WHEN contentType = 2 THEN 1 END) as totalCount',
                                    "SUM(purchases) AS purchaseCount",
                                    "SUM(views) AS viewsCount",
                                    "SUM(likes) AS likesCount",
                                    "SUM(totalPurchases) AS totalPurchases",
                                    "SUM(totalCommissions) AS totalCommissions",
                                    "SUM(totalTaxes) AS totalTaxes",
                                    "SUM(totalEarnings) AS totalEarnings"
                        ])->one();

        $topContentModels = Content::find()
                ->andWhere(['<>', 'status', Constants::STATUS_ARCHIVED])
                ->andWhere(['<>', 'contentType', Constants::CONTENT_TYPE_ALBUM_COVER_HOLDER])
                ->orderBy('views DESC')
                ->limit(5)
                ->all();
        
        $topCategoriesModels = Content::find()
                ->leftJoin('contentCategories', 'contentCategories.id = content.contentCategory')
                ->select(
                        [
                            'contentCategories.name AS name',
                            'sum(content.views) AS totalViews'
                ])
                ->groupBy('content.contentCategory')
                ->orderBy('totalViews DESC')
                ->limit(5)
                ->all();

        $topArtistsModels = Content::find()
                ->leftJoin('releases', 'releases.id = content.releaseId')
                ->leftJoin('artists', 'artists.id = releases.artistId')
                ->select(
                        [
                            'artists.name AS name',
                            'sum(content.views) AS totalViews'
                ])
                ->groupBy('releases.artistId')
                ->orderBy('totalViews DESC')
                ->limit(5)
                ->all();
        
        $account = array(
            'balance' => $artistBalance != null ? $artistBalance->balance : 0,
        );

        $earnings = array(
            'sales' => $contentTotals->totalPurchases,
            'commissions' => $contentTotals->totalCommissions,
            'taxes' => $contentTotals->totalTaxes,
            'earnings' => $contentTotals->totalEarnings
        );

        $content = array(
            'created' => $contentTotals->totalCount,
            'purchased' => $contentTotals->purchaseCount,
            'views' => $contentTotals->viewsCount,
            'likes' => $contentTotals->likesCount,
        );

        $topContentArr = array();
        $topGenresArr = array();
        $topArtistsArr = array();

        foreach ($topContentModels as $topContent) {
            array_push($topContentArr, array(
                "name" => $topContent->name
                    )
            );
        }
        
        foreach ($topCategoriesModels as $topCategory) {
            array_push($topGenresArr, array(
                "name" => $topCategory->name
                    )
            );
        }
    foreach ($topContentModels as $topContent) {
                array_push($topContentArr, array(
                    "name" => $topContent->name
                        )
                );
            }

        /*foreach ($topArtistsModels as $topArtist) {
            array_push($topArtistsArr, array(
                "name" => $topArtist->name
                    )
            );
        }*/

        return $this->render('index', [
                    'account' => $account,
                    'earnings' => $earnings,
                    'content' => $content,
                    'topContent' => $topContentArr,
                    'topArtists' => $topArtistsArr,
                    'topGenres' => $topGenresArr,
                    'transactionModel' => $transactionModel,
                    'artistModel' => $artistBalance != null ? $artistBalance->artist : new Artists()
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin() {
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post())) {
            $userModel = $model->login();

            if ($userModel) {
                if ($userModel->status == Constants::STATUS_USER_ON_OTP) {
                    return Utils::displayChangeOtpPage($userModel->username);
                }
                return Utils::displayHomePage();
            }
        }

        $model->password = '';
        return $this->render('login', [
                    'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout() {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact() {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
                    'model' => $model,
        ]);
    }

/**
 * Displays profile page.
 *
 * @return string
 */
public function actionProfile() {
    // Fetch the current user's model based on the user ID
    $model = $this->findModel(Yii::$app->user->id); // Fetching the model by user ID

    return $this->render('profile', [
        'model' => $model, // Pass the model to the view
    ]);
}

/**
 * Finds the Artist model based on the user ID
 *
 * @param integer $id
 * @return Artists the loaded model
 * @throws NotFoundHttpException if the model cannot be found
 */
protected function findModel($id) {
    yii::info("<----find model--id-->". $id);

    // Fetch the user model by user ID
    if (($userModel = User::findOne($id)) !== null) {
        yii::info("<----found user model artist id ----> " . $userModel->artistId);

        // Use the artist ID to fetch the corresponding artist model
        if (($artistModel = Artists::findOne($userModel->artistId)) !== null) {
            // Log specific attributes or the entire model as an array
            yii::info("<----found artist model ----> " . print_r($artistModel->getAttributes(), true));

            return $artistModel; // Return the artist model
        }
    }

    throw new NotFoundHttpException('The requested page does not exist.');
}

    /**
     * Updates an existing Artists model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
public function actionUpdate() {
        // Get current user's ID and fetch the artist model
        $userId = Yii::$app->user->id;
        $model = $this->findModel($userId);

        // Load the form data if it's a POST request
        if ($this->request->isPost && $model->load($this->request->post())) {
            // Get the uploaded files for profile and ID images
            $model->profileImageFile = UploadedFile::getInstance($model, 'profileImageFile');
            $model->idFrontImageFile = UploadedFile::getInstance($model, 'idFrontImageFile');
            $model->idBackImageFile = UploadedFile::getInstance($model, 'idBackImageFile');

            // Update ID type based on the ID number
            $model->idType = Utils::getIdType($model->idNumber);

            // Retrieve and set the bank name if a bank entity is provided
            if ($model->settlementBankEntityId != null) {
                $artistBank = Banks::findOne($model->settlementBankEntityId);

                $model->settlementBankEntityName = $artistBank->name;

            }

            // Save uploaded images, if any
            if ($model->uploadPhotos()) {
                if ($model->save()) {
                    // Update User model's name if needed
                    $userModel = User::findOne(['artistId' => $model->id]);
                    if ($userModel !== null) {
                        $userModel->name = $model->name;
                        $userModel->save();
                    }

                    // Redirect to the profile view after successful update
                    return $this->redirect(['profile']);
                }
            } else {
                Yii::$app->session->setFlash('error', 'Failed to upload images. Please try again.');
            }
        }

        // Render the update view
        return $this->render('update', [
            'model' => $model,
        ]);
    }


}
