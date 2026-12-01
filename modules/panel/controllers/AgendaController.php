<?php

namespace app\modules\panel\controllers;

use app\components\PanelController;
use app\models\Evento;
use app\models\Reserva;
use Yii;

/** Agenda: calendario del mes, eventos y los encargos de cada uno */
class AgendaController extends PanelController
{
    protected array $post = ['borrar', 'marcar', 'borrar-reserva'];

    /** @param string $mes AAAA-MM */
    public function actionIndex(string $mes = '')
    {
        if (!preg_match('/^(19|20)\d\d-(0[1-9]|1[0-2])$/', $mes)) {
            $mes = date('Y-m');
        }
        $primero = new \DateTimeImmutable("$mes-01");
        // La grilla arranca el lunes anterior y termina el domingo posterior
        $desde = $primero->modify('-' . ($primero->format('N') - 1) . ' days');
        $ultimo = $primero->modify('last day of this month');
        $hasta = $ultimo->modify('+' . (7 - $ultimo->format('N')) . ' days');

        $porDia = [];
        $eventos = Evento::find()->with('reservas', 'cliente')
            ->where(['between', 'fecha', $desde->format('Y-m-d'), $hasta->format('Y-m-d')])
            ->orderBy(['fecha' => SORT_ASC, 'hora' => SORT_ASC, 'id' => SORT_ASC])->all();
        foreach ($eventos as $evento) {
            $porDia[$evento->fecha][] = $evento;
        }

        return $this->render('index', ['primero' => $primero, 'desde' => $desde, 'hasta' => $hasta, 'porDia' => $porDia]);
    }

    /** Lo que hay en un día */
    public function actionDia(string $fecha)
    {
        if (!preg_match('/^\d{4}-\d\d-\d\d$/', $fecha) || !strtotime($fecha)) {
            return $this->redirect(['index']);
        }
        $eventos = Evento::find()->with('reservas', 'cliente')->where(['fecha' => $fecha])->orderBy(['hora' => SORT_ASC, 'id' => SORT_ASC])->all();

        return $this->render('dia', ['fecha' => $fecha, 'eventos' => $eventos]);
    }

    public function actionCrear(string $fecha = '', string $tipo = 'publico')
    {
        return $this->formulario(new Evento([
            'tipo' => isset(Evento::TIPOS[$tipo]) ? $tipo : 'publico', 'estado' => 'confirmado', 'activo' => 1,
            'fecha' => preg_match('/^\d{4}-\d\d-\d\d$/', $fecha) ? $fecha : null,
        ]));
    }

    public function actionEditar(int $id)
    {
        $evento = $this->buscar(Evento::class, $id);
        $evento->cargarCliente();

        return $this->formulario($evento);
    }

    /** Ficha del evento; en los públicos, además, se anotan los encargos */
    public function actionVer(int $id)
    {
        $evento = $this->buscar(Evento::class, $id);
        $nueva = new Reserva(['evento_id' => $evento->id, 'cantidad' => 1]);
        if ($evento->tipo !== 'privado' && $nueva->load(Yii::$app->request->post()) && $nueva->save()) {
            Yii::$app->session->setFlash('success', 'Encargo anotado.');
            $this->avisarCupo($evento);

            return $this->redirect(['ver', 'id' => $evento->id]);
        }

        return $this->render('ver', ['evento' => $evento, 'nueva' => $nueva]);
    }

    public function actionBorrar(int $id)
    {
        $evento = $this->buscar(Evento::class, $id);
        $evento->delete();
        Yii::$app->session->setFlash('success', 'Evento borrado.');

        return $this->redirect(['index', 'mes' => substr($evento->fecha, 0, 7)]);
    }

    public function actionEditarReserva(int $id)
    {
        $reserva = $this->buscar(Reserva::class, $id);
        $reserva->cargarCliente();
        if ($reserva->load(Yii::$app->request->post()) && $reserva->save()) {
            Yii::$app->session->setFlash('success', 'Se guardaron los cambios.');
            $this->avisarCupo($reserva->evento);

            return $this->redirect(['ver', 'id' => $reserva->evento_id]);
        }

        return $this->render('reserva', ['reserva' => $reserva]);
    }

    /** Cambia "pagado" o "entregado" con un clic */
    public function actionMarcar(int $id, string $campo)
    {
        $reserva = $this->buscar(Reserva::class, $id);
        if (in_array($campo, ['pagado', 'entregado'], true)) {
            $reserva->updateAttributes([$campo => $reserva->$campo ? 0 : 1]);
        }

        return $this->redirect(['ver', 'id' => $reserva->evento_id]);
    }

    public function actionBorrarReserva(int $id)
    {
        $reserva = $this->buscar(Reserva::class, $id);
        $reserva->delete();
        Yii::$app->session->setFlash('success', 'Encargo borrado.');

        return $this->redirect(['ver', 'id' => $reserva->evento_id]);
    }

    private function formulario(Evento $evento)
    {
        if ($this->guardarFormulario($evento, 'Evento guardado.')) {
            if ($evento->estado !== 'cancelado' && ($otros = $evento->otrosDelDia())) {
                Yii::$app->session->addFlash('warning', 'Ojo: ese día ya tenés además '
                    . implode(', ', array_map(fn($o) => '«' . \yii\helpers\Html::encode($o->titulo) . '»', $otros)) . '.');
            }

            return $this->redirect(['ver', 'id' => $evento->id]);
        }

        return $this->render('formulario', ['modelo' => $evento]);
    }

    private function avisarCupo(Evento $evento): void
    {
        $pedidas = (int)Reserva::find()->where(['evento_id' => $evento->id])->sum('cantidad');
        if ($evento->cupo && $pedidas > $evento->cupo) {
            Yii::$app->session->addFlash('warning', "Los encargos ($pedidas) superan el cupo ({$evento->cupo}).");
        }
    }
}
