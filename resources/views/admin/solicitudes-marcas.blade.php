<section class="solicitudes-marcas">
    <h2>Solicitudes de nuevas marcas pendientes de aprobación</h2>
    <table>
        <thead>
            <tr>
                <th>Marca</th>
                <th>CIF/NIF</th>
                <th>Fecha de solicitud</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- crear filas dinámicamente con un foreach -->
            @forelse($marcas as $marca)
                <tr>
                    <td>{{$marca->nombre_marca}}</td>
                    <td>{{$marca->nif}}</td>
                    <td>{{$marca->created_at}}</td>
                    <td>
                        <button type="button" class="aprobar-marca" disabled>Aprobar</button>
                        <button type="button" class="rechazar-marca" disabled>Rechazar</button>
                    </td>
                </tr>    
                @empty
                    <tr>
                        <td colspan="4">No hay solicitudes pendientes de aprobación.</td>
                    </tr>
            @endforelse
        </tbody>
    </table>
</section>