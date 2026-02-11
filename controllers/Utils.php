<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\controllers;

use Yii;
use yii\helpers\Url;
use app\models\ArtistBalances;
use \app\models\Transactions;
use app\models\Artists;
use app\models\Customers;
use app\models\Banks;
use \app\models\Content;
use \app\models\OrderItems;
use \app\models\CustomerContent;
use google\apiclient;

/**
 * Description of Utils
 *
 * @author root
 */
class Utils {

    public static function getFetchLimit($detailsArr) {
        $page = trim($detailsArr['page']);

        if ($page != null && $page === Constants::APP_PAGE_HOME) {
            return Constants::FETCH_CONTENT_LIMIT_HOME;
        } else if ($page != null && $page === Constants::APP_PAGE_MYWORLD) {
            return Constants::FETCH_CONTENT_LIMIT_MYWORLD;
        } else {
            return Constants::FETCH_CONTENT_LIMIT;
        }
    }

    public static function getIdType($idNumber) {
        if (is_numeric($idNumber)) {
            return Constants::ID_TYPE_NATIONAL_ID;
        } else {
            return Constants::ID_TYPE_PASSPORT;
        }
    }

    public static function generatePassword() {
        return rand(1000, 9999);
    }

    public static function saltPassword($password, $username) {
        $username = trim($username);
        $password = trim($password);

        $salt = substr($username, 1, 3);
        $saltedPassword = $password . $salt;

        return $saltedPassword;
    }

    public static function hashPassword($saltedPassword) {
        $hashedPassword = Yii::$app->getSecurity()->generatePasswordHash($saltedPassword);
        return $hashedPassword;
    }

    public static function formatPhoneNumber($phoneNumber) {
        if ($phoneNumber == null) {
            $phoneNumber = "";
        }
        $phoneNumber = trim($phoneNumber);

        if (str_starts_with($phoneNumber, '254')) {
            return $phoneNumber;
        }

        if (str_starts_with($phoneNumber, '+254')) {
            return substr($phoneNumber, 1);
        }

        if (str_starts_with($phoneNumber, '0')) {
            return "254" . substr($phoneNumber, 1);
        }

        return $phoneNumber;
    }

    public static function convertToMysqlDate($dateToConvert) {
        try {
            $t = date_create_from_format("Y-m-d", $dateToConvert);
            $mysqlDate = date_format($t, "Y-m-d");

            return $mysqlDate;
        } catch (\Exception $e) {
            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return "";
        }
    }

    public static function getPaymentDate($dateToConvert) {
        try {
            $t = date_create_from_format("Y-m-d H:i:s", $dateToConvert);
            $paymentDate = date_format($t, "Y-m-d H:i");

            return $paymentDate;
        } catch (\Exception $e) {
            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return "";
        }
    }

    public static function getPaymentDateOnly($dateToConvert) {
        try {
            $t = date_create_from_format("Y-m-d H:i:s", $dateToConvert);
            $paymentDate = date_format($t, "Y-m-d");

            return $paymentDate;
        } catch (\Exception $e) {

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return "";
        }
    }

    public static function getPaymentTimeOnly($dateToConvert) {
        try {
            $t = date_create_from_format("Y-m-d H:i:s", $dateToConvert);
            $paymentDate = date_format($t, "h:i A");

            return $paymentDate;
        } catch (\Exception $e) {
            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return "";
        }
    }

    public static function getCurrentMysqlDate() {
        $current = new \DateTime(Constants::AUTHORIZATION_COMPARISON_DATE_INTERVAL, new \DateTimeZone('Africa/Nairobi'));
        $mysqlDate = $current->format("Y-m-d H:i:s");

        return $mysqlDate;
    }

    public static function formatMessage($message, Transactions $transactionModel, $artistModel, $customerModel, $amount) {
        $message = str_replace("*AMOUNT", "" . number_format($amount, 2), $message);

        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
            $message = str_replace("*CHARGE", "" . number_format($transactionModel->charge, 2), $message);
            $message = str_replace("*BANKNAME", $transactionModel->entityName, $message);
            $message = str_replace("*ACCREF", $transactionModel->accountRef, $message);
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            $message = str_replace("*CHARGE", "" . number_format($transactionModel->charge, 2), $message);
            $message = str_replace("*RECIPIENTNAME", $transactionModel->entityName, $message);
            $message = str_replace("*RECIPIENTNUMBER", $transactionModel->entityNumber, $message);
        }

