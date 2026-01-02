<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'cli_nombre',
        'cli_ruc_ced',
        'cli_telefono',
        'cli_mail',
        'id_ciudad',
        'cli_celular',
        'cli_direccion',
        'estado_cli'
    ];

    /* ========= LÓGICA (estilo Alumno / Producto) ========= */

    /**
     * Obtener clientes activos
     */
    public static function obtenerActivos()
    {
        return self::where('estado_cli', 'ACT')
            ->orderBy('cli_nombre', 'ASC')
            ->get();
    }

    /**
     * Obtener todos los clientes (para index)
     */
    public static function obtenerTodos()
    {
        return self::orderBy('cli_nombre', 'ASC')->get();
    }

    /**
     * Verificar si existe RUC/Cédula
     */
    public static function existeRucCed(string $rucCed): bool
    {
        return self::where('cli_ruc_ced', $rucCed)->exists();
    }

    /**
     * Generar siguiente ID tipo C001, C002...
     * (ajusta el prefijo si tu proyecto usa otro)
     */
    public static function generarSiguienteId(): string
    {
        $maxNum = self::whereRaw("id_cliente ~ '^C[0-9]+$'")
            ->selectRaw("MAX(CAST(SUBSTRING(id_cliente FROM 2) AS INTEGER)) AS max_num")
            ->value('max_num');

        $nextNum = ($maxNum !== null) ? ((int)$maxNum + 1) : 1;

        return 'C' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Crear cliente
     */
    public static function crearCliente(array $data)
    {
        $idCliente = self::generarSiguienteId();

        return self::create([
            'id_cliente'    => $idCliente,
            'cli_nombre'    => $data['cli_nombre'],
            'cli_ruc_ced'   => $data['cli_ruc_ced'],
            'cli_telefono'  => $data['cli_telefono'] ?? null,
            'cli_mail'      => $data['cli_mail'] ?? null,
            'id_ciudad'     => $data['id_ciudad'],
            'cli_celular'   => $data['cli_celular'] ?? null,
            'cli_direccion' => $data['cli_direccion'] ?? null,
            'estado_cli'    => 'ACT'
        ]);
    }

    /**
     * Actualizar cliente
     */
    public function actualizarCliente(array $data)
    {
        return $this->update([
            'cli_nombre'    => $data['cli_nombre'],
            'cli_ruc_ced'   => $data['cli_ruc_ced'],
            'cli_telefono'  => $data['cli_telefono'] ?? $this->cli_telefono,
            'cli_mail'      => $data['cli_mail'] ?? $this->cli_mail,
            'id_ciudad'     => $data['id_ciudad'],
            'cli_celular'   => $data['cli_celular'] ?? $this->cli_celular,
            'cli_direccion' => $data['cli_direccion'] ?? $this->cli_direccion,
        ]);
    }

    /**
     * Inactivar cliente (eliminación lógica)
     */
    public function inactivarCliente()
    {
        return $this->update([
            'estado_cli' => 'INA'
        ]);
    }
}
