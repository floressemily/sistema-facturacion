<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Http\Request;

class FacturaController extends Controller
{

    /**
     * Menú principal del módulo Facturación
     */
    public function menu()
    {
        return view('facturas.menu');
    }

    /* ======================================================
     * F5.4.1 – CONSULTA GENERAL DE FACTURAS
     * ====================================================== */


    public function index()
    {
        $facturas = Factura::obtenerListado(
            request('sort'),
            request('dir')
        );

        return view('facturas.index', compact('facturas'));
    }


    /* ======================================================
     * F5.1 – MOSTRAR FORMULARIO DE GENERACIÓN
     * ====================================================== */
    public function create()
    {
        $clientes  = Cliente::where('estado_cli', 'ACT')->get();
        $productos = Producto::obtenerActivos();

        return view('facturas.create', compact('clientes', 'productos'));
    }

    /* ======================================================
     * F5.1 – GENERAR FACTURA
     * ====================================================== */
    public function store(Request $request)
    {
        // ---------- VALIDACIONES ----------
        if (empty($request->id_cliente)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('warning', msg('facturas.cliente.no_seleccionado'));
        }

        if (empty($request->productos) || !is_array($request->productos)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('warning', msg('facturas.sin_productos'));
        }

        try {

            Factura::crearFactura(
                $request->id_cliente,
                $request->fac_descripcion,
                $request->productos
            );

            return redirect()
                ->route('facturas.index')
                ->with('ok', msg('facturas.crear.ok'));

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function aprobar(string $idFactura)
    {
        try {
            Factura::aprobarFactura($idFactura);

            return redirect()
                ->route('facturas.index')
                ->with('ok', msg('facturas.aprobada_ok'));

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }


    /* ======================================================
     * F5.2 – MOSTRAR FORMULARIO DE MODIFICACIÓN
     * ====================================================== */
    public function edit(string $idFactura)
    {
        try {
            $factura = Factura::obtenerParaEdicion($idFactura);
            $productos = Producto::obtenerActivos();

            // 🎯 Calcular resumen usando el Model
            $resumen = [
                'subtotal' => $factura->calcularSubtotal(),
                'iva' => $factura->calcularIva(),
                'total' => $factura->calcularTotal(),
            ];

            // 🎯 Config para JavaScript
            $config = [
                'iva_porcentaje' => Factura::IVA_PORCENTAJE,
            ];

            return view('facturas.edit', compact('factura', 'productos', 'resumen', 'config'));

        } catch (\Exception $e) {
            return redirect()
                ->route('facturas.index')
                ->with('error', $e->getMessage());
        }
    }

    /* ======================================================
     * F5.2 – MODIFICAR FACTURA
     * ====================================================== */
    public function update(Request $request, string $idFactura)
    {
        try {
            $factura = Factura::findOrFail($idFactura);

            if ($factura->estado_fac !== 'ABI') {
                return redirect()
                    ->route('facturas.index')
                    ->with('error', msg('facturas.no_editable'));
            }

            // ---------- VALIDACIONES ----------
            if (empty($request->productos) || !is_array($request->productos)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('warning', msg('facturas.sin_productos'));
            }

            foreach ($request->productos as $item) {

                if (empty($item['id_producto'])) {
                    continue;
                }

                if (
                    empty($item['cantidad']) ||
                    !is_numeric($item['cantidad']) ||
                    $item['cantidad'] <= 0
                ) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('warning', msg('facturas.cantidad.invalida'));
                }
            }

            Factura::modificarFactura(
                $idFactura,
                $request->fac_descripcion,
                $request->productos
            );

            return redirect()
                ->route('facturas.index')
                ->with('ok', msg('facturas.actualizada_ok'));

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /* ======================================================
     * F5.3 – ANULAR FACTURA
     * ====================================================== */
    /**
     * F5.3 – Mostrar confirmación de anulación (M4)
     */
    public function anular(string $idFactura)
    {
        $factura = Factura::findOrFail($idFactura);

        return view('facturas.anular', compact('factura'));
    }

    /**
     * F5.3 – Ejecutar anulación de factura
     */
    public function destroy($idFactura)
    {
        try {

            Factura::anularFactura($idFactura);

            return redirect()
                ->route('facturas.index')
                ->with('ok', msg('facturas.anulada_ok'));

        } catch (\Exception $e) {

            return redirect()
                ->route('facturas.index')
                ->with('error', $e->getMessage());
        }
    }


    /**
     * F5.4.2 – Mostrar formulario de búsqueda por parámetros
     */
    public function buscar()
    {
        return view('facturas.buscar');
    }

    /**
     * F5.4.2 – Ejecutar búsqueda por parámetros
     */
    public function ejecutarBusqueda(Request $request)
    {
        try {
            $facturas = Factura::buscarPorParametros($request->all());
            return view('facturas.buscar', compact('facturas'));

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('warning', $e->getMessage());
        }
    }



}
