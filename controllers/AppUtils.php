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
use app\models\Transactions;
use app\models\Artists;
use app\models\ContentCategories;
use app\models\Customers;
use app\models\Banks;
use app\models\Orders;
use app\models\Releases;
use app\models\OrderItems;
use app\models\Content;
use app\models\CustomerContent;
use app\models\CustomerAuth;
use app\models\CustomerLikes;
use app\models\CustomerViews;
use app\models\Playlists;
use app\models\PlaylistItems;

/**
 * Description of Utils
 *
 * @author root
 */
class AppUtils {

    const APP_USERNAME = "solution";
    const APP_PASSWORD = '123qwertx';
    const REQUEST_TYPE_REGISTER = "REGISTER";
    const REQUEST_TYPE_LOGIN = "LOGIN";
    const REQUEST_TYPE_COMPLETE_LOGIN = "COMPLETELOGIN";
    const REQUEST_TYPE_FETCH_CONTENT = "FETCHCONTENT";
    //TODO: ADD FOR SEARCH
    const REQUEST_TYPE_SEARCH_CONTENT = "SEARCHCONTENT";
    const REQUEST_TYPE_FETCH_RELEASES = "FETCHRELEASES";
    const REQUEST_TYPE_FETCH_ARTISTS = "FETCHARTISTS";
    const REQUEST_TYPE_FETCH_CATEGORY = "FETCHCATEGORY";
    const REQUEST_TYPE_FETCH_RELEASE_SONGS = "FETCHRELEASESONGS";
    const REQUEST_TYPE_PURCHASE_CONTENT = "PURCHASECONTENT";
    const REQUEST_TYPE_FETCH_PURCHASE_HISTORY = "FETCHPURCHASEHISTORY";
    const REQUEST_TYPE_RECORD_ACTIVITY_VIEW = "RECORDACTIVITYVIEW";
    const REQUEST_TYPE_RECORD_ACTIVITY_LIKE = "RECORDACTIVITYLIKE";
    const REQUEST_TYPE_FETCH_PLAYLISTS = "FETCHPLAYLISTS";
    const REQUEST_TYPE_FETCH_RECENT = "FETCHRECENT";
    const REQUEST_TYPE_FETCH_PURCHASED = "FETCHPURCHASED";
    const REQUEST_TYPE_FETCH_FAVORITES = "FETCHFAVORITES";
    const REQUEST_TYPE_UPDATE_PLAYLIST = "UPDATEPLAYLIST";
    const REQUEST_TYPE_ADD_TO_PLAYLIST = "ADDTOPLAYLIST";
    const REQUEST_TYPE_REMOVE_FROM_PLAYLIST = "REMOVEFROMPLAYLIST";
    const REQUEST_TYPE_SYNC_USER_FCM_TOKEN = "SYNCUSERTOKEN";

