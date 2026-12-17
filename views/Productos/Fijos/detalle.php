<style>
  .productos-carrusel {
    width: 100%;
    overflow: hidden;
    cursor: grab;
    user-select: none;
    -webkit-user-select: none;
    touch-action: pan-y;
  }

  .productos-carrusel:active {
    cursor: grabbing;
  }

  .productos-track {
    display: flex;
    width: max-content;
    gap: 0;
    transition: none;
  }
</style>
<?php
if (!class_exists("Connection")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Tools/Connection.php';
}
if (!class_exists("Functions_tools")) {
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Tools/Functions_tools.php';
}

$tools = new Functions_tools();

$connection = new Connection();
$mysqli = $connection->conexion();

$sql_result = $mysqli->query("SELECT
    CASE WHEN msn.codigo IS NOT NULL
      THEN 'configurable'
      ELSE 'fijo'
    END AS 'tipo',
    CASE WHEN msn.codigo IS NOT NULL
      THEN msn.codigo
      ELSE cp.codigo 
    END AS 'codigo',
    CASE WHEN msn.codigo IS NOT NULL
      THEN msn.desc_subcategoria
      ELSE cp.desc_producto  
    END AS 'descripcion',
    CASE WHEN msn.codigo IS NOT NULL
      THEN tpcte.t36_f003
      ELSE cp.leyenda  
    END AS 'leyenda',
    CASE WHEN msn.codigo IS NOT NULL
      THEN msn.descuento
      ELSE cp.descuento_producto
    END AS 'descuento',
    CASE WHEN msn.codigo IS NOT NULL
      THEN msn.folder_name
      ELSE cp.img_principal
    END AS 'imagen',
    CASE WHEN msn.codigo IS NOT NULL
      THEN 0
      ELSE cp.precio
    END AS 'precio'
  FROM productos_relacionados pr
  LEFT JOIN catalogo_productos cp 
    ON pr.codigo = cp.codigo AND cp.activo = 'si' AND cp.existencia > 0 AND (cp.codigo_configurable='' OR cp.configurablefijo='si')
  LEFT JOIN menu_subcategorias_n1 msn ON pr.codigo = msn.codigo AND msn.activo = 'si'
  LEFT JOIN t36_productos_configurables_tiempo_entrega tpcte 
    ON msn.codigo = tpcte.t36_f097 AND tpcte.t36_f002 = (
      SELECT MAX(t36_f002)
            FROM t36_productos_configurables_tiempo_entrega
          WHERE t36_f097 = msn.codigo
    )
  WHERE pr.id_codigo = '" . $Obj->ProductoRelacionados . "' AND (cp.codigo IS NOT NULL OR msn.codigo IS NOT NULL) GROUP BY codigo");

$arrayProductosRelacionados = [];
while ($fila = $sql_result->fetch_assoc()) {
  $descuento = $tools->CalcularDescuento($fila['descuento']);
  $arrayProductosRelacionados[] = [
    'tipo' => $fila['tipo'],
    'codigo' => $fila['codigo'],
    'descripcion' => $fila['descripcion'],
    'imagen' => $fila['imagen'],
    'precio' => $fila['precio'],
    'descuento' => $descuento,
    'leyenda' => $fila['leyenda']
  ];
}

if (count($arrayProductosRelacionados) > 0) {
?>
  <div class="row">
    <div class="col">
      <h3>Productos Relacionados</h3>
      <div class="productos-carrusel">
        <div class="productos-track">
          <?php
          foreach ($arrayProductosRelacionados as $productoRelacionado) {
            $sql_result = $mysqli->query("SELECT 
                ROUND(SUM(t01.t01_f003)/COUNT(*),2) AS estrellas
              FROM t01_comentarios_producto AS t01
                LEFT JOIN login_cliente AS t02
                      ON t01.IdCliente = t02.id_cliente
              WHERE IdProducto = '" . $productoRelacionado['codigo'] . "' LIMIT 1");

            $estrellas = $sql_result->fetch_assoc();
            $estrellas = is_null($estrellas['estrellas']) || $estrellas['estrellas'] == false ? 0 : $estrellas['estrellas'];

            if ($productoRelacionado['tipo'] == 'fijo') {
              $url = '/fibra-optica/views/Productos/fijos.php?id_prd=' . urlencode($productoRelacionado['codigo']) . '&nom=' . url_amigable($productoRelacionado['descripcion']);
              $img = file_exists("../../public/images/img_spl/productos/" . $productoRelacionado['codigo'] . "/thumbnail/" . $productoRelacionado['imagen'])
                ? "../../public/images/img_spl/productos/" . $productoRelacionado['codigo'] . "/thumbnail/" . $productoRelacionado['imagen']
                : "../../public/images/img_spl/notfound.png";
              $descripcion = $productoRelacionado['descripcion'];
              $codigo = $productoRelacionado['codigo'];

              $precioCalculado = $productoRelacionado['precio'] - ($productoRelacionado['precio'] * ($productoRelacionado['descuento'] / 100));
              $precioUSD = number_format($precioCalculado, 3);
              $precioMXN = number_format($precioCalculado * $_SESSION['Ecommerce-WS-CurrencyRate'], 3);
            } else {
              $url = "/fibra-optica/views/Productos/configurables.php?codigo=" . $productoRelacionado['codigo'];
              $img = file_exists("../../public/images/img_spl/subsubcategorias/" . $productoRelacionado['imagen'] . ".jpg")
                ? "../../public/images/img_spl/subsubcategorias/" . $productoRelacionado['imagen'] . ".jpg"
                : "../../public/images/img_spl/notfound.png";

              $descripcion = $productoRelacionado['descripcion'];
              $codigo = 'Configuralo';
              $precioCalculado = null;
              $precioUSD = null;
              $precioMXN = null;
            }
          ?>

            <div class="product-card mr-2" style="width: 220px;">
              <?php if ($productoRelacionado['tipo'] == 'fijo') {
                echo $productoRelacionado['leyenda'] != null && $productoRelacionado['leyenda'] != '' ? '<div class="product-badge bg-danger">' . $productoRelacionado['leyenda'] . '</div>' : "";
              } else {
                echo $productoRelacionado['leyenda'] != null && $productoRelacionado['leyenda'] != '' ? '<div class="product-badge bg-success">' . $productoRelacionado['leyenda'] . '</div>' : "";
              }
              ?>

              <div class="rating-stars">
                <?php
                for ($i = 0; $i < 5; $i++) {
                  if ($i < $estrellas) {
                ?>
                    <i class="icon-star filled"></i>
                  <?php } else { ?>
                    <i class="icon-star"></i>
                <?php }
                }
                ?>
              </div>
              <a class="product-thumb" href="<?php echo $url ?>">
                <img src="<?php echo $img; ?>" alt="<?php echo $descripcion; ?>">
              </a>
              <div class="product-card-body">
                <div class="product-category"><a href="<?php echo $url; ?>"><?php echo $codigo; ?></a></div>
                <h3 class="product-title mb-1" style="height:60px;"><a href="<?php echo $url ?>"><?php echo $descripcion; ?></a></h3>
                <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
                  <?php if ($_SESSION['CurrencySite'] == 'USD') { ?>
                    <?php if ($productoRelacionado['descuento'] > 0 && $precioUSD > 0) { ?>
                      <span class="d-block">
                        <p class="mb-0" style="font-size: 1rem;"><small>Precio de lista:</small></p>
                        <p class="mb-0" style="font-size: 1rem;"><small><del>$<?php echo number_format($productoRelacionado['precio'], 3); ?> USD</del></small></p>

                        <span class="badge-descuento-relacionado mt-2 mb-2">-<?php echo $productoRelacionado['descuento']; ?>%</span>

                        <p class="mb-0" style="font-size: 1rem;"><small>Tu precio con descuento:</small></p>
                        <p class="h6 mb-0 font-weight-bold" style="color: #bc2130;">$<?php echo $precioUSD; ?> USD</p>
                      </span>
                    <?php } elseif ($precioUSD > 0) { ?>
                      <span class="d-block mt-5 mb-5">
                        <p class="mb-0" style="font-size: 1rem;"><small>Precio:</small></p>
                        <p class="mb-0" style="font-size: 1rem;"><small>$<?php echo $precioUSD; ?> USD</small></p>
                      </span>
                    <?php } elseif ($productoRelacionado['tipo'] == 'configurable') { ?>
                      <span class="h2 d-block mt-5 mb-5"><img class="mt-3" src="../../public/images/img_spl/marcas/optronics1.png" /></span>
                    <?php } ?>
                  <?php } else { ?>
                    <?php if ($productoRelacionado['descuento'] > 0 && $precioMXN > 0) { ?>
                      <span class="d-block">
                        <p class="mb-0" style="font-size: 1rem;"><small>Precio de lista:</small></p>
                        <p class="mb-0" style="font-size: 1rem;"><small><del>$<?php echo number_format($productoRelacionado['precio'] * $_SESSION['Ecommerce-WS-CurrencyRate'], 3) ?> MXN</del></small></p>

                        <span class="badge-descuento-relacionado mt-2 mb-2">-<?php echo $productoRelacionado['descuento']; ?>%</span>

                        <p class="mb-0" style="font-size: 1rem;"><small>Tu precio con descuento:</small></p>
                        <p class="h6 mb-0 font-weight-bold" style="color: #bc2130;">$<?php echo $precioMXN; ?> MXN</p>
                      </span>
                    <?php } elseif ($precioMXN > 0) { ?>
                      <span class="d-block mt-5 mb-5">
                        <p class="mb-0" style="font-size: 1rem;"><small>Precio:</small></p>
                        <p class="mb-0" style="font-size: 1rem;"><small>$<?php echo $precioMXN; ?> MXN</small></p>
                      </span>
                    <?php } elseif ($productoRelacionado['tipo'] == 'configurable') { ?>
                      <span class="h2 d-block mt-5 mb-5"><img class="mt-3" src="../../public/images/img_spl/marcas/optronics1.png" /></span>
                    <?php } ?>
                  <?php } ?>
                <?php } ?>
              </div>
              <div class="product-button-group">
                <input type="hidden" name="ProductoCantidad-<?php echo $codigo; ?>" id="ProductoCantidad-<?php echo $codigo; ?>" value="1">
                <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
                  <?php if ($productoRelacionado['tipo'] == 'fijo') { ?>
                    <a class="product-button" href="javascript:(0)" descuento="<?php echo $productoRelacionado['descuento']; ?>" codigo="<?php echo $codigo; ?>" onclick="AgregarArticulo(this)"><i class="icon-shopping-cart"></i><span>Agregar a carrito</span></a>
                  <?php } else { ?>
                    <a class="product-button" href="<?php echo $url; ?>"><i class="icon-shopping-cart"></i><span>Agregar a carrito</span></a>
                  <?php } ?>
                <?php } else { ?>
                  <a class="product-button" href="../Login/"><i class="icon-shopping-cart"></i><span>Agregar a carrito</span></a>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const carrusel = document.querySelector('.productos-carrusel');
      const track = carrusel?.querySelector('.productos-track');

      if (!carrusel || !track) return;

      const tarjetas = Array.from(track.children);

      if (!tarjetas.length) return;

      let posicion = 0;
      let velocidad = 0.5;
      let distancia = 0;

      let animacion = null;
      let automatico = false;

      let presionado = false;
      let arrastrando = false;
      let inicioX = 0;
      let posicionInicial = 0;
      let ultimaPosicion = 0;

      const umbralArrastre = 5;

      // Comprobar si se necesita desplazamiento
      function iniciarCarrusel() {

        if (animacion) {
          cancelAnimationFrame(animacion);
          animacion = null;
        }

        track.innerHTML = '';

        tarjetas.forEach(tarjeta => {
          track.appendChild(tarjeta);
        });

        posicion = 0;
        track.style.transform = 'translateX(0px)';

        automatico = track.scrollWidth > carrusel.clientWidth;

        if (!automatico) return;

        tarjetas.forEach(tarjeta => {
          track.appendChild(tarjeta.cloneNode(true));
        });

        distancia = track.scrollWidth / 2;

        moverAutomaticamente();
      }

      // Movimiento automático
      function moverAutomaticamente() {

        if (presionado || !automatico) {
          animacion = requestAnimationFrame(moverAutomaticamente);
          return;
        }

        posicion += velocidad;

        if (posicion >= distancia) {
          posicion = 0;
        }

        track.style.transform = `translateX(-${posicion}px)`;

        animacion = requestAnimationFrame(moverAutomaticamente);
      }

      // Iniciar arrastre
      carrusel.addEventListener('pointerdown', function(e) {

        if (!automatico) return;

        if (e.pointerType === 'mouse' && e.button !== 0) return;

        presionado = true;
        arrastrando = false;

        inicioX = e.clientX;
        posicionInicial = posicion;
        ultimaPosicion = posicion;

      });

      // Movimiento manual
      carrusel.addEventListener('pointermove', function(e) {

        if (!presionado) return;

        const movimiento = e.clientX - inicioX;

        if (Math.abs(movimiento) > umbralArrastre) {
          arrastrando = true;
        }

        if (!arrastrando) return;

        posicion = posicionInicial - movimiento;

        // Limitar el movimiento al recorrido disponible
        posicion = Math.max(0, Math.min(posicion, distancia));

        track.style.transform = `translateX(-${posicion}px)`;

      });

      // Finalizar arrastre
      function finalizarArrastre() {

        if (!presionado) return;

        presionado = false;

        if (arrastrando) {

          // Evitar que el clic se active después de arrastrar
          carrusel.classList.add('arrastre-realizado');

          setTimeout(() => {
            carrusel.classList.remove('arrastre-realizado');
          }, 100);

        }

        arrastrando = false;
      }

      carrusel.addEventListener('pointerup', finalizarArrastre);
      carrusel.addEventListener('pointercancel', finalizarArrastre);
      carrusel.addEventListener('lostpointercapture', finalizarArrastre);

      // Bloquear clic únicamente si hubo arrastre
      carrusel.addEventListener('click', function(e) {

        if (carrusel.classList.contains('arrastre-realizado')) {
          e.preventDefault();
          e.stopPropagation();
        }

      }, true);

      // Evitar selección de imágenes durante el arrastre
      carrusel.addEventListener('dragstart', function(e) {
        if (automatico) e.preventDefault();
      });

      iniciarCarrusel();

      // Ajustar al cambiar el tamaño de pantalla
      let resizeTimer;

      window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(iniciarCarrusel, 200);
      });

    });
  </script>
