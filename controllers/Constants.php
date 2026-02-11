<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\controllers;

/**
 * Description of Utils
 *
 * @author root
 */
class Constants {
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    const STATUS_FAILURE = 4;
    
    const STATUS_PENDING_AUTHORIZATION = 100;
    const STATUS_TRANSACTION_INITIATED = 101;
    const STATUS_QUEUED_FOR_PROCESSING = 102;
    const STATUS_AUTHORIZATION_CODE_EXPIRED = 105;
    
    const STATUS_CHARGE = 701;
    const STATUS_REVERSAL = 702;

    const STATUS_ARCHIVED = 50005;

    const STATUS_USER_ACTIVE = 1;
    const STATUS_USER_BLOCKED = 5;
    const STATUS_USER_ON_OTP = 11;

    const STATUS_ORDER_NEW = 0;
    const STATUS_ORDER_PENDING = 3;
    const STATUS_ORDER_SUCCESS = 1;
    const STATUS_ORDER_FAILED = 4;

    const USER_TYPE_ARTIST = 1;
    const USER_TYPE_ADMIN = 15;

    const ID_TYPE_NATIONAL_ID = "1";
    const ID_TYPE_PASSPORT = "2";

    const RELEASE_TYPE_ALBUM = 1;
    const RELEASE_TYPE_SONG = 2;

    const CONTENT_TYPE_ALBUM_COVER_HOLDER = 1;
    const CONTENT_TYPE_ALBUM_SONG = 2;
    const CONTENT_TYPE_SINGLE_SONG = 3;

    const MEDIA_TYPE_VIDEO = 1;
    const MEDIA_TYPE_AUDIO = 2;
    const MEDIA_TYPE_COVER_IMAGE = 3;

    const TRANSACTION_TYPE_PURCHASE_CONTENT = 1;
    const TRANSACTION_TYPE_WITHDRAW_TO_MPESA = 11;
    const TRANSACTION_TYPE_WITHDRAW_TO_BANK = 12;
    const TRANSACTION_TYPE_CHARGE = 51;
    
    const TRANSACTION_TYPE_REVERSE = 201;
    const TRANSACTION_TYPE_REVERSE_CHARGE = 202;
    
    const FETCH_CONTENT_LIMIT = 100;
    const FETCH_CONTENT_LIMIT_HOME = 10;
    const FETCH_CONTENT_LIMIT_MYWORLD = 3;
    
    const FETCH_CONTENT_LIMIT_RELEASE_SONGS = 200;
    const FETCH_CONTENT_LIMIT_RELATED_SONGS = 20;
    
    const APP_PAGE_HOME = "home";
    const APP_PAGE_MYWORLD = "myworld";
    
    const APP_SECTION_TRENDING = "trending";
    const APP_SECTION_FEATURED = "featured";
    
    const API_RESPONSE_KEY_STATUS = "success";
    const API_RESPONSE_KEY_MESSAGE = "message";
    const API_RESPONSE_KEY_CUSTOMER_DETAILS = "customer";
    const API_RESPONSE_KEY_ORDER_ID = "orderid";
    const API_RESPONSE_KEY_DATA = "data";
    const API_RESPONSE_KEY_DATA_LABEL = "datalabel";
    const API_RESPONSE_KEY_CONTENT_MEDIA_URL = "contentmediaurl";
    const API_RESPONSE_KEY_CONTENT_LIKED = "contentliked";
    
    const API_RESPONSE_STATUS_SUCCESS = "true";
    const API_RESPONSE_STATUS_FAILURE = "false";
    
    const ORDER_TYPE_CONTENT = "content";
    const ORDER_TYPE_ALBUM= "album";
    const ORDER_TYPE_ORDER = "order";
    
    const ORDER_TYPE_ID_PURCHASE_CONTENT = 1; 
    const ORDER_TYPE_ID_DONATE = 2; 
    
    const PURCHASE_ORDER_ACCOUNT_REF_PREFIX = "OD";
    
    const TRANSACTION_SERVICE_STK_PUSH = "STK_PUSH";
    const TRANSACTION_SERVICE_SEND_MPESA = "MPESA_SEND";
    const TRANSACTION_SERVICE_PAYBILL = "MPESA_PAY_BILL";
    
    const TRANSACTION_CHARGE_WITHDRAW_MPESA = 50;
    const TRANSACTION_CHARGE_WITHDRAW_BANK = 150;
    
    const SOLUTION_MPESA_PAYBILL = "871433";

    const AUTHORIZATION_COMPARISON_DATE_INTERVAL = '-2 minutes';

    const GOOGLE_APPLICATION_CREDENTIALS_FILE_PATH = "/Users/abelmasai/ssm/ssm_apps/solutionke/portal/resources/solutionke.json";
    
    const GOOGLE_FCM_MESSAGING_SCOPE_URL = 'https://www.googleapis.com/auth/firebase.messaging';
    
    const RSA_PUBLIC_KEY_PATH = "/home/devarena/Documents/tende_api_key.pem";

    const PAYMENTS_GATEWAY_USERNAME = "demoClient";
    const PAYMENTS_GATEWAY_PASSWORD = "dem0Cli3nt@2022";
    
    const APP_HASH_STRING = "E28ecX1P8oY";
    
    const MESSAGE_TEMPLATE_SUCCESS_WITHDRAW_BANK = "Dear *ARTIST_NAME, you have "
            . "successfully withdrawn KES *AMOUNT to *BANKNAME (Acc. *ACCREF) "
            . "on *TRANSDATE at *TRANSTIME; Transaction cost: *CHARGE; Ref *TRANSREF";
    const MESSAGE_TEMPLATE_SUCCESS_WITHDRAW_MPESA = "Dear *ARTIST_NAME, you have "
            . "successfully withdrawn KES *AMOUNT to M-PESA *RECIPIENTNUMBER (*RECIPIENTNAME) "
            . "on *TRANSDATE at *TRANSTIME; Transaction cost: *CHARGE; Ref *TRANSREF";
    
    const MESSAGE_TEMPLATE_FAILURE_WITHDRAW_BANK = "Dear *ARTIST_NAME, you request to "
            . "withdraw KES *AMOUNT to Bank has failed.";
    const MESSAGE_TEMPLATE_FAILURE_WITHDRAW_MPESA = "Dear *ARTIST_NAME, you request to "
            . "withdraw KES *AMOUNT to M-PESA has failed.";
    
    const MESSAGE_TEMPLATE_SUCCESS_PURCHASE_CONTENT = "Dear *CUSTOMER_NAME, "
            . "your purchase order of KES *AMOUNT has been processed successfully. "
            . "Time: *TRANSDATE at *TRANSTIME; Ref *TRANSREF";
    
    const MESSAGE_TEMPLATE_SUCCESS_DONATE_TO_ARTIST = "Dear *CUSTOMER_NAME, your "
            . "donation of KES *AMOUNT has been received with thanks. "
            . "Time: *TRANSDATE at *TRANSTIME; Ref *TRANSREF";
}
