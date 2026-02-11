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
class LoginForm extends Model {

    public $username;
    public $password;
    public $rememberMe = true;
    private $_user = false;

    /**
     * @return array the validation rules.
     */
    public function rules() {
        return [
            // username and password are both required
                [['username', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params) {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user) {
                $this->addError($attribute, 'Incorrect username or password');
                
                return;
            }

            if ($user->status == \app\controllers\Constants::STATUS_USER_ACTIVE 
                    || $user->status == \app\controllers\Constants::STATUS_USER_ON_OTP) {
                
            } else {
                $this->addError($attribute, 'User not active');
            }

            $saltedPassword = \app\controllers\Utils::saltPassword($this->password, $this->username);
            
            if (!$user->validatePassword($saltedPassword)) {
                $user->loginTries = $user->loginTries + 1;
                if ($user->loginTries > 3) {
                    $user->status = \app\controllers\Constants::STATUS_USER_BLOCKED;
                }
                $user->save();

                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login() {
        if ($this->validate()) {
            $this->getUser()->loginTries = 0;
            $this->getUser()->save();
            
            if($this->getUser()->status == \app\controllers\Constants::STATUS_USER_ON_OTP){
                return $this->getUser();
            }
            
            Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
            
            return $this->getUser();
        }
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    public function getUser() {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }

}
