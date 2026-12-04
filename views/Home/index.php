<?php
@session_start();
if (isset($_SESSION['Ecommerce_ClienteIngreso']) && $_SESSION['Ecommerce_ClienteIngreso'] == 0 && $_SESSION['Ecommerce-ClienteTipo'] == 'B2B') {
  header('Location: ../Login/password_recovery.php');
}
if (isset($_SESSION['Costo']) && $_SESSION['Costo']) {
  header('Location: ../Carrito');
}
if (isset($_SESSION['Ecommerce-PedidoPagar']) && $_SESSION['Ecommerce-PedidoPagar']) {
  header('Location: ../Checkout');
} else {
?>
  <!DOCTYPE html>
  <html lang="es">

  <head>
    <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Head.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
  </head>
  <!-- Body-->

  <body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5VNXXFL" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div id="customizer-backdrop" class="customizer-backdrop"></div>
    <!-- Header -->
    <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Header.php'; ?>

    <!-- Main Slider  ESCRITORIO-->
    <section class="hero-slider d-none d-xs-none  d-sm-block d-md-block d-lg-block d-md-block" style="min-height:auto; background-image: url(../../public/images/img/hero-slider/main-bg1.webp);">
      <div style="min-height:auto;display:flex; align-items:center;" class="owl-carousel large-controls dots-inside" data-owl-carousel="{ &quot;nav&quot;: true, &quot;dots&quot;: true, &quot;loop&quot;: true, &quot;autoplay&quot;: true, &quot;autoplayTimeout&quot;: 7000 }">
        <!--
        <div class="item">
          <div class="container padding-top-2x">
            <div class="row">
              <div style="display: flex; justify-content: flex-end"  class="col-lg-6 col-md-6 col-12 col-sm-6 col-xs-12 padding-bottom-2x text-md-right text-right justify-content-end">
                <div style="display: flex; justify-content: flex-end" class="from-bottom text-md-right text-right justify-content-end">
                  <a style="display: flex; justify-content: flex-end" class="justify-content-end float-right" href="<?php //echo $linkIzquierda; 
                                                                                                                    ?>" target="<?php //echo $Slide->TargetLink1 
                                                                                                                                ?>">
                    <img style="display: flex; justify-content: flex-end" class="d-block mx-auto d-flex justify-content-end" src="<?php //echo $ImgIzquierda; 
                                                                                                                                  ?>"  alt="<?php //echo $Slide->Descripcion; 
                                                                                                                                            ?>">
                    
                  </a>
                </div>
              </div>
              <div style="display: flex; justify-content: flex-start" class="col-lg-6 col-md-6 col-12 col-sm-6 col-xs-12 padding-bottom-2x text-md-left text-left justify-content-start">
              <div style="display: flex; justify-content: flex-start" class="from-bottom text-md-left text-left justify-content-start">
                <a style="display: flex; justify-content: flex-start" class="justify-content-start float-left" href="<?php //echo $linkDerecha; 
                                                                                                                      ?>" target="<?php //echo $Slide->TargetLink2 
                                                                                                                                  ?>">
                  <img style="display: flex; justify-content: flex-start" class="d-block mx-auto float-left justify-content-start" src="<?php //echo $ImgDerecha; 
                                                                                                                                        ?>"  alt="<?php //echo $Slide->Descripcion; 
                                                                                                                                                  ?>">
                </a>
              </div>
              </div>
            </div>
          </div>
        </div>
          -->

        <?php
        if (!class_exists('SlideController')) {
          include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Home/Slide.Controller.php';
        }
        $SlideController = new SlideController();
        $ResultSlide = $SlideController->get();
        foreach ($ResultSlide->records as $key => $Slide) {
          $linkIzquierda = $Slide->UrlImg1 == '' ? '#' : $Slide->UrlImg1;
          // $linkDerecha = $Slide->UrlImg2 == '' ? '#' : $Slide->UrlImg2;
          $ImgIzquierda = '../../public/images/img_spl/slide/img1/' . $Slide->PathImg1;
          // $ImgDerecha = '../../public/images/img_spl/slide/img2/'.$Slide->PathImg2;
        ?>
          <div class="item">
            <div class="container" style="width:100%; max-width:100%;padding-right: 0px; padding-left: 0px;margin-right: 0px; margin-left: 0px;">

              <?php if ($Slide->PathImg1 == 'anuncio_401.png') {
              ?>
                <div class="contenedor" style="position:absolute;  display: flex; justify-content: flex-start;  box-sizing: border-box;
                                            margin: 0;  padding: 0;color: #FFFFFF;  text-align: center; top: 35%; left:25%">
                  <div class="contenido">
                    <span style="font-size:24px; font-family: 'Lato', sans-serif; font-weight: 400;">Una nueva alianza que potenciará tu red</span><br /><br />
                    <div class="contador">
                      <div class="responsivo1" style="display: inline-block;">
                        <div class="cartel" style="width: 90px; height: 90px; background-color:#000000;
                                                      padding: 10px 0px 5px 0px;  text-align: center;  display: inline-block;  margin: 5px;  border: 3px solid #FFFFFF;border-radius: 10px;">
                          <div id="dias" style=" font-size: 50px;  font-family: 'Lato', sans-serif; font-weight: 400;  animation: fade 3s;  line-height: 30px;  margin-top: 8px; color: #FFFFFF;"></div>
                          <div class="h3" style="margin-top:7px;">
                            <h3 style="color: #FFFFFF; font-size:14px">Días</h3>
                          </div>
                        </div>
                        <div class="cartel" style="width: 90px; height: 90px; background-color:#000000;
                                                      padding: 10px 0px 5px 0px;  text-align: center;  display: inline-block;  margin: 5px;  border: 3px solid #FFFFFF;border-radius: 10px;">
                          <div id="horas" style=" font-size: 50px;  font-family: 'Lato', sans-serif; font-weight: 400; animation: fade 3s;  line-height: 30px;  margin-top: 8px; color: #FFFFFF;"></div>
                          <div class="h3" style="margin-top:7px;">
                            <h3 style="color: #FFFFFF; font-size:14px">Horas</h3>
                          </div>
                        </div>
                        <div class="cartel" style="width: 90px; height: 90px; background-color:#000000;
                                                      padding: 10px 0px 5px 0px;  text-align: center;  display: inline-block;  margin: 5px;  border: 3px solid #FFFFFF;border-radius: 10px;">
                          <div id="minutos" style=" font-size: 50px;  font-family: 'Lato', sans-serif; font-weight: 400;  animation: fade 3s;  line-height: 30px;  margin-top: 8px; color: #FFFFFF;"></div>
                          <div class="h3" style="margin-top:7px;">
                            <h3 style="color: #FFFFFF; font-size:14px">Minutos</h3>
                          </div>
                        </div>
                        <div class="cartel" style="width: 90px; height: 90px; background-color:#000000;
                                                      padding: 10px 0px 5px 0px;  text-align: center;  display: inline-block;  margin: 5px;  border: 3px solid #FFFFFF;border-radius: 10px;">
                          <div id="segundos" style=" font-size: 50px;  font-family: 'Lato', sans-serif; font-weight: 400;  animation: fade 3s;  line-height: 30px;  margin-top: 8px; color: #FFFFFF;">

                          </div>
                          <div class="h3" style="margin-top:7px;">
                            <h3 style="color: #FFFFFF; font-size:14px">Segundos</h3>
                          </div>
                        </div>

                      </div>

                    </div>
                    <br /><br />
                    <span style="font-size:24px; font-family: 'Lato', sans-serif; font-weight: 400;">31 • 03 • 25</span>
                  </div>

                </div>
              <?php } ?>
              <a style="width:100%; display: flex; justify-content: flex-end" class="justify-content-end float-right" href="<?php echo $linkIzquierda; ?>" target="<?php echo $Slide->TargetLink1 ?>">
                <img style="min-height: 250px; width:100%; display: flex; justify-content: flex-end" class="d-block my-auto mx-auto d-flex justify-content-end" src="<?php echo $ImgIzquierda; ?>" alt="<?php echo $Slide->Descripcion; ?>">
              </a>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>


    <!-- mobile -->


    <section class="hero-slider owl-slider d-xs-block  d-sm-none d-md-none d-lg-none d-md-none" style="min-height:auto; background-image: url(../../public/images/img/hero-slider/main-bg1.webp);">
      <style>
        .hero-slider>.owl-carousel.dots-inside .owl-dots {
          background-color: #991d1d00;
          border: 1px solid #991d1d00
        }
      </style>

      <div id="carousel" style="min-height:auto;display:flex; align-items:center;" class="owl-carousel  carrusel large-controls dots-inside ">
        <?php
        if (!class_exists('SlideController')) {
          include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Home/Slide.Controller.php';
        }
        $SlideController = new SlideController();
        $ResultSlide = $SlideController->get();
        foreach ($ResultSlide->records as $key => $Slide) {
          $linkIzquierda = $Slide->UrlImg1 == '' ? '#' : $Slide->UrlImg1;
          // $linkDerecha = $Slide->UrlImg2 == '' ? '#' : $Slide->UrlImg2;
          $ImgIzquierda = '../../public/images/img_spl/slide/img1/' . $Slide->PathImg1;
          // $ImgDerecha = '../../public/images/img_spl/slide/img2/'.$Slide->PathImg2;
        ?>
          <div class="item cloned" style="width:600px">
            <div class="container" style="width:100%; max-width:100%;padding-right: 0px; padding-left: 0px;margin-right: 0px; margin-left: 0px;">
              <a style="width:100%; display: flex; justify-content: flex-end" class="justify-content-end float-right" href="<?php echo $linkIzquierda; ?>" target="<?php echo $Slide->TargetLink1 ?>">
                <img style="min-height: 250px; width:100%; display: flex; justify-content: flex-end" class="img-fluid d-block mx-auto" src="<?php echo $ImgIzquierda; ?>" alt="<?php echo $Slide->Descripcion; ?>">
              </a>
            </div>
          </div>
        <?php } ?>
      </div>


    </section>

    <!-- Top Categorias-->
    <h1 class="h3 padding-top-2x text-center"> Distribución de soluciones integrales de fibra óptica y cableado estructurado. <span id="teste"></span></h1>
    <section class="container padding-top-2x padding-bottom-2x  d-flex justify-content-around ">
      <div class="row  ">
        <?php
        if (!class_exists("CategoriaController")) {
          include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Categorias/Categoria.Controller.php';
        }
        $CategoriaController = new CategoriaController();
        $CategoriaController->filter = "WHERE activo='si' AND menu3='si'";
        $CategoriaController->order = "";
        $ResultCategoria = $CategoriaController->get();
        $CategoriaCont3 = 1;

        foreach ($ResultCategoria->records as $key => $Categoria) {

        ?>
          <div class="col text-center" style="padding-right: 0px;padding-left: 0px;">
            <a style="text-decoration:none" href="../Productos/categorias.php?id_ct=<?php echo $Categoria->CodigoKey; ?>&nom=<?php echo url_amigable($Categoria->Descripcion); ?>">
              <img style="hover:color:red" onmouseover="this.src='../../public/images/img_spl/categorias/a_<?php echo $Categoria->Img ?>'" onmouseout="this.src='../../public/images/img_spl/categorias/<?php echo $Categoria->Img ?>'" class="d-block w-75 img-thumbnail rounded mx-auto mb-4" src="../../public/images/img_spl/categorias/<?php echo $Categoria->Img ?>" alt="Categorias">
              <h6 style="font-size: 12px;" class="mb-2" onMouseOver="this.style.color='#006da3'" onMouseOut="this.style.color='black'"><?php echo $Categoria->Descripcion ?></h6>

            </a>
            <p class="text-sm text-muted mb-0"></p>
          </div>
        <?php if ($CategoriaCont3 == 4) {
            echo '<div class="w-100 d-xs-block  d-sm-block d-md-none d-lg-none d-md-none "></div>';
          }
          $CategoriaCont3++;
        } ?>


      </div>
    </section>

    <!-- <section class="container padding-top-2x padding-bottom-2x  d-flex justify-content-around d-none d-sm-none d-lg-block">

      <div class="d-flex justify-content-between col-md-12 col-lg-12 col-12">

        <div class="row col-md-12 col-lg-12 col-12">

          <?php
          if (!class_exists("CategoriaController")) {
            include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Categorias/Categoria.Controller.php';
          }
          $CategoriaController = new CategoriaController();
          $CategoriaController->filter = "WHERE activo='si'";
          $CategoriaController->order = "";
          $ResultCategoria = $CategoriaController->get();
          $CategoriaCont = 1;

          foreach ($ResultCategoria->records as $key => $Categoria) {
            if ($CategoriaCont == 1 || ($CategoriaCont) == 5) {
          ?>
              <div class="col-md-6 col-12">
                <div class="row">
                <?php } ?>
                <div class="col-md-3 col-12 text-center mb-25">
                  <a style="text-decoration:none" href="../Productos/categorias.php?id_ct=<?php echo $Categoria->CodigoKey; ?>&nom=<?php echo url_amigable($Categoria->Descripcion); ?>">
                    <img style="hover:color:red" onmouseover="this.src='../../public/images/img_spl/categorias/a_<?php echo $Categoria->Img ?>'" onmouseout="this.src='../../public/images/img_spl/categorias/<?php echo $Categoria->Img ?>'" class="d-block w-75 img-thumbnail rounded mx-auto mb-4" src="../../public/images/img_spl/categorias/<?php echo $Categoria->Img ?>" alt="Categorias">
                    <h6 style="font-size: 15px;" class="mb-2" onMouseOver="this.style.color='#006da3'" onMouseOut="this.style.color='black'"><?php echo $Categoria->Descripcion ?></h6>
                  </a>
                  <p class="text-sm text-muted mb-0"></p>
                </div>
                <?php
                if (($CategoriaCont == 4) || $CategoriaCont == 8) { ?>
                </div>
              </div>
          <?php }
                $CategoriaCont++;
              } ?>
        </div>
      </div>
    </section> -->

    <!-- Banners -->
    <section class="container padding-top-1x">
      <div class="row">
        <?php
        if (!class_exists('MiniBannerController')) {
          include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Home/MiniBanner.Controller.php';
        }
        $MiniBannerController = new MiniBannerController();
        $MiniBannerController->filter = "WHERE t38_pk01=6";
        $MiniBannerController->order = "ORDER BY t39_f003 ASC";
        $ResultMinibanner = $MiniBannerController->get();
        foreach ($ResultMinibanner->records as $key => $MiniBanner) {
          $linkMiniBanner = $MiniBanner->UrlImg1 == '' ? '#' : $MiniBanner->UrlImg1;
          $ImgMiniBanner = '../../../' . $MiniBanner->PathImg1;
        ?>
          <div class="col-lg-4 col-sm-6">
            <div class="card border-0 bg-secondary mb-30">
              <div class="d-table w-100">
                <div class="d-table-cell align-middle">
                  <a href="<?php echo $linkMiniBanner; ?>" target="<?php echo $MiniBanner->TargetLink1 ?>">
                    <img class="d-block w-100" src="<?php echo $ImgMiniBanner; ?>" alt="<?php echo $MiniBanner->Descripcion; ?>">
                </div>
                </a>
              </div>
            </div>
          </div>
        <?php
        }
        ?>

      </div>
    </section>

    <!-- PRODUCTOS -->
    <section class="container padding-top-2x padding-bottom-2x mb-2 d-xs-block d-sm-block d-md-none d-lg-none">
      <h2 class="h3 pb-3 text-center">Productos Destacados </h2>
      <?php
      $cn = 1;
      $cn2 = 1;
      if ($cn % $cn2 == 0) {
        $cn2 = $cn2 + 4; ?>
        <div class="row SameHeight ">
        <?php } ?>
        <?php
        if (!class_exists("ProductoController")) {
          include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Productos/Producto.Controller.php';
        }
        $ProductoController = new ProductoController();
        $ProductoController->filter = "WHERE destacado='si' AND destacado='si' ";
        $ProductoController->order = "";
        $getProduct = $ProductoController->GetProductosFijos_();
        $totalElements = count($getProduct->records);

        $CategoriaContxs = 1;
        $CategoriaContmd = 1;

        if ($getProduct->count > 0) {

          if (!class_exists('ComentariosController')) {
            include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Productos/Comentarios.Controller.php';
          }
          foreach ($getProduct->records as $key => $obj) {
            $urlDetailProduct = "../Productos/fijos.php?id_prd=" . $obj->ProductoCodigo . "&nom=" . url_amigable($obj->ProductoDescripcion); #url detalle del producto
            $urlImg = "../../public/images/img_spl/productos/" . $obj->ProductoCodigo . "/thumbnail/" . $obj->ProductoImgPrincipal; #url imagen del producto
            $newUrlImg = file_exists($urlImg) ? $urlImg : "../../public/images/img_spl/notfound.png"; # validación si existe $urlImg
            $calculatePrice = $obj->ProductoPrecio - ($obj->ProductoPrecio * ($obj->Descuento / 100));
            $priceUSD = bcdiv($calculatePrice, 1, 3);
            $priceMXN = number_format($calculatePrice * $_SESSION['Ecommerce-WS-CurrencyRate'], 3);

        ?>
            <div class="col " style="padding-right: 5px;padding-left: 5px;">
              <div class="product-card mb-30 " style="height:auto; word-wrap: break-word;">
                <?php if ($obj->Leyenda != "") {
                  echo '<div class="product-badge bg-danger">' . $obj->Leyenda . '</div>';
                } else {
                ?>
                  <!-- <div class="rating-stars">
                    <?php
                    $ComentariosController = new ComentariosController();
                    $ComentariosController->filter = "WHERE IdProducto = '" . $obj->ProductoCodigo . "'";
                    $Comentarios = $ComentariosController->Comentarios();

                    if ($Comentarios->count > 0) {
                      $RecordsComentarios = $Comentarios->records[0];
                      $Promedio = (int)$RecordsComentarios->Promedio;
                      for ($i = 0; $i < 5; $i++) {
                        if ($i < $Promedio) {
                    ?>
                          <i class="icon-star filled"></i>
                        <?php } else { ?>
                          <i class="icon-star"></i>
                      <?php }
                      }
                    } else { ?>
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                      <i class="icon-star"></i>
                    <?php }
                    unset($ComentariosController);
                    unset($Comentarios);
                    ?>
                  </div> -->

                <?php
                }
                ?>
                <a class="product-thumb" href="<?php echo $urlDetailProduct ?>">
                  <img src="<?php echo $newUrlImg ?>" alt="<?php echo $obj->ProductoDescripcion ?>">
                </a>
                <div class="product-card-body " style="padding:0px;">
                  <div style="height:100%;">

                    <div class="product-category" style="font-size: 10px;"><a href="<?php echo $urlDetailProduct ?>"><?php echo $obj->ProductoCodigo ?></a></div>
                    <h3 class="product-title" style="height:60px; overflow-y: scroll;"><a href="<?php echo $urlDetailProduct ?>"><?php echo $obj->ProductoDescripcion ?></a></h3>
                    <!-- validar si existe variable de sesión -->
                    <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) {
                    ?>
                      <?php if ($_SESSION['CurrencySite'] == 'USD') { ?>
                        <h4 class="product-price" data-toggle="tooltip" style="padding: 0px 0px;" data-placement="bottom" title="" data-original-title="$<?php echo $priceMXN; ?> MXP">
                          $<?php echo $priceUSD ?> USD
                        </h4>
                      <?php } else { ?>
                        <h4 class="product-price " data-toggle="tooltip" data-placement="bottom" title="" data-original-title="$<?php echo $priceUSD; ?> USD">
                          $<?php echo $priceMXN ?> MXN
                        </h4>
                      <?php } ?>
                    <?php } ?>
                  </div>

                </div>
                <div class="product-button-group">
                  <input type="hidden" name="ProductoCantidad-<?php echo $obj->ProductoCodigo; ?>" id="ProductoCantidad-<?php echo $obj->ProductoCodigo; ?>" value="1">
                  <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
                    <a class="product-button" href="javascript:(0)" descuento="<?php echo $obj->Descuento ?>" codigo="<?php echo $obj->ProductoCodigo; ?>" onclick="AgregarArticulo(this)">
                    <?php } else { ?>
                      <a class="product-button" href="../Login/">
                      <?php } ?>
                      <i class="icon-shopping-cart"></i><span>Agregar a carrito</span>
                      </a>
                </div>
              </div>
            </div>

        <?php
            if ($CategoriaContxs == 2 || $CategoriaContxs == 4 || $CategoriaContxs == 6 || $CategoriaContxs == 8 || $CategoriaContxs == 10) {
              echo '<div class="w-100 d-xs-block  d-sm-block d-md-none d-lg-none"></div>';
            }

            $CategoriaContxs++;
            unset($urlDetailProduct);
            unset($urlImg);
            unset($newUrlImg);
            unset($calculatePrice);
            unset($priceUSD);
            unset($priceMXN);
          }
        } ?>


        <?php
        if ($cn % 4 == 0 || $cn == $totalElements) { ?>
        </div>
      <?php } ?>
    </section>
    <!-- Featured Products -->


    <section class="container mt-2 mb-2">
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
      WHERE cp.activo = 'si' AND cp.existencia > 0 AND (cp.codigo_configurable='' OR cp.configurablefijo='si') AND cp.destacado='si'");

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

        <div class="row">
          <div class="col">
            <h3>Productos Destacados</h3>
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

                  $descripcion = trim(strip_tags($productoRelacionado['descripcion']));

                  if (mb_strlen($descripcion, 'UTF-8') > 30) {
                    $descripcion = mb_substr($descripcion, 0, 40, 'UTF-8') . '...';
                  }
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

    </section>

    <!-- ULTIMOS BLOGS -->
    <section class="fw-section padding-top-2x padding-bottom-2x">
      <h2 class="h3 pb-3 text-center">Información relevante del blog de fibra y cobre</h2>


      <?php
      if (!class_exists("Blog")) {
        include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Blog/Blog.php';
      }
      $Blog = new Blog();
      $response = (object)$Blog->get("WHERE activo = 'si' AND (pagina='Fibremex' OR pagina='ambas')", "ORDER BY fecha DESC  LIMIT 3", false);

      ?>
      <div class="container padding-bottom-3x mb-1">
        <hr class="col-lg-12 col-md-12 padding-bottom-1x padding-bottom-2x" />
        <div class="row" style="height:100%">


          <?php if ($response->count > 0) : ?>
            <?php $con1 = 1;
            $con2 = 1; ?>
            <?php foreach ($response->records as $key => $row) : ?>
              <div class="col-lg-4 col-md-3 ">
                <div class="blog-post ">
                  <?php // if ( ((($con2 % 2)!=0) &&  (($con1 % 2)!=0) )  || ( (($con1 % 2)==0) && (($con2 % 2)==0) )): 
                  ?>
                  <a class="post-thumb" href="../Blog/detalle.php?id=<?php echo $row->BlogKey; ?>&nom=<?php echo $row->BlogComillas; ?>">
                    <img src="../../public/images/img_spl/blog/<?php echo $row->BlogImg; ?>" alt="<?php echo $row->BlogTitulo; ?>">
                  </a>
                  <?php //endif 
                  ?>
                  <div class="post-body ">

                    <h2 class="post-title featured_products_content_1">
                      <a href="../Blog/detalle.php?id=<?php echo $row->BlogKey; ?>&nom=<?php echo $row->BlogComillas; ?>"><?php echo $row->BlogTitulo; ?></a>
                    </h2>
                    <p class="product-title featured_products_content_1"><?php echo $row->BlogContenido; ?>
                      <a href='../Blog/detalle.php?id=<?php echo $row->BlogKey; ?>&nom=<?php echo $row->BlogComillas; ?>'>Ver más</a>
                    </p>
                  </div>

                  <div class="card-footer text-muted">Publicado <?php echo imprimirTiempo($row->BlogFecha, '08:00:00'); ?></div>
                </div>
              </div>
            <?php endforeach ?>
          <?php endif ?>
        </div>
      </div>
    </section>

    <!-- Banner 1 -->
    <!--
     <section class="fw-section padding-top-2x padding-bottom-2x">
    <div class="row col-md-12 col-lg-12 col-12">
        <div class="col-md-12 col-lg-12 col-12 text-center">
          <h1 class="col-md-12 col-lg-12 col-12" style="font-size: 18px;">Somos Fibremex, el Catálogo de las telecomunicaciones, con una oferta integral para redes y fibra óptica. <br/>Conoce Grupo Splittel, nuestra casa. Transpórtate en un clic.</h1>
        </div>
      </div>

      <iframe frameBorder="0" style="height:625px;"  src="https://splittel.com/Splittour/" title="Splittour">
      </iframe>
     
    </section>
      -->
    <!-- Banner 1 -->
    <!--
    <section class="fw-section padding-top-4x padding-bottom-10x" style="background-image: url(../../public/images/img_spl/banners/shop-banner-bg-02.png);">
      <div class="container text-center"></div>
    </section>
      -->
    <!-- Empalmadora -->
    <!--
    <section class="fw-section padding-top-4x padding-bottom-8x" style="background-image: url(../../public/images/img_spl/banners/empalmadora-core4s.jpg);"><span class="overlay" style="opacity: .3;"></span>
      <div class="container text-center">
        <div class="d-inline-block  text-white text-lg py-2 px-3 rounded"></div>
        <div class="display-4 text-white py-4">&nbsp;</div>
        <div class="d-inline-block w-200 pt-2">&nbsp;</div>
        <div class="pt-5"></div>
      </div>
    </section>
    <a class="d-block position-relative mx-auto mb-5 mb-md-0" href="#" style="max-width: 882px; margin-top: -300px; z-index: 10;">
    <img class="d-block w-100" src="../../public/images/img_spl/banners/empalmadora1.png" alt="Empalmadora"></a>
      -->
    <!-- Distribuidores -->
    <!--
    <section class="fw-section padding-top-4x padding-bottom-10x" style="background-image: url(../../public/images/img_spl/banners/shop-banner-bg-04.webp);">
      <div class="container text-center"></div>
    </section>
      -->
    <!-- Sistema de canalización -->
    <!--
    <section class="fw-section padding-top-4x padding-bottom-8x" style="background-image: url(../../public/images/img_spl/banners/shop-banner-bg-05.webp);">
      <div class="container text-center"></div>
    </section>
      -->
    <!-- Popular Brands Carousel-->
    <section class="bg-secondary padding-top-3x padding-bottom-3x">
      <div class="container">
        <center> <img src="../../public/images/img_spl/logos/splittel.png" style="width: 296px; height: 74px;" /> </center>
        <div class="padding-top-1x owl-carousel" data-owl-carousel="{ &quot;nav&quot;: false, &quot;dots&quot;: false, &quot;loop&quot;: true, &quot;autoplay&quot;: true, &quot;autoplayTimeout&quot;: 4000, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:2}, &quot;470&quot;:{&quot;items&quot;:3},&quot;630&quot;:{&quot;items&quot;:4},&quot;991&quot;:{&quot;items&quot;:5},&quot;1200&quot;:{&quot;items&quot;:5}} }">
          <?php
          $dirname = "../../public/images/img_spl/logos/";
          $images = glob($dirname . "*.png");

          foreach ($images as $image) {
            if ($image != '../../public/images/img_spl/logos/splittel.png') {
          ?>
              <img class="d-block p-3 opacity-75 m-auto" src="<?php echo $image ?>" alt="<?php echo $image ?>">
          <?php
            }
          }
          ?>
        </div>
      </div>
    </section>
    <!-- Services-->
    <section class="container padding-top-3x padding-bottom-2x">
      <div class="row">
        <div class="col-md-4 col-sm-6 text-center "><img class="d-block img-thumbnail rounded mx-auto mb-4" src="../../public/images/img_spl/servicios/01.png" alt="Gran Stock">
        </div>
        <div class="col-md-4 col-sm-6 text-center "><img class="d-block img-thumbnail rounded mx-auto mb-4" src="../../public/images/img_spl/servicios/02.png" alt="Entregas al dia siguiente">
        </div>
        <div class="col-md-4 col-sm-6 text-center "><img class="d-block img-thumbnail rounded mx-auto mb-4" src="../../public/images/img_spl/servicios/03.png" alt="Abrimos de lunes a sabado">
        </div>
      </div>
    </section>

    <?php
    date_default_timezone_set('Etc/GMT+6');
    if (!class_exists('PopUpController')) {
      include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Home/Popup.Controller.php';
    }
    $PopUpController = new PopUpController();
    $ResultPopup = $PopUpController->get();
    if ($ResultPopup->count > 0):
    ?>

      <div class="modal fade" id="popupImagen" tabindex="-1" aria-labelledby="popupLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered d-flex justify-content-center">
          <div class="modal-content text-center" style="width: auto;">

            <div class="modal-body text-center">
              <?php if (!empty($ResultPopup)): ?>
                <a target="<?php echo $ResultPopup->records[0]->NuevaPestana ?>" href="<?php echo $ResultPopup->records[0]->Link1 ?>">
                  <img target="<?php echo $ResultPopup->records[0]->NuevaPestana ?>" data-img-id="<?php echo $ResultPopup->records[0]->Key ?>" src="../../public/images/img_spl/popup/<?php echo htmlspecialchars($ResultPopup->records[0]->UrlImg1); ?>" class="img-fluid mb-3" style="max-height: 300px;">
                </a>
              <?php endif; ?>
            </div>

          </div>
        </div>

      </div>





    <?php endif; ?>
    <!-- Footer -->
    <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Footer.php'; ?>
    <!-- scripts JS -->
    <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Scripts.php'; ?>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const hoy = new Date().toISOString().split('T')[0];
        const imagen = document.querySelector('#popupImagen img');

        if (imagen) {
          const id = imagen.dataset.imgId;
          const clave = `img_${id}_vista_${hoy}`;

          if (!localStorage.getItem(clave)) {
            localStorage.setItem(clave, id);
            const modal = new bootstrap.Modal(document.getElementById('popupImagen'));
            modal.show();
          }
        }
      });
    </script>
    <script type="text/javascript">
      // altura('.featured_products_card')
      altura('.featured_products_card_1')
      altura('.featured_products_content_1')
    </script>
    <script type="text/javascript">
      $('.carrusel').owlCarousel({
        nav: false,
        center: true,
        dots: false,
        loop: true,
        autoplay: true,
        autoWidth: true,
        autoplayTimeout: 7000,
        items: 1,
        rtl: false,
        lazyLoad: true
      })
    </script>

    <?php
    $SolapaController = new PopUpController();
    $ResultSolapa = $SolapaController->getsolapa();
    if ($ResultSolapa->count > 0):
    ?>
      <div class="contenedor-solapa">
        <div class="solapa" onclick="toggleSolapa()">
          <b><?php echo $ResultSolapa->records[0]->Titulo ?></b>
          <span class="flecha" id="flecha">▶</span>
        </div>

        <div class="contenido" id="panel">
          <a target="<?php echo $ResultSolapa->records[0]->NuevaPestana ?>" href="<?php echo $ResultSolapa->records[0]->Link1 ?>">
            <img src="../../public/images/img_spl/popup/<?php echo htmlspecialchars($ResultSolapa->records[0]->UrlImg1); ?>" alt="Imagen">
          </a>
        </div>
      </div>
    <?php endif; ?>
    <!-- Start of HubSpot Embed Code -->
    <script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/24007482.js"></script>
    <!-- End of HubSpot Embed Code -->
  </body>
  <?php
  if ($ResultSolapa->count > 0):
  ?>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const solapa = document.querySelector('.solapa');
        const contenido = document.querySelector('.contenido');
        const flecha = document.querySelector('.flecha');

        function toggleSolapa() {
          console.log('entro')
          contenido.classList.toggle('activo');
          flecha.classList.toggle('abierta');
        }

        solapa.addEventListener('click', toggleSolapa);

        // --- Apertura automática una vez al día ---
        const hoy = new Date().toISOString().slice(0, 10); // "YYYY-MM-DD"
        const ultimaFecha = localStorage.getItem('solapaUltimaFecha');

        // Si hoy no se ha abierto todavía → abrir automáticamente
        if (ultimaFecha !== hoy) {
          toggleSolapa();
          localStorage.setItem('solapaUltimaFecha', hoy);
        }
      });
    </script>
  <?php endif; ?>

  </html>
