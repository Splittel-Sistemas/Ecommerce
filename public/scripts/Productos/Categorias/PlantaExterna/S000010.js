let CantidadVias = document.getElementById('CantidadVias');
let TipoMicroducto = document.getElementById('TipoMicroducto');
let DirectorioImgProducto = 'OPMCEDXXYYY12710';

function BuscarMicroducto() {
    switch (CantidadVias.value) {
        case '1':
        case '5':
        case '6':
        case '7':
            TipoMicroducto.value = 'TWD';
            break;

        case '2':
        case '3':
        case '4':
            TipoMicroducto.value = 'FLA';
            break;
    }

    let codigoGenerado = 'OPMCED0' + CantidadVias.value + TipoMicroducto.value + '12710';

    ListImgProducto(codigoGenerado);
    ListProductoDescription(codigoGenerado);
    ListProductoAdicional(codigoGenerado);

    showClave(codigoGenerado);
    existEcommerce_(codigoGenerado);
    StockPorLote(codigoGenerado);

    agregarFichaTecnicaConfigurable(DirectorioImgProducto);
}

BuscarMicroducto('tipo');