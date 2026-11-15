<div class="rejilla">
    @foreach($resumen as $dato)
        <div class="dato">
            <div class="valor">{{ $dato['valor'] }}</div>
            <div class="titulo">{{ $dato['titulo'] }}</div>
        </div>
    @endforeach
</div>
