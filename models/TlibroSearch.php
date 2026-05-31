<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Tlibro;

/**
 * TlibroSearch represents the model behind the search form of `app\models\Tlibro`.
 */
class TlibroSearch extends Tlibro
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ISBN', 'titulo_libro', 'fpublicacion_libro', 'resumen_libro', 'formato_libro'], 'safe'],
            [['pagina_libro', 't_editorial_idt_editorial'], 'integer'],
            [['precio_libro'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Tlibro::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'pagina_libro' => $this->pagina_libro,
            'fpublicacion_libro' => $this->fpublicacion_libro,
            'precio_libro' => $this->precio_libro,
            't_editorial_idt_editorial' => $this->t_editorial_idt_editorial,
        ]);

        $query->andFilterWhere(['like', 'ISBN', $this->ISBN])
            ->andFilterWhere(['like', 'titulo_libro', $this->titulo_libro])
            ->andFilterWhere(['like', 'resumen_libro', $this->resumen_libro])
            ->andFilterWhere(['like', 'formato_libro', $this->formato_libro]);

        return $dataProvider;
    }
}
