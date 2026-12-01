<?php

namespace app\modules\panel\controllers;

use app\components\PanelController;
use app\models\Cliente;
use Yii;

/** Clientes: sus datos y lo que encargaron o contrataron */
class ClienteController extends PanelController
{
    protected array $post = ['borrar'];

    public function actionIndex(string $q = '')
    {
        $q = trim($q);
        $consulta = Cliente::find()->with('reservas', 'eventos')->orderBy('nombre');
        if ($q !== '') {
            $numeros = preg_replace('/\D+/', '', $q);
            $filtro = ['or', ['like', 'nombre', $q]];
            if ($numeros !== '') {
                $filtro[] = ['like', 'telefono_clave', substr($numeros, -10)];
            }
            $consulta->where($filtro);
        }

        return $this->render('index', ['clientes' => $consulta->all(), 'q' => $q]);
    }

    public function actionVer(int $id)
    {
        return $this->render('ver', ['cliente' => $this->buscar(Cliente::class, $id)]);
    }

    public function actionCrear()
    {
        return $this->formulario(new Cliente());
    }

    public function actionEditar(int $id)
    {
        return $this->formulario($this->buscar(Cliente::class, $id));
    }

    public function actionBorrar(int $id)
    {
        $cliente = $this->buscar(Cliente::class, $id);
        if ($cliente->getReservas()->exists() || $cliente->getEventos()->exists()) {
            Yii::$app->session->setFlash('error', 'No se puede borrar: tiene encargos o eventos anotados.');

            return $this->redirect(['ver', 'id' => $id]);
        }
        $cliente->delete();
        Yii::$app->session->setFlash('success', 'Cliente borrado.');

        return $this->redirect(['index']);
    }

    private function formulario(Cliente $cliente)
    {
        if ($cliente->load(Yii::$app->request->post()) && $cliente->save()) {
            Yii::$app->session->setFlash('success', 'Se guardaron los cambios.');

            return $this->redirect(['ver', 'id' => $cliente->id]);
        }

        return $this->render('formulario', ['modelo' => $cliente]);
    }
}
