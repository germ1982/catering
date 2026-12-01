<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\Inflector;
use yii\helpers\Url;

/**
 * Un día de la agenda. Los públicos (plato del día, locro...) se anuncian en el sitio y reciben
 * encargos; los privados (casamientos, cumpleaños...) solo se ven en el panel.
 *
 * @property int $id
 * @property string $tipo
 * @property string $estado
 * @property string $titulo
 * @property string|null $descripcion
 * @property string $fecha       AAAA-MM-DD
 * @property string|null $hora
 * @property string|null $lugar
 * @property string|null $precio
 * @property string|null $unidad
 * @property int|null $cupo
 * @property string|null $imagen
 * @property string|null $miniatura
 * @property bool $activo
 * @property int|null $cliente_id
 * @property Cliente|null $cliente
 * @property int|null $personas
 * @property string|null $importe
 * @property string|null $sena
 * @property string|null $notas
 * @property Reserva[] $reservas
 */
class Evento extends ActiveRecord
{
    use ConFoto;
    use ConCliente;

    // plato y publico se anuncian en el sitio y reciben encargos; privado solo se ve en el panel
    public const TIPOS = ['plato' => 'Plato del día', 'publico' => 'Público', 'privado' => 'Privado'];
    public const ESTADOS = ['confirmado' => 'Confirmado', 'tentativo' => 'A confirmar', 'cancelado' => 'Cancelado'];

    public const MESES = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    public const DIAS = [1 => 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

    public $imagenNueva;

    public static function tableName()
    {
        return '{{%evento}}';
    }

    public static function fotos(): array
    {
        return ['imagenNueva' => ['campo' => 'imagen', 'miniatura' => 'miniatura']];
    }

    public function rules()
    {
        $textos = ['titulo', 'descripcion', 'hora', 'lugar', 'unidad', 'notas'];
        $dinero = ['precio', 'importe', 'sena'];

        return array_merge([
            [$textos, 'trim'],
            [['tipo', 'estado', 'titulo', 'fecha'], 'required'],
            ['tipo', 'in', 'range' => array_keys(self::TIPOS)],
            ['estado', 'in', 'range' => array_keys(self::ESTADOS)],
            ['titulo', 'string', 'max' => 120],
            [['descripcion', 'notas'], 'string', 'max' => 8000],
            ['fecha', 'date', 'format' => 'php:Y-m-d', 'message' => 'Elegí una fecha válida.'],
            ['hora', 'match', 'pattern' => '/^([01]\d|2[0-3]):[0-5]\d$/', 'message' => 'Escribí la hora así: 13:00.'],
            ['lugar', 'string', 'max' => 160],
            ['unidad', 'string', 'max' => 40],
            [['cupo', 'personas'], 'integer', 'min' => 1, 'max' => 100000],
            [$dinero, 'filter', 'filter' => [Item::class, 'normalizarPrecio']],
            [$dinero, 'number', 'min' => 0, 'max' => 9999999999, 'enableClientValidation' => false,
                'message' => 'Escribí solo el número, por ejemplo 12500 o 12.500,50.'],
            ['activo', 'boolean'],
            [array_merge(array_diff($textos, ['titulo']), $dinero, ['cupo', 'personas']), 'default', 'value' => null],
        ], $this->reglasCliente(), $this->reglasFotos());
    }

    public function attributeLabels()
    {
        return [
            'tipo' => 'Tipo',
            'estado' => 'Estado',
            'titulo' => 'Título',
            'descripcion' => 'Descripción',
            'fecha' => 'Fecha',
            'hora' => 'Hora (opcional)',
            'lugar' => 'Lugar',
            'precio' => 'Precio',
            'unidad' => 'Unidad (ej. por porción)',
            'cupo' => 'Cupo (cantidad disponible)',
            'imagenNueva' => 'Foto',
            'activo' => 'Anunciar en el sitio',
            'cliente_nombre' => 'Cliente',
            'cliente_telefono' => 'Teléfono del cliente',
            'personas' => 'Cantidad de personas',
            'importe' => 'Importe total acordado',
            'sena' => 'Pagado hasta ahora (seña)',
            'notas' => 'Notas internas (no se muestran en el sitio)',
        ];
    }

    public function afterFind()
    {
        parent::afterFind();
        if ($this->hora !== null) {
            $this->setOldAttribute('hora', substr($this->hora, 0, 5));
            $this->hora = substr($this->hora, 0, 5);
        }
    }

    protected function clienteObligatorio(): bool
    {
        return false;
    }

    public function beforeSave($insert)
    {
        $this->asignarCliente();

        return parent::beforeSave($insert);
    }

    public function getReservas(): ActiveQuery
    {
        return $this->hasMany(Reserva::class, ['evento_id' => 'id'])->orderBy(['id' => SORT_ASC]);
    }

    /** Lo que se anuncia: públicos, no cancelados, de hoy en adelante (al pasar la fecha desaparecen) */
    public static function proximos(): ActiveQuery
    {
        return static::find()
            ->where(['tipo' => ['plato', 'publico'], 'activo' => 1])
            ->andWhere(['<>', 'estado', 'cancelado'])
            ->andWhere(['>=', 'fecha', date('Y-m-d')])
            ->orderBy(['fecha' => SORT_ASC, 'hora' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getAnunciado(): bool
    {
        return $this->tipo !== 'privado' && $this->activo && $this->estado !== 'cancelado' && $this->fecha >= date('Y-m-d');
    }

    /** @return Evento[] los otros eventos (no cancelados) del mismo día */
    public function otrosDelDia(): array
    {
        return static::find()->where(['fecha' => $this->fecha])->andWhere(['<>', 'estado', 'cancelado'])
            ->andWhere(['<>', 'id', (int)$this->id])->orderBy('hora')->all();
    }

    /** "Lunes 25 de mayo de 2026" */
    public static function fechaLarga(string $fecha, bool $conAnio = true): string
    {
        $t = strtotime($fecha);

        return self::DIAS[(int)date('N', $t)] . ' ' . (int)date('j', $t) . ' de ' . self::MESES[(int)date('n', $t)]
            . ($conAnio ? ' de ' . date('Y', $t) : '');
    }

    /** "Lunes 25 de mayo · 13:00" (con el año solo si no es el actual) */
    public function getCuando(): string
    {
        return self::fechaLarga($this->fecha, substr($this->fecha, 0, 4) !== date('Y'))
            . ($this->hora ? ' · ' . $this->hora : '');
    }

    public static function pesos($valor): string
    {
        $decimales = fmod((float)$valor, 1) ? 2 : 0;

        return '$ ' . number_format((float)$valor, $decimales, ',', '.');
    }

    public function getUrl(bool $absoluta = false): string
    {
        return Url::to(['/site/proximo', 'id' => $this->id, 'slug' => Inflector::slug($this->titulo)], $absoluta);
    }

    /** Link para compartir (con vista previa en WhatsApp) */
    public function getUrlCompartir(): string
    {
        return Url::to(['/site/tarjeta-evento', 'id' => $this->id, 'slug' => Inflector::slug($this->titulo)], true);
    }
}
