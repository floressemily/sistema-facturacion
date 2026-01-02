<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_producto',
        'pro_descripcion',
        'pro_um_compra',
        'pro_um_venta',
        'pro_valor_compra',
        'pro_precio_venta',
        'pro_saldo_inicial',
        'pro_qty_ingresos',
        'pro_qty_egresos',
        'pro_qty_ajustes',
        'pro_saldo_final',
        'estado_prod',
        'pro_categoria'
    ];

    /* ========= LÓGICA (tipo ejemplo Alumno) ========= */

    // Listar ACTivos, ordenados por el número del ID (P1001, P1002...)
    public static function obtenerActivos()
    {
        return self::where('estado_prod', 'ACT')
            ->orderByRaw("CAST(SUBSTRING(id_producto FROM 2) AS INTEGER) ASC")
            ->get();
    }

    // Buscar por descripción exacta (para duplicado)
    public static function existeDescripcion(string $desc): bool
    {
        return self::where('pro_descripcion', $desc)->exists();
    }

    // Buscar por ID (para duplicado)
    public static function existeId(string $id): bool
    {
        return self::where('id_producto', $id)->exists();
    }

    // Generar siguiente ID tipo P1001 (PostgreSQL)
    public static function generarSiguienteId(): string
    {
        $maxNum = self::whereRaw("id_producto ~ '^P[0-9]+$'")
            ->selectRaw("MAX(CAST(SUBSTRING(id_producto FROM 2) AS INTEGER)) AS max_num")
            ->value('max_num');

        $nextNum = ($maxNum !== null && (int)$maxNum >= 1000) ? ((int)$maxNum + 1) : 1001;
        return 'P' . $nextNum;
    }

    // Crear producto (deja valores por defecto coherentes)
    public static function crearProducto(array $data)
    {
        $idProducto = self::generarSiguienteId();

        return self::create([
            'id_producto'       => $idProducto,
            'pro_descripcion'   => $data['pro_descripcion'],
            'pro_um_compra'     => $data['unidad_medida'],
            'pro_um_venta'      => $data['unidad_medida'],
            'pro_valor_compra'  => $data['pro_valor_compra'] ?? 0,
            'pro_precio_venta'  => $data['pro_precio_venta'],
            'pro_saldo_inicial' => $data['pro_saldo_inicial'],

            'pro_qty_ingresos'  => 0,
            'pro_qty_egresos'   => 0,
            'pro_qty_ajustes'   => 0,

            'pro_saldo_final'   => $data['pro_saldo_inicial'],
            'estado_prod'       => 'ACT',
            'pro_categoria'     => $data['pro_categoria'] ?? null,
        ]);
    }

    // Actualizar producto (solo campos que tú permites)
    public function actualizarProducto(array $data)
    {
        return $this->update([
            'pro_valor_compra'  => $data['pro_valor_compra'] ?? $this->pro_valor_compra,
            'pro_precio_venta'  => $data['pro_precio_venta'],
            'pro_saldo_inicial' => (int) $data['pro_saldo_inicial'],

            'pro_qty_ingresos'  => (int) $data['pro_qty_ingresos'],
            'pro_qty_egresos'   => (int) $data['pro_qty_egresos'],
            'pro_qty_ajustes'   => (int) $data['pro_qty_ajustes'],

            'pro_saldo_final'   => (int) $data['pro_saldo_final'],
            'pro_categoria'     => $data['pro_categoria'] ?? $this->pro_categoria,
        ]);
    }

    // Eliminar lógico (inactivar)
    public function inactivarProducto()
    {
        return $this->update(['estado_prod' => 'INA']);
    }

    // Consulta por parámetro (orden + filtros opcionales)
    public static function buscarActivosConParametros(?string $orden, ?string $categoria, ?string $unidad)
    {
        $query = self::where('estado_prod', 'ACT');

        if ($categoria !== null && $categoria !== '') {
            $query->where('pro_categoria', $categoria);
        }

        if ($unidad !== null && $unidad !== '') {
            $query->where('pro_um_compra', $unidad);
        }

        $orden = ($orden !== null && $orden !== '') ? $orden : 'id_asc';

        switch ($orden) {
            case 'id_asc':
                $query->orderByRaw("CAST(SUBSTRING(id_producto FROM 2) AS INTEGER) ASC");
                break;
            case 'id_desc':
                $query->orderByRaw("CAST(SUBSTRING(id_producto FROM 2) AS INTEGER) DESC");
                break;
            case 'desc_az':
                $query->orderBy('pro_descripcion', 'ASC');
                break;
            case 'desc_za':
                $query->orderBy('pro_descripcion', 'DESC');
                break;
            default:
                // Devolvemos null para que el controller maneje error de parámetro inválido
                return null;
        }

        return $query->get();
    }
}
