<?php
@session_start();
if (!class_exists("CategoriaController")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Categorias/Categoria.Controller.php';
}
if (!class_exists("SolucionesController")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Soluciones/Soluciones.Controller.php';
}

if (!class_exists("SubcategoriasController")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Subcategorias/Subcategorias.Controller.php';
}
if (!class_exists("ContactoControlller")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Contacto/Contacto.Controller.php';
}
if (!class_exists("SubmenuController")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Submenu/Submenu.Controller.php';
}
if (!class_exists("SolucionesTopController")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/SolucionesTop/SolucionesTop.Controller.php';
}
if (!class_exists("GetCurrencyRateController")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/WebService/Currency/GetCurrencyRate.Controller.php';
}
try {
  # obtención tipo de cambio 
  $GetCurrencyRateController = new GetCurrencyRateController();
  $resultGetCurrencyRateController = $GetCurrencyRateController->get();
  // print_r($resultGetCurrencyRateController);
  $resultGetCurrencyRateController = $resultGetCurrencyRateController->GetCurrencyRateResult;
  $ErrorCode = $resultGetCurrencyRateController->ErrorCode;
  $_SESSION['Ecommerce-WS-CurrencyRate'] = $ErrorCode == 0 ? $resultGetCurrencyRateController->Record->Rate : 'N/D';
} catch (Exception $e) {
  unset($_SESSION['Ecommerce-WS-CurrencyRate']);
  $Message = "No se pudo obtener tipo de cambio";
  $ErrorCode = -703;
}
//}

?>
<script>
  let CurrencyRate = '<?php echo $_SESSION['Ecommerce-WS-CurrencyRate'] ?>'
  let CurrencySite = '<?php echo $_SESSION['CurrencySite'] ?>'
</script>
<!-- Header-->
<style>
  .item-font {
    font-size: 11px !important;
  }

  .containersearch {
    font-size: 11px !important;
    font-weight: 400;
    line-height: 1.5;
  }

  /* Tamaño del scroll */
  .containersearch::-webkit-scrollbar {
    width: 4px;
  }

  /* Estilos barra (thumb) de scroll */
  .containersearch::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
  }

  .containersearch::-webkit-scrollbar-thumb:active {
    background-color: #999999;
  }

  .containersearch::-webkit-scrollbar-thumb:hover {
    background: #b3b3b3;
    box-shadow: 0 0 2px 1px rgba(0, 0, 0, 0.2);
  }

  /* Estilos track de scroll */
  .containersearch::-webkit-scrollbar-track {
    background: #e1e1e1;
    border-radius: 4px;
  }

  .containersearch::-webkit-scrollbar-track:hover,
  .containersearch::-webkit-scrollbar-track:active {
    background: #d4d4d4;
  }
</style>