<?php
  unset($SlideController);
  unset($ResultSlide);
  unset($CategoriaController);
  unset($ResultCategoria);
  unset($SubcategoriasN1Controller);
  unset($ResultSubcategoriasN1);
  unset($ProductoController);
  unset($ResultProducto_);
  unset($ComentariosController);
  unset($Comentarios);
  unset($ResultProducto);
  unset($ResultProductosMasVendidos);
  unset($ResultNuevosProductos);
  unset($ResultProductosMejorValorados);
}
function imprimirTiempo($fecha, $hora)
{
  $start_date = new DateTime($fecha . " " . $hora);
  $since_start = $start_date->diff(new DateTime(date("Y-m-d") . " " . date("H:i:s")));
  echo "hace ";
  if ($since_start->y == 0) {
    if ($since_start->m == 0) {
      if ($since_start->d == 0) {
        if ($since_start->h == 0) {
          if ($since_start->i == 0) {
            if ($since_start->s == 0) {
              echo $since_start->s . ' segundos';
            } else {
              if ($since_start->s == 1) {
                echo $since_start->s . ' segundo';
              } else {
                echo $since_start->s . ' segundos';
              }
            }
          } else {
            if ($since_start->i == 1) {
              echo $since_start->i . ' minuto';
            } else {
              echo $since_start->i . ' minutos';
            }
          }
        } else {
          if ($since_start->h == 1) {
            echo $since_start->h . ' hora';
          } else {
            echo $since_start->h . ' horas';
          }
        }
      } else {
        if ($since_start->d == 1) {
          echo $since_start->d . ' día';
        } else {
          echo $since_start->d . ' días';
        }
      }
    } else {
      if ($since_start->m == 1) {
        echo $since_start->m . ' mes';
      } else {
        echo $since_start->m . ' meses';
      }
    }
  } else {
    if ($since_start->y == 1) {
      echo $since_start->y . ' año';
    } else {
      echo $since_start->y . ' años';
    }
  }
}