        if ($transactionModel->paymentRef != null && $transactionModel->paymentRef !== "") {
            $message = str_replace("*TRANSREF", $transactionModel->paymentRef, $message);
        }

        if ($transactionModel->paymentDate != null && $transactionModel->paymentDate !== "") {
            $message = str_replace("*TRANSDATE", Utils::getPaymentDateOnly($transactionModel->paymentDate), $message);
            $message = str_replace("*TRANSTIME", Utils::getPaymentTimeOnly($transactionModel->paymentDate), $message);
        }

        if ($artistModel != null) {
            $message = str_replace("*ARTIST_NAME", $artistModel->name, $message);
        }

        if ($customerModel != null) {
            $message = str_replace("*CUSTOMER_NAME", $customerModel->name, $message);
        }

        return $message;
    }

    public static function generatePurchaseContentMessage(Transactions $transactionModel, $artistModel, $customerModel, $amount) {
        $message = Constants::MESSAGE_TEMPLATE_SUCCESS_PURCHASE_CONTENT;

        return Utils::formatMessage($message, $transactionModel, $artistModel, $customerModel, $amount);
    }

    public static function generateDonateMessage(Transactions $transactionModel, $artistModel, $customerModel, $amount) {
        $message = Constants::MESSAGE_TEMPLATE_SUCCESS_DONATE_TO_ARTIST;

        return Utils::formatMessage($message, $transactionModel, $artistModel, $customerModel, $amount);
    }

    public static function generateSuccessCustomerMessage(Transactions $transactionModel, $artistModel, $customerModel, $amount) {
        $message = "";
        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
            $message = Constants::MESSAGE_TEMPLATE_SUCCESS_WITHDRAW_BANK;
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            $message = Constants::MESSAGE_TEMPLATE_SUCCESS_WITHDRAW_MPESA;
        }

        return Utils::formatMessage($message, $transactionModel, $artistModel, $customerModel, $amount);
    }

    public static function generateFailureCustomerMessage(Transactions $transactionModel, $artistModel, $customerModel, $amount) {
        $message = "";
        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
            $message = Constants::MESSAGE_TEMPLATE_FAILURE_WITHDRAW_BANK;
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            $message = Constants::MESSAGE_TEMPLATE_FAILURE_WITHDRAW_MPESA;
        }

        return Utils::formatMessage($message, $transactionModel, $artistModel, $customerModel, $amount);
    }

    public static function getPaymentGatewayTimestamp() {
//        $current = new \DateTime(Constants::AUTHORIZATION_COMPARISON_DATE_INTERVAL, new \DateTimeZone('Africa/Nairobi'));
//        $mysqlDate = $current->format("Y-m-d H:i:s");

        return "20214816134805";
    }

    public static function getPaymentGatewayTransactionReference($transactionModel) {

        return $transactionModel->id;
    }

    public static function extractPaymentRecipientName($name) {
        if ($name == null || $name === "") {
            return "";
        }
        $nameArr = explode("-", $name);

        if (count($nameArr) > 1) {
            $name = trim($nameArr[1]);
        }

        return $name;
    }

    public static function extractPaymentCustomerName($name) {
        $name = str_replace("*", " ", $name);

        return $name;
    }

    public static function extractPaymentAccountRef($accountRef) {
        $accountRef = trim($accountRef);

        return $accountRef;
    }

    public static function getTransactionCharge(Transactions $transactionModel) {
        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            return Constants::TRANSACTION_CHARGE_WITHDRAW_MPESA;
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
            return Constants::TRANSACTION_CHARGE_WITHDRAW_BANK;
        } else {
            return 0;
        }
    }

    public static function logTransactionCharge($transactionModel) {
        $transactionChargeModel = new Transactions();
        $transactionChargeModel->relatedTransactionId = $transactionModel->id;
        $transactionChargeModel->artistId = Yii::$app->user->identity->artistId;
        $transactionChargeModel->transactionType = Constants::TRANSACTION_TYPE_CHARGE;
        $transactionChargeModel->amount = Utils::getTransactionCharge($transactionModel);

        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            $transactionChargeModel->message = "Transaction Charge [M-PESA]";
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
            $transactionChargeModel->message = "Transaction Charge [Bank]";
        } else {
            $transactionChargeModel->message = "Transaction Charge";
        }

        $transactionChargeModel->status = Constants::STATUS_CHARGE;
        $transactionChargeModel->insertedBy = Yii::$app->user->identity->id;
        $transactionChargeModel->dateInserted = new \yii\db\Expression('NOW()');

        $transactionChargeModel->save();

        return $transactionChargeModel;
    }

    public static function logTransactionReversal(Transactions $transactionModel) {
        $transactionReversalModel = new Transactions();
        $transactionReversalModel->relatedTransactionId = $transactionModel->id;
        $transactionReversalModel->artistId = $transactionModel->artistId;
        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_CHARGE) {
            $transactionReversalModel->transactionType = Constants::TRANSACTION_TYPE_REVERSE_CHARGE;
            $transactionReversalModel->message = "Reverse Charge";
        } else {
            $transactionReversalModel->transactionType = Constants::TRANSACTION_TYPE_CHARGE;
            $transactionReversalModel->message = "Reverse Transaction";
        }
        $transactionReversalModel->amount = $transactionModel->amount;

        $transactionReversalModel->status = Constants::STATUS_REVERSAL;
        $transactionReversalModel->insertedBy = !Yii::$app->user->isGuest ? Yii::$app->user->identity->id : $transactionModel->insertedBy;
        $transactionReversalModel->dateInserted = new \yii\db\Expression('NOW()');

        $transactionReversalModel->save();

        return $transactionReversalModel;
    }

    public static function initiateWithdrawal(Transactions $transactionModel) {
        $dbTransaction = \app\models\Transactions::getDb()->beginTransaction();
        $artistBalanceModel = null;
        try {
            $sql = 'select * from artistBalances where artistId = :artistId';
            $artistBalanceModel = ArtistBalances::findBySql($sql, [':artistId' => $transactionModel->artistId])
                    ->one();

            $artistBalanceModel->balance = $artistBalanceModel->balance - abs($transactionModel->amount);
            $artistBalanceModel->update();

            $transactionChargeModel = self::logTransactionCharge($transactionModel);

            $artistBalanceModel->balance = $artistBalanceModel->balance - $transactionChargeModel->amount;
            $artistBalanceModel->update();

            $transactionModel->artistBalance = $artistBalanceModel->balance;
            $transactionModel->statusMessage = "Withdrawal Initiated";
            $transactionModel->status = Constants::STATUS_TRANSACTION_INITIATED;
            $transactionModel->charge = $transactionChargeModel->amount;
            $transactionModel->save();

            $transactionChargeModel->artistBalance = $artistBalanceModel->balance;
            $transactionChargeModel->save();

            $dbTransaction->commit();

            return true;
        } catch (\Exception $e) {
            $dbTransaction->rollBack();

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        } catch (\Throwable $e) {
            $dbTransaction->rollBack();

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        }
    }

    public static function reverseWithdrawal($model) {
        $transactionsList = Transactions::find()
                ->where(
                        ['or',
                                ['id' => $model->id],
                                ['relatedTransactionId' => $model->id]
                ])
                ->orderBy("id DESC")
                ->all();

        $dbTransaction = \app\models\Transactions::getDb()->beginTransaction();
        $artistBalanceModel = null;
        try {
            $sql = 'select * from artistBalances where artistId = :artistId';
            $artistBalanceModel = ArtistBalances::findBySql($sql, [':artistId' => $model->artistId])
                    ->one();

            foreach ($transactionsList as $transactionModel) {
                $transactionReversalModel = self::logTransactionReversal($transactionModel);

                $artistBalanceModel->balance = $artistBalanceModel->balance + abs($transactionReversalModel->amount);
                $artistBalanceModel->update();

                $transactionReversalModel->artistBalance = $artistBalanceModel->balance;
                $transactionReversalModel->update();
            }

            $dbTransaction->commit();

            return true;
        } catch (\Exception $e) {
            $dbTransaction->rollBack();

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        } catch (\Throwable $e) {
            $dbTransaction->rollBack();

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        }
    }

    public static function completePurchaseOrder(Transactions $transactionModel) {
        $itemsList = OrderItems::find()
                ->where(
                        ['and',
                                ['orderId' => $transactionModel->order->id],
                                ['status' => Constants::STATUS_ACTIVE]
                ])
                ->orderBy("id ASC")
                ->all();

        $dbTransaction = \app\models\Transactions::getDb()->beginTransaction();

        try {
            foreach ($itemsList as $item) {
                try {
                    $content = Content::findOne($item->contentId);
                    if (!$content) {
                        Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $item->contentId);

                        continue;
                    }

                    $customerContent = new CustomerContent();
                                        $customerContent->customerId = $transactionModel->order->customerId;
                                        $customerContent->orderId = $item->orderId;
                                        $customerContent->contentId = $item->contentId;
                                        $customerContent->status = Constants::STATUS_ACTIVE;

                                        $customerContent->insertedBy = 0;
                                        $customerContent->dateInserted = new \yii\db\Expression('NOW()');

                                        $customerContent->save();

                    		            $content->purchases = $content->purchases + 1;
                    		            $grossPrice = $content->price;
                                        $exciseDuty =( $grossPrice / 1.15) * 0.15;
                                        $netPrice = $grossPrice - $exciseDuty;

                                        $dignifyCommission = 0.15 * $netPrice;

                                        $artistEarnings = $netPrice - $dignifyCommission;

                    		            $content->totalTaxes = $content->totalTaxes + $exciseDuty;

                    		            $content->totalPurchases = $content->totalPurchases + $grossPrice;

                                        $content->totalEarnings = $content->totalEarnings + $artistEarnings;

                                        $content->totalCommissions = $content->totalCommissions + $dignifyCommission;
                                        $content->save();
                } catch (\Exception $e) {
                    Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

                    continue;
                }
            }

	    $artistBalanceModel = ArtistBalances::findOne(['artistId' => $transactionModel->artistId]);

	    $artistBalanceModel->balance = $artistBalanceModel->balance + abs($transactionModel->amount);
            $artistBalanceModel->update();

	    $transactionModel->artistBalance = $artistBalanceModel->balance;

            $transactionModel->order->status = Constants::STATUS_ACTIVE;
            $transactionModel->order->paymentRef =1; // $transactionModel->paymentRef;
            $transactionModel->order->save();

            $transactionModel->status = Constants::STATUS_ACTIVE;
            $transactionModel->save();

            $dbTransaction->commit();

            return true;
        } catch (\Exception $e) {
            $dbTransaction->rollBack();

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        } catch (\Throwable $e) {
            $dbTransaction->rollBack();

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        }
    }

    public static function getLogPrefix() {
        return "SOLN| ";
    }

    public static function displayHomePage() {
        return Yii::$app->response->redirect(['site']);
    }

    public static function displayContentPage() {
        return Yii::$app->response->redirect(['content']);
    }

    public static function displayCreateReleaseContentPage($releaseId) {
        return Yii::$app->response->redirect(['content/create-release-content', 'releaseid' => $releaseId]);
    }

    public static function displayReleasesPage() {
        return Yii::$app->response->redirect(['releases']);
    }

    public static function displayUsersPage() {
        return Yii::$app->response->redirect(['user']);
    }

    public static function displayChangeOtpPage($username) {
        return Yii::$app->response->redirect(['user/changeotp', 'username' => $username]);
    }

    public static function displayCompleteWithdrawalPage($transactionId) {
        return Yii::$app->response->redirect(['transactions/complete-withdraw', 'tid' => $transactionId]);
    }

    public static function displayResetPassword($email) {
        return Yii::$app->response->redirect(['user/resetpassword', 'email' => $email]);
    }

    public static function displayLoginPage() {
        return Yii::$app->response->redirect(['site/login']);
    }

    public static function getPhotosResourceFullPath($filename) {
        if ($filename == null || $filename === "") {
            return "";
        }
        return Url::base(true) . '/uploads/' . $filename;
        //return 'https://6332a498e960.ngrok.app/uploads/' . $filename;
    }

    public static function getContentResourceFullPath($filename) {
        if ($filename == null || $filename === "") {
            return "";
        }
   return Url::base(true) . '/uploads/' . $filename;
//        return 'http://3d4d-105-167-0-53.ngrok.io/uploads/' . $filename;
       // return 'http://momentodeck.com/kcb_merchants/tende_1.mp4'; //'http://momentodeck.com/kcb_merchants/song1.mp3'
    }

    public static function getRsaPublicKey() {
        $fp = fopen(Constants::RSA_PUBLIC_KEY_PATH, "r");

        $rsaKey = fread($fp, 8192);

        fclose($fp);

        $publicKey = openssl_get_publickey($rsaKey);

        if (!$publicKey) {
            throw new Exception("could not generate public key");
        }

        return $publicKey;
    }

    public static function encryptData($publicKey, $plainData) {
        $encryptedDataEncoded = "";
        $encryptedData = "";

        openssl_public_encrypt($plainData, $encryptedData, $publicKey);


        if (!empty($encryptedData)) {

            $encryptedDataEncoded = bin2hex($encryptedData);

            return $encryptedDataEncoded;
        } else {

            throw new Exception("could not encrypt data");
        }
    }

    public static function freePublicKey($publicKey) {
        openssl_free_key($publicKey);
    }

    public static function getDigest($data) {
        $hashedData = hash('md5', $data);

        return $hashedData;
    }