    public static function processRegistrationRequest($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process registration request::');

        $phoneNumber = trim($detailsArr['phone']);
        $name = trim($detailsArr['name']);
        $alias = trim($detailsArr['alias']);

        $customer = AppUtils::logCustomer($phoneNumber, $name, $alias);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'could not create customer::');

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing registration request'));
        }

        $authCode = Utils::generatePassword();
        //echo $authCode;
        $hashedAuthCode = Utils::hashPassword($authCode);

        AppUtils::logCustomerAuth($customer, $hashedAuthCode);

        $message = "Dear " . $name . ", you have been registered; one time password: " . $authCode . ".\n" . Constants::APP_HASH_STRING;

        Utils::sendSms($phoneNumber, $message);

        Yii::info(Utils::getLogPrefix() . "Registration initiated success.");

        return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
            Constants::API_RESPONSE_KEY_MESSAGE => 'Registration successful'));
    }

    public static function processLoginRequest($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process login request::');

        $phoneNumber = trim($detailsArr['phone']);

        $customer = Customers::find()->where([
                    'username' => $phoneNumber
                ])->one();

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'could not find customer using phone::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'Profile does not exist. Please use the Sign up option to register'));
        }

        $authCode = Utils::generatePassword();
        //echo $authCode;
        $hashedAuthCode = Utils::hashPassword($authCode);

        AppUtils::logCustomerAuth($customer, $hashedAuthCode);

        $message = "Dear " . $customer->name . ", one time password: " . $authCode . ".\n" . Constants::APP_HASH_STRING;

        Utils::sendSms($phoneNumber, $message);

        Yii::info(Utils::getLogPrefix() . "Login initiated success.");

        return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
            Constants::API_RESPONSE_KEY_MESSAGE => 'Login initiated success'));
    }

    public static function processCompleteLoginRequest($detailsArr) {
    Yii::info(Utils::getLogPrefix() . 'process complete login request::');

    $phoneNumber = trim($detailsArr['phone']);
    $authCode = trim($detailsArr['authcode']);

    $customer = Customers::find()->where([
        'username' => $phoneNumber
    ])->one();

    if (!$customer) {
        Yii::error(Utils::getLogPrefix() . 'could not find customer using phone::' . $phoneNumber);
        return json_encode([
            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
            Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'
        ]);
    }

    $customerAuth = CustomerAuth::find()->where([
        'customerId' => $customer->id,
        'status' => Constants::STATUS_PENDING_AUTHORIZATION
    ])->orderBy('id DESC')->limit(1)->one();

    if (!$customerAuth) {
        Yii::error(Utils::getLogPrefix() . 'could not find customer auth using cid::' . $customer->id);
        return json_encode([
            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
            Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'
        ]);
    }

    // Check the provided authorization code
    $hashedAuthCode = $customerAuth->authCode;
    if (!Yii::$app->getSecurity()->validatePassword($authCode, $hashedAuthCode)) {
        Yii::error(Utils::getLogPrefix() . "Invalid authorization code. Please try again.");
        return json_encode([
            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
            Constants::API_RESPONSE_KEY_MESSAGE => 'Invalid authorization code. Please try again.'
        ]);
    }

    // Set the default timezone (ensure consistency)
    date_default_timezone_set('UTC');

    // Fetch the stored datetime and the current datetime with explicit timezone
    $storedDateTime = new \DateTime($customerAuth->dateInserted, new \DateTimeZone('UTC'));
    $currentDateTime = new \DateTime('now', new \DateTimeZone('UTC'));

    Yii::info('Stored DateTime: ' . $storedDateTime->format('Y-m-d H:i:s'));
    Yii::info('Current DateTime: ' . $currentDateTime->format('Y-m-d H:i:s'));

    // Calculate the time difference between the stored and current DateTime
    $interval = $storedDateTime->diff($currentDateTime);
    Yii::info("Time difference between stored and current: " . $interval->format('%H:%I:%S'));

    // Set an expiration limit of 1 minute (can be adjusted if needed)
    $expirationLimit = new \DateInterval('PT1M');  // 1-minute window for expiration
    $expirationTime = clone $storedDateTime;
    $expirationTime->add($expirationLimit);

    // Check if the code has expired
    if ($currentDateTime > $expirationTime) {
        Yii::error(Utils::getLogPrefix() . "Authorization code has expired. Please try again.");

        $customerAuth->status = Constants::STATUS_AUTHORIZATION_CODE_EXPIRED;
        $customerAuth->save();

        return json_encode([
            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
            Constants::API_RESPONSE_KEY_MESSAGE => 'Authorization code has expired. Please try again.'
        ]);
    }

    // If the code is still valid, mark it as active
    $customerAuth->status = Constants::STATUS_ACTIVE;
    $customerAuth->save();

    $customerArr = [
        'name' => $customer->name,
        'phone' => $customer->username,
        'alias' => $customer->alias,
        'photo' => $customer->photoUrl ?? "",
    ];

    Yii::info(Utils::getLogPrefix() . "Complete login success.");

    return json_encode([
        Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
        Constants::API_RESPONSE_KEY_MESSAGE => 'Request successful',
        Constants::API_RESPONSE_KEY_DATA => $customerArr
    ]);
}
//
//     public static function processPurchaseContent($detailsArr) {
//         Yii::info(Utils::getLogPrefix() . 'process purchase content request::');
//
// //         $phoneNumber = trim($detailsArr['phone']);
// //         $authCode = trim($detailsArr['authcode']);
// //         $orderPhone = trim($detailsArr['orderphone']);
// //         $orderName = trim($detailsArr['ordername']);
// //         $orderItemsStr = is_string($detailsArr['orderitems']) ? trim($detailsArr['orderitems']) : '';
// //         //$orderItemsStr = trim($detailsArr['orderitems']);
// //         $artistId = intval(trim($detailsArr['artistid']));
// //         $orderType = intval(trim($detailsArr['ordertype']));
//
//         $phoneNumber = is_string($detailsArr['phone']) ? trim($detailsArr['phone']) : '';
//         $authCode = is_string($detailsArr['authcode']) ? trim($detailsArr['authcode']) : '';
//         $orderPhone = is_string($detailsArr['orderphone']) ? trim($detailsArr['orderphone']) : '';
//         $orderName = is_string($detailsArr['ordername']) ? trim($detailsArr['ordername']) : '';
//         $orderItemsStr = is_string($detailsArr['orderitems']) ? trim($detailsArr['orderitems']) : '';
//         $artistId = isset($detailsArr['artistid']) ? intval(trim($detailsArr['artistid'])) : 0;
//         $orderType = isset($detailsArr['ordertype']) ? intval(trim($detailsArr['ordertype'])) : 0;
//
//
//
//         $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);
//
//         if (!$customer) {
//             Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);
//
//             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
//         }
//
//         $orderModel = AppUtils::logOrder($customer, $orderName, $orderType, $artistId);
//         if (!$orderModel) {
//             Yii::error(Utils::getLogPrefix() . 'could not log order::');
//
//             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while creating order'));
//         }
//
//         if ($orderType == Constants::ORDER_TYPE_ID_DONATE) {
//             Yii::info(Utils::getLogPrefix() . 'type: [DONATE]');
//
//             $itemsCount = 1;
//             $totalAmount = floatval(trim($detailsArr['totalamt']));
//         } else {
//
//             Yii::info(Utils::getLogPrefix() . 'type: [PURCHASE CONTENT]...orderItemsStr::' . $orderItemsStr);
//
//             $orderItems = json_decode($orderItemsStr);
//
//             $itemsCount = 0;
//             $totalAmount = 0;
//
//             foreach ($orderItems as $item) {
//                 $item = trim($item);
//                 $prefix = substr($item, 0, 3);
//                 if ($prefix == "RID") {
//                     $releaseIdStr = substr($item, 4);
//                     $rid = intval($releaseIdStr);
//                     $release = Releases::findOne($rid);
//                     if (!$release) {
//                         Yii::error(Utils::getLogPrefix() . 'could not fetch release using id::' . $rid);
//
//                         return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                             Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                     }
//
//                     $contentList = Content::find()->where(['releaseId' => $release->id])->all();
//
//                     foreach ($contentList as $content) {
//                         $orderItemModel = AppUtils::logOrderItem($orderModel, $content);
//
//                         if (!$orderItemModel) {
//                             Yii::error(Utils::getLogPrefix() . 'could not create order item::');
//
//                             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                         }
//                         $itemsCount++;
//                     }
//                     $totalAmount = $totalAmount + $release->price;
//                 } else {
//                     $contentIdStr = substr($item, 4);
//                     $cid = intval($contentIdStr);
//                     $content = Content::findOne($cid);
//                     if (!$content) {
//                         Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $cid);
//
//                         return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                             Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                     }
//
//                     $orderItemModel = AppUtils::logOrderItem($orderModel, $content);
//
//                     if (!$orderItemModel) {
//                         Yii::error(Utils::getLogPrefix() . 'could not create order item::');
//
//                         return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                             Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                     }
//                     $itemsCount++;
//                     $totalAmount = $totalAmount + $orderItemModel->amount;
//                 }
//             }
//         }
//
//         $orderModel->totalAmount = $totalAmount;
//         $orderModel->itemsCount = $itemsCount;
//         $orderModel->update();
//
//         $transactionModel = AppUtils::logPurchaseOrderTransaction($orderModel, $customer, $orderPhone);
//
//         if (!$transactionModel) {
//             Yii::error(Utils::getLogPrefix() . 'could not create order transaction::');
//
//             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//         }
//
//         Yii::info(Utils::getLogPrefix() . 'Logged purchase order...now invoke payments gateway::');
//
//         $paymentResponse = Utils::processPaymentRequest($transactionModel, null);
//
//         if ($paymentResponse->status === "ACK_ACCEPTED") {
//             Yii::info(Utils::getLogPrefix() . 'sent stk push request::');
//
//             $transactionModel->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
//             $transactionModel->statusMessage = "Purchase request initiated";
//             $transactionModel->save();
//
//             $orderModel->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
//             $orderModel->save();
//
//             Yii::info(Utils::getLogPrefix() . "Purchase initiated successfully.");
//
//             return json_encode(
//                     array(
//                         Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
//                         Constants::API_RESPONSE_KEY_MESSAGE => 'Please wait to enter your M-PESA Pin',
//                         Constants::API_RESPONSE_KEY_DATA => $orderModel->id
//                     )
//             );
//         } else {
//             Yii::error(Utils::getLogPrefix() . 'could send stk push request::');
//
//             $transactionModel->statusMessage = "Withdrawal request failed::" . $paymentResponse->responseMessage;
//             $transactionModel->save();
//         }
//     }


    public static function processPurchaseContent($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process purchase content request::');

        $phoneNumber = is_string($detailsArr['phone']) ? trim($detailsArr['phone']) : '';
        $authCode = is_string($detailsArr['authcode']) ? trim($detailsArr['authcode']) : '';
        $orderPhone = is_string($detailsArr['orderphone']) ? trim($detailsArr['orderphone']) : '';
        $orderName = is_string($detailsArr['ordername']) ? trim($detailsArr['ordername']) : '';
        $orderItemsStr = isset($detailsArr['orderitems']) ? $detailsArr['orderitems'] : [];
        $artistId = isset($detailsArr['artistid']) ? intval(trim($detailsArr['artistid'])) : 0;
        $orderType = isset($detailsArr['ordertype']) ? intval(trim($detailsArr['ordertype'])) : 0;

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(
                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'
            ));
        }

        $orderModel = AppUtils::logOrder($customer, $orderName, $orderType, $artistId);
        if (!$orderModel) {
            Yii::error(Utils::getLogPrefix() . 'could not log order::');

            return json_encode(array(
                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while creating order'
            ));
        }

        if ($orderType == Constants::ORDER_TYPE_ID_DONATE) {
            Yii::info(Utils::getLogPrefix() . 'type: [DONATE]');

            $itemsCount = 1;
            $totalAmount = floatval(trim($detailsArr['totalamt']));
        } else {
            Yii::info(Utils::getLogPrefix() . 'type: [PURCHASE CONTENT]...orderItemsStr::' . json_encode($orderItemsStr));

            if (empty($orderItemsStr)) {
                Yii::error(Utils::getLogPrefix() . 'orderitems is empty or invalid::');
                return json_encode(array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Order items are missing or invalid'
                ));
            }

            $itemsCount = 0;
            $totalAmount = 0;

            foreach ($orderItemsStr as $item) {
                $item = trim($item);
                $prefix = substr($item, 0, 3);

                if ($prefix == "RID") {
                    $releaseIdStr = substr($item, 4);
                    $rid = intval($releaseIdStr);
                    $release = Releases::findOne($rid);
                    if (!$release) {
                        Yii::error(Utils::getLogPrefix() . 'could not fetch release using id::' . $rid);

                        return json_encode(array(
                            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                            Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'
                        ));
                    }

                    $contentList = Content::find()->where(['releaseId' => $release->id])->all();

                    foreach ($contentList as $content) {
                        $orderItemModel = AppUtils::logOrderItem($orderModel, $content);

                        if (!$orderItemModel) {
                            Yii::error(Utils::getLogPrefix() . 'could not create order item::');

                            return json_encode(array(
                                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'
                            ));
                        }
                        $itemsCount++;
                    }
                    $totalAmount += $release->price;
                } else {
                    $contentIdStr = substr($item, 4);
                    $cid = intval($contentIdStr);
                    $content = Content::findOne($cid);
                    if (!$content) {
                        Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $cid);

                        return json_encode(array(
                            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                            Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'
                        ));
                    }

                    $orderItemModel = AppUtils::logOrderItem($orderModel, $content);

                    if (!$orderItemModel) {
                        Yii::error(Utils::getLogPrefix() . 'could not create order item::');

                        return json_encode(array(
                            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                            Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'
                        ));
                    }
                    $itemsCount++;
                    $totalAmount += $orderItemModel->amount;
                }
            }
        }

        $orderModel->totalAmount = $totalAmount;
        $orderModel->itemsCount = $itemsCount;
        $orderModel->update();

        $transactionModel = AppUtils::logPurchaseOrderTransaction($orderModel, $customer, $orderPhone);

        if (!$transactionModel) {
            Yii::error(Utils::getLogPrefix() . 'could not create order transaction::');

            return json_encode(array(
                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'
            ));
        }

        Yii::info(Utils::getLogPrefix() . 'Logged purchase order...now invoke payments gateway::');

        $paymentResponse = Utils::processPaymentRequest($transactionModel, null);

        if ($paymentResponse) {
            Yii::info(Utils::getLogPrefix() . 'Received payment response: ' . json_encode($paymentResponse));
        } else {
            Yii::error(Utils::getLogPrefix() . 'Payment response is null or invalid');
        }


        if ($paymentResponse && isset($paymentResponse->status) && $paymentResponse->status === "ACK_ACCEPTED") {
            Yii::info(Utils::getLogPrefix() . 'sent stk push request::');

            $transactionModel->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
            $transactionModel->statusMessage = "Purchase request initiated";
            $transactionModel->save();

            $orderModel->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
            $orderModel->save();

            Yii::info(Utils::getLogPrefix() . "Purchase initiated successfully.");

            return json_encode(array(
                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                Constants::API_RESPONSE_KEY_MESSAGE => 'Please wait to enter your M-PESA Pin',
                Constants::API_RESPONSE_KEY_DATA => $orderModel->id
            ));
        } else {
            Yii::error(Utils::getLogPrefix() . 'could not send stk push request::');

            $responseMessage = isset($paymentResponse->responseMessage) ? $paymentResponse->responseMessage : "Unknown error";
            $transactionModel->statusMessage = "Mpesa Prompt request failed::" . $responseMessage;
            $transactionModel->save();

            return json_encode(array(
                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing the payment'
            ));
        }
    }



