<?php
@session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- <title> Contacto </title> -->
  <?php
  include  $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Head.php'; ?>
  <!--  -->
  <link href="../../public/fonts/Roboto/Roboto.css?family=Roboto+Mono&display=swap" rel="stylesheet">
  <style type="text/css">
    .styleClave {
      font-family: 'Roboto Mono', monospace;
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
</head>
<!-- Body-->

<body>
  <?php
  #Header
  include  $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Header.php';

  if (!class_exists("CategoriaController")) {
    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Categorias/Categoria.Controller.php';
  }
  if (!class_exists("SubmenuController")) {
    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Submenu/Submenu.Controller.php';
  }
  if (!class_exists("ProductoController")) {
    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Productos/Producto.Controller.php';
  }
  $CategoriaController = new CategoriaController();
  $CategoriaController->filter = "WHERE codigo = '" . $_GET['codigo'] . "' ";
  $CategoriaController->order = "";
  $Obj = $CategoriaController->estructura();
  //print_r($Obj);
  $SubmenuController = new SubmenuController();
  $SubmenuController->filter = "WHERE codigo = '" . $_GET['codigo'] . "' ";
  $SubmenuController->order = "ORDER BY id_categoria ASC";
  $ObjMenu = $SubmenuController->getByConfigurableCode();
  //print_r($ObjMenu);
  ?>
  <!-- Page Content-->
  <div class="container padding-bottom-3x">
    <div class="container">
      <div class="column">
        <ul class="breadcrumbs text-left mt-4">
          <li><a href="../Home/">Home</a>
          </li>
          <li class="separator">&nbsp;</li>
          <li>
            <a href="categorias.php?id_ct=<?php echo $ObjMenu->records[0]->FamiliaKey ?>&nom=<?php echo url_amigable($Obj->CategoriaDescripcion); ?>"><?php echo $Obj->CategoriaDescripcion; ?></a>
          </li>
          <li class="separator">&nbsp;</li>
          <li><a href="categorias.php?id_sbct=<?php echo $ObjMenu->records[0]->Key ?>&nom=<?php echo url_amigable($ObjMenu->records[0]->Descripcion); ?>"><?php echo $ObjMenu->records[0]->Descripcion; ?></a>
          </li>
          <li></li>
          <li>
          </li>
        </ul>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 d-flex justify-content-end">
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
        <div class="product-gallery" style="padding-top: 15px;">

          <div class="gallery-wrapper d-flex gap-3">
            <div style="display:none;
            height: 24px;
            padding: 0 14px;
            border-radius: 3px;
            color: #fff;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: .025em;
            line-height: 24px;
            margin-right:5px;
            white-space: nowrap;" class=" bg-danger" id="LeyendaConf">15% de descuento</div>
            <div style="display:none;
            height: 24px;
            padding: 0 14px;
            border-radius: 3px;
            color: #fff;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: .025em;
            line-height: 24px;
            white-space: nowrap;" class=" bg-success me-3" id="LeyendaFab">Fabricados en 48 a 72 hrs</div>
            <div style="display:none;
            height: 24px;
            padding: 0 14px;
            border-radius: 3px;
            color: #fff;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: .025em;
            line-height: 24px;
            white-space: nowrap;" class=" bg-danger me-3" id="LeyendaGeneral"></div>
            <div class="gallery-item video-btn text-center" id="video-producto"></div>
          </div>
          <!--<span class="product-badge bg-danger">Sale</span> -->
          <div id="showcarousel">

          </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between">
          <div class="mt-2 mb-2">
            <div id="add-ficha-tecnica-mini-catalogo" style="display:inline;"></div>
            <div id="add-certificado" style="display:inline;"></div>
            <div id="add-minicatalogo" style="display:inline;"></div>
            <div id="add-manual" style="display:inline;"></div>
          </div>
        </div>
      </div>
      <!-- Product Info-->
      <div class="col-md-6">
        <h4 class="h1 mb-3" id="DscProductoConfigurable"></h4>
        <p class="font-weight-bold">CLAVE: <span class="font-weight-normal" id="Clave"></span></p>
        <span class="h3 d-block"><img src="../../public/images/img_spl/marcas/optronics.jpg" width="30%" height="30%" /></span>
        <div id="leyenda" class="col-12">
          <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
            <span class="h5 d-block" id="Costo">
            </span>
          <?php } ?>
        </div>
        <div class="col-12 pt-1 mb-3">
          <?php
          if (isset($_SESSION['Ecommerce-ClienteTipo'])) {
          ?>

            <span class="badge-stock">
              <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" fill="currentColor" class="bi bi-circle-fill" viewBox="0 0 16 16">
                <circle cx="8" cy="8" r="8" />
              </svg>
              <span class="ml-1">Stock: <span id="add-stock"></span></span>
            </span>

            <span id="add-transito" style="display: none;">
            </span>
          <?php } ?>

        </div>
        <p class="mt-3 text-muted text-justify col-md-8" id="add-lote"></p>
        <input type="hidden" id="CostoProducto">
        <p class="mt-3 text-muted text-justify small" id="descripcionLarga"></p>
        <input type="hidden" id="Cable" name="Cable" value="<?php echo $Obj->SubcategoriaN1Codigo; ?>">
        <?php
        $FileUbicacionTemplate = $Obj->CategoriaFolderName . '/' . $Obj->SubcategoriaFolderName;
        $FileUbicacionJs = $Obj->CategoriaFolderName . '/' . $Obj->SubcategoriaN1Key;
        include  $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Productos/Categorias/' . $FileUbicacionTemplate . '/index.php';
        ?>
        <div class="row align-items-end pb-4">
          <input type="hidden" class="form-control" name="CodeClave" id="CodeClave">
          <input type="hidden" class="form-control" name="CodeConfigurable" id="CodeConfigurable" value="<?php echo $_GET['codigo']; ?>">
          <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
            <div class="col-sm-4">
              <div class="form-group mb-0" id="div-quantity">
                <label for="quantity">Cantidad</label>
                <input type="text" class="form-control" name="quantity" id="quantity">
              </div>
              <div class="form-group mb-0" id="div-longitud" style="display: none;">
                <label for="longitud" id="changename">Longitud (m)</label>
                <input type="text" class="form-control" name="longitud" id="longitud" onkeyup="nuevoPrecioPorLongitud(this)" value="1">
                <input type="hidden" class="form-control" name="precio-longitud" id="precio-longitud">
              </div>
            </div>
            <div class="col-sm-4">
              <div class="pt-4 hidden-sm-up"></div>
              <button type="button" style="background-color: #bc2130" class="btn btn-primary btn-block m-0" id="btn-configurable" descuento="0" onclick="AgregarArticuloConfigurable(this)">
                <i class="icon-bag"></i> Agregar al carrito
              </button>
              <button type="button" style="background-color: #bc2130; display: none;" class="btn btn-primary btn-block m-0" id="btn-fijo" onclick="AgregarArticuloFijoConfigurable(this)">
                <i class="icon-bag"></i> Agregar al carrito
              </button>
            </div>
          <?php } ?>
        </div>

        <?php if (!isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
          <br>
          <br>
          <br>

          <p class="text-muted text-justify">Para comprar este producto
            <a href="../Login/">inicia sesión aquí.</a>
          </p>
        <?php } ?>

      </div>
    </div>

  </div>

  <div class="container padding-bottom-3x mb-2">
    <div class="row">
      <div class="col-lg-1 col-md-8 order-md-2">
      </div>
      <div class="col-lg-10 col-md-8 order-md-2">
        <p class="text-muted text-justify" id="descripcionCEO">

        </p>
      </div>
      <div class="col-lg-1 col-md-8 order-md-2">
      </div>
    </div>
  </div>
  <!-- Product Details-->
  <div class="container padding-bottom-3x mb-2">
    <div class="row">
      <div class="col-lg-12 col-md-8 order-md-2">
        <hr class="margin-bottom-1x">
        <ul class="nav nav-tabs justify-content-center" role="tablist">
          <li class="nav-item"><a class="nav-link active" href="#description" data-toggle="tab" role="tab">Descripción</a></li>
          <li class="nav-item"><a class="nav-link" href="#adicional" data-toggle="tab" role="tab">Información adicional</a></li>
          <li class="nav-item"><a class="nav-link" href="#inf3" data-toggle="tab" role="tab">Relacionados</a></li>
          <li class="nav-item"><a class="nav-link" href="#inf4" data-toggle="tab" role="tab">Comentarios</a></li>
          <!-- <li class="nav-item"><a class="nav-link" href="#inf5" data-toggle="tab" role="tab">360</a></li> -->
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="description" role="tabpanel">
            <!-- inclusion de información necesaria descripción del producto mediante JavaScript -->
          </div>
          <div class="tab-pane fade" id="adicional" role="tabpanel">
            <!-- inclusion de información necesaria adicional del producto mediante JavaScript -->
          </div>
          <div class="tab-pane fade" id="inf3" role="tabpanel">
            <div class="table-responsive">
              <table class="table">
                <thead class="thead-default">
                  <tr>
                    <th class="text-center" style="width: 10%;">Imagen</th>
                    <th class="text-center" style="width: 10%;">Clave</th>
                    <th class="text-center" style="width: 50%;">Descripción</th>
                    <?php if (isset($_SESSION['Ecommerce-ClienteNombre'])) { ?>
                      <th class="text-center" style="width: 10%;">Precio</th>
                      <th class="text-center" style="width: 10%;">Stock</th>
                    <?php } ?>
                    <th class="text-center" style="width: 10%;">Agregar</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (!class_exists("RelacionadosController")) {
                    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Productos/Relacionados.Controller.php';
                  }
                  $RelacionadosController = new RelacionadosController();
                  $RelacionadosController->filter = "WHERE tipo='fijo' AND id_codigo = '" . $Obj->ProductosRelacionados . "' ";
                  $RelacionadosController->order = "";
                  $ResultProductosRelacionados = $RelacionadosController->Configurables();
                  if ($ResultProductosRelacionados->count > 0) {
                    foreach ($ResultProductosRelacionados->records as $key => $ProductoRelacionado) {
                      $ProductoController = new ProductoController();
                      $ProductoController->filter = "WHERE codigo = '" . $ProductoRelacionado->Codigo . "' AND activo = 'si' ";
                      $Obj_ = $ProductoController->GetBy();
                      $imgUrl = file_exists("../../public/images/img_spl/productos/" . $Obj_->Codigo . "/thumbnail/" . $Obj_->ImgPrincipal . "")
                        ? "../../public/images/img_spl/productos/" . $Obj_->Codigo . "/thumbnail/" . $Obj_->ImgPrincipal . ""
                        : $_SESSION['Ecommerce-ImgNotFound1'];

                  ?>
                      <tr>
                        <td scope="row" class="text-center align-middle">
                          <a href="fijos.php?id_prd=<?php echo $Obj_->Codigo ?>"><img src="<?php echo $imgUrl; ?>" /></a>
                        </td>
                        <td class="text-center align-middle"><span class="styleClave"><?php echo $Obj_->Codigo; ?></span></td>
                        <td class="text-center align-middle"><?php echo $Obj_->Descripcion; ?></td>
                        <?php if (isset($_SESSION['Ecommerce-ClienteNombre'])) { ?>
                          <td class="text-center align-middle">$<?php echo bcdiv($Obj_->Precio - ($Obj_->Precio * ($Obj_->Descuento / 100)), 1, 3); ?> USD</td>
                          <td class="text-center align-middle"><?php echo $Obj_->Existencia; ?></td>
                        <?php } ?>
                        <td class="text-center align-middle">
                          <input type="hidden" name="ProductoCantidad-<?php echo $Obj_->Codigo; ?>" id="ProductoCantidad-<?php echo $Obj_->Codigo; ?>" value="1">

                          <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
                            <button style="background-color: #bc2130;" class="btn btn-primary btn-block m-0" descuento="<?php echo $Obj_->Descuento ?>" codigo="<?php echo $Obj_->Codigo; ?>" onclick="AgregarArticulo(this)">
                              <i class="icon-shopping-cart"></i>
                            </button> <?php } else { ?>
                            <a class="product-button" href="../Login/"> <button style="background-color: #bc2130;" class="btn btn-primary btn-block m-0" descuento="<?php echo $Obj_->Descuento ?>" codigo="<?php echo $Obj_->Codigo; ?>">
                                <i class="icon-shopping-cart"></i>
                              </button> </a>
                          <?php } ?>



                        </td>
                      </tr>
                  <?php
                    }
                  }
                  ?>
                  <?php
                  if (!class_exists("RelacionadosController")) {
                    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Productos/Relacionados.Controller.php';
                  }
                  $RelacionadosController = new RelacionadosController();
                  $RelacionadosController->filter = "WHERE tipo='conf' AND id_codigo = '" . $Obj->ProductosRelacionados . "' ";
                  $RelacionadosController->order = "";
                  $ResultProductosRelacionados = $RelacionadosController->GetFijos();

                  if ($ResultProductosRelacionados->count > 0) {
                    foreach ($ResultProductosRelacionados->records as $key => $ProductoRelacionado) {
                      $SubcategoriasN1Controller = new SubcategoriasN1Controller();
                      $SubcategoriasN1Controller->filter = "WHERE codigo = '" . $ProductoRelacionado->Codigo . "' AND activo='si' ";
                      $ResultSubcategoriasN1Controller = $SubcategoriasN1Controller->get();

                      if ($ResultSubcategoriasN1Controller->count > 0) {
                        foreach ($ResultSubcategoriasN1Controller->records as $key => $subcategoria) {
                          $ConfiguracionPath = $subcategoria->Configuracion == 1
                            ? "../Productos/configurables.php?codigo=" . $subcategoria->Configuracion . " " : "#";

                          $imgUrl = file_exists(("../../public/images/img_spl/subsubcategorias/" . $subcategoria->FolderName . ".jpg"))
                            ? "../../public/images/img_spl/subsubcategorias/" . $subcategoria->FolderName . ".jpg"
                            : "../../public/images/img_spl/notfound1.png";

                  ?>
                          <tr>
                            <td scope="row" class="text-center align-middle">
                              <a href="configurables.php?codigo=<?php echo $subcategoria->Codigo ?>"><img src="<?php echo $imgUrl; ?>" /></a>
                            </td>
                            <td class="text-center align-middle"><span class="styleClave"><?php ?></span></td>
                            <td class="text-center align-middle"><?php echo $subcategoria->Descripcion; ?></td>
                            <?php if (isset($_SESSION['Ecommerce-ClienteNombre'])) {
                            ?>
                              <td class="text-center align-middle"></td>
                              <td class="text-center align-middle"></td>
                            <?php
                            }
                            ?>
                            <td class="text-center align-middle">


                              <?php if (isset($_SESSION['Ecommerce-ClienteKey'])) { ?>
                                <button style="background-color: #bc2130;" class="btn btn-primary btn-block m-0" onclick="window.location.href='configurables.php?codigo=<?php echo $subcategoria->Codigo ?>'">
                                  Configúralo
                                </button> <?php } else { ?>
                                <a class="product-button" href="../Login/"> <button style="background-color: #bc2130;" class="btn btn-primary btn-block m-0" descuento="<?php echo $Obj_->Descuento ?>" codigo="<?php echo $Obj_->Codigo; ?>">
                                    <i class="icon-shopping-cart"></i>
                                  </button> </a>
                              <?php } ?>


                            </td>
                          </tr>
                  <?php
                        }
                      }
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="tab-pane fade" id="inf4" role="tabpanel">
            <!-- Reviews-->
            <?php include  $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Productos/Informacion/Comentarios/index.php'; ?>
          </div>
          <div class="tab-pane fade show " id="inf5" role="tabpanel">
            <!-- <iframe height="500px" src="../../public/images/img_spl/productos/OPEFEMPANU04001/360/PRUEBAOKOKOK.html"></iframe>  -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Productos/Informacion/Comentarios/comentarios-modal.php'; ?>
  <!-- Footer -->
  <?php include  $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Footer.php'; ?>
  <!-- scripts JS -->
  <?php include  $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/views/Partials/Scripts.php'; ?>
  <script type="text/javascript" src="../../public/scripts/Productos/Comentarios.js?id=<?php echo rand() ?>"></script>
  <script type="text/javascript" src="../../public/scripts/Productos/Categorias/CategoriasGlobal.js?id=<?php echo rand(); ?>"></script>
  <script type="text/javascript" src="../../public/scripts/Productos/Categorias/<?php echo $FileUbicacionJs ?>.js?id=<?php echo rand(); ?>"></script>
</body>

</html>

<?php
unset($CategoriaController);
unset($Obj);
?>