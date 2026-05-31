<?php

namespace app\controllers;

use app\models\Autorparticipa;
use app\models\AutorparticipaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * AutorparticipaController implements the CRUD actions for Autorparticipa model.
 */
class AutorparticipaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => \yii\filters\AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'roles' => ['@'], // Solo usuarios logueados
                            'matchCallback' => function ($rule, $action) {
                                // Solo permite si NO es admin
                                return \Yii::$app->user->identity->rol !== 'admin';
                            }
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => \yii\filters\VerbFilter::class,
                    'actions' => ['delete' => ['POST']],
                ],
            ]
        );
    }

    /**
     * Lists all Autorparticipa models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AutorparticipaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Autorparticipa model.
     * @param int $id_autor_participa Id Autor Participa
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_autor_participa)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_autor_participa),
        ]);
    }

    /**
     * Creates a new Autorparticipa model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Autorparticipa();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_autor_participa' => $model->id_autor_participa]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Autorparticipa model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_autor_participa Id Autor Participa
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_autor_participa)
    {
        $model = $this->findModel($id_autor_participa);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_autor_participa' => $model->id_autor_participa]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Autorparticipa model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_autor_participa Id Autor Participa
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_autor_participa)
    {
        $this->findModel($id_autor_participa)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Autorparticipa model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_autor_participa Id Autor Participa
     * @return Autorparticipa the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_autor_participa)
    {
        if (($model = Autorparticipa::findOne(['id_autor_participa' => $id_autor_participa])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
