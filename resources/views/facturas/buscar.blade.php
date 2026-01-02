@extends('layouts.app')

@section('titulo', msg('facturas.buscar.titulo'))

@section('contenido')

    <h1>{{ msg('facturas.buscar.titulo') }}</h1>

    {{-- Mensajes flash --}}
    @if(session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="alert alert-info">
        {{ msg('facturas.buscar.instruccion') }}
    </div>

    <form action="{{ route('facturas.buscar.ejecutar') }}" method="POST" class="mb-4">
        @csrf

        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">{{ msg('facturas.buscar.campo_numero') }}</label>
                <input type="text" name="id_factura" class="form-control"
                       value="{{ old('id_factura') }}"
                       placeholder="{{ msg('facturas.buscar.placeholder_numero') }}">
            </div>

            <div class="col-md-5">
                <label class="form-label">{{ msg('facturas.buscar.campo_cliente') }}</label>
                <input type="text"
                       name="cliente"
                       class="form-control"
                       value="{{ old('cliente') }}"
                       placeholder="{{ msg('facturas.buscar.placeholder_cliente') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ msg('facturas.buscar.campo_estado') }}</label>
                <select name="estado_fac" class="form-select">
                    <option value="">{{ msg('facturas.buscar.estado_todos') }}</option>
                    <option value="ABI" {{ old('estado_fac') === 'ABI' ? 'selected' : '' }}>
                        {{ msg('facturas.estado.abierta') }}
                    </option>
                    <option value="APR" {{ old('estado_fac') === 'APR' ? 'selected' : '' }}>
                        {{ msg('facturas.estado.aprobada') }}
                    </option>
                    <option value="ANU" {{ old('estado_fac') === 'ANU' ? 'selected' : '' }}>
                        {{ msg('facturas.estado.anulada') }}
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ msg('facturas.buscar.campo_fecha_desde') }}</label>
                <input type="date" name="fecha_desde" class="form-control"
                       value="{{ old('fecha_desde') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ msg('facturas.buscar.campo_fecha_hasta') }}</label>
                <input type="date" name="fecha_hasta" class="form-control"
                       value="{{ old('fecha_hasta') }}">
            </div>

        </div>

        <div class="mt-4">
            <a href="{{ route('facturas.index') }}" class="btn btn-secondary">
                {{ msg('gen.volver') }}
            </a>

            <button type="submit" class="btn btn-primary">
                {{ msg('facturas.buscar.boton_buscar') }}
            </button>
        </div>
    </form>

    {{-- Resultados --}}
    @isset($facturas)
        <h4>{{ msg('facturas.buscar.resultados_titulo') }}</h4>

        @if($facturas->isEmpty())
            <div class="alert alert-warning">
                {{ msg('facturas.sin_resultados') }}
            </div>
        @else
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                <tr>
                    <th>{{ msg('facturas.buscar.tabla.numero') }}</th>
                    <th>{{ msg('facturas.buscar.tabla.cliente') }}</th>
                    <th>{{ msg('facturas.buscar.tabla.fecha') }}</th>
                    <th class="text-end">{{ msg('facturas.buscar.tabla.subtotal') }}</th>
                    <th class="text-end">{{ msg('facturas.buscar.tabla.iva') }}</th>
                    <th>{{ msg('facturas.buscar.tabla.estado') }}</th>
                    <th style="width: 180px">{{ msg('facturas.buscar.tabla.acciones') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($facturas as $factura)
                    <tr>
                        <td>{{ $factura->id_factura }}</td>
                        <td>{{ $factura->cli_nombre }}</td>
                        <td>{{ \Carbon\Carbon::parse($factura->fac_fecha_hora)->format('d/m/Y H:i') }}</td>
                        <td class="text-end">{{ number_format($factura->fac_subtotal, 2) }}</td>
                        <td class="text-end">{{ number_format($factura->fac_iva, 2) }}</td>

                        <td>
                            @if($factura->estado_fac === 'ABI')
                                <span class="badge bg-warning text-dark">{{ msg('facturas.estado.abierta') }}</span>
                            @elseif($factura->estado_fac === 'APR')
                                <span class="badge bg-success">{{ msg('facturas.estado.aprobada') }}</span>
                            @else
                                <span class="badge bg-danger">{{ msg('facturas.estado.anulada') }}</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">
                                @if($factura->estado_fac === 'ABI')
                                    <a href="{{ route('facturas.edit', $factura->id_factura) }}"
                                       class="btn btn-sm btn-warning">
                                        {{ msg('facturas.accion.editar') }}
                                    </a>

                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="confirmarAnulacion('{{ $factura->id_factura }}')">
                                        {{ msg('facturas.accion.anular') }}
                                    </button>

                                @else
                                    <a href="{{ route('facturas.edit', $factura->id_factura) }}"
                                       class="btn btn-sm btn-primary">
                                        {{ msg('facturas.accion.visualizar') }}
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    @endisset

    {{-- MODAL CONFIRMAR ANULACIÓN --}}
    <div class="modal fade" id="modalAnularFactura" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">{{ msg('facturas.anular.titulo_modal') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    {{ msg('facturas.anular.confirmar_mensaje') }}
                    <strong id="factura-anular-id"></strong>?
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        {{ msg('gen.cancelar') }}
                    </button>

                    <form id="formAnularFactura" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            {{ msg('facturas.anular.confirmar_boton') }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        function confirmarAnulacion(idFactura) {
            document.getElementById('factura-anular-id').textContent = idFactura;

            const form = document.getElementById('formAnularFactura');
            form.action = `/facturas/${idFactura}/anular`;

            const modal = new bootstrap.Modal(
                document.getElementById('modalAnularFactura')
            );
            modal.show();
        }
    </script>

@endsection