<?php } ?>

<?php if ($Obj->DescripcionLarga != '' && $Obj->DescripcionLarga != NULL) { ?>
  <div class="row mt-5">
    <div class="col">
      <p class="text-justify">
        <?php echo $Obj->DescripcionCeo; ?>
      </p>
    </div>
  </div>
<?php } ?>

<div class="row mt-5">
  <div class="col-lg-12 col-md-8 order-md-2">
    <ul class="nav nav-tabs justify-content-center" role="tablist">
      <li class="nav-item"><a class="nav-link active" href="#inf1" data-toggle="tab" role="tab">Descripción</a></li>
      <li class="nav-item"><a class="nav-link" href="#inf2" data-toggle="tab" role="tab">Información adicional</a></li>
      <li class="nav-item"><a class="nav-link" href="#inf4" data-toggle="tab" role="tab">Comentarios</a></li>
      <?php
      $fichero_360 = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/360/" . $Obj->ProductoCodigo . ".html";
      if (file_exists($fichero_360)) {
      ?>
        <li class="nav-item"><a class="nav-link" href="#inf5" data-toggle="tab" role="tab">360</a></li>
      <?php } ?>
    </ul>
    <div class="tab-content">
      <!-- Descripción -->
      <div class="tab-pane fade show active" id="inf1" role="tabpanel">
        <div class="gallery-wrapper isotope-grid cols-12 grid-no-gap" data-pswp-uid="2" style="position: relative; height: 376.666px;">
          <div class="gutter-sizer"></div>
          <div class="grid-sizer"></div>
          <?php
          $dirname = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/descripcion/";
          $images = glob($dirname . "*.jpg");
          foreach ($images as $image) {
          ?>
            <div class="grid-item gallery-item" style="position: absolute; left: 0px; top: 0px;">
              <a href="<?php echo $image ?>" data-size="1000x667">
                <img src="<?php echo $image ?>" alt="Image">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <!-- Información adicional -->
      <div class="tab-pane fade" id="inf2" role="tabpanel">
        <div class="gallery-wrapper" data-pswp-uid="2">
          <?php
          $dirname = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/adicional/";
          $images = glob($dirname . "*.jpg");
          foreach ($images as $image) {
          ?>
            <div class="gallery-item">
              <a href="<?php echo $image ?>" data-size="1000x617">
                <img src="<?php echo $image ?>" alt="--">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <!-- Comentarios -->
      <div class="tab-pane fade" id="inf4" role="tabpanel">
        <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Productos/Informacion/Comentarios/index.php'; ?>
      </div>
      <?php
      $fichero_360 = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/360/" . $Obj->ProductoCodigo . ".html";
      if (file_exists($fichero_360)) {
      ?>
        <div class="tab-pane fade show " id="inf5" role="tabpanel">
          <iframe height="500px" src="<?php echo $fichero_360; ?>"></iframe>
        </div>
      <?php
      }
      ?>
    </div>
  </div>
</div>