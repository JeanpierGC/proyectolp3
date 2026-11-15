@if(session('ok'))
    <div class="alerta alerta-ok">{{ session('ok') }}</div>
@endif
@if($errors->any())
    <div class="alerta alerta-error">
        <strong>Revisa los siguientes datos:</strong>
        <ul style="margin:6px 0 0 18px; padding:0">
            @foreach($errors->all() as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </div>
@endif
