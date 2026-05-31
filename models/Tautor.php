<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "t_autor".
 *
 * @property int $idt_autor
 * @property string|null $cedula
 * @property string|null $nombres_autor
 * @property string|null $apellidos_autor
 *
 * @property AutorParticipa[] $autorParticipas
 */
class Tautor extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 't_autor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cedula', 'nombres_autor', 'apellidos_autor'], 'default', 'value' => null],
            [['cedula'], 'string', 'max' => 13],
            [['nombres_autor', 'apellidos_autor'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idt_autor' => 'Idt Autor',
            'cedula' => 'Cedula',
            'nombres_autor' => 'Nombres Autor',
            'apellidos_autor' => 'Apellidos Autor',
        ];
    }

    /**
     * Gets query for [[AutorParticipas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAutorParticipas()
    {
        return $this->hasMany(AutorParticipa::class, ['t_autor_idt_autor' => 'idt_autor']);
    }

}
