@extends('layouts.app')

@section('titulo', msg('facturas.titulo_listado'))

@section('contenido')
    <h1 class="mb-3">{{ msg('facturas.titulo_listado') }}</h1>

    {{-- BARRA DE ACCIONES --}}
    <div class="mb-4">
        <a href="{{ route('facturas.create') }}" class="btn btn-primary me-2">
            + {{ msg('facturas.nueva_factura') }}
        </a>

        <a href="{{ route('facturas.buscar') }}" class="btn btn-outline-secondary">
            {{ msg('facturas.consulta_parametros') }}
        </a>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
        <tr>
            <th class="text-center">{!! sortableLink(msg('facturas.tabla.numero'), 'id_factura') !!}</th>
            <th class="text-center">{!! sortableLink(msg('facturas.tabla.cliente'), 'cliente') !!}</th>
            <th class="text-center">{!! sortableLink(msg('facturas.tabla.fecha'), 'fecha') !!}</th>
            <th class="text-center">{!! sortableLink(msg('facturas.tabla.subtotal'), 'subtotal') !!}</th>
            <th class="text-center">{{ msg('facturas.tabla.total') }}</th>
            <th class="text-center">{!! sortableLink(msg('facturas.tabla.estado'), 'estado') !!}</th>
            <th class="text-center" style="width: 180px;">{{ msg('facturas.tabla.acciones') }}</th>
        </tr>
        </thead>
        <tbody>

        @forelse($facturas as $factura)
            <tr>
                <td class="text-center">{{ $factura->id_factura }}</td>

                <td>{{ $factura->cli_nombre }}</td>

                <td class="text-center">
                    {{ \Carbon\Carbon::parse($factura->fac_fecha_hora)->format('d/m/Y H:i') }}
                </td>

                <td class="text-end">
                    {{ number_format($factura->fac_subtotal, 2) }}
                </td>

                <td class="text-end fw-bold">
                    {{ number_format($factura->total, 2) }}
                </td>

                <td class="text-center">
                    @if($factura->estado_fac === 'ABI')
                        <span class="badge bg-warning text-dark">{{ msg('facturas.estado.abierta') }}</span>
                    @elseif($factura->estado_fac === 'APR')
                        <span class="badge bg-success">{{ msg('facturas.estado.aprobada') }}</span>
                    @else
                        <span class="badge bg-danger">{{ msg('facturas.estado.anulada') }}</span>
                    @endif
                </td>

                <td>
                    <div class="d-flex justify-content-center gap-2">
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

        @empty
            <tr>
                <td colspan="7" class="text-center">
                    {{ msg('facturas.sin_registros') }}
                </td>
            </tr>
        @endforelse

        </tbody>
    </table>

    @if ($facturas->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $facturas->links() }}
        </div>
    @endif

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
