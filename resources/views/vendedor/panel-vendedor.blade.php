@vite(['resources/css/app.css', 'resources/js/app.js'])
<!-- contenedor del menú del vendedor -->
<div class="contenedor-menu-vendedor">
    <!-- barra lateral página vendedor -->
    <aside class="menu-vendedor">
        <h2>Vistia Marca</h2>
        <p class="nombre-tienda">{{$marca->nombre_marca}}</p>
        <nav>
            <ul class="lista-enlaces">
                <li><a href="#">Mis productos</a></li>
                <li><a href="#">Nuevo producto</a></li>
                <li><a href="#">Pedidos recibidos</a></li>
                <li><a href="#">Perfil de marca</a></li>
                <li><a href="#">Datos de cuenta</a></li>
            </ul>
        </nav>
    </aside>

    <!-- menú principal página vendedor -->
    <main class="menu-principal-vendedor">
        <h1>Mis productos</h1>
        @include('vendedor.listado-productos')
        @include('vendedor.formulario-crear-producto')
    </main>
</div>    