<style>
  /* PANEL PRINCIPAL */
  .live-search-panel {
    display: none;
    width: 100%;
    background: #fff;
    border: 1px solid #dedede;
    border-radius: 7px;
    box-shadow: 0 5px 18px rgba(0, 0, 0, .13);
    overflow: hidden;
    margin-top: 5px;
    position: relative;
    z-index: 1000;
  }

  /* PESTAÑAS */
  .live-search-tabs {
    background: #f7f7f7;
    border-bottom: 1px solid #ddd;
    overflow-x: auto;
    overflow-y: hidden;
    padding: 5px 0px 0px 0px;
  }

  .live-search-tabs::-webkit-scrollbar {
    height: 4px;
  }

  .live-search-tabs::-webkit-scrollbar-thumb {
    background: #bbb;
    border-radius: 5px;
  }

  .live-search-tabs .nav-tabs {
    display: flex;
    flex-wrap: nowrap;
    width: max-content;
    min-width: 100%;
    border: 0;
  }

  .live-search-tabs .nav-item {
    flex: 0 0 auto;
    margin: 5px;
  }

  .live-search-tabs .nav-link {
    white-space: nowrap;
    color: #555;
    border: 0;
    border-radius: 0;
    padding: 12px 18px;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 3px solid transparent;
  }

  .live-search-tabs .nav-link i {
    margin-right: 5px;
  }

  .live-search-tabs .nav-link.active {
    color: #c62828;
    background: #fff;
    border: 1px solid #c62828;
    border-radius: 5px 5px 5px 5px;
  }

  .live-search-tabs .nav-link span {
    display: inline-block;
    background: #eee;
    color: #555;
    border-radius: 12px;
    padding: 2px 6px;
    margin-left: 4px;
    font-size: 10px;
  }

  /* CONTENIDO */
  .live-search-content {
    height: 320px;
    overflow: hidden;
    background: #fff;
  }

  .live-search-content .tab-pane {
    height: 320px;
    overflow-y: auto;
    padding: 8px 14px;
  }

  .live-search-content .tab-pane::-webkit-scrollbar {
    width: 5px;
  }

  .live-search-content .tab-pane::-webkit-scrollbar-thumb {
    background: #bbb;
    border-radius: 5px;
  }

  /* RESULTADOS */
  .result-item {
    display: flex;
    align-items: center;
    min-height: 82px;
    padding: 9px 12px;
    border-bottom: 1px solid #e1e1e1;
    cursor: pointer;
    transition: background .2s;
  }

  .result-item:hover {
    background: #f9e7e9;
    border-radius: 7px;
  }

  .result-image {
    width: 110px;
    height: 65px;
    flex: 0 0 110px;
    background: #f2f2f2;
    border-radius: 10px;
    overflow: hidden;
    margin-right: 12px;
  }

  .result-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .result-description {
    flex: 1;
    min-width: 0;
  }

  .result-description h6 {
    color: #222;
    font-size: 13px;
    font-weight: 700;
    margin: 0 0 4px;
  }

  .result-description p {
    color: #666;
    font-size: 12px;
    margin: 0;
  }

  .result-arrow {
    color: #c62828;
    font-size: 18px;
    margin-left: 12px;
  }

  /* MENSAJES */
  .result-message {
    text-align: center;
    color: #888;
    font-size: 13px;
    padding: 35px 10px;
  }

  /* PIE */
  .live-search-footer {
    height: 35px;
    background: #f7f7f7;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
    color: #888;
    font-size: 11px;
  }

  /* MÓVILES */
  @media (max-width: 576px) {

    .live-search-content,
    .live-search-content .tab-pane {
      height: 350px;
    }

    .live-search-tabs .nav-link {
      padding: 11px 13px;
      font-size: 12px;
    }

    .result-image {
      width: 75px;
      height: 60px;
      flex-basis: 75px;
      margin-right: 9px;
    }

    .result-item {
      padding: 9px 5px;
    }

    .result-description h6 {
      font-size: 12px;
    }

    .result-description p {
      font-size: 11px;
    }

    .live-search-footer span:last-child {
      display: none;
    }
  }

  /* =====================================
   MAS VENDIDOS - DISEÑO TIPO CATALOGO
===================================== */

  #resProductosTop {
    background: #fff;
  }

  #resProductosTop .top-products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
  }

  #resProductosTop .top-products-header h6 {
    font-size: 15px;
    font-weight: 600;
    color: #222;
    margin: 0;
  }

  #resProductosTop .top-products-header a {
    color: #c62828;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
  }

  #resProductosTop .top-products-grid {
    display: grid;
    grid-template-columns: repeat(10, minmax(0, 1fr));
    gap: 15px 12px;
  }

  #resProductosTop .top-product-card {
    min-width: 0;
    text-decoration: none;
    display: block;
    color: inherit;
  }

  #resProductosTop .top-product-image {
    width: 80%;
    aspect-ratio: 1 / 1;
    background: #f1f1f1;
    border: 1px solid #e8e8e8;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 8px;
  }

  #resProductosTop .top-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .25s ease;
  }

  #resProductosTop .top-product-card:hover .top-product-image img {
    transform: scale(1.05);
  }

  #resProductosTop .top-product-badge {
    display: inline-block;
    background: #d7f5e2;
    color: #008b42;
    border-radius: 15px;
    padding: 3px 9px;
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 8px;
  }

  #resProductosTop .top-product-name {
    font-size: 10px;
    color: #222;
    line-height: 1.4;
    margin: 0 0 3px;
  }

  #resProductosTop .top-product-price {
    font-size: 12px;
    color: #222;
    font-weight: 600;
    margin: 0;
  }

  #resProductosTop .top-product-code {
    font-size: 10px;
    color: #888;
    margin-top: 3px;
  }

  /* TABLETS */
  @media (max-width: 768px) {
    #resProductosTop .top-products-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
    }
  }

  /* MOVILES */
  @media (max-width: 576px) {
    #resProductosTop .top-products-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 15px 10px;
    }

    #resProductosTop .top-product-image {
      border-radius: 12px;
    }

    #resProductosTop .top-products-header h6 {
      font-size: 13px;
    }
  }

  .BusquedaConfigurables {
    color: #c62828 !important;
    font-weight: bold;
    border-radius: 5px 5px 5px 5px;
    animation: destacarBusqueda 1.5s ease-in-out infinite;
    transition: all 0.3s ease;
  }

  .BusquedaConfigurables.active {
    color: #555 !important;
    background-color: #fff;
    border-color: #ddd;
    animation: none;
    transition: none;
  }

  @keyframes destacarBusqueda {

    0%,
    100% {
      box-shadow: 0 0 0 0 rgba(198, 40, 40, 0.15);
    }

    50% {
      box-shadow: 0 0 8px 3px rgba(198, 40, 40, 0.35);
    }
  }
