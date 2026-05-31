<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "autor_participa".
 *
 * @property string $t_libro_ISBN
 * @property int $id_autor_participa
 * @property int $t_autor_idt_autor
 * @property string|null $tipo_participacion_autor
 *
 * @property Tautor $tautorIdTautor
 * @property Tlibro $tlibroISBN
 */
class Autorparticipa extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'autor_participa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo_participacion_autor'], 'default', 'value' => null],
            // !!! REMOVÍDO 'id_autor_participa' de aquí porque ahora se genera automático !!!
            [['t_libro_ISBN', 't_autor_idt_autor'], 'required'],
            [['id_autor_participa', 't_autor_idt_autor'], 'integer'],
            [['t_libro_ISBN'], 'string', 'max' => 13],
            [['tipo_participacion_autor'], 'string', 'max' => 45],
            [['id_autor_participa'], 'unique'],
            [['t_autor_idt_autor'], 'exist', 'skipOnError' => true, 'targetClass' => Tautor::class, 'targetAttribute' => ['t_autor_idt_autor' => 'idt_autor']],
            [['t_libro_ISBN'], 'exist', 'skipOnError' => true, 'targetClass' => Tlibro::class, 'targetAttribute' => ['t_libro_ISBN' => 'ISBN']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            't_libro_ISBN' => 'Libro',
            'id_autor_participa' => 'ID Participación',
            't_autor_idt_autor' => 'Autor',
            'tipo_participacion_autor' => 'Tipo de Participación',
        ];
    }

    /**
     * Gets query for [[TautorIdTautor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTautorIdTautor()
    {
        return $this->hasOne(Tautor::class, ['idt_autor' => 't_autor_idt_autor']);
    }

    /**
     * Gets query for [[TlibroISBN]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTlibroISBN()
    {
        return $this->hasOne(Tlibro::class, ['ISBN' => 't_libro_ISBN']);
    }
}