public static function sendSms($destination, $message) {
    Yii::info(Utils::getLogPrefix() .'Initializing SMS request', 'sms');
  Yii::info('CURL options set', 'sms');

    Yii::info(Utils::getLogPrefix() .'Sending SMS message: ' . $message . ' to destination: ' . $destination, 'sms');

    Yii::info('CURL connection closed', 'sms');

    $response = true;
    return $response;
}


//     public static function processPaymentRequest(Transactions $transactionModel, $artistModel) {
//         $publicKey = Utils::getRsaPublicKey();
//         if (!$publicKey) {
//             return json_encode(array('status' => "FAILURE", 'responseMessage' => 'An error occurred while processing your request..'));
//         }
//
//         $apiResponse = Utils::submitPaymentRequest($publicKey, $transactionModel, $artistModel);
//
//         Utils::freePublicKey($publicKey);
//
//         return $apiResponse;
//     }

    public static function processPaymentRequest(Transactions $transactionModel, $artistModel) {
        Yii::info(Utils::getLogPrefix() . 'Starting processPaymentRequest with transaction ID: ' . $transactionModel->id);

        $publicKey = Utils::getRsaPublicKey();
        if (!$publicKey) {
            Yii::error(Utils::getLogPrefix() . 'Failed to retrieve RSA public key');
            return json_encode(array('status' => "FAILURE", 'responseMessage' => 'An error occurred while processing your request..'));
        }

        Yii::info(Utils::getLogPrefix() . 'Successfully retrieved RSA public key');
        Yii::info(Utils::getLogPrefix() . 'Submitting payment request for transaction ID: ' . $transactionModel->id);

        $apiResponse = Utils::submitPaymentRequest($publicKey, $transactionModel, $artistModel);

        if ($apiResponse) {
            Yii::info(Utils::getLogPrefix() . 'Payment request submitted. API response: ' . json_encode($apiResponse));
        } else {
            Yii::error(Utils::getLogPrefix() . 'Payment request failed. API response is null or invalid.');
        }

        Utils::freePublicKey($publicKey);
        Yii::info(Utils::getLogPrefix() . 'Freed RSA public key');

        return $apiResponse;
    }


    public static function submitPaymentRequest($publicKey, Transactions $transactionModel, $artistModel) {
        Yii::info(Utils::getLogPrefix() . '....submitPaymentRequest::');

        $msisdn = "";
        $recipient_account = "";
        $serviceCode = "";
        $username = Constants::PAYMENTS_GATEWAY_USERNAME;
        $password = Constants::PAYMENTS_GATEWAY_PASSWORD;
        $paybill = Constants::SOLUTION_MPESA_PAYBILL;
        $amount = strval(abs($transactionModel->amount));
        $timestamp = Utils::getPaymentGatewayTimestamp();
        $transactionReference = Utils::getPaymentGatewayTransactionReference($transactionModel);

        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_PURCHASE_CONTENT) {
            $msisdn = $transactionModel->entityNumber;
            $recipient_account = $transactionModel->accountRef;
            $serviceCode = Constants::TRANSACTION_SERVICE_STK_PUSH;
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_BANK) {
            $bank = \app\models\Banks::findOne($transactionModel->entityNumber);
            if ($bank == null) {
                return json_encode(array('status' => "FAILURE", 'responseMessage' => 'An error occurred while processing your request'));
            }

            $paybill = $bank->code;
            $msisdn = $artistModel->phonenumber;
            $recipient_account = $transactionModel->accountRef;
            $serviceCode = Constants::TRANSACTION_SERVICE_PAYBILL;
        } else if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            $msisdn = $transactionModel->entityNumber;
            $recipient_account = $transactionModel->entityNumber;
            $serviceCode = Constants::TRANSACTION_SERVICE_SEND_MPESA;
        }

        $uniqueRef = $serviceCode . $timestamp . $transactionReference . $password;

        $uniqueRef = Utils::getDigest($uniqueRef);

        $uniqueRef_e = Utils::encryptData($publicKey, $uniqueRef);
        $transactionReference_e = Utils::encryptData($publicKey, $transactionReference);
        $amount_e = Utils::encryptData($publicKey, $amount);
        $recipient_account_e = Utils::encryptData($publicKey, $recipient_account);
        $paybill_e = Utils::encryptData($publicKey, $paybill);
        $msisdn_e = Utils::encryptData($publicKey, $msisdn);
        $username_e = Utils::encryptData($publicKey, $username);
        $password_e = Utils::encryptData($publicKey, $password);
        $timestamp_e = Utils::encryptData($publicKey, $timestamp);

        $serviceRequest = array(
            'account_number' => $recipient_account_e,
            'amount' => $amount_e,
            'recipient_account' => $recipient_account_e,
            'source_paybill' => $paybill_e,
            'pay_bill_number' => $paybill_e,
            'paybill_number' => $paybill_e,
            'recipient_mobile_number' => $recipient_account_e
        );

        if ($transactionModel->transactionType == Constants::TRANSACTION_TYPE_WITHDRAW_TO_MPESA) {
            $serviceRequest['recipient_mobile_number'] = $recipient_account_e;
        }

        $requestArr = array(
            'uniqueReference' => $uniqueRef_e,
            'transactionReference' => $transactionReference_e,
            'msisdn' => $msisdn_e,
            'username' => $username_e,
            'Password' => $password_e,
            'timestamp' => $timestamp_e,
            'text' => $serviceRequest
        );

        $jsonRequest = json_encode($requestArr);

        $url = ApiConstants::API_ENDPOINT_PAYMENT_GATEWAY . $transactionReference . "/" . $serviceCode;

        Yii::info(Utils::getLogPrefix() . '....submitPaymentRequest...url::' . $url);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $jsonRequest,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        if (!$response || $response == null || $response === "") {
            return json_encode(array('status' => "FAILURE", 'responseMessage' => 'An error occurred while processing your request..'));
        }

        return json_decode($response);
    }

    public static function sendFcmMessage($fcmToken, $title, $message, $dataArr) {
        $accessToken = Utils::fetchFcmAccessToken();

        $messageArr = array(
            'token' => $fcmToken,
//            'notification' => array(
//                'body' => $message,
//                'title' => $title
//            )
        );

        if ($dataArr != null) {
            $messageArr['data'] = $dataArr;
        }

        $request = array(
            'message' => $messageArr
        );

        $jsonRequest = json_encode($request);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => ApiConstants::FCM_API_ENDPOINT,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $jsonRequest,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $accessToken
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }

    private static function fetchFcmAccessToken() {
        //set_include_path(Yii::$app->BasePath  . '/vendor/google/apiclient/src');
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . Constants::GOOGLE_APPLICATION_CREDENTIALS_FILE_PATH);
        $scope = Constants::GOOGLE_FCM_MESSAGING_SCOPE_URL;
        $client = new \Google_Client();
        $client->setScopes($scope);
        $client->useApplicationDefaultCredentials();

        $tokenArr = $client->fetchAccessTokenWithAssertion();

        $accessToken = $tokenArr['access_token'];

        return $accessToken;
    }

}