</style>

<style>
  .mega-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1050;
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
    width: 70vw;
  }

  .mega-lateral {
    width: 235px;
    flex-shrink: 0;
    background: #f6f6f6;
    border-right: 1px solid #e5e5e5;
    padding: 12px 10px;
  }

  .mega-lateral .nav-link {
    display: flex;
    align-items: center;
    width: 100%;
    color: #333;
    font-size: 14px;
    padding: 15px 14px;
    margin-bottom: 4px;
  }

  .mega-lateral .nav-link i:first-child {
    width: 28px;
  }

  .mega-lateral .nav-link i:last-child {
    margin-left: auto;
    font-size: 11px;
  }

  .mega-lateral .nav-link.active {
    background: #bf2031;
    color: #fff;
  }

  .mega-contenido {
    flex: 1;
    position: relative;
    padding: 24px 28px;
    min-height: 480px;
  }

  .mega-contenido .tab-content {
    border: none !important;
  }

  .mega-contenido h4 {
    font-weight: 700;
    margin-bottom: 28px;
  }

  .mega-contenido a {
    display: block;
    color: #444;
    font-size: 14px;
    padding: 8px 0;
  }

  .mega-contenido a:hover {
    color: #bf2031;
    text-decoration: none;
  }

  .mega-cerrar {
    position: absolute;
    top: 24px;
    right: 32px;
    z-index: 1;
  }

  @media (max-width: 767.98px) {
    .mega-menu.show {
      max-height: 75vh;
      overflow-y: auto;
    }

    .mega-lateral {
      width: 100%;
    }

    .mega-contenido {
      min-height: 0;
      flex: none;
    }
  }