//     public static function processPurchaseContent($detailsArr) {
//         Yii::info(Utils::getLogPrefix() . 'process purchase content request::');
//
//         $phoneNumber = is_string($detailsArr['phone']) ? trim($detailsArr['phone']) : '';
//         $authCode = is_string($detailsArr['authcode']) ? trim($detailsArr['authcode']) : '';
//         $orderPhone = is_string($detailsArr['orderphone']) ? trim($detailsArr['orderphone']) : '';
//         $orderName = is_string($detailsArr['ordername']) ? trim($detailsArr['ordername']) : '';
//         $orderItemsStr = isset($detailsArr['orderitems'])? $detailsArr['orderitems']:[];
//         $artistId = isset($detailsArr['artistid']) ? intval(trim($detailsArr['artistid'])) : 0;
//         $orderType = isset($detailsArr['ordertype']) ? intval(trim($detailsArr['ordertype'])) : 0;
//
//         $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);
//
//         if (!$customer) {
//             Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);
//
//             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
//         }
//
//         $orderModel = AppUtils::logOrder($customer, $orderName, $orderType, $artistId);
//         if (!$orderModel) {
//             Yii::error(Utils::getLogPrefix() . 'could not log order::');
//
//             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while creating order'));
//         }
//
//         if ($orderType == Constants::ORDER_TYPE_ID_DONATE) {
//             Yii::info(Utils::getLogPrefix() . 'type: [DONATE]');
//
//             $itemsCount = 1;
//             $totalAmount = floatval(trim($detailsArr['totalamt']));
//         } else {
//             Yii::info(Utils::getLogPrefix() . 'type: [PURCHASE CONTENT]...orderItemsStr::' . json_encode($orderItemsStr));
//
//
//
//             // Check if orderItemsStr is valid JSON
//             if (empty($orderItemsStr)) {
//                 Yii::error(Utils::getLogPrefix() . 'orderitems is empty or invalid::');
//                 return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                     Constants::API_RESPONSE_KEY_MESSAGE => 'Order items are missing or invalid'));
//             }
//
//             $itemsCount = 0;
//             $totalAmount = 0;
//
//             foreach ($orderItemsStr as $item) {
//                 $item = trim($item);
//                 $prefix = substr($item, 0, 3);
//
//                 if ($prefix == "RID") {
//                     $releaseIdStr = substr($item, 4);
//                     $rid = intval($releaseIdStr);
//                     $release = Releases::findOne($rid);
//                     if (!$release) {
//                         Yii::error(Utils::getLogPrefix() . 'could not fetch release using id::' . $rid);
//
//                         return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                             Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                     }
//
//                     $contentList = Content::find()->where(['releaseId' => $release->id])->all();
//
//                     foreach ($contentList as $content) {
//                         $orderItemModel = AppUtils::logOrderItem($orderModel, $content);
//
//                         if (!$orderItemModel) {
//                             Yii::error(Utils::getLogPrefix() . 'could not create order item::');
//
//                             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                         }
//                         $itemsCount++;
//                     }
//                     $totalAmount = $totalAmount + $release->price;
//                 } else {
//                     $contentIdStr = substr($item, 4);
//                     $cid = intval($contentIdStr);
//                     $content = Content::findOne($cid);
//                     if (!$content) {
//                         Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $cid);
//
//                         return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                             Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                     }
//
//                     $orderItemModel = AppUtils::logOrderItem($orderModel, $content);
//
//                     if (!$orderItemModel) {
//                         Yii::error(Utils::getLogPrefix() . 'could not create order item::');
//
//                         return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                             Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//                     }
//                     $itemsCount++;
//                     $totalAmount = $totalAmount + $orderItemModel->amount;
//                 }
//             }
//         }
//
//         $orderModel->totalAmount = $totalAmount;
//         $orderModel->itemsCount = $itemsCount;
//         $orderModel->update();
//
//         $transactionModel = AppUtils::logPurchaseOrderTransaction($orderModel, $customer, $orderPhone);
//
//         if (!$transactionModel) {
//             Yii::error(Utils::getLogPrefix() . 'could not create order transaction::');
//
//             return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
//                 Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
//         }
//
//         Yii::info(Utils::getLogPrefix() . 'Logged purchase order...now invoke payments gateway::');
//
//         $paymentResponse = Utils::processPaymentRequest($transactionModel, null);
//
//         if ($paymentResponse->status === "ACK_ACCEPTED") {
//             Yii::info(Utils::getLogPrefix() . 'sent stk push request::');
//
//             $transactionModel->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
//             $transactionModel->statusMessage = "Purchase request initiated";
//             $transactionModel->save();
//
//             $orderModel->status = Constants::STATUS_QUEUED_FOR_PROCESSING;
//             $orderModel->save();
//
//             Yii::info(Utils::getLogPrefix() . "Purchase initiated successfully.");
//
//             return json_encode(
//                 array(
//                     Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
//                     Constants::API_RESPONSE_KEY_MESSAGE => 'Please wait to enter your M-PESA Pin',
//                     Constants::API_RESPONSE_KEY_DATA => $orderModel->id
//                 )
//             );
//         } else {
//             Yii::error(Utils::getLogPrefix() . 'could not send stk push request::');
//
//             $transactionModel->statusMessage = "Withdrawal request failed::" . $paymentResponse->responseMessage;
//             $transactionModel->save();
//         }
//     }


    public static function processFetchContent($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch content request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $section = trim($detailsArr['section']);
        $categoryId = trim($detailsArr['categoryid']);
        $releaseId = $detailsArr['releaseid'];
        $search = trim($detailsArr['search']);
        $dateFrom = trim($detailsArr['datefrom']);
        $dateTo = trim($detailsArr['dateto']);
        $artistId = $detailsArr['artistid'];
        
        if($artistId != null && $artistId !== "") {
            $artistId =  trim($detailsArr['artistid']);
        }

        if ($dateFrom != null && $dateFrom !== "") {
            $dateFrom = \app\controllers\Utils::convertToMysqlDate($dateFrom);
        }
        if ($dateTo != null && $dateTo !== "") {
            $dateTo = \app\controllers\Utils::convertToMysqlDate($dateTo);
        }

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $contentQuery = Content::find()
                        ->leftJoin('releases', 'releases.id = content.releaseId')
                        ->leftJoin('artists', 'artists.id = releases.artistId')
                        ->where([
                            'content.status' => Constants::STATUS_ACTIVE
                        ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

        if ($artistId != null && $artistId !== "") {
            $contentQuery->andWhere([
                'releases.artistId' => $artistId
            ]);
        }
        if ($categoryId != null && $categoryId !== "") {
            $contentQuery->andWhere([
                'content.contentCategory' => $categoryId
            ]);
        }
        if ($releaseId != null && $releaseId !== "") {
            $contentQuery->andWhere([
                'content.releaseId' => $releaseId
            ]);
        }
        if ($search != null && $search !== "") {
            $contentQuery->andWhere([
                'or',
                    ['like', 'content.name', $search],
                    ['like', 'releases.name', $search],
                    ['like', 'artists.name', $search]
            ]);
        }
        if ($dateFrom != null && $dateFrom !== "") {
            $contentQuery->andWhere([
                '>=', 'date(content.dateInserted)', $dateFrom
            ]);
        }
        if ($dateTo != null && $dateTo !== "") {
            $contentQuery->andWhere([
                '<=', 'date(content.dateInserted)', $dateTo
            ]);
        }

        $orderBy = 'views DESC';
        if ($section != null && $section !== "") {
            if ($section == Constants::APP_SECTION_FEATURED) {
                $contentQuery->andWhere([
                    'content.featured' => 1
                ]);
            }

            if ($section == Constants::APP_SECTION_TRENDING) {
                $orderBy = 'views DESC';
            }
        }

        $contentList = $contentQuery
                ->limit(Utils::getFetchLimit($detailsArr))
                ->orderBy($orderBy)
                ->all();

        $contentArr = array();
        foreach ($contentList as $contentModel) {
            array_push($contentArr, array(
                "id" => $contentModel->id,
                "name" => $contentModel->name,
                "image" => Utils::getPhotosResourceFullPath($contentModel->coverImageUrl),
                "content" => Utils::getContentResourceFullPath($contentModel->contentUrl),
                "preview" => Utils::getContentResourceFullPath($contentModel->previewContentUrl),
                "media" => $contentModel->mediaType != null ? $contentModel->mediaType : 0,
                "price" => $contentModel->price,
                "summary" => $contentModel->release != null && $contentModel->release->artist != null ? $contentModel->release->artist->name : "",
                "releaseid" => $contentModel->release != null ? $contentModel->release->id : 0,
                "releasetype" => $contentModel->release != null ? $contentModel->release->releaseType : 0,
                    )
            );
        }


        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch content success',
                    Constants::API_RESPONSE_KEY_DATA => $contentArr
                )
        );
    }
        //To search content
