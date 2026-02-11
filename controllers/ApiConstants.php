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
class ApiConstants {
    const API_ENDPOINT_PAYMENT_GATEWAY="http://144.76.108.226:8180/GatewayAPIChannel/RequestProcessor/request/";
    
    const API_ENDPOINT_SMS="https://tendepay.com/customer/notification/process";
    
    const API_USERNAME_SMS="KOCTENDE";
    const API_PASSWORD_SMS="kcLive@202@CrD";
    
    const FCM_API_ENDPOINT = "https://fcm.googleapis.com/v1/projects/solutionke-e0331/messages:send";
}
