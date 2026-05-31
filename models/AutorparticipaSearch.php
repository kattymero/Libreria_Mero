<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Autorparticipa;

/**
 * AutorparticipaSearch represents the model behind the search form of `app\models\Autorparticipa`.
 */
class AutorparticipaSearch extends Autorparticipa
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['t_libro_ISBN', 'tipo_participacion_autor'], 'safe'],
            [['id_autor_participa', 't_autor_idt_autor'], 'integer'],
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
        $query = Autorparticipa::find();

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
            'id_autor_participa' => $this->id_autor_participa,
            't_autor_idt_autor' => $this->t_autor_idt_autor,
        ]);

        $query->andFilterWhere(['like', 't_libro_ISBN', $this->t_libro_ISBN])
            ->andFilterWhere(['like', 'tipo_participacion_autor', $this->tipo_participacion_autor]);

        return $dataProvider;
    }
}
