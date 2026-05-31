<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "t_usuario".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string|null $authKey
 * @property string|null $accessToken
 * @property string $rol
 */
class User extends \yii\db\ActiveRecord implements \yii\web\IdentityInterface
{
    public static function tableName()
    {
        return 't_usuario';
    }

    public function rules()
    {
        return [
            [['username', 'password', 'rol'], 'required'],
            [['rol'], 'string'],
            [['username'], 'string', 'max' => 50],
            [['password'], 'string', 'max' => 255], // Asegúrate que en DB sea VARCHAR(255)
            [['authKey', 'accessToken'], 'string', 'max' => 100],
            [['username'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Usuario',
            'password' => 'Contraseña',
            'authKey' => 'Auth Key',
            'accessToken' => 'Access Token',
            'rol' => 'Rol',
        ];
    }

    /**
     * Evento automático que encripta la contraseña antes de guardar en la base de datos
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Si es un nuevo registro o si la contraseña fue modificada
            if ($this->isAttributeChanged('password') || $insert) {
                $this->password = Yii::$app->security->generatePasswordHash($this->password);
            }
            
            // Generar llaves automáticas si es un usuario nuevo
            if ($insert) {
                $this->authKey = Yii::$app->security->generateRandomString();
                $this->accessToken = Yii::$app->security->generateRandomString();
            }
            return true;
        }
        return false;
    }

    // ==========================================
    //  MÉTODOS DE IDENTITYINTERFACE (LOGUEO)
    // ==========================================

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['accessToken' => $token]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Valida la contraseña usando el hash seguro de Yii2
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }
}