public static function processSearchContent($detailsArr) {
    Yii::info(Utils::getLogPrefix() . 'process search content request::');

    // Extract search-related parameters and sanitize them
    $phoneNumber = trim($detailsArr['phone']);
    $authCode = trim($detailsArr['authcode']);
    $keywords = trim($detailsArr['keywords']); // Search-specific keyword
    $categoryId = trim($detailsArr['categoryid']);
    $dateFrom = trim($detailsArr['datefrom']);
    $dateTo = trim($detailsArr['dateto']);

    // Optional conversion for date range if provided
    if ($dateFrom != null && $dateFrom !== "") {
        $dateFrom = \app\controllers\Utils::convertToMysqlDate($dateFrom);
    }
    if ($dateTo != null && $dateTo !== "") {
        $dateTo = \app\controllers\Utils::convertToMysqlDate($dateTo);
    }

    // Authenticate the customer
    $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

    if (!$customer) {
        Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);
        return json_encode([
            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
            Constants::API_RESPONSE_KEY_MESSAGE => 'Authentication failed, please try again.'
        ]);
    }

    // Build the search query
    $contentQuery = Content::find()
        ->leftJoin('releases', 'releases.id = content.releaseId')
        ->leftJoin('artists', 'artists.id = releases.artistId')
        ->where([
            'content.status' => Constants::STATUS_ACTIVE
        ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);


    // Apply filters based on search parameters
    if ($keywords != null && $keywords !== "") {
        $contentQuery->andWhere([
            'or',
            ['like', 'content.name', $keywords],
            ['like', 'releases.name', $keywords],
            ['like', 'artists.name', $keywords]
        ]);
    }

    if ($categoryId != null && $categoryId !== "") {
        $contentQuery->andWhere(['content.contentCategory' => $categoryId]);
    }

    if ($dateFrom != null && $dateFrom !== "") {
        $contentQuery->andWhere(['>=', 'date(content.dateInserted)', $dateFrom]);
    }
    if ($dateTo != null && $dateTo !== "") {
        $contentQuery->andWhere(['<=', 'date(content.dateInserted)', $dateTo]);
    }

    // Limit and sort results, focusing on relevance for search
    $contentList = $contentQuery
    ->limit(Utils::getFetchLimit($detailsArr))
    ->orderBy('views DESC') // Example: order by popularity
    ->all();

    // Construct the response array
    $contentArr = [];
    foreach ($contentList as $contentModel) {
        $contentArr[] = [
            "id" => $contentModel->id,
            "name" => $contentModel->name,
            "image" => Utils::getPhotosResourceFullPath($contentModel->coverImageUrl),
            "content" => Utils::getContentResourceFullPath($contentModel->contentUrl),
            "preview" => Utils::getContentResourceFullPath($contentModel->previewContentUrl),
            "media" => $contentModel->mediaType ?? 0,
            "price" => $contentModel->price,
            "summary" => $contentModel->release && $contentModel->release->artist ? $contentModel->release->artist->name : "",
            "releaseid" => $contentModel->release ? $contentModel->release->id : 0,
            "releasetype" => $contentModel->release ? $contentModel->release->releaseType : 0,
        ];
    }

    // Return JSON-encoded response
    return json_encode([
        Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
        Constants::API_RESPONSE_KEY_MESSAGE => 'Search content success',
        Constants::API_RESPONSE_KEY_DATA => $contentArr
    ]);
}


  public static function processFetchCategory($detailsArr){
    Yii::info(Utils::getLogPrefix() . 'process fetch category request::');

            $phoneNumber = trim($detailsArr['phone']);
            $authCode = trim($detailsArr['authcode']);
            $search = trim($detailsArr['search']);

            $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

                    if (!$customer) {
                        Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

                        return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                            Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
                    }


             $categoryQuery = ContentCategories::find()
                            ->where([
                        'status' => Constants::STATUS_ACTIVE
                    ]);

                    if ($search != null && $search !== "") {
                        $categoryQuery->andWhere([
                            'or',
                                ['like', 'name', $search],
                                ['like', 'alias', $search]
                        ]);
                    }

                $categoryList = $categoryQuery
                    ->limit(Utils::getFetchLimit($detailsArr))
                    ->orderBy('id DESC')
                    ->all();



                       $categoryArr = array();
                            foreach ($categoryList as $categoryModel) {
                                array_push($categoryArr, array(
                                      "id" => $categoryModel->id,
                                       "name" => $categoryModel->name,
                                       "image" => Utils::getPhotosResourceFullPath($categoryModel->contentCategoriesImageUrl),
                                       "status" => $categoryModel->status,
                                        "parentId" => $categoryModel->parentId,
                                        )
                                );
                            }
                            return json_encode(
                                    array(
                                        Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                                        Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch category success',
                                        Constants::API_RESPONSE_KEY_DATA => $categoryArr
                                    )
                            );
                     }

//                 if ($categoryModel) {
//                     // Structure the response as individual key-value pairs
//                     $categoryData = array(
//                         "id" => $categoryModel->id,
//                         "name" => $categoryModel->name,
//                         "image" => Utils::getPhotosResourceFullPath($categoryModel->contentCategoriesImageUrl),
//                         "status" => $categoryModel->status,
//                         "parentId" => $categoryModel->parentId,
//                         //"media" => 0,
//                        // "price" => 0,
//                        // "summary" => $categoryModel->alias,
//                     );
//
//                       // Return the response in JSON format
//                         return json_encode(array_merge(
//                             array(
//                                 Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
//                                 Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch category success',
//                             ),
//                             $categoryData // Merges the individual artist data into the response
//                         ));
//                 } else {
//                         // Return an error response if no artist found
//                         return json_encode(
//                             array(
//                                 Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_ERROR,
//                                 Constants::API_RESPONSE_KEY_MESSAGE => 'No category found',
//                             )
//                         );
//                     }
//                 }

    public static function processFetchArtists($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch artists request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $search = trim($detailsArr['search']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $artistsQuery = Artists::find()
                ->where([
            'status' => Constants::STATUS_ACTIVE
        ]);

        if ($search != null && $search !== "") {
            $artistsQuery->andWhere([
                'or',
                    ['like', 'name', $search],
                    ['like', 'alias', $search]
            ]);
        }

        $artistsList = $artistsQuery
                ->limit(Utils::getFetchLimit($detailsArr))
                ->orderBy('id DESC')
                ->all();

        $artistsArr = array();
        foreach ($artistsList as $artistModel) {
            array_push($artistsArr, array(
                "id" => $artistModel->id,
                "name" => $artistModel->name,
                "image" => Utils::getPhotosResourceFullPath($artistModel->profileImageUrl),
                "content" => "",
                "preview" => "",
                "media" => 0,
                "price" => 0,
                "summary" => $artistModel->alias,
                    )
            );
        }
        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch artists success',
                    Constants::API_RESPONSE_KEY_DATA => $artistsArr
                )
        );

