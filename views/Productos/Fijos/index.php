<style>
  .video-btn>a {
    background-image: url("../../public/images/img_spl/productos/vista-360.jpg");
    background-size: 70px 70px;
  }

  .product-gallery .video-btn>a {
    width: 80px;
    height: 80px;
  }

  #new-btn-video::after {
    background-color: transparent;
    box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.75);
    background-image: url("");
  }

  #new-btn-video::before {
    background-color: transparent;
    box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.75);
    background-image: url("");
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

  .popover-header {
    background-color: #2196f3;
    color: #ffffff;
  }
</style>
<?php

if (isset($_POST['IdProducto'])) {
  $IdProducto = $_POST['IdProducto'];
} else if (isset($_GET['id_prd'])) {
  $IdProducto = $_GET['id_prd'];
} else {
  $IdProducto = "";
}

if (isset($_POST['IdCategoria'])) {
  $IdCategoria = $_POST['IdCategoria'];
} else if (isset($_GET['codigo'])) {
  $IdCategoria = $_GET['codigo'];
} else {
  $IdCategoria = "";
}

if (!class_exists('ComentariosController')) {
  include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Productos/Comentarios.Controller.php';
}
if (!class_exists('EnTransitoController')) {
  include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/EnTransito/EnTransito.Controller.php';
}

$Where = empty($IdProducto) ? "WHERE IdCategoria = '" . $IdCategoria . "' " : "WHERE IdProducto = '" . $IdProducto . "' ";

$ComentariosController = new ComentariosController();
$ComentariosController->filter = $Where;
$Comentarios = $ComentariosController->Comentarios_();

