<nav class="menu">
    <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">Inicio</a>

    @guest
        {{-- Menú del INVITADO --}}
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'activo' : '' }}">Iniciar sesión</a>
        <a href="{{ route('registro') }}" class="{{ request()->routeIs('registro') ? 'activo' : '' }}">Registrarse</a>
    @endguest

    @auth
        {{-- Cada tipo de usuario ve solo sus opciones --}}
        @if(auth()->user()->rol === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'activo' : '' }}">Panel</a>
            <a href="{{ route('admin.organizaciones') }}" class="{{ request()->routeIs('admin.organizaciones') ? 'activo' : '' }}">Organizaciones</a>
            <a href="{{ route('admin.habilidades') }}" class="{{ request()->routeIs('admin.habilidades') ? 'activo' : '' }}">Habilidades</a>
        @elseif(auth()->user()->rol === 'organizacion')
            <a href="{{ route('organizacion.dashboard') }}" class="{{ request()->routeIs('organizacion.dashboard') ? 'activo' : '' }}">Panel</a>
            <a href="{{ route('organizacion.convocatorias') }}" class="{{ request()->routeIs('organizacion.convocatorias') ? 'activo' : '' }}">Mis convocatorias</a>
            <a href="{{ route('organizacion.convocatorias.crear') }}" class="{{ request()->routeIs('organizacion.convocatorias.crear') ? 'activo' : '' }}">Publicar convocatoria</a>
        @elseif(auth()->user()->rol === 'coordinador')
            <a href="{{ route('coordinador.dashboard') }}" class="{{ request()->routeIs('coordinador.dashboard') ? 'activo' : '' }}">Panel</a>
            <a href="{{ route('coordinador.postulaciones') }}" class="{{ request()->routeIs('coordinador.postulaciones') ? 'activo' : '' }}">Postulaciones</a>
            <a href="{{ route('coordinador.asistencia') }}" class="{{ request()->routeIs('coordinador.asistencia') ? 'activo' : '' }}">Asistencia</a>
        @else
            <a href="{{ route('voluntario.dashboard') }}" class="{{ request()->routeIs('voluntario.dashboard') ? 'activo' : '' }}">Panel</a>
            <a href="{{ route('voluntario.convocatorias') }}" class="{{ request()->routeIs('voluntario.convocatorias') ? 'activo' : '' }}">Convocatorias</a>
            <a href="{{ route('voluntario.postulaciones') }}" class="{{ request()->routeIs('voluntario.postulaciones') ? 'activo' : '' }}">Mis postulaciones</a>
            <a href="{{ route('voluntario.constancias') }}" class="{{ request()->routeIs('voluntario.constancias*') ? 'activo' : '' }}">Constancias</a>
            <a href="{{ route('voluntario.perfil') }}" class="{{ request()->routeIs('voluntario.perfil') ? 'activo' : '' }}">Mi perfil</a>
        @endif

        <span class="usuario-info">{{ auth()->user()->name }} <span class="insignia">{{ auth()->user()->rol }}</span></span>
        <form method="POST" action="{{ route('logout') }}" novalidate style="display:inline">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    @endauth
</nav>
