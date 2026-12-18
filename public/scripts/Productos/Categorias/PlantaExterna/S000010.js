let CantidadVias = document.getElementById('CantidadVias');
let TipoMicroducto = document.getElementById('TipoMicroducto');
let DirectorioImgProducto = 'OPMCEDXXYYY12710';

function BuscarMicroducto(cambio) {
    if (cambio == 'tipo') {
        if (TipoMicroducto.value == 'TWD') {
            CantidadVias.innerHTML = `
                <option value="1">1</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
            `;
        } else {
            CantidadVias.innerHTML = `
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
            `;
        }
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