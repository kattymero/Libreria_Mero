<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "t_libro".
 *
 * @property string $ISBN
 * @property string|null $titulo_libro
 * @property int|null $pagina_libro
 * @property string|null $fpublicacion_libro
 * @property string|null $resumen_libro
 * @property string|null $formato_libro
 * @property float|null $precio_libro
 * @property int|null $t_editorial_idt_editorial
 * @property resource|null $foto_libro  <-- Nueva columna binaria
 *
 * @property AutorParticipa[] $autorParticipas
 * @property Teditorial $tEditorialIdtEditorial
 */
class Tlibro extends \yii\db\ActiveRecord
{
    // Campo virtual temporal para procesar el archivo subido en el formulario
    public $imageFile;

    public static function tableName()
    {
        return 't_libro';
    }

    public function rules()
    {
        return [
            [['titulo_libro', 'pagina_libro', 'fpublicacion_libro', 'resumen_libro', 'formato_libro', 'precio_libro', 't_editorial_idt_editorial'], 'default', 'value' => null],
            [['ISBN'], 'required'],
            [['pagina_libro', 't_editorial_idt_editorial'], 'integer'],
            [['fpublicacion_libro'], 'safe'],
            [['resumen_libro'], 'string'],
            [['precio_libro'], 'number'],
            [['ISBN'], 'string', 'max' => 13],
            [['titulo_libro'], 'string', 'max' => 100],
            [['formato_libro'], 'string', 'max' => 45],
            [['ISBN'], 'unique'],
            [['t_editorial_idt_editorial'], 'exist', 'skipOnError' => true, 'targetClass' => Teditorial::class, 'targetAttribute' => ['t_editorial_idt_editorial' => 'idt_editorial']],
            
            // Regla para el archivo subido (Temporal)
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 4],
            // Regla para guardar el binario en la BD
            [['foto_libro'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ISBN' => 'Isbn',
            'titulo_libro' => 'Titulo Libro',
            'pagina_libro' => 'Pagina Libro',
            'fpublicacion_libro' => 'Fpublicacion Libro',
            'resumen_libro' => 'Resumen Libro',
            'formato_libro' => 'Formato Libro',
            'precio_libro' => 'Precio Libro',
            't_editorial_idt_editorial' => 'T Editorial Idt Editorial',
            'imageFile' => 'Subir Portada del Libro',
        ];
    }

    public function getAutorParticipas()
    {
        return $this->hasMany(AutorParticipa::class, ['t_libro_ISBN' => 'ISBN']);
    }

    public function getTeditorialIdteditorial()
    {
        return $this->hasOne(Teditorial::class, ['idt_editorial' => 't_editorial_idt_editorial']);
    }
}