</style>
<!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page.-->
<header class="site-header navbar-sticky">


  <div class="topbar d-flex justify-content-between">
    <!-- Logo-->
    <div class="site-branding d-flex">
      <a class="site-logo align-self-center" href="../Home/">
        <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
          <img src="../../public/images/img/logo/Logo_FMXstore.svg" alt="Fibremex">
        <?php } else { ?>
          <img src="../../public/images/img/logo/logo.png" alt="Fibremex">
        <?php } ?>
      </a>
    </div>


    <!-- Search / Categories-->
    <div class="search-box-wrap d-flex">
      <div class="search-box-inner align-self-center" id="busqueda">
        <div class="search-box d-flex">
          <div class="btn-group categories-btn">
            <button class="btn btn-secondary dropdown-toggle" data-toggle="collapse" data-target="#megaMenu" aria-expanded="false" aria-controls="megaMenu"><i class="icon-menu text-lg"></i>&nbsp;Categor&iacute;as</button>
            <div class="collapse mega-menu" id="megaMenu">
              <div class="d-md-flex">
                <!-- Categorías -->
                <div class="mega-lateral nav flex-column nav-pills flex-nowrap" role="tablist">
                  <?php
                  $CategoriaController = new CategoriaController();
                  $CategoriaController->filter = "WHERE activo='si'";
                  $CategoriaController->order = "";
                  $response = $CategoriaController->get();

                  $movidos = array_splice($response->records, 2, 2);
                  array_splice($response->records, 0, 0, $movidos);

                  $linkActivo = '';
                  $tabActivo = '';

                  if (isset($_GET['id_ct'])) {
                    $linkActivo = $_GET['id_ct'];
                  } elseif (isset($_GET['id_sbct']) || isset($_GET['prd'])) {
                    $subBusqueda = '';
                    if (isset($_GET['id_sbct'])) {
                      $subBusqueda = $_GET['id_sbct'];
                    } elseif (isset($_GET['prd'])) {
                      $subBusqueda = $_GET['prd'];
                    }

                    $SubmenuController = new SubmenuController();
                    $SubmenuController->filter = "WHERE id = '" . $subBusqueda . "' AND nivel=2 AND activo='si' ";
                    $SubmenuController->order = "";
                    $Subcategoria = $SubmenuController->getBy();
                    $linkActivo = $Subcategoria->FamiliaKey;

                    if (isset($_GET['id_gpo'])) {
                      $SubmenuController->filter = "WHERE id = '" . $_GET['id_gpo'] . "' AND activo='si' ";
                      $SubmenuController->order = "";
                      $Subcategoria1 = $SubmenuController->getBy();
                      $tabActivo = $Subcategoria1->Key;
                    } else {
                      $tabActivo = $Subcategoria->Key;
                    }
                  } elseif (isset($_GET['id_prd'])) {
                    $SubmenuController = new SubmenuController();
                    $SubmenuController->filter = "WHERE codigo = '" . $_GET['id_prd'] . "' ";
                    $SubmenuController->order = "ORDER BY id_categoria ASC";
                    $ObjMenu = $SubmenuController->GetByFixedCode();

                    $linkActivo = $ObjMenu->records[0]->FamiliaKey;
                    $tabActivo = $ObjMenu->records[0]->Key;
                  } elseif (isset($_GET['codigo'])) {
                    $SubmenuController = new SubmenuController();
                    $SubmenuController->filter = "WHERE codigo = '" . $_GET['codigo'] . "' ";
                    $SubmenuController->order = "ORDER BY id_categoria ASC";
                    $ObjMenu = $SubmenuController->getByConfigurableCode();

                    $linkActivo = $ObjMenu->records[0]->FamiliaKey;
                    $tabActivo = $ObjMenu->records[0]->Key;
                  }

                  foreach ($response->records as $CategoriaCont => $Categoria) : ?>
                    <a class="nav-link d-flex justify-content-between <?php echo $linkActivo == $Categoria->CodigoKey || $linkActivo == '' ? 'active' : ''; ?>" data-toggle="pill" href="#cat-<?php echo $Categoria->CodigoKey; ?>" role="tab">
                      <span><?php echo $Categoria->Descripcion; ?></span>
                      <span>&#10095;</span>
                    </a>
                  <?php
                    if ($linkActivo == '') {
                      $linkActivo = '000';
                    }
                  endforeach
                  ?>
                </div>

                <!-- Subcategorías -->
                <div class="mega-contenido">
                  <button type="button" class="close mega-cerrar" data-toggle="collapse" data-target="#megaMenu" aria-label="Cerrar">&times;</button>
                  <div class="tab-content">

                    <?php
                    $SubmenuController = new SubmenuController();

                    if ($linkActivo == '000') {
                      $linkActivo = '';
                    }

                    foreach ($response->records as $CategoriaCont => $Categoria) {
                      $SubmenuController->filter = "WHERE id_categoria = '" . $Categoria->CodigoKey . "' AND activo='si'   ";
                      $SubmenuController->order = "";
                      $listaSubCategorias = $SubmenuController->get();
                    ?>

                      <div class="tab-pane <?php echo $linkActivo == $Categoria->CodigoKey || $linkActivo == '' ? 'active' : ''; ?>" id="cat-<?php echo $Categoria->CodigoKey; ?>" role="tabpanel">
                        <h4><?php echo $Categoria->Descripcion; ?></h4>
                        <div class="row">
                          <?php
                          foreach ($listaSubCategorias->records as $subcategoria) {
                            $urlCat = '#';
                            if ($subcategoria->nivel == 2) {
                              $urlCat = '/fibra-optica/views/Productos/categorias.php?id_sbct=' . $subcategoria->Key;
                            } else {
                              if ($subcategoria->CategoriasKey != null &&  $subcategoria->CategoriasKey != '') {
                                $urlCat = '/fibra-optica/views/Productos/categorias.php?id_sbct=' . $subcategoria->CategoriasKey . '&id_gpo=' . $subcategoria->Key;
                              }
                            }

                            if ($urlCat != '#') {
                          ?>
                              <div class="col-lg-4"><a style="text-decoration: none; font-size: 13px; <?php echo $tabActivo == $subcategoria->Key ? 'color: #BF202F !important;' : ''; ?>" href="<?php echo $urlCat; ?>"><?php echo $subcategoria->Descripcion; ?></a></div>
                          <?php
                            }
                          }
                          ?>
                        </div>
                      </div>
                    <?php
                      if ($linkActivo == '') {
                        $linkActivo = '000';
                      }
                    }
                    ?>
                  </div>
                </div>
              </div>
            </div>
            <script>
              (function() {
                'use strict';

                var temporizador;
                var usaMouse = false;
                var botonActivo = null;

                function ajustarAltura(boton) {
                  var menu = document.getElementById('megaMenu');

                  if (!menu || !boton || !menu.classList.contains('show')) return;

                  var posicion = boton.getBoundingClientRect();

                  menu.style.setProperty('position', 'fixed', 'important');

                  menu.style.setProperty('transform', 'none', 'important');
                  menu.style.setProperty('margin', '0', 'important');

                  menu.style.setProperty('top', posicion.bottom + 'px', 'important');
                  menu.style.setProperty('left', posicion.left + 'px', 'important');

                  menu.style.setProperty('right', 'auto', 'important');
                  menu.style.setProperty('bottom', 'auto', 'important');

                  menu.style.setProperty(
                    'max-height',
                    Math.max(200, window.innerHeight - posicion.bottom - 10) + 'px',
                    'important'
                  );
                }

                function mostrar(abrir, boton) {
                  var menu = document.getElementById('megaMenu');

                  if (!menu) return;

                  if (boton) {
                    botonActivo = boton;
                  }

                  menu.classList.toggle('show', abrir);

                  if (abrir && botonActivo) {
                    ajustarAltura(botonActivo);
                  }

                  // Actualizar estado de ambos botones
                  document.querySelectorAll('.categories-btn > .dropdown-toggle')
                    .forEach(function(btn) {
                      btn.classList.toggle('collapsed', !abrir);
                      btn.setAttribute('aria-expanded', abrir);
                    });
                }

                function programar(abrir, espera, boton) {
                  clearTimeout(temporizador);

                  temporizador = setTimeout(function() {
                    mostrar(abrir, boton);
                  }, espera);
                }

                function obtenerZona(elemento) {
                  if (!elemento || elemento.nodeType !== 1) return null;

                  return elemento.closest('.categories-btn, #megaMenu');
                }

                function alMover(e, abrir, espera) {
                  if (e.pointerType !== 'mouse') return;

                  var zona = obtenerZona(e.target);
                  var zonaAnterior = obtenerZona(e.relatedTarget);

                  if (!zona) return;

                  if (zona === zonaAnterior) return;

                  if (abrir) {
                    if (zona.matches('.categories-btn')) {
                      var boton = zona.querySelector('.dropdown-toggle');

                      if (!boton) return;

                      usaMouse = true;
                      programar(true, espera, boton);
                    }

                    if (zona.id === 'megaMenu') {
                      clearTimeout(temporizador);
                    }

                  } else {

                    if (zonaAnterior && obtenerZona(e.relatedTarget)) {
                      clearTimeout(temporizador);
                      return;
                    }

                    programar(false, espera);
                  }
                }

                document.addEventListener('pointerover', function(e) {
                  alMover(e, true, 100);
                });

                document.addEventListener('pointerout', function(e) {
                  alMover(e, false, 300);
                });

                document.addEventListener('click', function(e) {
                  var boton = e.target.closest('.categories-btn > .dropdown-toggle');

                  if (boton) {
                    e.preventDefault();
                    e.stopPropagation();
                    clearTimeout(temporizador);
                    botonActivo = boton;
                    mostrar(true, boton);
                  }

                }, true);

                document.addEventListener('keydown', function(e) {
                  if (e.key === 'Escape') {
                    mostrar(false);
                  }
                });

                window.addEventListener('resize', function() {
                  if (botonActivo) {
                    ajustarAltura(botonActivo);
                  }
                });

                var temporizadorTab;

                document.addEventListener('pointerover', function(e) {
                  if (e.pointerType !== 'mouse') return;
                  var enlace = e.target.closest('#megaMenu .mega-lateral .nav-link');
                  if (!enlace || enlace.contains(e.relatedTarget)) return;
                  clearTimeout(temporizadorTab);
                  temporizadorTab = setTimeout(function() {
                    jQuery(enlace).tab('show');
                  }, 100);
                });

                document.addEventListener('pointerout', function(e) {
                  var enlace = e.target.closest('#megaMenu .mega-lateral .nav-link');
                  if (enlace && !enlace.contains(e.relatedTarget)) {
                    clearTimeout(temporizadorTab);
                  }
                });

              })();
            </script>
          </div>
          <form class="input-group"><span class="input-group-btn">
              <button type="submit"><i class="icon-search"></i></button></span>
            <input class="form-control search" movil="0" id="search-0" type="search" placeholder="Buscar producto..." autocomplete="off" onfocus="Buscador(this)" onpaste="Buscador(this)" onkeyup="Buscador(this)">
            <div class="row col-12 " id="SearchResult" style="position: absolute; z-index: 100; display:none;">
              <div class="row">
                <div class="col-12">
                  <div id="panelResultados" class="live-search-panel" style="display:none;">
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- Toolbar-->
    <div class="toolbar d-flex">

      <div class="toolbar-item d-flex justify-content-center align-items-center">
        <div>
          <?php if ($_SESSION['CurrencySite'] == 'USD') { ?>
            <span class="h6 dropdown-toggle"><img src="../../public/images/img_spl/iconos/USD.png" alt="" width="20"> USD</span>
          <?php } else { ?>
            <span class="h6 dropdown-toggle"><img src="../../public/images/img_spl/iconos/MXN.png" alt="" width="20"> MXN</span>
          <?php } ?>
        </div>
        <div class="toolbar-dropdown cart-dropdown widget-cart">
          <!-- Tipo de cambio -->
          <div class="mb-3">
            <small class="text-muted">Tipo de cambio</small>
            <h6 class="mb-0">
              1 USD = <?php echo $_SESSION['Ecommerce-WS-CurrencyRate']; ?> MXN
            </h6>
          </div>

          <div class="dropdown-divider"></div>

          <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Login/seguridad.php';  ?>
          <!-- Moneda -->
          <div class="mb-3" id="dataInterna" primero="<?php echo $_SESSION['AuthUser']; ?>" segundo="<?php echo $_SESSION['AuthPassword']; ?>">
            <small class="text-muted d-block mb-2">
              Moneda de visualización
            </small>

            <form id="radioForm" action="" method="POST">
              <div class="bg-light rounded p-2 mb-2">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="CurrencySite" id="monedaMXN" value="MXP" onchange="submitForm()" <?php echo ($_SESSION['CurrencySite'] == 'USD') ? '' : 'checked'; ?>>
                  <label class="form-check-label" for="monedaMXN" style="cursor: pointer;">
                    <span>
                      <img src="../../public/images/img_spl/iconos/MXN.png" alt="" width="20"> MXN
                    </span>
                    <small class="text-muted d-block">
                      Peso mexicano
                    </small>
                  </label>
                </div>
              </div>

              <div class="p-2">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="CurrencySite" id="monedaUSD" value="USD" onchange="submitForm()" <?php echo ($_SESSION['CurrencySite'] == 'USD') ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="monedaUSD" style="cursor: pointer;">
                    <span>
                      <img src="../../public/images/img_spl/iconos/USD.png" alt="" width="20"> USD
                    </span>
                    <small class="text-muted d-block">
                      Dólar estadounidense
                    </small>
                  </label>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="toolbar-item visible-on-mobile mobile-menu-toggle"><a href="#">
          <div><i class="icon-menu"></i><span class="text-label">Menu</span></div>
        </a></div>

      <?php
      $ContactoController = new ContactoController();
      $Contacto = $ContactoController->GetBy();
      if (isset($_SESSION['Ecommerce-ClienteTipo']) && $_SESSION['Ecommerce-ClienteTipo'] == 'B2B') {
        $mailAssigment = $_SESSION['Ecommerce-ClienteEjecutivo'];
      } else {
        $mailAssigment = "ventas@fibremex.com.mx";
      }
      ?>

      <div class="toolbar-item hidden-on-mobile">
        <?php if (isset($_SESSION['Ecommerce-ClienteNombre'])) { ?>
          <a href="../Cuenta/index.php?menu=1">
          <?php } else { ?>
            <a href="../Login/">
            <?php } ?>
            <div>
              <i class="icon-user"></i><span class="text-label"></span> <?php echo isset($_SESSION['Ecommerce-ClienteNombre']) ? $_SESSION['Ecommerce-ClienteNombre'] : 'Iniciar sesión' ?>
            </div>
            </a>
            <div class="toolbar-dropdown cart-dropdown widget-cart hidden-on-mobile">
              <!-- Entry-->
              <div class="entry">
                <div class="entry-thumb"> <a href="tel:<?php echo $Contacto->GetTelefono(); ?>" style="text-decoration: none; font-size: 20px;"> <i class="icon-phone"></i> </a> </div>
                <div class="entry-content">
                  <h4 class="entry-title"> <a href="javascript:void()">Teléfono</a> </h4>
                  <a class="entry-meta" style="text-decoration: none;" href="tel:<?php echo $Contacto->GetTelefono(); ?>"><?php echo $Contacto->GetTelefono(); ?></a>
                </div>
              </div>
              <!-- Entry-->
              <div class="entry">
                <div class="entry-thumb"> <a href="mailto:<?php echo $mailAssigment; ?>" style="text-decoration: none; font-size: 20px;"> <i class="icon-mail"></i> </a> </div>
                <div class="entry-content">
                  <h4 class="entry-title"> <a href="javascript:void()">Mail</a> </h4>
                  <a class="entry-meta" style="text-decoration: none;" href="mailto:<?php echo $mailAssigment; ?>"><?php echo $mailAssigment; ?></a>
                </div>
              </div>
              <!-- Entry-->
              <div class="entry">
                <div class="entry-thumb"> <a href="/fibra-optica/views/Consultecnico" style="text-decoration: none; font-size: 20px;"> <i class="icon-link"></i> </a> </div>
                <div class="entry-content">
                  <h4 class="entry-title"> <a onclick="window.open('/fibra-optica/views/Consultecnico','_self');" href="javascript:void(0)">Ir a Consultecnico</a> </h4>
                </div>
              </div>
              <?php if (!isset($_SESSION['Ecommerce-ClienteNombre'])) : ?>
                <p class="text-xs mb-3 pt-2">Inicie sesión en su cuenta o registre una nueva para tener control total sobre sus pedidos.</p>
                <a class="btn btn-primary btn-sm btn-block" href="../Login/">Iniciar Sesión</a>
                <!-- <p class="text-xs text-muted mb-2">¿Nuevo Cliente?&nbsp;<a href="../Login/registro.php">Registrar</a></p> -->
              <?php else : ?>
                <!-- Entry-->
                <div class="entry">
                  <div class="entry-thumb"> <a href="fibra-optica/views/Cuenta/index.php?menu=1" style="text-decoration: none; font-size: 20px;"> <i class="icon-user"></i> </a> </div>
                  <div class="entry-content">
                    <h4 class="entry-title"> <a onclick="window.open('/fibra-optica/views/Cuenta/index.php?menu=1','_self');" href="javascript:void(0)">Ir a mi cuenta</a> </h4>
                  </div>
                </div>
                <!-- Entry-->
                <div class="entry">
                  <div class="entry-thumb"> <a href="/fibra-optica/views/Login/logout.php" style="text-decoration: none; font-size: 20px;"> <i class="icon-power"></i> </a> </div>
                  <div class="entry-content">
                    <h4 class="entry-title"> <a onclick="window.open('/fibra-optica/views/Login/logout.php','_self');" href="javascript:void(0)">Salir</a> </h4>
                  </div>
                </div>
              <?php endif ?>
            </div>
      </div>

      <div id="ListResumenProductosCarrito" class="toolbar-item hidden-on-mobile">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/views/Carrito/Resumen/index.php'; ?>
      </div>
    </div>

    <!-- Mobile Menu-->
    <div class="mobile-menu">
      <!-- Toolbar-->
      <div class="toolbar">
        <div id="ListResumenProductosCarrito" class="toolbar-item ">
          <?php include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/views/Carrito/Resumen/index.php'; ?>
        </div>

        <div class="toolbar-item">
          <?php if (isset($_SESSION['Ecommerce-ClienteNombre'])) { ?>
            <a href="../Cuenta/index.php?menu=1">
            <?php } else { ?>
              <a href="../Login/">
              <?php } ?>
              <div>
                <i class="icon-user"></i><span class="text-label"></span> <?php echo isset($_SESSION['Ecommerce-ClienteNombre']) ? $_SESSION['Ecommerce-ClienteNombre'] : 'Iniciar sesión' ?>
              </div>
              </a>
              <div class="toolbar-dropdown cart-dropdown widget-cart ">
                <!-- Entry-->
                <div class="entry">
                  <div class="entry-thumb"> <a href="tel:<?php echo $Contacto->GetTelefono(); ?>" style="text-decoration: none; font-size: 20px;"> <i class="icon-phone"></i> </a> </div>
                  <div class="entry-content">
                    <h4 class="entry-title"> <a href="javascript:void()">Teléfono</a> </h4>
                    <a class="entry-meta" style="text-decoration: none;" href="tel:<?php echo $Contacto->GetTelefono(); ?>"><?php echo $Contacto->GetTelefono(); ?></a>
                  </div>
                </div>
                <!-- Entry-->
                <div class="entry">
                  <div class="entry-thumb"> <a href="mailto:<?php echo $mailAssigment; ?>" style="text-decoration: none; font-size: 20px;"> <i class="icon-mail"></i> </a> </div>
                  <div class="entry-content">
                    <h4 class="entry-title"> <a href="javascript:void()">Mail</a> </h4>
                    <a class="entry-meta" style="text-decoration: none;" href="mailto:<?php echo $mailAssigment; ?>"><?php echo $mailAssigment; ?></a>
                  </div>
                </div>
                <!-- Entry-->
                <div class="entry">
                  <div class="entry-thumb"> <a href="/fibra-optica/views/Consultecnico" style="text-decoration: none; font-size: 20px;"> <i class="icon-link"></i> </a> </div>
                  <div class="entry-content">
                    <h4 class="entry-title"> <a onclick="window.open('/fibra-optica/views/Consultecnico','_self');" href="javascript:void(0)">Ir a Consultecnico</a> </h4>
                  </div>
                </div>
                <?php if (!isset($_SESSION['Ecommerce-ClienteNombre'])) : ?>
                  <p class="text-xs mb-3 pt-2">Inicie sesión en su cuenta o registre una nueva para tener control total sobre sus pedidos.</p>
                  <a class="btn btn-primary btn-sm btn-block" href="../Login/">Iniciar Sesión</a>
                  <!-- <p class="text-xs text-muted mb-2">¿Nuevo Cliente?&nbsp;<a href="../Login/registro.php">Registrar</a></p> -->
                <?php else : ?>
                  <!-- Entry-->
                  <div class="entry">
                    <div class="entry-thumb"> <a href="fibra-optica/views/Cuenta/index.php?menu=1" style="text-decoration: none; font-size: 20px;"> <i class="icon-user"></i> </a> </div>
                    <div class="entry-content">
                      <h4 class="entry-title"> <a onclick="window.open('/fibra-optica/views/Cuenta/index.php?menu=1','_self');" href="javascript:void(0)">Ir a mi cuenta</a> </h4>
                    </div>
                  </div>
                  <!-- Entry-->
                  <div class="entry">
                    <div class="entry-thumb"> <a href="/fibra-optica/views/Login/logout.php" style="text-decoration: none; font-size: 20px;"> <i class="icon-power"></i> </a> </div>
                    <div class="entry-content">
                      <h4 class="entry-title"> <a onclick="window.open('/fibra-optica/views/Login/logout.php','_self');" href="javascript:void(0)">Salir</a> </h4>
                    </div>
                  </div>
                <?php endif ?>
              </div>
        </div>

      </div>
      <?php if (isset($_SESSION['Ecommerce-ClienteNombre'])) : ?>
        <div class="toolbar">
          <div class="toolbar-item " style="height:50px">
            <a onclick="window.open('/fibra-optica/views/Login/logout.php','_self');" href="javascript:void(0)"><i class="icon-power"></i> Salir</a>

          </div>

        </div>
      <?php endif ?>

      <!-- Slideable (Mobile) Menu-->
      <?php
      // obtener url actual
      $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[REQUEST_URI]";
      // obtener archivo de ejecucion
      $path  = basename($actual_link) . PHP_EOL;
      ?>

      <!--Menu movil-->
      <?php
      if (isset($_SESSION['Ecommerce-ClienteTipo']) && $_SESSION['Ecommerce-ClienteTipo'] == 'B2B') {
        include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/views/Partials/Menu/B2B/Menu-movil.php';
      } else {
        include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/views/Partials/Menu/B2C/Menu-movil.php';
      }
      ?>
    </div>


  </div>
  <div class="topbar d-flex justify-content-between col-md-12  d-lg-none visible-on-mobile">
    <!-- Topbar-->

    <div class="site-branding col-12">
      <div class="mobile-search ">
        <form class="input-group" method="get">
          <span class="input-group-btn">
            <button type="submit"><i class="icon-search"></i></button>
          </span>
          <input class="form-control search" movil="1" name="search" id="search-1" type="search" placeholder="Buscar producto..." autocomplete="off" onfocus="BuscarProductos(this)" onkeyup="BuscarProductos(this)">
          <div class="row col" id="SearchResultMovil" style="position: absolute; z-index: 100; display:none;">
            <div class="row">
              <div class="col-12">
                <div id="panelResultados" class="live-search-panel" style="display:none;">
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Menu normal  -->

  <?php
  if (isset($_SESSION['Ecommerce-ClienteTipo']) && $_SESSION['Ecommerce-ClienteTipo'] == 'B2B') {
    include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/views/Partials/Menu/B2B/Menu.php';
  } else {
    include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/views/Partials/Menu/B2C/Menu.php';
  }
  ?>

  <script>
    function submitForm() {
      document.getElementById('radioForm').submit();
    }
  </script>
