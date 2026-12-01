<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Un encargo o reserva de un evento público: quién, cuánto, si pagó y si ya se entregó.
 *
 * @property int $id
 * @property int $evento_id
 * @property int $cliente_id
 * @property int $cantidad
 * @property string|null $detalle
 * @property string|null $importe
 * @property bool $pagado
 * @property bool $entregado
 * @property string $creado
 * @property Evento $evento
 * @property Cliente $cliente
 */
class Reserva extends ActiveRecord
{
    use ConCliente;

    public static function tableName()
    {
        return '{{%reserva}}';
    }

    public function rules()
    {
        return array_merge([
            ['detalle', 'trim'],
            ['cantidad', 'required'],
            ['detalle', 'string', 'max' => 200],
            ['cantidad', 'integer', 'min' => 1, 'max' => 100000],
            ['importe', 'filter', 'filter' => [Item::class, 'normalizarPrecio']],
            ['importe', 'number', 'min' => 0, 'max' => 9999999999, 'enableClientValidation' => false,
                'message' => 'Escribí solo el número.'],
            [['pagado', 'entregado'], 'boolean'],
            [['detalle', 'importe'], 'default', 'value' => null],
        ], $this->reglasCliente());
    }

    public function attributeLabels()
    {
        return [
            'cliente_nombre' => 'Quién encarga',
            'cliente_telefono' => 'Teléfono',
            'cantidad' => 'Cantidad',
            'detalle' => 'Detalle (opcional)',
            'importe' => 'Importe (vacío = precio × cantidad)',
            'pagado' => 'Pagó',
            'entregado' => 'Entregado',
        ];
    }

    protected function clienteObligatorio(): bool
    {
        return true;
    }

    public function getEvento()
    {
        return $this->hasOne(Evento::class, ['id' => 'evento_id']);
    }

    public function beforeSave($insert)
    {
        $this->asignarCliente();
        if ($this->importe === null && $this->evento->precio !== null) {
            $this->importe = round($this->evento->precio * $this->cantidad, 2);
        }
        if ($insert) {
            $this->creado = date('Y-m-d H:i:s');
        }

        return parent::beforeSave($insert);
    }
}
