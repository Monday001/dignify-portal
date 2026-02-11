<?php

namespace app\controllers;

use Yii;
use app\models\Transactions;
use app\models\TransactionsSearch;
use \app\models\Artists;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use \app\models\ArtistBalances;

// use app\helpers\Utils;
// use app\config\Constants;


/**
 * TransactionsController implements the CRUD actions for Withdraws model.
 */
class TransactionsController extends Controller {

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
     * Lists all Withdraws models.
     *
     * @return string
     */
    public function actionIndex($artistid = null) {
        $model = new Transactions();
        $searchModel = new TransactionsSearch();
        if ($artistid != null) {
            $searchModel->artistId = $artistid;
        }
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Withdraws model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    public function actionWithdraw() {
        $model = new Transactions();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $artist = Artists::findOne(['id' => Yii::$app->user->identity->artistId]);

                 // Retrieve the balance from ArtistBalances model
                            $artistBalance = ArtistBalances::findOne(['artistId' => $artist->id]);
                            if (!$artistBalance) {
                                Yii::$app->session->setFlash('error', "Balance information could not be retrieved.");
                                return Utils::displayHomePage();
                            }

                            // Ensure the withdrawal amount is positive
                            if ($model->amount <= 0) {
                                Yii::$app->session->setFlash('error', "Please enter a positive withdrawal amount.");
                                return Utils::displayHomePage();
                            }

                            // Calculate transaction charge
                            $transactionCharge = Utils::getTransactionCharge($model);

                            // Calculate the total amount needed
                            $totalAmountNeeded = $model->amount + $transactionCharge;

                            // Check if artist's balance is sufficient
                            if ($artistBalance->balance < $totalAmountNeeded) {
                                Yii::$app->session->setFlash('error', "Insufficient funds.");
                                return Utils::displayHomePage();
                            }


                $authCode = Utils::generatePassword();
                $hashedAuthCode = Utils::hashPassword($authCode);

                $model->artistId = Yii::$app->user->identity->artistId;
                $model->authCode = $hashedAuthCode;

                if ($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
                    $model->entityName = $artist->settlementBankEntityName;
                    $model->entityNumber = $artist->settlementBankEntityId;
                    $model->accountRef = $artist->settlementBankEntityAccount;
                    $model->message = "Withdraw to Bank";
                } else {
                    $model->entityNumber = $artist->settlementMpesaEntityNumber;
                    $model->message = "Withdraw to M-PESA";
                }

                $model->amount = -$model->amount;

                $model->status = Constants::STATUS_PENDING_AUTHORIZATION;
                $model->insertedBy = Yii::$app->user->identity->id;
                $model->dateInserted = new \yii\db\Expression('NOW()');

                if ($model->save()) {
                    $message = "Authorization code: " . $authCode;

                    \app\controllers\Utils::sendSms(Yii::$app->user->identity->phonenumber, $message);

                    return Utils::displayCompleteWithdrawalPage($model->id);
                }
            }
        } else {
            Yii::$app->session->setFlash('error', "Sorry, an error occurred while processing request.");
            return Utils::displayHomePage();
        }
    }


public function actionCompleteWithdraw($tid) {
    $model = Transactions::findOne($tid);
    if ($model == null) {
        Yii::$app->session->setFlash('error', "Sorry, an error occurred while processing request.");
        return Utils::displayHomePage();
    }

    $artist = Artists::findOne(['id' => Yii::$app->user->identity->artistId]);
    $transactionTitle = "";
    $transactionDetails = "";
    if ($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
        $transactionTitle = "Withdraw to Bank";
        $transactionDetails = "Bank: " . $artist->settlementBankEntityName
            . "<br>Acc number: " . $artist->settlementBankEntityAccount
            . "<br>Amount: " . number_format(abs($model->amount), 2)
            . "<br>Charge: " . number_format(Utils::getTransactionCharge($model), 2);
    } else {
        $transactionTitle = "Withdraw to M-PESA";
        $transactionDetails = "Recipient number: " . $artist->settlementMpesaEntityNumber
            . "<br>Amount: " . number_format(abs($model->amount), 2)
            . "<br>Charge: " . number_format(Utils::getTransactionCharge($model), 2);
    }

    if ($this->request->isPost) {
        if ($model->status != Constants::STATUS_PENDING_AUTHORIZATION) {
            Yii::$app->session->setFlash('error', "Transaction already approved.");
            return Utils::displayHomePage();
        }

        // Check if authorization code is expired
        $storedDateTime = new \DateTime($model->dateInserted, new \DateTimeZone('UTC'));
        $currentDateTime = new \DateTime('now', new \DateTimeZone('UTC'));
        $expirationLimit = new \DateInterval('PT1M'); // 1-minute expiration window
        $expirationTime = clone $storedDateTime;
        $expirationTime->add($expirationLimit);

        Yii::info(Utils::getLogPrefix() . 'time::' . $currentDateTime . ":" .$expirationTime .":");

        if ($currentDateTime > $expirationTime) {
            Yii::$app->session->setFlash('error', "Authorization code has expired. Please try again.");

            $model->status = Constants::STATUS_AUTHORIZATION_CODE_EXPIRED;
            $model->statusMessage = "Authorization code expired";
            $model->save();

            return Utils::displayHomePage();
        }

        $code = $this->request->post()["Transactions"]["enteredAuthCode"];
        $hashedCode = $model->authCode;

        if (!Yii::$app->getSecurity()->validatePassword($code, $hashedCode)) {
            Yii::$app->session->setFlash('error', "Invalid authorization code. Please try again.");
            return $this->render('complete_withdraw', [
                'model' => $model,
                'transactionTitle' => $transactionTitle,
                'transactionDetails' => $transactionDetails
            ]);
        }

        if (!Utils::initiateWithdrawal($model)) {
            Yii::$app->session->setFlash('error', "Sorry, an error occurred while processing request.");
            return Utils::displayHomePage();
        }

        $paymentResponse = Utils::processPaymentRequest($model, $artist);

        if ($paymentResponse->status === "ACK_ACCEPTED") {
            Yii::$app->session->setFlash('success', "Withdrawal request initiated.");
            $model->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
            $model->statusMessage = "Withdrawal request initiated";
        } else {
            Utils::reverseWithdrawal($model);

            Yii::$app->session->setFlash('error', "Withdrawal request failed::" . $paymentResponse->responseMessage);
            $model->statusMessage = "Withdrawal request failed::" . $paymentResponse->responseMessage;
        }

        $model->save();

        return Utils::displayHomePage();
    } else {
        return $this->render('complete_withdraw', [
            'model' => $model,
            'transactionTitle' => $transactionTitle,
            'transactionDetails' => $transactionDetails
        ]);
    }
}


    /**
     * Updates an existing Withdraws model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Withdraws model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Withdraws model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Withdraws the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = Withdraws::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}
