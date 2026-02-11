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
class ChangeOtpForm extends Model {

    public $username;
    public $password;
    public $newPassword;
    public $confirmPassword;
    private $_user = false;

    /**
     * @return array the validation rules.
     */
    public function rules() {
        return [
            // username and password are both required
                [['username', 'password', 'newPassword', 'confirmPassword'], 'required'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
             // validate newPassword complexity (letters, numbers, special characters)
            ['newPassword', 'match', 'pattern' => '/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', 'message' => 'Password must contain at least one letter, one number, one special character, and be at least 8 characters long.'],
            // confirm password must match new password
              ['confirmPassword', 'compare', 'compareAttribute' => 'newPassword', 'message' => 'Confirm password does not match new password.']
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
            $this->password = trim($this->password);
            $this->newPassword = trim($this->newPassword);
            $this->confirmPassword = trim($this->confirmPassword);

            $user = $this->getUser();

            if (!$user) {
                $this->addError($attribute, 'Incorrect password');
            }

            if ($user->status == \app\controllers\Constants::STATUS_USER_ACTIVE || $user->status == \app\controllers\Constants::STATUS_USER_ON_OTP) {
                
            } else {
                $this->addError($attribute, 'User not active');
            }

            if (strcmp($this->newPassword, $this->confirmPassword) !== 0) {
                $this->addError($attribute, 'Confirm password is wrong');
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
    public function changeOtp($username) {
        $this->username = $username;
        if ($this->validate()) {
            $saltedPassword = \app\controllers\Utils::saltPassword($this->newPassword, $username);
            $hashedPassword = \app\controllers\Utils::hashPassword($saltedPassword);
            $this->getUser()->password = $hashedPassword;
            $this->getUser()->status = \app\controllers\Constants::STATUS_USER_ACTIVE;
            $this->getUser()->loginTries = 0;

            $this->getUser()->save();

            return true;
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