?>
<script>
  const second = 1000,
    minute = second * 60,
    hour = minute * 60,
    day = hour * 24;

  let countDown = new Date('Mar 31, 2025 10:00:00').getTime(),
    x = setInterval(function() {

      let now = new Date().getTime(),
        distance = countDown - now;

      console.log(Math.floor(distance / (day)))
      //$('#dias').empty(); 
      //$('#dias').html(Math.floor(distance / (day)));

      //$('#segundos').empty(); 
      //$('#segundos').html('<p>Nuevo contenido</p>');

      //$('.owl-stage-outer .owl-stage .owl-item .active .item .container .contenedor .contenido .contador .responsivo1 .cartel #segundos').empty(); 

      //console.log($('.owl-item.active #segundos').text());
      $('.owl-item.active #dias').empty()
      $('.owl-item.active #dias').text(Math.floor(distance / (day)))

      $('.owl-item.active #horas').empty()
      $('.owl-item.active #horas').text(Math.floor((distance % (day)) / (hour)))

      $('.owl-item.active #minutos').empty()
      $('.owl-item.active #minutos').text(Math.floor((distance % (hour)) / (minute)))

      $('.owl-item.active #segundos').empty()
      $('.owl-item.active #segundos').text(Math.floor((distance % (minute)) / second))

      //$('.owl-stage-outer owl-stage owl-item active item container contenedor contenido contador responsivo1 cartel #segundos').empty(); 
      //$('.owl-item active item container contenedor contenido contador responsivo1 cartel #segundos').html(Math.floor((distance % (minute)) / second));
      //document.getElementById('segundos').innerText = Math.floor((distance % (minute)) / second)
      //document.getElementById('dias').innerText = Math.floor(distance / (day)),
      // document.getElementById('horas').innerText = Math.floor((distance % (day)) / (hour)),
      // document.getElementById('minutos').innerText = Math.floor((distance % (hour)) / (minute)),
      //document.getElementById('segundos').innerText = Math.floor((distance % (minute)) / second);

    }, second)
</script>