</header>
<div id="customizer-backdrop" class="customizer-backdrop"></div>

<!-- Liberación memoria objetos -->
<?php
function url_amigable($url_tmp)
{
  ##webdebe.com
  //Convertimos a minúsculas y UTF8
  $url_utf8 = mb_strtolower($url_tmp ?? '', 'UTF-8');

  //Reemplazamos espacios por guion
  $find = array(' ', '&', '\r\n', '\n', '+');
  $url_utf8 = str_replace($find, '-', $url_utf8);


  $url_utf8 = strtr(
    $url_utf8,
    [
      '_' => '-',
      'à' => 'a',
      'á' => 'a',
      'â' => 'a',
      'ã' => 'a',
      'ä' => 'a',
      'å' => 'a',
      'æ' => 'ae',
      'ç' => 'c',
      'è' => 'e',
      'é' => 'e',
      'ê' => 'e',
      'ë' => 'e',
      'ì' => 'i',
      'í' => 'i',
      'î' => 'i',
      'ï' => 'i',
      'ð' => 'o',
      'ñ' => 'n',
      'ò' => 'o',
      'ó' => 'o',
      'ô' => 'o',
      'õ' => 'o',
      'ö' => 'o',
      'ø' => 'o',
      'ù' => 'u',
      'ú' => 'u',
      'û' => 'u',
      'ü' => 'u',
      'ý' => 'y',
      'ÿ' => 'y'
    ]
  );


  //Ya que usamos TRANSLIT en el comando iconv, tenemos que limpiar los simbolos que quedaron
  $find = array('/[^a-z0-9\-<>]/', '/[\-]+/', '/<[^>]*>/');
  $repl = array('', '-', '');
  $url = preg_replace($find, $repl, $url_utf8);

  return $url;
}
unset($Categoria);
unset($response);
unset($Soluciones);
unset($responseSoluciones);
unset($Subcategoria);
unset($Subcategoria_);
unset($responseSucategoria);
unset($GetCurrencyRate);
unset($ResponseGetCurrencyRate);
?>