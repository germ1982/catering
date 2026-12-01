<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Una persona o empresa que encarga comida o contrata eventos.
 *
 * @property int $id
 * @property string $nombre
 * @property string|null $telefono
 * @property string|null $telefono_clave
 * @property string|null $email
 * @property string|null $direccion
 * @property string|null $notas
 * @property Reserva[] $reservas
 * @property Evento[] $eventos
 */
class Cliente extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%cliente}}';
    }

    public function rules()
    {
        return [
            [['nombre', 'telefono', 'email', 'direccion', 'notas'], 'trim'],
            ['nombre', 'required'],
            ['nombre', 'string', 'max' => 100],
            ['telefono', 'string', 'max' => 40],
            ['telefono', 'validarTelefono'],
            ['email', 'email'],
            ['email', 'string', 'max' => 120],
            ['direccion', 'string', 'max' => 160],
            ['notas', 'string', 'max' => 4000],
            [['telefono', 'email', 'direccion', 'notas'], 'default', 'value' => null],
        ];
    }

    public function attributeLabels()
    {
        return [
            'nombre' => 'Nombre',
            'telefono' => 'Teléfono / WhatsApp',
            'email' => 'Correo electrónico',
            'direccion' => 'Dirección',
            'notas' => 'Notas (preferencias, alergias, etc.)',
        ];
    }

    public function validarTelefono($atributo)
    {
        $clave = self::clave($this->$atributo);
        if ($clave === null) {
            $this->addError($atributo, 'Escribí un número de teléfono.');

            return;
        }
        $otro = static::find()->where(['telefono_clave' => $clave])->andWhere(['<>', 'id', (int)$this->id])->one();
        if ($otro) {
            $this->addError($atributo, "Ese teléfono ya está cargado a nombre de {$otro->nombre}.");
        }
    }

    /**
     * Los números que identifican un teléfono: "(0299) 15-555 1234" y "+54 9 299 ..." se comparan
     * por sus últimos 10 dígitos.
     */
    public static function clave(?string $telefono): ?string
    {
        $numeros = preg_replace('/\D+/', '', (string)$telefono);

        return $numeros === '' ? null : substr($numeros, -10);
    }

    public function beforeSave($insert)
    {
        $this->telefono_clave = self::clave($this->telefono);

        return parent::beforeSave($insert);
    }

    public function getWhatsappUrl(): ?string
    {
        $numeros = preg_replace('/\D+/', '', (string)$this->telefono);
        if (strlen($numeros) < 8) {
            return null;
        }
        // Número argentino sin código de país: se le agrega 549
        if (strlen($numeros) === 10) {
            $numeros = '549' . $numeros;
        }

        return 'https://wa.me/' . $numeros;
    }

    public function getReservas()
    {
        return $this->hasMany(Reserva::class, ['cliente_id' => 'id']);
    }

    public function getEventos()
    {
        return $this->hasMany(Evento::class, ['cliente_id' => 'id']);
    }
}