// $artistModel = $artistsQuery
//     ->limit(1) // Assuming you only want one artist's data
//     ->orderBy('id DESC')
//     ->one(); // Fetch a single artist
//
// if ($artistModel) {
//     // Structure the response as individual key-value pairs
//     $artistData = array(
//         "id" => $artistModel->id,
//         "name" => $artistModel->name,
//         "image" => Utils::getPhotosResourceFullPath($artistModel->profileImageUrl),
//         "content" => "",
//         "preview" => "",
//         "media" => 0,
//         "price" => 0,
//         "summary" => $artistModel->alias,
//     );
//
//     // Return the response in JSON format
//     return json_encode(array_merge(
//         array(
//             Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
//             Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch artist success',
//         ),
//         $artistData // Merges the individual artist data into the response
//     ));
// } else {
//     // Return an error response if no artist found
//     return json_encode(
//         array(
//             Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_ERROR,
//             Constants::API_RESPONSE_KEY_MESSAGE => 'No artist found',
//         )
//     );

}


    public static function processFetchReleases($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch releases request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $section = trim($detailsArr['section']);
        $categoryId = trim($detailsArr['categoryid']);
        $search = trim($detailsArr['search']);
        $dateFrom = trim($detailsArr['datefrom']);
        $dateTo = trim($detailsArr['dateto']);

        // Convert dates if provided
        if ($dateFrom != null && $dateFrom !== "") {
            $dateFrom = \app\controllers\Utils::convertToMysqlDate($dateFrom);
        }
        if ($dateTo != null && $dateTo !== "") {
            $dateTo = \app\controllers\Utils::convertToMysqlDate($dateTo);
        }

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode([
                Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'
            ]);
        }

        // Initialize releases array to avoid undefined variable issues
        $releasesArr = [];

        $releasesQuery = Releases::find()
                ->leftJoin('artists', 'artists.id = releases.artistId')
                ->where(['releases.status' => Constants::STATUS_ACTIVE]);

        // Apply filters
        if ($categoryId != null && $categoryId !== "") {
            $releasesQuery->andWhere(['releases.contentCategory' => $categoryId]);
        }
        if ($search != null && $search !== "") {
            $releasesQuery->andWhere(['or', ['like', 'releases.name', $search], ['like', 'artists.name', $search]]);
        }
        if ($dateFrom != null && $dateFrom !== "") {
            $releasesQuery->andWhere(['>=', 'date(releases.dateInserted)', $dateFrom]);
        }
        if ($dateTo != null && $dateTo !== "") {
            $releasesQuery->andWhere(['<=', 'date(releases.dateInserted)', $dateTo]);
        }

        $orderBy = 'releases.id DESC';
        if ($section == Constants::APP_SECTION_TRENDING) {
            $orderBy = 'views DESC';
        }

        $releasesList = $releasesQuery
            ->limit(Utils::getFetchLimit($detailsArr))
            ->orderBy($orderBy)
            ->all();

        // Content Query
        $contentQuery = Content::find()
            ->leftJoin('releases', 'releases.id = content.releaseId')
            ->leftJoin('artists', 'artists.id = releases.artistId')
            ->where(['content.status' => Constants::STATUS_ACTIVE])
            ->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

        if (!empty($categoryId)) {
            $contentQuery->andWhere(['content.contentCategory' => $categoryId]);
        }
        if (!empty($search)) {
            $contentQuery->andWhere(['or', ['like', 'content.name', $search], ['like', 'releases.name', $search], ['like', 'artists.name', $search]]);
        }
        if (!empty($dateFrom)) {
            $contentQuery->andWhere(['>=', 'date(content.dateInserted)', $dateFrom]);
        }
        if (!empty($dateTo)) {
            $contentQuery->andWhere(['<=', 'date(content.dateInserted)', $dateTo]);
        }

        $contentList = $contentQuery
            ->limit(Utils::getFetchLimit($detailsArr))
            ->orderBy($orderBy)
            ->all();

        // Zip and process the releases and content lists
       $zippedList = array_map(null, $releasesList, $contentList);
       foreach ($zippedList as [$releaseModel, $contentModel]) {
           if ($releaseModel === null || $contentModel === null) {
               continue; // Skip this iteration if either model is null
           }

           $summary = "";
           if ($releaseModel->itemsCount > 1) {
               $summary = "{$releaseModel->itemsCount} tracks";
           } elseif ($releaseModel->itemsCount == 1) {
               $summary = "1 track";
           }

           array_push($releasesArr, [
               "id" => $releaseModel->id,
               "name" => $releaseModel->name,
               "image" => Utils::getPhotosResourceFullPath($releaseModel->coverImageUrl),
               "content" => Utils::getContentResourceFullPath($contentModel->contentUrl),
               "preview" => Utils::getContentResourceFullPath($releaseModel->previewContentUrl),
               "media" => $releaseModel->mediaType ?? 0,
               "price" => $releaseModel->price,
               "summary" => $summary,
           ]);
       }


        return json_encode([
            Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
            Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch release success',
            Constants::API_RESPONSE_KEY_DATA => $releasesArr
        ]);
    }


    public static function processFetchReleaseSongs($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch release songs request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $releaseId = trim($detailsArr['releaseid']);
        $contentId = trim($detailsArr['contentid']);
       $playlistId = trim($detailsArr['playlistid']);
        $orderId = trim($detailsArr['orderid']);
        $artistId = trim($detailsArr['artistid']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $limit = 5;
        $songsTitle = "";
        $contentMediaUrl = "";
        $contentLiked = "0";

        $contentQuery = null;

        if ($artistId != null && $artistId !== "") {
            Yii::info(Utils::getLogPrefix() . 'fetch by artist id::' . $artistId);

            $contentQuery = Content::find()
                            ->leftJoin('releases', 'releases.id = content.releaseId')
                            ->leftJoin('artists', 'artists.id = releases.artistId')
                            ->where([
                                'content.status' => Constants::STATUS_ACTIVE,
                                'releases.artistId' => $artistId
                            ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

            Yii::info(Utils::getLogPrefix() . 'fetch artist songs');
        } else if ($orderId != null && $orderId !== "") {
            Yii::info(Utils::getLogPrefix() . 'fetch by order id::' . $orderId);

            $contentQuery = Content::find()
                            ->leftJoin('releases', 'releases.id = content.releaseId')
                            ->leftJoin('artists', 'artists.id = releases.artistId')
                            ->innerJoin('customerContent', 'customerContent.contentId = content.id')
                            ->where([
                                'content.status' => Constants::STATUS_ACTIVE,
                                'customerContent.orderId' => $orderId
                            ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

            Yii::info(Utils::getLogPrefix() . 'fetch order songs');
        } else if ($playlistId != null) {
         //&& $playlistId !== ""
            Yii::info(Utils::getLogPrefix() . 'fetch by playlist id::' . $playlistId);

            $contentQuery = Content::find()
                            ->leftJoin('releases', 'releases.id = content.releaseId')
                            ->leftJoin('artists', 'artists.id = releases.artistId')
                            ->innerJoin('playlistItems', 'playlistItems.contentId = content.id')
                            ->where([
                                'content.status' => Constants::STATUS_ACTIVE,
                                'playlistItems.playlistId' => $playlistId
                            ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

            Yii::info(Utils::getLogPrefix() . 'fetch playlist songs');
        } else if ($releaseId != null && $releaseId !== "") {
            Yii::info(Utils::getLogPrefix() . 'fetch by release id::' . $releaseId);

            $releaseModel = Releases::findOne($releaseId);

            if (!$releaseModel) {
                Yii::error(Utils::getLogPrefix() . 'release model null::');

                return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'We could not fetch release using provided id'));
            }

            $contentQuery = Content::find()
                            ->leftJoin('releases', 'releases.id = content.releaseId')
                            ->leftJoin('artists', 'artists.id = releases.artistId')
                            ->where([
                                'content.status' => Constants::STATUS_ACTIVE,
                                'content.releaseId' => $releaseId
                            ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

            $limit = Constants::FETCH_CONTENT_LIMIT_RELEASE_SONGS;
            $songsTitle = "Album Content";
        } else if ($contentId != null && $contentId !== "") {
            Yii::info(Utils::getLogPrefix() . 'fetch by content id::' . $contentId);

            $contentModel = Content::findOne($contentId);

            if (!$contentModel) {
                Yii::error(Utils::getLogPrefix() . 'content model null::');

                return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
            }

            $customerContentModel = CustomerContent::findOne(
                            [
                                'contentId' => $contentModel->id,
                                'customerId' => $customer->id
                            ]
            );

            if ($customerContentModel != null) {
                $contentMediaUrl = Utils::getContentResourceFullPath($contentModel->contentUrl);
            }

            $customerLikeModel = CustomerLikes::findOne(
                            [
                                'contentId' => $contentModel->id,
                                'customerId' => $customer->id
                            ]
            );

            if ($customerLikeModel != null) {
                $contentLiked = "1";
            }

            $contentQuery = Content::find()
                    ->leftJoin('releases', 'releases.id = content.releaseId')
                    ->leftJoin('artists', 'artists.id = releases.artistId')
                    ->where([
                        'content.status' => Constants::STATUS_ACTIVE,
                        'content.contentCategory' => $contentModel->contentCategory,
                    ])
                    ->andWhere(['<>', 'content.id', $contentId])
                    ->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);


            $limit = Constants::FETCH_CONTENT_LIMIT_RELATED_SONGS;
            $songsTitle = "Related";
        } else {
            Yii::error(Utils::getLogPrefix() . 'releaseid and contentid empty::');

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $contentList = $contentQuery
                ->limit($limit)
                ->orderBy('id ASC')
                ->all();

        $contentArr = array();
        foreach ($contentList as $contentModel) {
            $customerContentModel = CustomerContent::findOne(
                            ['contentId' => $contentModel->id]
            );

            $purchased = false;
            if ($customerContentModel != null) {
                $purchased = true;
            }

            array_push($contentArr, array(
                "id" => $contentModel->id,
                "name" => $contentModel->name,
                "image" => Utils::getPhotosResourceFullPath($contentModel->coverImageUrl),
                "content" => $purchased ? Utils::getContentResourceFullPath($contentModel->contentUrl) : "",
                "preview" => Utils::getContentResourceFullPath($contentModel->previewContentUrl),
                "media" => $contentModel->mediaType != null ? $contentModel->mediaType : 0,
                "price" => $contentModel->price,
                "summary" => $contentModel->release != null && $contentModel->release->artist != null ? $contentModel->release->artist->name : "",
                "purchased" => $purchased ? "1" : "0",
                "content_type"=>$contentModel->contentType
                    )
            );
        }


        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch content success',
                    Constants::API_RESPONSE_KEY_DATA_LABEL => $songsTitle,
                    Constants::API_RESPONSE_KEY_CONTENT_MEDIA_URL => $contentMediaUrl,
                    Constants::API_RESPONSE_KEY_CONTENT_LIKED => $contentLiked,
                    Constants::API_RESPONSE_KEY_DATA => $contentArr
                )
        );
    }

    public static function processFetchPurchaseHistory($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch purchase history request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $dateFrom = trim($detailsArr['datefrom']);
        $dateTo = trim($detailsArr['dateto']);

        if ($dateFrom != null && $dateFrom !== "") {
            $dateFrom = \app\controllers\Utils::convertToMysqlDate($dateFrom);
        }
        if ($dateTo != null && $dateTo !== "") {
            $dateTo = \app\controllers\Utils::convertToMysqlDate($dateTo);
        }

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $ordersQuery = Orders::find()
                ->where([
            'orders.customerId' => $customer->id,
            'orders.status' => Constants::STATUS_ACTIVE
        ]);
        if ($dateFrom != null && $dateFrom !== "") {
            $ordersQuery->andWhere([
                '>=', 'date(orders.dateInserted)', $dateFrom
            ]);
        }
        if ($dateTo != null && $dateTo !== "") {
            $ordersQuery->andWhere([
                '<=', 'date(orders.dateInserted)', $dateTo
            ]);
        }

        $ordersList = $ordersQuery
                ->limit(Constants::FETCH_CONTENT_LIMIT)
                ->orderBy('id DESC')
                ->all();

        $ordersArr = array();
        foreach ($ordersList as $orderModel) {
            array_push($ordersArr, array(
                "id" => $orderModel->id,
                "name" => $orderModel->name,
                "totalamount" => $orderModel->totalAmount != null ? $orderModel->totalAmount : 0,
                "date" => $orderModel->dateInserted,
                "paymentref" => $orderModel->paymentRef,
                    )
            );
        }


        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch content success',
                    Constants::API_RESPONSE_KEY_DATA => $ordersArr
                )
        );
    }

    public static function processRecordView($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process record view request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $contentId = trim($detailsArr['contentid']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $contentModel = Content::findOne($contentId);

        if (!$contentModel) {
            Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $contentId);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
        }

        $customerViewModel = CustomerViews::findOne(
                        [
                            'contentId' => $contentModel->id,
                            'customerId' => $customer->id,
                        ]
        );

        if ($customerViewModel != null) {
            $customerViewModel->views = $customerViewModel->views + 1;
        } else {
            $customerViewModel = new CustomerViews();
            $customerViewModel->customerId = $customer->id;
            $customerViewModel->contentId = $contentModel->id;
            $customerViewModel->status = Constants::STATUS_ACTIVE;
            $customerViewModel->insertedBy = 0;
            $customerViewModel->dateInserted = new \yii\db\Expression('NOW()');
        }

        $customerViewModel->save();

        $contentModel->views = $contentModel->views + 1;

        if (!$contentModel->save()) {
            Yii::error(Utils::getLogPrefix() . 'could not save content ');

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
        }

        $playlistItemModel = PlaylistItems::find()
                        ->leftJoin('playlists', 'playlists.id = playlistItems.playlistId')
                        ->where([
                            'playlistItems.contentId' => $contentModel->id,
                            'playlistItems.status' => Constants::STATUS_ACTIVE
                        ])->one();

        if ($playlistItemModel != null && $playlistItemModel->playlist != null) {
            $playlistItemModel->playlist->views = $playlistItemModel->playlist->views + 1;
            $playlistItemModel->playlist->save();
        }

        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'View recorded',
                )
        );
    }

    public static function processRecordLike($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process record like request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $contentId = trim($detailsArr['contentid']);
        $extra = trim($detailsArr['extra']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $contentModel = Content::findOne($contentId);

        if (!$contentModel) {
            Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $contentId);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
        }

        if ($extra === "unlike") {
            $customerLikeModel = CustomerLikes::findOne(
                            [
                                'contentId' => $contentModel->id,
                                'customerId' => $customer->id
                            ]
            );

            if ($customerLikeModel != null) {
                $customerLikeModel->delete();
            }

            $contentModel->likes = $contentModel->likes - 1;
        } else {
            $customerLikeModel = new CustomerLikes();
            $customerLikeModel->customerId = $customer->id;
            $customerLikeModel->contentId = $contentModel->id;
            $customerLikeModel->status = Constants::STATUS_ACTIVE;
            $customerLikeModel->insertedBy = 0;
            $customerLikeModel->dateInserted = new \yii\db\Expression('NOW()');

            $customerLikeModel->save();

            $contentModel->likes = $contentModel->likes + 1;
        }

        if (!$contentModel->save()) {
            Yii::error(Utils::getLogPrefix() . 'could not save content ');

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing order'));
        }

        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Like recorded',
                )
        );
    }

    public static function processFetchPlaylists($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch playlists request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $playlistQuery = Playlists::find()
                ->where([
            'customerId' => $customer->id,
            'status' => Constants::STATUS_ACTIVE
        ]);

        $playlists = $playlistQuery
                ->limit(Utils::getFetchLimit($detailsArr))
                ->orderBy('views DESC')
                ->all();

        $playlistsArr = array();
        foreach ($playlists as $playlistModel) {
            array_push($playlistsArr, array(
                "id" => $playlistModel->id,
                "name" => $playlistModel->name,
                "image" => Utils::getPhotosResourceFullPath($playlistModel->coverImageUrl),
                "content" => "",
                "preview" => "",
                "media" => 0,
                "price" => 0,
                "summary" => $playlistModel->itemsCount != null && $playlistModel->itemsCount != 0 ? $playlistModel->itemsCount . " items" : "",
                "count" => $playlistModel->itemsCount != null && $playlistModel->itemsCount != 0 ? "" . $playlistModel->itemsCount : "0"
                    )
            );
        }


        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch playlists success',
                    Constants::API_RESPONSE_KEY_DATA => $playlistsArr
                )
        );
    }

    public static function processFetchRecent($detailsArr) {
            Yii::info(Utils::getLogPrefix() . 'process fetch recent request::');

            $phoneNumber = trim($detailsArr['phone']);
            $authCode = trim($detailsArr['authcode']);

            $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

            if (!$customer) {
                Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

                return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
            }

            $customerViewsQuery = CustomerViews::find()
                            ->leftJoin('content', 'content.id = customerViews.contentId')
                            ->leftJoin('releases', 'releases.id = content.releaseId')
                            ->leftJoin('artists', 'artists.id = releases.artistId')
                            ->where([
                                'content.status' => Constants::STATUS_ACTIVE
                            ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

            $orderBy = 'customerViews.views DESC';

            $customerViewsList = $customerViewsQuery
                    ->limit(Utils::getFetchLimit($detailsArr))
                    ->orderBy($orderBy)
                    ->all();

            $contentArr = array();
            foreach ($customerViewsList as $customerViewModel) {
                array_push($contentArr, array(
                    "id" => $customerViewModel->content->id,
                    "name" => $customerViewModel->content->name,
                    "image" => Utils::getPhotosResourceFullPath($customerViewModel->content->coverImageUrl),
                    "content" => Utils::getContentResourceFullPath($contentModel->contentUrl),
                    "preview" => Utils::getContentResourceFullPath($customerViewModel->content->previewContentUrl),
                    "media" => $customerViewModel->content->mediaType != null ? $customerViewModel->content->mediaType : 0,
                    "price" => $customerViewModel->content->price,
                    "summary" => $customerViewModel->content->release != null && $customerViewModel->content->release->artist != null ? $customerViewModel->content->release->artist->name : "",
                        )
                );
            }


            return json_encode(
                    array(
                        Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                        Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch recent success',
                        Constants::API_RESPONSE_KEY_DATA => $contentArr
                    )
            );
        }

    public static function processFetchPurchased($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch purchased request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $customerContentQuery = CustomerContent::find()
                        ->leftJoin('content', 'content.id = customerContent.contentId')
                        ->leftJoin('releases', 'releases.id = content.releaseId')
                        ->leftJoin('artists', 'artists.id = releases.artistId')
                        ->where([
                            'content.status' => Constants::STATUS_ACTIVE
                        ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

        $orderBy = 'customerContent.id DESC';

        $customerContentList = $customerContentQuery
                ->limit(Utils::getFetchLimit($detailsArr))
                ->orderBy($orderBy)
                ->all();

        $contentArr = array();
        foreach ($customerContentList as $customerContentModel) {
            array_push($contentArr, array(
                "id" => $customerContentModel->content->id,
                "name" => $customerContentModel->content->name,
                "image" => Utils::getPhotosResourceFullPath($customerContentModel->content->coverImageUrl),
                "content" => Utils::getContentResourceFullPath($contentModel->contentUrl),
                "preview" => Utils::getContentResourceFullPath($customerContentModel->content->previewContentUrl),
                "media" => $customerContentModel->content->mediaType != null ? $customerContentModel->content->mediaType : 0,
                "price" => $customerContentModel->content->price,
                "summary" => $customerContentModel->content->release != null && $customerContentModel->content->release->artist != null ? $customerContentModel->content->release->artist->name : "",
                    )
            );
        }


        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch purchased success',
                    Constants::API_RESPONSE_KEY_DATA => $contentArr
                )
        );
    }

    public static function processFetchFavorites($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process fetch purchased request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $customerLikesQuery = CustomerLikes::find()
                        ->leftJoin('content', 'content.id = customerLikes.contentId')
                        ->leftJoin('releases', 'releases.id = content.releaseId')
                        ->leftJoin('artists', 'artists.id = releases.artistId')
                        ->where([
                            'content.status' => Constants::STATUS_ACTIVE
                        ])->andWhere(['<>', 'content.mediaType', Constants::MEDIA_TYPE_COVER_IMAGE]);

        $orderBy = 'customerLikes.id DESC';

        $customerLikesList = $customerLikesQuery
                ->limit(Utils::getFetchLimit($detailsArr))
                ->orderBy($orderBy)
                ->all();

        $contentArr = array();
        foreach ($customerLikesList as $customerLikeModel) {
            array_push($contentArr, array(
                "id" => $customerLikeModel->content->id,
                "name" => $customerLikeModel->content->name,
                "image" => Utils::getPhotosResourceFullPath($customerLikeModel->content->coverImageUrl),
                "content" => Utils::getContentResourceFullPath($contentModel->contentUrl),
                "preview" => Utils::getContentResourceFullPath($customerLikeModel->content->previewContentUrl),
                "media" => $customerLikeModel->content->mediaType != null ? $customerLikeModel->content->mediaType : 0,
                "price" => $customerLikeModel->content->price,
                "summary" => $customerLikeModel->content->release != null && $customerLikeModel->content->release->artist != null ? $customerLikeModel->content->release->artist->name : "",
                    )
            );
        }


        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Fetch favorites success',
                    Constants::API_RESPONSE_KEY_DATA => $contentArr
                )
        );
    }

    public static function processUpdatePlaylist($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process update playlist request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $extra = trim($detailsArr['extra']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        if ($extra === "delete") {
            $playlistId = trim($detailsArr['playlistid']);

            $playlistModel = Playlists::findOne($playlistId);

            if (!$playlistModel) {
                Yii::error(Utils::getLogPrefix() . 'could not fetch playlist using id::' . $playlistId);

                return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
            }

            $playlistModel->delete();

            return json_encode(
                    array(
                        Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                        Constants::API_RESPONSE_KEY_MESSAGE => 'Playlist removed',
                    )
            );
        } else {
            $playlistName = trim($detailsArr['playlistname']);

            $playlistModel = new Playlists();
            $playlistModel->customerId = $customer->id;
            $playlistModel->name = $playlistName;
            $playlistModel->status = Constants::STATUS_ACTIVE;
            $playlistModel->insertedBy = 0;
            $playlistModel->dateInserted = new \yii\db\Expression('NOW()');

            $playlistModel->save();

            return json_encode(
                    array(
                        Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                        Constants::API_RESPONSE_KEY_MESSAGE => 'Playlist added',
                    )
            );
        }
    }

    public static function processAddToPlaylist($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process add to playlist request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $contentId = trim($detailsArr['contentid']);
        $playlistId = trim($detailsArr['playlistid']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $playlistItem = PlaylistItems::findOne(
                        [
                            'playlistId' => $playlistId,
                            'contentId' => $contentId,
        ]);

        if ($playlistItem != null) {
            Yii::error(Utils::getLogPrefix() . 'song already added to playlist');

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'Song already added to playlist'));
        }

        $playlistModel = Playlists::findOne($playlistId);

        if (!$playlistModel) {
            Yii::error(Utils::getLogPrefix() . 'could not fetch playlist using id::' . $playlistId);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $contentModel = Content::findOne($contentId);

        if (!$contentModel) {
            Yii::error(Utils::getLogPrefix() . 'could not fetch content using id::' . $contentId);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $playlistItemModel = new PlaylistItems();
        $playlistItemModel->playlistId = $playlistId;
        $playlistItemModel->contentId = $contentId;
        $playlistItemModel->status = Constants::STATUS_ACTIVE;
        $playlistItemModel->insertedBy = 0;
        $playlistItemModel->dateInserted = new \yii\db\Expression('NOW()');

        $playlistItemModel->save();

        $playlistModel->itemsCount = $playlistModel->itemsCount + 1;

        $playlistModel->save();

        if ($playlistModel->coverImageUrl == null || $playlistModel->coverImageUrl === "") {
            $playlistModel->coverImageUrl = $contentModel->coverImageUrl;

            $playlistModel->save();
        }

        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Added successfully',
                )
        );
    }

    public static function processRemoveFromPlaylist($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process remove from playlist request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $contentId = trim($detailsArr['contentid']);
        $playlistId = trim($detailsArr['playlistid']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $playlistItemModel = PlaylistItems::findOne(
                        [
                            'playlistId' => $playlistId,
                            'contentId' => $contentId,
        ]);

        if (!$playlistItemModel) {
            Yii::error(Utils::getLogPrefix() . 'could not fetch playlist item using cid::' + $contentId + " and pid::" . $playlistId);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $playlistModel = Playlists::findOne($playlistId);

        if (!$playlistModel) {
            Yii::error(Utils::getLogPrefix() . 'could not fetch playlist using id::' . $playlistId);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $playlistItemModel->delete();

        $playlistModel->itemsCount = $playlistModel->itemsCount - 1;
        $playlistModel->save();

        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'Removed successfully',
                )
        );
    }

    public static function processSyncUserToken($detailsArr) {
        Yii::info(Utils::getLogPrefix() . 'process sync user token request::');

        $phoneNumber = trim($detailsArr['phone']);
        $authCode = trim($detailsArr['authcode']);
        $userToken = trim($detailsArr['usertoken']);

        $customer = AppUtils::authenticateCustomer($phoneNumber, $authCode);

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'authentication failure::' . $phoneNumber);

            return json_encode(array(Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_FAILURE,
                Constants::API_RESPONSE_KEY_MESSAGE => 'An error occurred while processing request'));
        }

        $customer->fcmToken = $userToken;
        $customer->save();

        return json_encode(
                array(
                    Constants::API_RESPONSE_KEY_STATUS => Constants::API_RESPONSE_STATUS_SUCCESS,
                    Constants::API_RESPONSE_KEY_MESSAGE => 'User token updated',
                )
        );
    }

    public static function sendCustomerAlertOnPayment(Transactions $transactionModel) {
        if ($transactionModel->order->orderType != 2) {
            Yii::info(Utils::getLogPrefix() . 'now send customer alert');
            AppUtils::sendInAppAlertOnPayment($transactionModel);
        }

        Yii::info(Utils::getLogPrefix() . 'now send sms');
        \app\controllers\Utils::sendSms($transactionModel->customer->username, $transactionModel->message);
    }

    public static function sendInAppAlertOnPayment(Transactions $transactionModel) {
        $fcmToken = $transactionModel->customer->fcmToken;
        $title = "Payment successful";
        $message = $transactionModel->message;

        Yii::info(Utils::getLogPrefix() . '...items count::' . $transactionModel->order->itemsCount);

        if ($transactionModel->order->itemsCount == 1) {
            $orderItem = OrderItems::findOne(
                            [
                                'orderId' => $transactionModel->order->id
                            ]
            );
            if (!$orderItem) {
                Yii::error(Utils::getLogPrefix() . 'could not fetch orderitem using orderid::' . $transactionModel->order->id);

                return;
            }

            //Content
            $dataArr = array(
                'type' => Constants::ORDER_TYPE_CONTENT,
                'id' => "" . $orderItem->content->id,
                'name' => $orderItem->content->name,
                'summary' => "1 item",
                'media' => "" . $orderItem->content->mediaType,
                'image' => Utils::getPhotosResourceFullPath($orderItem->content->coverImageUrl),
                'content' => Utils::getContentResourceFullPath($orderItem->content->contentUrl),
                'preview' => Utils::getContentResourceFullPath($orderItem->content->previewContentUrl),
                'amount' => "" . $transactionModel->order->totalAmount,
                'message' => $message,
                'title' => $title,
            );
        } else {
            $orderItemsList = OrderItems::find()
                    ->where(['orderId' => $transactionModel->order->id])
                    ->all();
            $i = 0;
            $name = "";
            $firstOrderItem = 0;
            $type = Constants::ORDER_TYPE_ALBUM;
            foreach ($orderItemsList as $item) {
                if ($i == 0) {
                    $firstOrderItem = $item;
                } else {
                    if ($item->content->releaseId != $firstOrderItem->content->releaseId) {
                        $type = Constants::ORDER_TYPE_ORDER;
                    }
                }
                $releaseId = $item->content->releaseId;

                $i++;
            }

            if ($type === Constants::ORDER_TYPE_ALBUM) {
                $dataArr = array(
                    'type' => $type,
                    'id' => "" . $releaseId,
                    'name' => $firstOrderItem->content->release->name,
                    'summary' => $transactionModel->order->itemsCount . " items",
                    'media' => "" . $firstOrderItem->content->release->mediaType,
                    'image' => Utils::getPhotosResourceFullPath($firstOrderItem->content->release->coverImageUrl),
                    'content' => Utils::getContentResourceFullPath($firstOrderItem->content->contentUrl),
                    'preview' => Utils::getContentResourceFullPath($firstOrderItem->content->release->previewContentUrl),
                    'amount' => "" . $transactionModel->order->totalAmount,
                    'message' => $message,
                    'title' => $title,
                );
            } else {
                $dataArr = array(
                    'type' => $type,
                    'id' => "" . $transactionModel->order->id,
                    'name' => $firstOrderItem->content->name,
                    'summary' => $transactionModel->order->itemsCount . " items",
                    'media' => "" . $firstOrderItem->content->mediaType,
                    'image' => Utils::getPhotosResourceFullPath($firstOrderItem->content->coverImageUrl),
                    'content' => Utils::getContentResourceFullPath($firstOrderItem->content->contentUrl),
                    'preview' => Utils::getContentResourceFullPath($firstOrderItem->content->previewContentUrl),
                    'amount' => "" . $transactionModel->order->totalAmount,
                    'message' => $message,
                    'title' => $title,
                );
            }
        }

        $response = Utils::sendFcmMessage($fcmToken, $title, $message, $dataArr);

        Yii::info(Utils::getLogPrefix() . 'send fcm response::' . $response);

        return true;
    }

    public static function logCustomerAuth(Customers $customer, $authCode) {
        try {
            $customerAuth = new CustomerAuth();
            $customerAuth->customerId = $customer->id;
            $customerAuth->authCode = $authCode;
            $customerAuth->status = Constants::STATUS_PENDING_AUTHORIZATION;
            $customerAuth->insertedBy = 0;
            $customerAuth->dateInserted = new \yii\db\Expression('NOW()');

            if (!$customerAuth->save()) {
                Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($customerAuth->getErrorSummary(true)));

                return false;
            }

            return $customerAuth;
        } catch (\Exception $e) {

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        }
    }

    public static function logCustomer($phoneNumber, $name, $alias) {
        try {
            $customer = new Customers();
            $customer->username = $phoneNumber;
            $customer->password = "0";
            $customer->name = $name;
            $customer->alias = $alias;

            $customer->status = Constants::STATUS_USER_ACTIVE;
            $customer->insertedBy = 0;
            $customer->dateInserted = new \yii\db\Expression('NOW()');

            if (!$customer->save()) {
                Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($customer->getErrorSummary(true)));

                return false;
            }

            return $customer;
        } catch (\Exception $e) {

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        }
    }

    public static function logOrder($customer, $orderName, $orderType, $artistId) {
        try {
            $order = new Orders();
            $order->customerId = $customer->id;
            $order->name = $orderName;
            $order->orderType = $orderType;
            if ($artistId != 0) {
                $order->artistId = $artistId;
            }

            $order->status = Constants::STATUS_ORDER_NEW;
            $order->insertedBy = 0;
            $order->dateInserted = new \yii\db\Expression('NOW()');

            if (!$order->save()) {
                Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($order->getErrorSummary(true)));

                return false;
            }

            return $order;
        } catch (\Exception $e) {

            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());

            return false;
        }
    }

