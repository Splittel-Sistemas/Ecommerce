<div class="row">  
  <div class="col-sm-6">
    <div class="form-group mb-0">
      <label for="CantidadVias">Cantidad de Vías</label>
      <select class="form-control" id="CantidadVias" name="CantidadVias" onchange="BuscarMicroducto('cantidad')">
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
      </select>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="form-group mb-0">
      <label for="TipoMicroducto">Tipo de Microducto</label>
      <select class="form-control" id="TipoMicroducto" name="TipoMicroducto" onchange="BuscarMicroducto('tipo')">
        <option value="FLA">Plano</option>
        <option value="TWD">Agrupado</option>
      </select>
    </div>
  </div>
</div>