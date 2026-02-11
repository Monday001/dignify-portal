<?php

namespace app\controllers;

use Yii;
use app\models\Transactions;
use app\models\TransactionsSearch;
use \app\models\Artists;
use \app\models\ContentCategories;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * TransactionsController implements the CRUD actions for Withdraws model.
 */
class AppRequestsController extends Controller {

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
                        'roles' => ['?'],
                    ],
                ],
            ],
                ]
        );
    }

    public function beforeAction($action) {

        Yii::$app->controller->enableCsrfValidation = false;

        return parent::beforeAction($action);
    }

    public function actionProcessRequest() {

        $requestArr = $this->request->post();

        Yii::info(Utils::getLogPrefix() . 'APP REQUEST');

        $app = $requestArr['app'];
        $detailsArr = $requestArr['details'];

        //$callbackArr = json_decode(c);

        $username = trim($app['username']);
        $password = trim($app['password']);
        $requestType = trim($app['requesttype']);

        if ($username != AppUtils::APP_USERNAME) {
            Yii::error(Utils::getLogPrefix() . 'invalid username::');

            return json_encode(array('success' => 'false', 'message' => 'invalid username or password.'));
        }
        if ($password != AppUtils::APP_PASSWORD) {
            Yii::error(Utils::getLogPrefix() . 'invalid password::');

            return json_encode(array('success' => 'false', 'message' => 'invalid username or password...'));
        }

        if ($requestType === AppUtils::REQUEST_TYPE_REGISTER) {
            return AppUtils::processRegistrationRequest($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_LOGIN) {
            return AppUtils::processLoginRequest($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_COMPLETE_LOGIN) {
            return AppUtils::processCompleteLoginRequest($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_PURCHASE_CONTENT) {
            return AppUtils::processPurchaseContent($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_CONTENT){
            return AppUtils::processFetchContent($detailsArr);
        }
        //TODO: HANDLE SEARCH REQUEST TYPE
         if ($requestType === AppUtils::REQUEST_TYPE_SEARCH_CONTENT){
         return AppUtils::processSearchContent($detailsArr);
            }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_CATEGORY) {
            return AppUtils::processFetchCategory($detailsArr);
        }
         if ($requestType === AppUtils::REQUEST_TYPE_FETCH_ARTISTS) {
            return AppUtils::processFetchArtists($detailsArr);
        }

        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_RELEASES) {
            return AppUtils::processFetchReleases($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_RELEASE_SONGS) {
            return AppUtils::processFetchReleaseSongs($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_PURCHASE_HISTORY) {
            return AppUtils::processFetchPurchaseHistory($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_RECORD_ACTIVITY_VIEW) {
            return AppUtils::processRecordView($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_RECORD_ACTIVITY_LIKE) {
            return AppUtils::processRecordLike($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_PLAYLISTS) {
            return AppUtils::processFetchPlaylists($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_RECENT) {
            return AppUtils::processFetchRecent($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_PURCHASED) {
            return AppUtils::processFetchPurchased($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_FETCH_FAVORITES) {
            return AppUtils::processFetchFavorites($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_UPDATE_PLAYLIST) {
            return AppUtils::processUpdatePlaylist($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_ADD_TO_PLAYLIST) {
            return AppUtils::processAddToPlaylist($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_REMOVE_FROM_PLAYLIST) {
            return AppUtils::processRemoveFromPlaylist($detailsArr);
        }
        if ($requestType === AppUtils::REQUEST_TYPE_SYNC_USER_FCM_TOKEN) {
            return AppUtils::processSyncUserToken($detailsArr);
        }


        Yii::error(Utils::getLogPrefix() . 'invalid requesttype::');
        return json_encode(array('success' => 'false', 'message' => 'An error occurred while processing request'));
    }

    public function actionProcessCallbackReq() {
        //Callback: {"confirmationcode":"RAH1KF38SR","receiverpartyname":"522522 - KCB Paybill AC",
        //"date":"2023-01-17 12:17:33","statusDescription":"The service request is processed successfully.",
        //"amount":"10.00","initiatorReference":"14948","account_reference":"1165231859","msisdn":"254728922238",
        //"type":"MPESA_PAY_BILL","responseCode":1,"status":1}

        $callbackArr = $this->request->post();

        Yii::info(Utils::getLogPrefix() . 'CALLBACK REQUEST::' . json_encode($callbackArr));

        //$callbackArr = json_decode(c);

        $transactionId = $callbackArr['initiatorReference'];
        $status = $callbackArr['status'];
        $statusDescription = $callbackArr['statusDescription'];
        $amount = $callbackArr['amount'];

        $transactionModel = Transactions::findOne($transactionId);
        if ($transactionModel == null) {
            Yii::error(Utils::getLogPrefix() . 'callback request failed::could not fetch transaction using id::' . $transactionId);

            return json_encode(array('success' => 'false', 'message' => 'failure'));
        }

        if ($transactionModel->status != Constants::STATUS_QUEUED_FOR_PROCESSING) {
            Yii::error(Utils::getLogPrefix() . 'callback request status failed::transaction already closed');

            return json_encode(array('success' => 'false', 'message' => 'transaction already closed'));
        }

        $artistModel = Artists::findOne($transactionModel->artistId);

        if ($status != Constants::STATUS_ACTIVE) {
            Yii::error('callback request status failed::');

            $transactionModel->status = $status;
            $transactionModel->statusMessage = $statusDescription;
            $transactionModel->message = Utils::generateFailureCustomerMessage($transactionModel, $artistModel, null, $amount);

            $transactionModel->save();

            if ($status == Constants::STATUS_FAILURE
            &&($model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK || $model->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) ) {
                Yii::error(Utils::getLogPrefix() . 'callback request status failed with status 4--> reverse transaction::');

                Utils::reverseWithdrawal($transactionModel);
            }

            \app\controllers\Utils::sendSms($artistModel->phonenumber, $transactionModel->message);

            return json_encode(array('success' => 'true', 'message' => 'processed failure callback'));
        }

        Yii::info(Utils::getLogPrefix() . 'callback request status success::');

        $recipientName = Utils::extractPaymentRecipientName($callbackArr['receiverpartyname']);
        $transactionModel->paymentRef = $callbackArr['confirmationcode'];
        $transactionModel->paymentDate = $callbackArr['date'];

        $transactionModel->status = $status;
        $transactionModel->statusMessage = $statusDescription;

        if ($recipientName !== "") {
            $transactionModel->entityName = $recipientName;
        }

        $transactionModel->message = Utils::generateSuccessCustomerMessage($transactionModel, $artistModel, null, $amount);

        $transactionModel->save();

        \app\controllers\Utils::sendSms($artistModel->phonenumber, $transactionModel->message);

        return json_encode(array('success' => 'true', 'message' => 'processed success callback'));
    }

    public function actionProcessPaymentConfirmationReq() {
        ///IPN: {"date":"2023-01-17 12:29:00","amount":"12.00","instacctype":3,
        //"channel":"MPESA","trxref":"C2B-12048591","ref2":"PAY-RAH5KG3HGX",
        //"statusdesc":"MPESA C2B Confirmation -- 254728922238","acctbal":"19542.00",
        //"confirmationcode":"RAH5KG3HGX","ref":"KYC-RAH5KG3HGX",
        //"datetime":"20230117122900","instacc":"871433","mpesaresultcode":0,
        //"tendeaccnum":"","inst":"KOC48","name":"MASAI*ABEL*",
        //"accountref":"1165231859","msisdn":"254728922238","status":1}


        $confirmationArr = $this->request->post();

        Yii::info(Utils::getLogPrefix() . 'IPN REQUEST::' . json_encode($confirmationArr));

        //$callbackArr = json_decode(c);

        $status = $confirmationArr['status'];
        $statusDescription = $confirmationArr['statusdesc'];
        $amount = floatval($confirmationArr['amount']);
        $name = Utils::extractPaymentCustomerName($confirmationArr['name']);
        $paymentRef = $confirmationArr['confirmationcode'];
        $paymentDate = $confirmationArr['date'];
        $paybillNumber = intval($confirmationArr['instacc']);
        $accountRef = Utils::extractPaymentAccountRef($confirmationArr['accountref']);


        if ($paybillNumber != Constants::SOLUTION_MPESA_PAYBILL) {
            Yii::error(Utils::getLogPrefix() . 'invalid paybill::');

            return json_encode(array('success' => 'false', 'message' => 'invalid paybill->' . $paybillNumber));
        }

        $transactionModel = Transactions::findOne([
                    'accountRef' => $accountRef
        ]);
        if ($transactionModel == null || $transactionModel->order == null) {
            Yii::error(Utils::getLogPrefix() . 'ipn request failed::could not fetch transaction using account ref::' . $accountRef);

            return json_encode(array('success' => 'false', 'message' => 'failure-transaction does not exist'));
        }

        if ($transactionModel->status != Constants::STATUS_QUEUED_FOR_PROCESSING) {
            Yii::error(Utils::getLogPrefix() . 'ipn request status failed::transaction already closed');

            return json_encode(array('success' => 'false', 'message' => 'transaction already closed'));
        }

        if ($transactionModel->order->status != Constants::STATUS_QUEUED_FOR_PROCESSING) {
            Yii::error(Utils::getLogPrefix() . 'ipn request status failed::order already closed');

            return json_encode(array('success' => 'false', 'message' => 'order already closed'));
        }

        if ($amount < $transactionModel->order->totalAmount) {
            Yii::error(Utils::getLogPrefix() . 'payment amount less than order amount::');

            return json_encode(array('success' => 'false', 'message' => 'payment amount invalid'));
        }


        $transactionModel->paymentDate = $paymentDate;
        $transactionModel->paymentRef = $paymentRef;

        if ($transactionModel->order->orderType == 2) {
            $transactionModel->message = Utils::generateDonateMessage(
                            $transactionModel, $transactionModel->artist, $transactionModel->customer, $amount);
        } else {
            $transactionModel->message = Utils::generatePurchaseContentMessage(
                            $transactionModel, $transactionModel->artist, $transactionModel->customer, $amount);
        }

        if (!Utils::completePurchaseOrder($transactionModel)) {
            Yii::error(Utils::getLogPrefix() . 'could not complete purchase order::');

            return json_encode(array('success' => 'false', 'message' => 'could not complete purchase order'));
        }

        AppUtils::sendCustomerAlertOnPayment($transactionModel);

        Yii::info(Utils::getLogPrefix() . 'processed ipn successfully');

        return json_encode(array('success' => 'true', 'message' => 'processed ipn successfully'));
    }

    public function actionProcessApiRequest($request) {
        $fcmToken = "ee0geqgqTE6PR8o8Xg_naW:APA91bErqDOU3nG990HYMUr-TXJv-kQI0RnQ_Ka0TOfnFBDVLgScX8yJJwT_iaufLLuRQjValpUn1LfjwhqJIdGHIfq346xn2gk9M0btc3MHAID_xnh4DLGENpDNoa1g3ssHXWZEEzfs";
        $title = "Hello";
        $message = "Payment successful";

        //Content
        $dataArr = array(
            'type' => 'content', //album//order
            'id' => '12',
            'name' => 'Malaika',
            'summary' => 'Manucho',
            'media' => '1',
            'image' => 'https://d1f0-41-212-120-57.ngrok.io/uploads/nyanshiski1.jpeg',
            'content' => 'http://momentodeck.com/kcb_merchants/tende_1.mp4',
            'preview' => 'http://momentodeck.com/kcb_merchants/tende_1.mp4',
            'amount' => "1000",
            'message' => $message,
            'title' => $title,
        );

        //Album
        $dataArr = array(
            'type' => 'album', //album//order
            'id' => '9',
            'name' => 'Hapo Tu',
            'summary' => '1 track',
            'media' => '1',
            'image' => 'https://d1f0-41-212-120-57.ngrok.io/uploads/nyanshiski1.jpeg',
            'content' => 'http://momentodeck.com/kcb_merchants/tende_1.mp4',
            'preview' => 'http://momentodeck.com/kcb_merchants/tende_1.mp4',
            'amount' => "1000",
            'message' => $message,
            'title' => $title,
        );

        //Order
        $dataArr = array(
            'type' => 'order', //album//order
            'id' => '33',
            'name' => 'Order yangu',
            'summary' => '2 track',
            'media' => '1',
            'image' => 'https://d1f0-41-212-120-57.ngrok.io/uploads/nyanshiski1.jpeg',
            'content' => 'http://momentodeck.com/kcb_merchants/tende_1.mp4',
            'preview' => 'http://momentodeck.com/kcb_merchants/tende_1.mp4',
            'amount' => "1000",
            'message' => $message,
            'title' => $title,
        );

        Utils::sendFcmMessage($fcmToken, $title, $message, $dataArr);

        echo "hi";
        die;
        $publicKey = Utils::getRsaPublicKey();
        if (!$publicKey) {
            echo "Cannot get public key";
            die;
        }

        $artist = new Artists();
        $artist->phonenumber = "254728922238";
        $artist->settlementBankEntityId = 1;

        $transactionModel = new Transactions();

        //SEND BANK
        $transactionModel->transactionType = Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK;
        $transactionModel->entityNumber = $artist->settlementBankEntityId;
        $transactionModel->accountRef = "1165231859";
        $transactionModel->amount = 12;

        //SEND MPESA
        $transactionModel->transactionType = Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA;
        $transactionModel->entityNumber = "254728922238";

        //STK PUSH
        $transactionModel->transactionType = Constants::TRANSACTION_TYPE_PURCHASE_CONTENT;
        $transactionModel->entityNumber = "254728922238";
        $transactionModel->id = rand(1000000, 10000000);

        $response = Utils::submitPaymentRequest($publicKey, $transactionModel, $artist);

        Utils::freePublicKey($publicKey);


        var_dump($response);
    }

}
