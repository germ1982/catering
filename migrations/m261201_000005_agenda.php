<?php

use yii\db\Migration;

/**
 * Agenda: clientes, eventos públicos (plato del día, locro...) y privados (casamientos, cumpleaños...),
 * los encargos de cada evento público y el bloque "Novedades" de la portada.
 */
class m261201_000005_agenda extends Migration
{
    private const OPCIONES = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    public function safeUp()
    {
        $this->createTable('{{%cliente}}', [
            'id' => $this->primaryKey(),
            'nombre' => $this->string(100)->notNull(),
            'telefono' => $this->string(40),
            // El teléfono reducido a sus números, para no cargar dos veces a la misma persona
            'telefono_clave' => $this->string(20)->unique(),
            'email' => $this->string(120),
            'direccion' => $this->string(160),
            'notas' => $this->text(),
        ], self::OPCIONES);
        $this->createIndex('idx_cliente_nombre', '{{%cliente}}', 'nombre');

        $this->createTable('{{%evento}}', [
            'id' => $this->primaryKey(),
            'tipo' => $this->string(10)->notNull(),
            'estado' => $this->string(12)->notNull()->defaultValue('confirmado'),
            'titulo' => $this->string(120)->notNull(),
            'descripcion' => $this->text(),
            'fecha' => $this->date()->notNull(),
            'hora' => $this->time(),
            'lugar' => $this->string(160),
            // Públicos
            'precio' => $this->decimal(12, 2),
            'unidad' => $this->string(40),
            'cupo' => $this->integer(),
            'imagen' => $this->string(160),
            'miniatura' => $this->string(160),
            'activo' => $this->boolean()->notNull()->defaultValue(true),
            // Privados
            'cliente_id' => $this->integer(),
            'personas' => $this->integer(),
            'importe' => $this->decimal(12, 2),
            'sena' => $this->decimal(12, 2),
            // Solo para el panel
            'notas' => $this->text(),
        ], self::OPCIONES);
        $this->createIndex('idx_evento_fecha', '{{%evento}}', ['fecha', 'tipo']);

        $this->createTable('{{%reserva}}', [
            'id' => $this->primaryKey(),
            'evento_id' => $this->integer()->notNull(),
            'cliente_id' => $this->integer()->notNull(),
            'cantidad' => $this->integer()->notNull()->defaultValue(1),
            'detalle' => $this->string(200),
            'importe' => $this->decimal(12, 2),
            'pagado' => $this->boolean()->notNull()->defaultValue(false),
            'entregado' => $this->boolean()->notNull()->defaultValue(false),
            'creado' => $this->dateTime()->notNull(),
        ], self::OPCIONES);
        $this->addForeignKey('fk_reserva_evento', '{{%reserva}}', 'evento_id', '{{%evento}}', 'id', 'CASCADE', 'CASCADE');

        $this->addForeignKey('fk_reserva_cliente', '{{%reserva}}', 'cliente_id', '{{%cliente}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk_evento_cliente', '{{%evento}}', 'cliente_id', '{{%cliente}}', 'id', 'RESTRICT', 'CASCADE');

        // El bloque va justo antes de las comidas
        $orden = (new \yii\db\Query())->select('orden')->from('{{%seccion}}')->where(['clave' => 'comidas'])->scalar($this->db);
        $orden = $orden === false ? 0 : (int)$orden;
        $this->update('{{%seccion}}', ['orden' => new \yii\db\Expression('orden + 1')], ['>=', 'orden', $orden]);
        $this->insert('{{%seccion}}', [
            'clave' => 'proximos',
            'titulo' => 'Novedades',
            'subtitulo' => 'Platos del día, fechas especiales y propuestas para encargar',
            'orden' => $orden,
            'visible' => 1,
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%seccion}}', ['clave' => 'proximos']);
        $this->dropTable('{{%reserva}}');
        $this->dropTable('{{%evento}}');
        $this->dropTable('{{%cliente}}');
    }
}
