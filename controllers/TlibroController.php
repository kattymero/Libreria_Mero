<?php

namespace app\controllers;

use Yii;
use app\models\Tlibro;
use app\models\TlibroSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * TlibroController implements the CRUD actions for Tlibro model.
 */
class TlibroController extends Controller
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
     * Lists all Tlibro models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TlibroSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Tlibro model.
     * @param string $ISBN Isbn
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($ISBN)
    {
        return $this->render('view', [
            'model' => $this->findModel($ISBN),
        ]);
    }

    /**
     * Creates a new Tlibro model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Tlibro();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // Formatear la fecha/hora de HTML5 al formato compatible con MySQL (YYYY-MM-DD HH:MM:SS)
                if ($model->fpublicacion_libro) {
                    $model->fpublicacion_libro = date('Y-m-d H:i:s', strtotime($model->fpublicacion_libro));
                }

                // Obtener la imagen de los archivos temporales recibidos
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                if ($model->imageFile) {
                    $model->foto_libro = file_get_contents($model->imageFile->tempName);
                }

                if ($model->save()) {
                    return $this->redirect(['view', 'ISBN' => $model->ISBN]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Tlibro model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $ISBN Isbn
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($ISBN)
    {
        $model = $this->findModel($ISBN);

        if ($this->request->isPost && $model->load($this->request->post())) {
            
            // Formatear la fecha/hora de HTML5 al formato compatible con MySQL (YYYY-MM-DD HH:MM:SS)
            if ($model->fpublicacion_libro) {
                $model->fpublicacion_libro = date('Y-m-d H:i:s', strtotime($model->fpublicacion_libro));
            }

            // Mantener la imagen existente a menos que se suba una nueva
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                $model->foto_libro = file_get_contents($model->imageFile->tempName);
            }

            if ($model->save()) {
                return $this->redirect(['view', 'ISBN' => $model->ISBN]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Tlibro model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $ISBN Isbn
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($ISBN)
    {
        $this->findModel($ISBN)->delete();

        return $this->redirect(['index']);
    }
    public function actionCatalogo()
    {
        // Obtenemos todos los libros para mostrarlos
        $libros = \app\models\Tlibro::find()->all();
        return $this->render('catalogo', ['libros' => $libros]);
    }
    /**
     * Finds the Tlibro model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $ISBN Isbn
     * @return Tlibro the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($ISBN)
    {
        if (($model = Tlibro::findOne(['ISBN' => $ISBN])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}