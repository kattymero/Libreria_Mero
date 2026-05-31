<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Teditorial;

/**
 * TeditorialSearch represents the model behind the search form of `app\models\Teditorial`.
 */
class TeditorialSearch extends Teditorial
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idt_editorial'], 'integer'],
            [['nombre_editorial', 'nombreDirector_editorial', 'apellidoDirector_editorial'], 'safe'],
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
        $query = Teditorial::find();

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
            'idt_editorial' => $this->idt_editorial,
        ]);

        $query->andFilterWhere(['like', 'nombre_editorial', $this->nombre_editorial])
            ->andFilterWhere(['like', 'nombreDirector_editorial', $this->nombreDirector_editorial])
            ->andFilterWhere(['like', 'apellidoDirector_editorial', $this->apellidoDirector_editorial]);

        return $dataProvider;
    }
}
