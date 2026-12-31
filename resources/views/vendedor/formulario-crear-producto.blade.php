<section class="crear-producto">
    <h2>Crear/Editar producto</h2>
    <form method="POST" enctype="multipart/form-data">
    <!-- protege los formularios frente a envíos fraudulentos desde otras páginas web. -->
    @csrf 
        <div class="producto-imagen">

            <div class="datos-producto">
                <label for="nombreProducto">Nombre</label>
                <input type="text" id="nombreProducto" name="nombre_producto" maxlength="100" required>
                <label for="categoriaNombre">Categoría</label>
                <select id="categoriaNombre" name="categoria_id" required>
                    <option value="">Selecciona una categoría</option>   
                </select>
                <label for=descripcion>Descripción</label>
                <textarea id="descripcion" name="descripcion" maxlength="500" rows="4" required></textarea>
                <label for="materialProducto">Tipo de material</label>
                <input type="text" id="materialProducto" name="material_producto" maxlength="100" required>
            </div>
            <div class=imagen-producto>
                <label for=foto>Fotos</label>
                <input type="file" id=foto name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple>
            </div>
        </div>
        <div class="variantes">
            <table>
                <thead>
                    <tr>
                        <th>Color</th>
                        <th>Talla</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="filasVariantes">
                    <tr>
                        <td>
                            <input type="text" name="variantes[0][color]" placeholder="Color" required>
                        </td>
                        <td>
                            <select  name="variantes[0][talla]" required>
                                <option value="">Talla</option>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                            </select>
                        </td>
                        <td>
                            <input type="number"  name="variantes[0][precio]" min="0.01" step="0.01" placeholder="Precio" required>
                        </td>
                        <td>
                            <input type="number" name="variantes[0][stock]" min="0" step="1" placeholder="Stock" required>
                        </td>
                        <td>
                            <input type="button" class="eliminar-variante" value="Eliminar" disabled>
                        </td>
                        </td>
                    </tr>
                        </tbody>
            </table>
            <input type="button" id="anadirVariante" value="+ Añadir variante">
        </div>
        <input type="submit" value="Guardar producto" disabled>
    </form>
</section>