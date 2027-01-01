<!-- creacion del formulario con los apartados necesarios para el registro de la marca -->
<fieldset class="campos-registro-marca">
    <legend style="font-weight: bold;">Solo si te registras como marca</legend>
    <div class="fila-marca">
        <div class="campo-marca">
            <label for="nombreMarca">Nombre comercial: </label>
            <input type="text" id="nombreMarca" name="nombre_marca" placeholder="Lino Bravío" maxlength="100" required>
        </div>
        <div class="campo-marca">
            <label for="nifMarca">CIF/NIF: </label>
            <input type="text" id="nifMarca" name="nif" placeholder="B12345678" maxlength="9" minlength="9" required>
        </div>
    </div>
    <div class="campo-marca">
            <label for="razonSocial">Nombre o razón social: </label>
            <input type="text" id="razonSocial" name="razon_social" maxlength="150" required>
        </div>
        <div class="campo-marca">
            <label for="direccion">Dirección de la empresa: </label>
            <input type="text" id="direccion" name="direccion" maxlength="255" required>
        </div>
        <div class="campo-marca">
            <label for="correoContacto">Correo de contacto: </label>
            <input type="email" id="correoContacto" name="correo_contacto" maxlength="254" required>
        </div>
    <div class="campo-marca">
        <label for="descripcionMarca">Breve descripción de la marca:</label>
        <textarea id="descripcionMarca" name="descripcion_marca" placeholder="Cuéntanos qué prendas haces y dónde las confeccionas" rows="4" required></textarea>
    </div>
    <div class="campo-marca">
        <label for="gastosEnvio">Gastos de envío (€):</label>
        <input type="number" id="gastosEnvio" name="gastos_envio" placeholder="Escriba el gasto de envío" step="0.01" min="0" max="9999.99" required>
    </div>
</fieldset>