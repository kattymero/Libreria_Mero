<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "t_editorial".
 *
 * @property int $idt_editorial
 * @property string|null $nombre_editorial
 * @property string|null $nombreDirector_editorial
 * @property string|null $apellidoDirector_editorial
 *
 * @property TLibro[] $tLibros
 */
class Teditorial extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 't_editorial';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre_editorial', 'nombreDirector_editorial', 'apellidoDirector_editorial'], 'default', 'value' => null],
            [['nombre_editorial'], 'string', 'max' => 60],
            [['nombreDirector_editorial', 'apellidoDirector_editorial'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idt_editorial' => 'Idt Editorial',
            'nombre_editorial' => 'Nombre Editorial',
            'nombreDirector_editorial' => 'Nombre Director Editorial',
            'apellidoDirector_editorial' => 'Apellido Director Editorial',
        ];
    }

    /**
     * Gets query for [[TLibros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTLibros()
    {
        return $this->hasMany(TLibro::class, ['t_editorial_idt_editorial' => 'idt_editorial']);
    }

}