//     public static function logOrderItem(Orders $order, Content $content) {
//         try {
//             $orderItem = new OrderItems();
//             $orderItem->orderId = $order->id;
//             $orderItem->releaseId = $content->releaseId;
//             $orderItem->contentId = $content->id;
//             $orderItem->amount = $content->price;
//
//             $orderItem->status = Constants::STATUS_ACTIVE;
//             $orderItem->insertedBy = 0;
//             $orderItem->dateInserted = new \yii\db\Expression('NOW()');
//
//             if (!$orderItem->save()) {
//                 Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($orderItem->getErrorSummary(true)));
//
//                 return false;
//             }
//
//             return $orderItem;
//         } catch (\Exception $e) {
//
//             Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());
//
//             return false;
//         }
//     }


    public static function logOrderItem(Orders $order, Content $content) {
        try {
            $orderItem = new OrderItems();
            $orderItem->orderId = $order->id;
            $orderItem->releaseId = $content->releaseId;
            $orderItem->contentId = $content->id;
            $orderItem->amount = $content->price;
            $orderItem->status = Constants::STATUS_ACTIVE;

            // Set the insertedBy value based on logged-in user, or null if system action
            $orderItem->insertedBy = Yii::$app->user->isGuest ? null : Yii::$app->user->identity->id;

            $orderItem->dateInserted = new \yii\db\Expression('NOW()');

            // Save the order item
            if (!$orderItem->save()) {
                Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($orderItem->getErrorSummary(true)));
                return false;
            }

            return $orderItem;
        } catch (\Exception $e) {
            Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());
            return false;
        }
    }


