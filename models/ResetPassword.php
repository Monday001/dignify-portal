<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class ResetPassword extends Model {

    public $email;

    /**
     * @return array the validation rules.
     */
    public function rules() {
        return [
                [['email'], 'required'],
                [['email'], 'email'],
        ];
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function resetPassword() {
        $this->email = trim($this->email);
        $user = User::findOne(['email' => $this->email]);

        if (!$user || $user == null) {
            Yii::$app->session->setFlash('error', "We could not find user with the provided email");

            return false;
        }

        if ($user->status != \app\controllers\Constants::STATUS_USER_ACTIVE 
                && $user->status != \app\controllers\Constants::STATUS_USER_ON_OTP) {
            Yii::$app->session->setFlash('error', "User state invalid");

            return false;
        }

        $password = "" . \app\controllers\Utils::generatePassword();
        $saltedPassword = \app\controllers\Utils::saltPassword($password, $user->username);
        $hashedPassword = \app\controllers\Utils::hashPassword($saltedPassword);

        $user->password = $hashedPassword;
        $user->authKey = $password; //Delete
        $user->status = \app\controllers\Constants::STATUS_USER_ON_OTP;
        $user->loginTries = 0;

        $user->save();
        
        $message = "Password reset: ".$password;
        \app\controllers\Utils::sendSms($user->phonenumber, $message);

        return $user;
    }

}
