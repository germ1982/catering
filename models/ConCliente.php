<?php

namespace app\models;

/**
 * Para formularios donde el cliente se escribe a mano (encargos y eventos privados): se escribe
 * nombre y teléfono; si ya está cargado se usa ese, y si es nuevo se da de alta al guardar.
 */
trait ConCliente
{
    public $cliente_nombre;
    public $cliente_telefono;

    private ?Cliente $_clienteElegido = null;

    protected function reglasCliente(): array
    {
        return [
            [['cliente_nombre', 'cliente_telefono'], 'trim'],
            ['cliente_nombre', 'string', 'max' => 100],
            ['cliente_telefono', 'string', 'max' => 40],
            ['cliente_nombre', 'validarCliente', 'skipOnEmpty' => false],
        ];
    }

    public function getCliente()
    {
        return $this->hasOne(Cliente::class, ['id' => 'cliente_id']);
    }

    /** Llena los campos del formulario con el cliente actual (llamar antes de load) */
    public function cargarCliente(): void
    {
        $this->cliente_nombre = $this->cliente->nombre ?? null;
        $this->cliente_telefono = $this->cliente->telefono ?? null;
    }

    public function validarCliente($atributo)
    {
        $this->_clienteElegido = null;
        $nombre = (string)$this->cliente_nombre;
        $telefono = (string)$this->cliente_telefono;
        $clave = Cliente::clave($telefono);

        if ($telefono !== '' && $clave === null) {
            $this->addError('cliente_telefono', 'Escribí un número de teléfono.');

            return;
        }
        if ($nombre === '' && $clave === null) {
            if ($this->clienteObligatorio()) {
                $this->addError($atributo, 'Escribí el nombre de quien encarga.');
            }

            return;
        }

        // 1. El teléfono identifica a la persona
        if ($clave !== null && ($porTelefono = Cliente::findOne(['telefono_clave' => $clave]))) {
            if ($nombre !== '' && mb_strtolower($nombre) !== mb_strtolower($porTelefono->nombre)) {
                $this->addError('cliente_telefono', "Ese teléfono es de {$porTelefono->nombre}. Poné ese nombre o corregí el número.");

                return;
            }
            $this->_clienteElegido = $porTelefono;

            return;
        }
        if ($nombre === '') {
            $this->addError($atributo, 'Es un teléfono nuevo: escribí el nombre.');

            return;
        }

        // 2. Por el nombre (la base no distingue mayúsculas)
        $mismos = Cliente::findAll(['nombre' => $nombre]);
        if ($clave === null) {
            if (count($mismos) > 1) {
                $this->addError('cliente_telefono', 'Hay varios clientes con ese nombre: escribí el teléfono.');

                return;
            }
            $this->_clienteElegido = $mismos[0] ?? new Cliente(['nombre' => $nombre]);

            return;
        }
        // Ya estaba sin teléfono: se le agrega. Con otro teléfono es otra persona.
        foreach ($mismos as $cliente) {
            if ($cliente->telefono_clave === null) {
                $cliente->telefono = $telefono;
                $this->_clienteElegido = $cliente;

                return;
            }
        }
        $this->_clienteElegido = new Cliente(['nombre' => $nombre, 'telefono' => $telefono]);
    }

    /** Guarda el cliente si es nuevo (o si sumó el teléfono) y lo asigna */
    private function asignarCliente(): void
    {
        if ($this->_clienteElegido === null) {
            if ($this->cliente_nombre === '' && $this->cliente_telefono === '') {
                $this->cliente_id = null;   // se borró el cliente en el formulario
            }

            return;
        }
        if ($this->_clienteElegido->isNewRecord || $this->_clienteElegido->dirtyAttributes) {
            $this->_clienteElegido->save(false);
        }
        $this->cliente_id = $this->_clienteElegido->id;
        $this->populateRelation('cliente', $this->_clienteElegido);
    }
}