$Wheres = "WHERE codigo='" . $IdProducto . "' AND tipo IN ('PO') ";
$EnTransitoController = new EnTransitoController();
$EnTransitoController->filter = $Wheres;
$Entransito = $EnTransitoController->get();
?>
<div class="row">
  <div class="col-md-3 mt-3 pt-1">
    <?php
    if (count($Comentarios['items']) > 0) :
      $ComentariosPrincipal = $Comentarios['Principal'];
    ?>
      <div class="d-inline align-baseline text-sm text-warning mr-1">
        <div class="rating-stars">
          <?php
          for ($i = 0; $i < 5; $i++) {
            if ($i < (int)$ComentariosPrincipal->Promedio) {
          ?>
              <i class="icon-star filled"></i>
            <?php } else { ?>
              <i class="icon-star"></i>
          <?php }
          } ?>
        </div>
      </div>
      <div class="d-inline align-baseline text-muted ml-2"><?php echo count($Comentarios['items']) ?> Reseñas</div>
    <?php else : ?>
      <div class="d-inline align-baseline text-sm text-warning mr-1">
        <div class="rating-stars">
          <i class="icon-star"></i>
          <i class="icon-star"></i>
          <i class="icon-star"></i>
          <i class="icon-star"></i>
          <i class="icon-star"></i>
        </div>
      </div>
      <div class="d-inline align-baseline text-muted ml-2">0 Reseñas</div>
    <?php endif ?>
  </div>
  <div class="col-md-3 d-flex justify-content-end">
    <div class="mt-2 mb-2"><span class="text-muted">Compartir:&nbsp;&nbsp;</span>
      <div class="d-inline-block">
        <a onclick="window.open(this.href, this.target, ' width=600, height=600, menubar=no');return false;" class="social-button sb-facebook" href="http://www.facebook.com/sharer.php?u=<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>" data-toggle="tooltip" data-placement="top" title="Facebook"><i class="socicon-facebook"></i></a>
        <a onclick="window.open(this.href, this.target, ' width=600, height=600, menubar=no');return false;" class="social-button sb-twitter" href="https://twitter.com/share?ref_src=<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>"><i class="socicon-twitter"></i></a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Poduct Gallery-->
  <div class="col-md-6">
    <div class="product-gallery">
      <?= $variable = $Obj->Leyenda != "" ? '<div class="product-badge bg-danger">' . $Obj->Leyenda . '</div>' : ""; ?>
      <div class="gallery-wrapper">
        <div class="gallery-item video-btn text-center">
          <?php
          $fichero_360 = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/360/" . $Obj->ProductoCodigo . ".html";
          if (file_exists($fichero_360)) {
          ?>
            <a href="#" data-toggle="modal" data-target="#modal-360"></a>
          <?php
          }
          ?>
        </div>
      </div>

      <div class="product-carousel owl-carousel gallery-wrapper">
        <?php
        $dirname = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigoWhitOutSlash . "/";
        $images = glob($dirname . "*.jpg");
        foreach ($images as $key => $image) {
        ?>
          <div class="gallery-item" data-hash="<?php echo $key; ?>">
            <a href="<?php echo $image ?>" data-size="1000x667">
              <img src="<?php echo $image ?>" alt="Product"></a>
          </div>
        <?php
        }
        ?>
      </div>
      <ul class="product-thumbnails">
        <?php
        foreach ($images as $key => $image) {
        ?>
          <li <?php if ($key == 0) { ?> class="active" <?php } ?>>
            <a href="#<?php echo $key; ?>"><img src="<?php echo $image ?>" alt="Product"></a>
          </li>
        <?php
        }
        ?>
      </ul>
    </div>

    <div class="d-flex flex-wrap">
      <?php
      if (!empty($Obj->Certificado)) {
        $Certificado = $Obj->Certificado;
        if (file_exists($Certificado)) {
      ?>
          <button class="btn btn-outline-secondary btn-sm ">
            <a href="<?php echo $Certificado; ?>" target="_blank">
              <i class="icon-download"></i>&nbsp;Certificado de prueba
            </a>
          </button>

        <?php
        }
      }
      if (!empty($Obj->FichaRuta)) {
        $FichaTecnica = '../../public/images/img_spl/' . $Obj->FichaRuta . '.pdf';
        if (file_exists($FichaTecnica)) {

        ?>
          <button class="btn btn-outline-secondary btn-sm ">
            <a href="<?php echo $FichaTecnica; ?>" target="_blank">
              <i class="icon-download"></i>&nbsp;Ficha Técnica
            </a>
          </button>

        <?php
        }
      }

      $dirname_min = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/Mini Catalogo/";
      $images_min = glob($dirname_min . "*.pdf");
      $total_minic = count($images_min);
      if ($total_minic > 0) {
        foreach ($images_min as $minic) {
        ?>
          <button class="btn btn-outline-secondary btn-sm ">
            <a href="<?php echo $minic; ?>" target="_blank">
              <i class="icon-download"></i>&nbsp;Folleto
            </a>
          </button>
        <?php
        }
      }

      $dirname_man = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/manual/";
      $images_man = glob($dirname_man . "*.pdf");
      $total_man = count($images_man);
      if ($total_man > 0) {
        foreach ($images_man as $man) {
        ?>
          <button class="btn btn-outline-secondary btn-sm ">
            <a href="<?php echo $man; ?>" target="_blank">
              <i class="icon-download"></i>&nbsp;Manual
            </a>
          </button>
        <?php
        }
      }
      $dirname_man = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/InfoAdicional/";
      $images_man = glob($dirname_man . "*.pdf");
      $total_man = count($images_man);
      if ($total_man > 0) {
        foreach ($images_man as $man) {
        ?>
          <button class="btn btn-outline-secondary btn-sm ">
            <a href="<?php echo $man; ?>" target="_blank">
              <i class="icon-download"></i>&nbsp;Info. Adicional
            </a>
          </button>
      <?php
        }
      }
      ?>
      <?php
      $fichero = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigoWhitOutSlash . "/video/video.txt";
      if (file_exists($fichero)) {
        $ruta = file_get_contents($fichero, FILE_USE_INCLUDE_PATH);


      ?>
        <button class="btn btn-outline-secondary btn-sm ">
          <div style="padding-top: 0px; padding-right: 0px; 
          padding-left: 0px; border: 0px; border-radius: 0px;" class="product-gallery">
            <div class="gallery-wrapper">
              <div class="gallery-item text-center">
                <a style="color: #BF202F; text-decoration: underline;" id="new-btn-video" href="#" data-toggle="tooltip" data-type="video" data-video="&lt;div class=&quot;wrapper&quot;&gt;&lt;div class=&quot;video-wrapper&quot;&gt;&lt;iframe class=&quot;pswp__video&quot; width=&quot;960&quot; height=&quot;640&quot; src=&quot;<?php echo $ruta; ?>&quot; allow=&quot;autoplay&quot; frameborder=&quot;0&quot; allowfullscreen&gt;&lt;/iframe&gt;&lt;/div&gt;&lt;/div&gt;">
                  <i class="icon-play"></i> Video
                </a>
              </div>
            </div>
          </div>
        </button>
      <?php } ?>

      <?php

      $dirname_soft = "../../public/images/img_spl/productos/" . $Obj->ProductoCodigo . "/software/";
      $images_soft = glob($dirname_soft . "*.rar");
      $total_soft = count($images_soft);
      if ($total_soft > 0) {
        foreach ($images_soft as $soft) {
      ?>
          <button class="btn btn-outline-secondary btn-sm ">
            <a href="<?php echo $soft; ?>" target="_blank">
              <i class="icon-download"></i>&nbsp;Software
            </a>
          </button>
      <?php
        }
      }
      ?>

    </div>
  </div>
  <!-- Product Info-->
  <div class="col-md-6">
    <h2 class="h1 mb-3"><?php echo $Obj->ProductoDescripcion; ?></h2>
    <p class="font-weight-bold" style="font-size: 14px;">CLAVE: <span class="font-weight-normal"><?php echo $Obj->ProductoCodigo; ?></span></p>
    <span class="h3 d-block"><img src="../../public/images/img_spl/marcas/<?php echo $Obj->MarcaDesripcion; ?>.jpg" width="30%" height="30%" /></span>

    <?php
    if (isset($_SESSION['Ecommerce-ClienteKey'])) {
      if ($Obj->ProductoPrecio > 0) {
        if ($Obj->Descuento > 0) {
          if ($_SESSION['CurrencySite'] == 'USD') {
    ?>
            <span class="h5 d-block">
              <p class="mb-0"><small>Precio de lista:</small></p>
              <p class="mb-0"><small><del>$<?php echo $Obj->ProductoPrecio ?> USD</del></small></p>

              <span class="badge-descuento mt-2 mb-2">-<?php echo $Obj->Descuento; ?>%</span>

              <p class="mb-0"><small>Tu precio con descuento:</small></p>
              <p class="h4 mb-0" style="color: #bc2130; font-weight: 500;">$<?php echo bcdiv($Obj->ProductoPrecio - ($Obj->ProductoPrecio * ($Obj->Descuento / 100)), 1, 3); ?> USD</p>
            </span>
          <?php } else { ?>
            <span class="h5 d-block">
              <p class="mb-0"><small>Precio de lista:</small></p>
              <p class="mb-0"><small><del> $<?php echo  number_format(bcdiv(($Obj->ProductoPrecio * $_SESSION['Ecommerce-WS-CurrencyRate']), 1, 3), 3) ?> MXN</del></small></p>

              <span class="badge-descuento mt-2 mb-2">-<?php echo $Obj->Descuento; ?>%</span>

              <p class="mb-0"><small>Tu precio con descuento:</small></p>
              <p class="h1 mb-0" style="color: #bc2130; font-weight: 500;">
                <?php $PL = bcdiv($Obj->ProductoPrecio - ($Obj->ProductoPrecio * ($Obj->Descuento / 100)), 1, 3); ?>
                $<?php echo number_format(bcdiv(($PL * $_SESSION['Ecommerce-WS-CurrencyRate']), 1, 3), 3); ?> MXN
                </b>
              </p>
            </span>
          <?php } ?>
        <?php } else { ?>
          <span class="h5 d-block">
            <p class="mb-0"><small>Precio:</small></p>
            <?php if ($_SESSION['CurrencySite'] == 'USD') { ?>
              <p class="mb-0"><small>$<?php echo $Obj->ProductoPrecio ?> USD</small></p>
            <?php } else { ?>
              <p class="mb-0"><small>$<?php echo  number_format(bcdiv(($Obj->ProductoPrecio * $_SESSION['Ecommerce-WS-CurrencyRate']), 1, 3), 3) ?> MXN</small></p>
            <?php } ?>
          </span>
        <?php
        }
      } else {
        ?>
        <span class="h5 d-block">
          <span class="badge-sin-precio mt-2 mb-2">Producto especial, solicitar cotización a su ejecutivo de ventas</span>
        </span>
    <?php
      }
    }
    ?>

    <div class="row">
      <?php
      if (isset($_SESSION['Ecommerce-ClienteTipo'])) {
      ?>
        <div class="col-md-8">
          <span class="<?php echo $Obj->ProductoExistencia > 0 ? 'badge-stock' : 'badge-stock-red' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" fill="currentColor" class="bi bi-circle-fill" viewBox="0 0 16 16">
              <circle cx="8" cy="8" r="8" />
            </svg>
            <span class="ml-1">Stock: <?php echo $Obj->ProductoExistencia; ?></span>
          </span>
          <?php
          if ($Entransito->count > 0) {
            $TotalTra = 0;
            $TextTra = "";
            foreach ($Entransito->records as $key => $datas) {
              if ($datas->Cantidad > 0) {
                $TotalTra = $TotalTra + $datas->Cantidad;
                if (date('d-m-Y', strtotime($datas->Fecha))) {
                  $dateTime = DateTime::createFromFormat('d-m-Y', date('d-m-Y', strtotime($datas->Fecha)));
                  if ($dateTime !== false) {
                    setlocale(LC_TIME, 'es_ES.UTF-8');
                    $formatter = new IntlDateFormatter(
                      'es_MX',
                      IntlDateFormatter::NONE,
                      IntlDateFormatter::NONE,
                      'America/Mexico_City',
                      IntlDateFormatter::GREGORIAN,
                      "d 'de' MMMM 'de' yyyy"
                    );
                    $fechaFormateada = $formatter->format($dateTime);
                    $TextTra = $TextTra . '<tr><th class=\'px-3 text-center\' scope=\'row\'>' . $datas->Cantidad . '</th><th class=\'px-3 text-center\' scope=\'row\'>' . $fechaFormateada . '</th></tr>';
                  }
                }
              }
            }
            if ($TotalTra > 0) {
          ?>
              <span class="badge-transito" data-container="body" data-html="true" data-toggle="popover" data-placement="right" data-trigger="hover" title="En tr&aacute;nsito" data-content="<?php echo '<table class=\'table table-striped table-sm\'> <thead><tr><th class=\'text-center\' scope=\'col\'>Cantidad</th><th class=\'text-center\' scope=\'col\'>Fecha estimada</th></tr></thead><tbody>' . $TextTra . '</tbody></table>'; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-truck" viewBox="0 0 16 16">
                  <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5zm1.294 7.456A2 2 0 0 1 4.732 11h5.536a2 2 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456M12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2" />
                </svg>
                <span class="ml-1">En Tránsito: <?php echo $TotalTra; ?></span>
              </span>
          <?php
            }
          }
          ?>
        </div>
        <div class="col-md-4">
          <span onclick="showFormCreate()" style="cursor: pointer; color: #2196f3; border-left: 1px solid #dbdbdb; display:flex; justify-content: left; align-items:center; padding-top: .5rem; padding-bottom: .5rem; padding-left: .5rem;">
            <i class="icon-star filled"></i> Calificar Producto
          </span>
        </div>
      <?php } else { ?>
        <div class="col-md-12">
          <span onclick="showFormCreate()" style="cursor: pointer; color: #2196f3; display:flex; justify-content: left; align-items:center; padding-top: .5rem; padding-bottom: .5rem; padding-left: .5rem;">
            <i class="icon-star filled"></i> Calificar Producto
          </span>
        </div>
      <?php } ?>

      <div class="col-md-12 text-justify" style="font-size: 14px;">
        <?php echo $Obj->DescripcionLarga; ?>
      </div>

      <?php if (!isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
        <div class="col-md-12">
          <p class="text-muted text-justify">Para comprar este producto <br><a href="../Login/">Inicia sesión aquí.</a></p>
        </div>
      <?php } else { ?>
        <div class="col-sm-4 align-self-end">
          <div class="form-group mb-0">
            <?php if ($Obj->MinimoCompra > 0) { ?>
              <input type="number" class="form-control myclass" name="ProductoCantidad-<?php echo $Obj->ProductoCodigo; ?>" id="ProductoCantidad-<?php echo $Obj->ProductoCodigo; ?>"
                onkeyup="validacionCantidad(this)" placeholder="Cantidad" min="<?php echo $Obj->MinimoCompra; ?>" step="<?php echo $Obj->MinimoCompra; ?>" value="<?php echo $Obj->MinimoCompra; ?>">
            <?php } else { ?>
              <input type="text" class="form-control myclass" name="ProductoCantidad-<?php echo $Obj->ProductoCodigo; ?>" id="ProductoCantidad-<?php echo $Obj->ProductoCodigo; ?>" onkeyup="validacionCantidad(this)" placeholder="Cantidad" value="1">
            <?php } ?>
          </div>
        </div>
        <?php if ($Obj->ProductoPrecio > 0) { ?>
          <div class="col-sm-4 align-self-end">
            <div class="pt-4 hidden-sm-up"></div>
            <button style="background-color: #bc2130" class="btn btn-primary btn-block m-0" descuento="<?php echo $Obj->Descuento ?>" codigo="<?php echo $Obj->ProductoCodigo; ?>" onclick="AgregarArticulo(this)">
              <i class="icon-bag"></i> Agregar al carrito</button>
          </div>
        <?php } ?>

        <?php if ($Obj->ProductoCostoEnvio == 'no') { ?>
          <div class="col-sm-4 align-self-end">
            <img src="../../public/images/img_spl/productos/envio-gratis.png" width="80%" height="80%" />
          </div>
        <?php } ?>
      <?php } ?>
    </div>
  </div>
</div>

<?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Productos/Informacion/Comentarios/comentarios-modal.php'; ?>