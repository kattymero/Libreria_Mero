<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Tautor;

/**
 * TautorSearch represents the model behind the search form of `app\models\Tautor`.
 */
class TautorSearch extends Tautor
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idt_autor'], 'integer'],
            [['cedula', 'nombres_autor', 'apellidos_autor'], 'safe'],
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
        $query = Tautor::find();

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
            'idt_autor' => $this->idt_autor,
        ]);

        $query->andFilterWhere(['like', 'cedula', $this->cedula])
            ->andFilterWhere(['like', 'nombres_autor', $this->nombres_autor])
            ->andFilterWhere(['like', 'apellidos_autor', $this->apellidos_autor]);

        return $dataProvider;
    }
}
