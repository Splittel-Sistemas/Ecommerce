<?php
@session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- <title> Contacto </title> -->
  <?php
  include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Head.php'; ?>
</head>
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

  .badge-descuento {
    display: inline-block;
    color: #bc2130;
    background-color: #FFF5F5;
    border: 1px solid #bc2130;
    border-radius: 9px;
    padding: 3px 12px;
    font-size: 20px;
    font-weight: 500;
    line-height: 1.3;
  }

  .badge-descuento-relacionado {
    display: inline-block;
    color: #bc2130;
    background-color: #FFF5F5;
    border: 1px solid #bc2130;
    border-radius: 9px;
    padding: 3px 12px;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.3;
  }

  .badge-sin-precio {
    display: inline-block;
    color: #bc2130;
    background-color: #FFF5F5;
    border: 1px solid #bc2130;
    border-radius: 9px;
    padding: 3px 12px;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.3;
  }

  .badge-stock {
    display: inline-block;
    color: #008000;
    background-color: #E0F5E6;
    border-radius: 9px;
    padding: 9px 12px;
    font-size: 12px;
    font-weight: bold;
    line-height: 1.3;
  }

  .badge-stock-red {
    display: inline-block;
    color: #bc2130;
    background-color: #FFF5F5;
    border-radius: 9px;
    padding: 9px 12px;
    font-size: 12px;
    font-weight: bold;
    line-height: 1.3;
  }

  .badge-transito {
    display: inline-block;
    color: #004A93;
    background-color: #E1EEFF;
    border-radius: 9px;
    padding: 9px 12px;
    font-size: 12px;
    font-weight: bold;
    line-height: 1.3;
  }
</style>
<!-- Body-->

<body>
  <!-- Header -->
  <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Header.php'; ?>
  <!-- Page Title-->
  <div class="page-title">
    <div class="container">
      <div class="column">
        <h1>Carrito</h1>
      </div>
      <div class="column">
        <ul class="breadcrumbs">
          <li><a href="../Home">Home</a>
          </li>
          <li class="separator">&nbsp;</li>
          <li>Carrito</li>
        </ul>
      </div>
    </div>
  </div>
  <!-- Page Content-->
  <div class="container padding-bottom-3x mb-1">

    <!-- Shopping Cart-->
    <div id="ListProductosCarrito">
      <?php
      if ($_SESSION['CurrencySite'] == 'USD') {
        include 'List.php';
      } else {
        include 'ListPesos.php';
      }
      ?>
    </div>

    <!-- Related Products Carousel-->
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
        cp.codigo AS 'codigo',
        cp.desc_producto AS 'descripcion',
        cp.leyenda AS 'leyenda',
        cp.descuento_producto AS 'descuento',
        cp.img_principal AS 'imagen',
        cp.precio AS 'precio'
      FROM catalogo_productos cp
      WHERE cp.activo = 'si' AND cp.existencia > 0 AND (cp.codigo_configurable='' OR cp.configurablefijo='si') ORDER BY RAND() LIMIT 12");

    $arrayProductosRelacionados = [];

    while ($fila = $sql_result->fetch_assoc()) {
      $descuento = $tools->CalcularDescuento($fila['descuento']);
      $descripcion = trim(strip_tags($fila['descripcion']));

      if (mb_strlen($descripcion, 'UTF-8') > 30) {
        $descripcion = mb_substr($descripcion, 0, 40, 'UTF-8') . '...';
      }

      $arrayProductosRelacionados[] = [
        'codigo' => $fila['codigo'],
        'descripcion' => $descripcion,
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
          <h3>También te puede interesar</h3>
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

                $url = '/fibra-optica/views/Productos/fijos.php?id_prd=' . urlencode($productoRelacionado['codigo']) . '&nom=' . url_amigable($productoRelacionado['descripcion']);
                $img = file_exists("../../public/images/img_spl/productos/" . $productoRelacionado['codigo'] . "/thumbnail/" . $productoRelacionado['imagen'])
                  ? "../../public/images/img_spl/productos/" . $productoRelacionado['codigo'] . "/thumbnail/" . $productoRelacionado['imagen']
                  : "../../public/images/img_spl/notfound.png";
                $descripcion = $productoRelacionado['descripcion'];
                $codigo = $productoRelacionado['codigo'];

                $precioCalculado = $productoRelacionado['precio'] - ($productoRelacionado['precio'] * ($productoRelacionado['descuento'] / 100));
                $precioUSD = number_format($precioCalculado, 3);
                $precioMXN = number_format($precioCalculado * $_SESSION['Ecommerce-WS-CurrencyRate'], 3);
              ?>

                <div class="product-card mr-2" style="width: 220px;">
                  <?php
                  echo $productoRelacionado['leyenda'] != null && $productoRelacionado['leyenda'] != '' ? '<div class="product-badge bg-danger">' . $productoRelacionado['leyenda'] . '</div>' : "";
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
                        <?php } else { ?>
                          <span class="d-block mt-5 mb-5">
                            <p class="mb-0" style="font-size: 1rem;"><small>Precio:</small></p>
                            <p class="mb-0" style="font-size: 1rem;"><small>$<?php echo $precioUSD; ?> USD</small></p>
                          </span>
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
                        <?php } else { ?>
                          <span class="d-block mt-5 mb-5">
                            <p class="mb-0" style="font-size: 1rem;"><small>Precio:</small></p>
                            <p class="mb-0" style="font-size: 1rem;"><small>$<?php echo $precioMXN; ?> MXN</small></p>
                          </span>
                        <?php } ?>
                      <?php } ?>
                    <?php } ?>
                  </div>
                  <div class="product-button-group">
                    <input type="hidden" name="ProductoCantidad-<?php echo $codigo; ?>" id="ProductoCantidad-<?php echo $codigo; ?>" value="1">
                    <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
                      <a class="product-button" href="javascript:(0)" descuento="<?php echo $productoRelacionado['descuento']; ?>" codigo="<?php echo $codigo; ?>" onclick="AgregarArticulo(this)"><i class="icon-shopping-cart"></i><span>Agregar a carrito</span></a>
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

    <!-- Modal -->
    <div class="modal fade" id="modal-carrito-list-datos-envio" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-body" id="modal-body-carrito-list-datos-envio">

          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Cupon -->
  <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Cupones/index.php'; ?>
  <!-- Footer -->
  <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Footer.php'; ?>
  <!-- scripts JS -->
  <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Scripts.php'; ?>
  <!--  -->
  <script type="text/javascript" src="../../public/scripts/Carrito/CostoEnvio/CostoEnvioGlobal.js?id=<?php echo rand(); ?>"></script>
  <script type="text/javascript" src="../../public/scripts/Carrito/CostoEnvio/datos_envio.js?id=<?php echo rand(); ?>"></script>
  <script type="text/javascript" src="../../public/scripts/Cupones/Funciones.js"></script>
</body>

</html>