//     public static function logPurchaseOrderTransaction(Orders $order, $customer, $orderPhone) {
//         try {
//             $transactionModel = new Transactions();
//             $transactionModel->transactionType = Constants::TRANSACTION_TYPE_PURCHASE_CONTENT;
//             $transactionModel->customerId = $customer->id;
//             $transactionModel->orderId = $order->id;
//             $transactionModel->entityNumber = $orderPhone;
//             $transactionModel->accountRef = Constants::PURCHASE_ORDER_ACCOUNT_REF_PREFIX . $order->id;
//             $transactionModel->amount = $order->totalAmount;
//
//             $transactionModel->status = Constants::STATUS_TRANSACTION_INITIATED;
//             $transactionModel->insertedBy = 0;
//             $transactionModel->dateInserted = new \yii\db\Expression('NOW()');
//
//             if (!$transactionModel->save()) {
//                 Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($transactionModel->getErrorSummary(true)));
//
//                 return false;
//             }
//
//             return $transactionModel;
//         } catch (\Exception $e) {
//
//             Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());
//
//             return false;
//         }
//     }

     public static function logPurchaseOrderTransaction(Orders $order, $customer, $orderPhone) {
         try {
             $transactionModel = new Transactions();
             $transactionModel->transactionType = Constants::TRANSACTION_TYPE_PURCHASE_CONTENT;
             $transactionModel->customerId = $customer->id;
             $transactionModel->orderId = $order->id;
             $transactionModel->entityNumber = $orderPhone;
             $transactionModel->accountRef = Constants::PURCHASE_ORDER_ACCOUNT_REF_PREFIX . $order->id;
             $transactionModel->amount = $order->totalAmount;
             $transactionModel->artistId = $order->artistId ?? 0; // Set artistId or fallback to default
             $transactionModel->status = Constants::STATUS_TRANSACTION_INITIATED;
             $transactionModel->insertedBy = 0;
             $transactionModel->dateInserted = new \yii\db\Expression('NOW()');

             if (!$transactionModel->save()) {
                 Yii::info(Utils::getLogPrefix() . 'error::' . json_encode($transactionModel->getErrorSummary(true)));
                 return false;
             }

             return $transactionModel;
         } catch (\Exception $e) {
             Yii::error(Utils::getLogPrefix() . 'exception::' . $e->getMessage());
             return false;
         }
     }


    private static function authenticateCustomer($phoneNumber, $authCode) {
        $customer = Customers::find()->where([
                    'username' => $phoneNumber
                ])->one();

        if (!$customer) {
            Yii::error(Utils::getLogPrefix() . 'could not find customer using phone::' . $phoneNumber);

            return false;
        }

        $customerAuth = CustomerAuth::find()->where([
                    'customerId' => $customer->id,
                    'status' => Constants::STATUS_ACTIVE
                ])
                ->orderBy('id DESC')
                ->limit(1)
                ->one();

        if (!$customerAuth) {
            Yii::error(Utils::getLogPrefix() . 'could not find customer auth using cid::' . $customer->id);

            return false;
        }

        $hashedAuthCode = $customerAuth->authCode;

        if (!Yii::$app->getSecurity()->validatePassword($authCode, $hashedAuthCode)) {
            Yii::error(Utils::getLogPrefix() . "Invalid authorization code. Please try again.");

            return false;
        }

        return $customer;
    }
}
