<div class="listado-productos">
    <table>
        <thead>
            <tr>
                <th>Prenda</th>
                <th>Precio</th>
                <th>Stock por talla</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
            
            @php
                //establecer precios
                $variantes = collect($producto->variantes);
                $precioMinimo = $variantes->min('precio');
                $precioMaximo = $variantes->max('precio');
                //establecer tallas
                $variantesPorTalla = $variantes->groupBy('talla');
            @endphp
                <tr>
                    <td>{{$producto->nombre_producto}}</td>
                    <td>
                        <!-- precios -->
                        @if($variantes->isEmpty())
                            —
                        @elseif($precioMinimo == $precioMaximo)
                            {{ number_format($precioMinimo, 2, ',', '.') }} €
                        @else
                            {{ number_format($precioMinimo, 2, ',', '.') }} € -
                            {{ number_format($precioMaximo, 2, ',', '.') }} €
                        @endif
                    </td>
                    <td>
                        <!-- Stock por talla -->
                        @forelse($variantesPorTalla as $talla => $grupo)
                           <span class="stock-talla {{ $grupo->sum('stock') == 0 ? 'stock-agotado' : '' }}">
                                {{ $talla }}: {{ $grupo->sum('stock') }}
                           </span>
                        @empty
                            —
                        @endforelse
                    </td> 
                    <td>—</td> <!-- Estado -->
                    <td>
                        <button type="button" class="editar-producto" disabled>Editar</button>
                        <button type="button" class="eliminar-producto" disabled>Eliminar</button>
                    </td>  
                </tr>  
            @empty
                <tr>
                    <td colspan="5">No hay productos registrados.</td>
                </tr>
            @endforelse
        </tbody>    
    </table>
</div>    