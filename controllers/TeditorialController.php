<?php

namespace app\controllers;

use app\models\Teditorial;
use app\models\TeditorialSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TeditorialController implements the CRUD actions for Teditorial model.
 */
class TeditorialController extends Controller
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
     * Lists all Teditorial models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TeditorialSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Teditorial model.
     * @param int $idt_editorial Idt Editorial
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($idt_editorial)
    {
        return $this->render('view', [
            'model' => $this->findModel($idt_editorial),
        ]);
    }

    /**
     * Creates a new Teditorial model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Teditorial();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'idt_editorial' => $model->idt_editorial]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Teditorial model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $idt_editorial Idt Editorial
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($idt_editorial)
    {
        $model = $this->findModel($idt_editorial);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'idt_editorial' => $model->idt_editorial]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Teditorial model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $idt_editorial Idt Editorial
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($idt_editorial)
    {
        $this->findModel($idt_editorial)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Teditorial model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $idt_editorial Idt Editorial
     * @return Teditorial the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($idt_editorial)
    {
        if (($model = Teditorial::findOne(['idt_editorial' => $idt_editorial])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
