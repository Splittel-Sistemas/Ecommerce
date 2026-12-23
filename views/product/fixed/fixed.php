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

$arrayProductosRelacionados = [];

foreach ($getProduct->records as $key => $obj) {

  $sql_result = $mysqli->query("SELECT 
      ROUND(SUM(t01.t01_f003)/COUNT(*),2) AS estrellas
    FROM t01_comentarios_producto AS t01
      LEFT JOIN login_cliente AS t02
            ON t01.IdCliente = t02.id_cliente
    WHERE IdProducto = '" . $obj->ProductoCodigo . "' LIMIT 1");

  $estrellas = $sql_result->fetch_assoc();

  $arrayProductosRelacionados[] = [
    'codigo' => $obj->ProductoCodigo,
    'descripcion' => $obj->ProductoDescripcion,
    'imagen' => $obj->ProductoImgPrincipal,
    'precio' => $obj->ProductoPrecio,
    'descuento' => $obj->Descuento,
    'leyenda' => $obj->Leyenda,
    'estrellas' => is_null($estrellas['estrellas']) || $estrellas['estrellas'] == false ? 0 : $estrellas['estrellas']
  ];
}

if (count($arrayProductosRelacionados) > 0) {
?>
  <style>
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
    /* Solo tarjetas de productos */
.product-card:has(.product-button-group) {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.product-card:has(.product-button-group) .product-card-body {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.product-card:has(.product-button-group) .product-category {
    flex: 0 0 25px;
    line-height: 20px;
    text-align: center;
    margin-bottom: 5px;
}

.product-card:has(.product-button-group) .product-title {
    display: flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    flex: 0 0 100px;
    height: 100px !important;
    min-height: 100px;
    line-height: 1.25;
    font-size: 15px;
    text-align: center;
    overflow-wrap: break-word;
    margin: 0 !important;
    padding: 5px 3px;
}

.product-card:has(.product-button-group) .product-button-group {
    flex-shrink: 0;
    min-height: 55px;
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

  </style>

  <div class="row">
    <?php foreach ($arrayProductosRelacionados as $productoRelacionado) { ?>
      <div class="col-lg-4 col-md-4 col-sm-6 mb-3 d-flex justify-content-center">
        <?php
        $url = '/fibra-optica/views/Productos/fijos.php?id_prd=' . urlencode($productoRelacionado['codigo']) . '&nom=' . url_amigable($productoRelacionado['descripcion']);
        $img = file_exists("../../public/images/img_spl/productos/" . $productoRelacionado['codigo'] . "/thumbnail/" . $productoRelacionado['imagen'])
          ? "../../public/images/img_spl/productos/" . $productoRelacionado['codigo'] . "/thumbnail/" . $productoRelacionado['imagen']
          : "../../public/images/img_spl/notfound.png";

        $descripcion = trim(strip_tags($productoRelacionado['descripcion']));

       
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
              if ($i < $productoRelacionado['estrellas']) {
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
            <h3 class="product-title mb-1" ><a href="<?php echo $url ?>"><?php echo $descripcion; ?></a></h3>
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
      </div>
    <?php } ?>
  </div>
<?php
}
?>