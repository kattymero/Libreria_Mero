<?php

namespace app\controllers;

use app\models\Tautor;
use app\models\TautorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TautorController implements the CRUD actions for Tautor model.
 */
class TautorController extends Controller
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
     * Lists all Tautor models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TautorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Tautor model.
     * @param int $idt_autor Idt Autor
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($idt_autor)
    {
        return $this->render('view', [
            'model' => $this->findModel($idt_autor),
        ]);
    }

    /**
     * Creates a new Tautor model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Tautor();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'idt_autor' => $model->idt_autor]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Tautor model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $idt_autor Idt Autor
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($idt_autor)
    {
        $model = $this->findModel($idt_autor);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'idt_autor' => $model->idt_autor]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Tautor model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $idt_autor Idt Autor
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($idt_autor)
    {
        $this->findModel($idt_autor)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Tautor model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $idt_autor Idt Autor
     * @return Tautor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($idt_autor)
    {
        if (($model = Tautor::findOne(['idt_autor' => $idt_autor])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
