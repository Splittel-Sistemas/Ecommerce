<style>
  .badge-secondary {
    color: #fff;
    background-color: #6c757d;
  }
</style>
<?php
if (isset($_SESSION["Ecommerce-PedidoKey"])) {
  if (session_status() == PHP_SESSION_NONE) {
    @session_start();
  }

  if (!class_exists('PedidoController')) {
    include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Pedido/Pedido.Controller.php';
  }

  if (!class_exists("ValidCreditController")) {
    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/WebService/BusinessPartner/ValidCredit.Controller.php';
  }

  $PedidoController = new PedidoController;
  if (isset($_SESSION['Ecommerce-WS-GetExtraDays'])) {
    $PedidoController->LineaCredito();
  }

  $PedidoController->filter = "WHERE id = " . $_SESSION["Ecommerce-PedidoKey"] . " ";
  $PedidoController->order = "";
  $Pedido = $PedidoController->getBy();

  $informacionPedidoCredito = [
    'tipo' => 9999,
    'mensaje' => 'Sin Linea de credito',
    'limite' => 0,
    'saldoUsado' => 0,
    'disponible' => 0,
    'totalUSD' => $Pedido->GetTotal(),
    'subtotalUSD' => $Pedido->GetSubTotal(),
    'ivaUSD' => $Pedido->GetIva(),
    'totalMXN' => $Pedido->GetTotalMXN(),
    'subtotalMXN' => $Pedido->GetSubTotalMXN(),
    'ivaMXN' => $Pedido->GetIvaMXN(),
    'vencidos' => 0
  ];

  if ($_SESSION['Ecommerce-ClienteTipo'] == 'B2B') {
    try {
      $ValidCreditController = new ValidCreditController();
      $resultValidCreditController = $ValidCreditController->GetValidCredit($Pedido->GetTotal(), 'USD', $Pedido->TipoCambio);

      if (!is_object($resultValidCreditController)) {
        throw new Exception("Error en la validación de credito.", 1);
      } else {
        $resultValidCreditController = (object) $resultValidCreditController;
      }

      $informacionPedidoCredito['limite'] = (float) $resultValidCreditController->ValidCreditResult->LimiteAutorizado;
      $informacionPedidoCredito['saldoUsado'] = (float) ($resultValidCreditController->ValidCreditResult->SaldoUtilizado - $Pedido->GetTotal());
      $informacionPedidoCredito['disponible'] = (float) $informacionPedidoCredito['limite'] - $informacionPedidoCredito['saldoUsado'];
      $informacionPedidoCredito['tipo'] = (int) $resultValidCreditController->ValidCreditResult->ErrorCode;
      $informacionPedidoCredito['mensaje'] = $resultValidCreditController->ValidCreditResult->ErrorDescription;
      $informacionPedidoCredito['vencidos'] = $resultValidCreditController->ValidCreditResult->DocPendientes ?? 0;
    } catch (Exception $e) {
      $informacionPedidoCredito['tipo'] = -100;
      $informacionPedidoCredito['mensaje'] = 'Error en la validación de credito';
    }

    if ($informacionPedidoCredito['tipo'] == 0) {
      if (!class_exists("GetBussinesPartnerController")) {
        include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/WebService/BusinessPartner/GetBussinesPartner.Controller.php';
      }

      try {
        $GetBussinesPartnerController = new GetBussinesPartnerController();
        $resultGetBussinesPartnerController = $GetBussinesPartnerController->get();

        if (!is_object($resultGetBussinesPartnerController)) {
          throw new Exception("Error en la validación de credito.", 1);
        } else {
          $resultGetBussinesPartnerController = (object) $resultGetBussinesPartnerController;
        }

        $informacionPedidoCredito['tipo'] = (int) $resultGetBussinesPartnerController->GetBussinesPartnerResult->ErrorCode;
      } catch (Exception $e) {
        $informacionPedidoCredito['tipo'] = -100;
        $informacionPedidoCredito['mensaje'] = 'Error en la obtención del socio comercial.';
      }
    } elseif ($informacionPedidoCredito['tipo'] == 1100) {
      $resultado['mensaje'] = 'Sin línea de crédito. Por favor, contacta a tu ejecutivo para más información.';
      $informacionPedidoCredito['limite'] = 0;
      $informacionPedidoCredito['saldoUsado'] = 0;
      $informacionPedidoCredito['disponible'] = 0;
    } elseif ($informacionPedidoCredito['tipo'] == 1300) {
      $resultado['mensaje'] = 'Tu línea de crédito ha sido excedida. Por favor, contacta a tu ejecutivo para más información.';
    } elseif ($informacionPedidoCredito['tipo'] == 1200) {
      $resultado['mensaje'] = 'Tu línea de crédito cuenta con documentos vencidos. Por favor, contacta a tu ejecutivo para más información.';
    }
  }
} else {
  header('Location: /fibra-optica/views/Carrito/');
  die();
}

?>

<div class="row align-items-stretch">
  <div class="col-12">
    <h3>Selecciona cómo deseas pagar</h3>
  </div>

  <?php if ($_SESSION['Ecommerce-ClienteTipo'] == 'B2B') { ?>
    <!-- CRÉDITO FICRECE -->
    <div class="col-sm-6 mb-3">
      <div class="card h-100" style="height:225px; max-height:225px; border-radius: 1rem;">
        <div class="card-body d-flex flex-column">
          <div class="form-check">
            <input class="form-check-input" onchange="CambioPagoCreditoContado()" type="radio" name="metodoPago" id="inputRadioMetodoPagoFicrece" style=" transform: scale(1.5);accent-color: #c62828;cursor: pointer;" checked>
            <label class="form-check-label h3" for="inputRadioMetodoPagoFicrece" style="cursor: pointer;">
              Crédito Ficrece
            </label>
          </div>

          <div class="flex-grow-1 d-flex align-items-center justify-content-center">
            <img src="../../public/images/img_spl/Checkout/Logo_Ficrece.png" alt="Ficrece logo" class="img-fluid" width="60%" style="object-fit:contain;">
          </div>
          <p class="card-text mb-0">Paga mediante tu línea de crédito Fibremex autorizada.</p>
        </div>
      </div>
    </div>
  <?php } ?>

  <!-- PAGO DE CONTADO -->
  <div class="col-sm-6 mb-3">
    <div class="card h-100" style="height:225px; max-height:225px; border-radius: 1rem;">
      <div class="card-body d-flex flex-column">
        <div class="form-check">
          <input class="form-check-input" onchange="CambioPagoCreditoContado()" type="radio" name="metodoPago" id="inputRadioMetodoPagoContado" style=" transform: scale(1.5);accent-color: #c62828;cursor: pointer;" <?php echo $_SESSION['Ecommerce-ClienteTipo'] == 'B2B' ? '' : 'checked'; ?>>
          <label class="form-check-label h3" for="inputRadioMetodoPagoContado" style="cursor: pointer;">Pago de contado</label>
        </div>

        <div class="flex-grow-1 d-flex flex-column justify-content-center">
          <div class="d-flex align-items-center py-2 px-2">
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-3" style="width:55px; height:55px; min-width:55px;">
              <svg width="27" height="27" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="1.5" />
                <path d="M2 9h20" />
                <path d="M6 15h5" />
              </svg>
            </div>
            <div>
              <div class="font-weight-bold text-dark">
                Tarjeta de débito o crédito
              </div>
              <div class="text-dark">
                USD o MXN
                <span class="text-muted mx-1">·</span>
                <span style="color: #2196f3;">Openpay</span>
              </div>
            </div>
          </div>

          <hr class="my-1">

          <div class="d-flex align-items-center py-2 px-2">
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-3" style="width:55px; height:55px; min-width:55px;">
              <svg width="27" height="27" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 9h20L12 3 2 9z" />
                <path d="M4 20h16" />
                <path d="M3 22h18" />
                <path d="M6 10v9" />
                <path d="M10 10v9" />
                <path d="M14 10v9" />
                <path d="M18 10v9" />
              </svg>
            </div>
            <div>
              <div class="font-weight-bold text-dark">
                Transferencia interbancaria
              </div>
              <div class="text-dark">
                MXN
                <span class="text-muted mx-1">·</span>
                <span style="color: #2196f3;">Openpay</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col">
    <div id="AlertPago"></div>
  </div>
</div>

<div class="row">

  <?php if ($_SESSION['Ecommerce-ClienteTipo'] == 'B2B') { ?>
    <div class="col-sm-12" id="cardFibrecrece">
      <div class="card shadow-sm border rounded">
        <div class="card-body p-4">
          <div class="pb-3 mb-3 border-bottom">
            <h5 class="font-weight-bold text-dark mb-1">Resumen de tu línea de crédito</h5>
            <p class="text-muted small mb-0">Consulta la información clave para saber si puedes comprar con tu línea de crédito Fibremex.</p>
          </div>

          <div class="row" style="font-size: 14px;">
            <div class="col-md-6" style="border-right: 1px solix #cecece;">
              <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom">
                <span class="text-dark">Límite autorizado</span>
                <span class="text-dark">USD <?php echo number_format($informacionPedidoCredito['limite'], 3); ?></span>
              </div>

              <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom">
                <span class="text-dark">Saldo utilizado</span>
                <span class="text-dark">USD <?php echo number_format($informacionPedidoCredito['saldoUsado'], 3); ?></span>
              </div>

              <div class="d-flex justify-content-between align-items-center py-2 px-2 my-1 <?php echo $informacionPedidoCredito['tipo'] == 9999 || $informacionPedidoCredito['tipo'] == 1300 || $informacionPedidoCredito['tipo'] == 1100 ? 'alert-warning' : (($informacionPedidoCredito['tipo'] == 0) ? 'alert-success' : 'alert-danger') ?> font-weight-bold text-dark" style="border-radius: .5rem;">
                <span>Crédito disponible</span>
                <span>USD <?php echo number_format($informacionPedidoCredito['disponible'], 3); ?></span>
              </div>

              <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom">
                <span class="text-dark">Importe de esta compra</span>
                <span class="text-dark">USD <?php echo number_format($informacionPedidoCredito['totalUSD'], 3); ?></span>
              </div>
            </div>

            <div class="col-md-6">
              <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom">
                <span class="text-dark">Pagos pendientes</span>
                <span class="text-dark"><?php echo $informacionPedidoCredito['vencidos']; ?> documentos</span>
              </div>

              <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom">
                <span class="text-dark">Estado de la línea</span>
                <?php if ($informacionPedidoCredito['tipo'] == 9999 || $informacionPedidoCredito['tipo'] == 1100) { ?>
                  <span class="badge badge-pill badge-secondary px-3 py-1 font-weight-normal">
                    &#8854; Sin crédito
                  </span>
                <?php } elseif ($informacionPedidoCredito['tipo'] == 0 || $informacionPedidoCredito['tipo'] == 1300) { ?>
                  <span class="badge badge-pill badge-success px-3 py-1 font-weight-bold">
                    &#10004; Activa
                  </span>
                <?php } else { ?>
                  <span class="badge badge-pill badge-danger px-3 py-1 font-weight-bold">
                    &#9888; Inactiva
                  </span>
                <?php } ?>
              </div>

              <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom">
                <span class="text-dark">Disponible proyectado después de esta compra</span>
                <?php if ($informacionPedidoCredito['tipo'] == 9999) { ?>
                  <span class="font-weight-bold text-dark">No disponible</span>
                <?php } else { ?>
                  <span class="font-weight-bold text-dark">USD <?php echo number_format(($informacionPedidoCredito['disponible'] - $informacionPedidoCredito['totalUSD']), 3); ?></span>
                <?php } ?>
              </div>
            </div>
          </div>

          <?php if ($informacionPedidoCredito['tipo'] == 9999 || $informacionPedidoCredito['tipo'] == 1100) { ?>
            <div class="alert alert-warning d-flex flex-wrap align-items-center mt-4 mb-0 py-2 px-3" role="alert" style="border-radius: 1rem;">
              <div class="font-weight-bold text-warning d-flex align-items-center">
                <span class="badge badge-warning badge-pill mr-2">&#9888;</span>
                <span>No cuentas con una línea de crédito Ficrece activa.</span>
              </div>
              <span class="mx-3 text-muted d-none d-md-block">|</span>
              <div class="flex-grow-1 small my-2 my-md-0" style="max-width: 35%;">
                Solicita tu línea de crédito para poder realizar compras con Ficrece en Fibremex.
              </div>
              <?php if ($informacionPedidoCredito['tipo'] == 1100) { ?>
                <div class="ml-md-3 mt-2 mt-md-0">
                  <a href="https://eakai.share.hsforms.com/2e7F_6GvKQtWv49-QJpvdig?__hstc=181257784.3b422524b9902e235f5b8075ecb70132.1785977518183.1796771674035.1796843690858.118&__hssc=181257784.3.1796843690858&__hsfp=ab4138b470d6d328f47c4cb6550afcd9" class="btn btn-danger btn-sm font-weight-bold px-3" style="border-radius: 8px; white-space: nowrap; color: #fff;">
                    Solicitar crédito Ficrece
                  </a>
                </div>
              <?php } ?>
            </div>
          <?php } elseif ($informacionPedidoCredito['tipo'] == 1300) { ?>
            <div class="alert alert-warning d-flex flex-wrap align-items-center mt-4 mb-0 py-2 px-3" role="alert" style="border-radius: 1rem;">
              <div class="font-weight-bold text-warning d-flex align-items-center">
                <span class="badge badge-warning badge-pill mr-2">&#9888;</span>
                <span>Tu línea no permite procesar esta compra.</span>
              </div>
              <span class="mx-3 text-muted d-none d-md-inline">|</span>
              <span class="text-body small">No es posible realizar la compra, limite excedido, seleccione otro método de pago.</span>
            </div>
          <?php } elseif ($informacionPedidoCredito['tipo'] == 0) { ?>
            <div class="alert alert-success d-flex flex-wrap align-items-center mt-4 mb-0 py-2 px-3" role="alert" style="border-radius: 1rem;">
              <div class="font-weight-bold text-success d-flex align-items-center">
                <span class="badge badge-success badge-pill mr-2">&#10003;</span>
                <span>Tu línea permite procesar esta compra.</span>
              </div>
              <span class="mx-3 text-muted d-none d-md-inline">|</span>
              <span class="text-body small">Puedes continuar con tu compra mediante tu línea de crédito.</span>
            </div>

            <button class="btn btn-info" onclick="LineaCreditoTipoCambio()">Verificar uso de credito</button>
          <?php } else { ?>
            <div class="alert alert-danger d-flex flex-wrap align-items-center mt-4 mb-0 py-2 px-3" role="alert" style="border-radius: 1rem;">
              <div class="font-weight-bold text-danger d-flex align-items-center">
                <span class="badge badge-danger badge-pill mr-2">&#9888;</span>
                <span>Tu línea no permite procesar esta compra.</span>
              </div>
              <span class="mx-3 text-muted d-none d-md-inline">|</span>
              <span class="text-body small">Documentos vencidos.</span>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  <?php } ?>

  <div class="col-sm-12" id="cardContado" <?php echo $_SESSION['Ecommerce-ClienteTipo'] == 'B2B' ? 'style="display: none;"' : ''; ?>>
    <div class="card shadow-sm border rounded">
      <div class="card-body p-4">
        <div class="pb-3 mb-3 border-bottom">
          <h5 class="font-weight-bold text-dark mb-1">Pago de contado</h5>
          <p class="text-muted small mb-0">Seleccione el método para completar tu compra mediante OpenPay</p>
        </div>

        <div class="row align-items-stretch mb-3">
          <!-- Debito / Credito -->
          <div class="col-sm-6">
            <div class="card h-100" style="height:225px; max-height:225px; border-radius: 1rem;">
              <div class="card-body d-flex flex-column p-2 pl-4">
                <div class="form-check">
                  <input class="form-check-input mt-3" onchange="CambioMetodoTarjetaTransferencia()" type="radio" name="metodoContado" id="inputRadioMetodoTarjeta" style=" transform: scale(1.5);accent-color: #c62828;cursor: pointer;" checked>
                  <label class="form-check-label h3 font-weight-bold mb-0 ml-2" for="inputRadioMetodoTarjeta" style="cursor: pointer;">
                    Tarjeta de débito o crédito
                  </label>
                  <p class="ml-2">Documentos USD o MXN</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Transferencia -->
          <div class="col-sm-6">
            <div class="card h-100" style="height:225px; max-height:225px; border-radius: 1rem;">
              <div class="card-body d-flex flex-column p-2 pl-4">
                <div class="form-check">
                  <input class="form-check-input mt-3" onchange="CambioMetodoTarjetaTransferencia()" type="radio" name="metodoContado" id="inputRadioMetodoTransferencia" style=" transform: scale(1.5);accent-color: #c62828;cursor: pointer;">
                  <label class="form-check-label h3 font-weight-bold mb-0 ml-2" for="inputRadioMetodoTransferencia" style="cursor: pointer;">
                    Transferencia interbancaria
                  </label>
                  <p class="ml-2">Documentos MXN</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row" style="font-size: 14px;" id="cardMetodoTarjeta">
          <div class="col-12">
            <div class="card shadow-sm border" style="border-radius: 1rem;">
              <div class="card-body p-4">
                <h6 class="font-weight-bold text-dark mb-1">Pago con tarjeta mediante OpenPay</h6>

                <!---TARJETA--->
                <div class="row">
                  <div class="col-4">
                    <div class="card-wrapper"></div>
                  </div>
                  <div class="col-8 d-flex align-items-center">
                    <form class="interactive-credit-card row">
                      <div class="form-group col-12 mb-1">
                        <div class="d-flex justify-content-end align-items-center py-2 px-2">
                          <span class="badge badge-pill badge-info px-3 py-1 font-weight-normal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 flex-shrink-0">
                              <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                              <circle cx="12" cy="12" r="2"></circle>
                              <path d="M6 12h.01M18 12h.01"></path>
                            </svg>
                            Monto máximo para pago con tarjeta: $200,000 MXN.
                          </span>
                        </div>
                      </div>
                      <div class="form-group col-12 mb-1">
                        <input class="form-control" type="text" id="number" name="number" placeholder="Número de tarjeta" required>
                      </div>
                      <div class="form-group col-12 mb-1">
                        <input class="form-control" type="text" id="name" name="name" placeholder="Nombre Completo" required>
                      </div>
                      <div class="form-group col-12 mb-1 col-sm-6">
                        <input class="form-control" type="text" id="expiry" name="expiry" placeholder="MM/YY" onkeyup="Expiracion(this)" required>
                        <input class="form-control" type="hidden" id="exp_month" name="exp_month" data-openpay-card="expiration_month">
                        <input class="form-control" type="hidden" id="exp_year" name="exp_year" data-openpay-card="expiration_year">
                      </div>
                      <div class="form-group col-12 mb-1 col-sm-6">
                        <input class="form-control" type="text" id="cvc" name="cvc" placeholder="CVC" required>
                      </div>
                      <?php
                      if (!class_exists('DetalleController')) {
                        include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Pedido/Detalle.Controller.php';
                      }
                      if (!class_exists("ProductoController")) {
                        include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Productos/Producto.Controller.php';
                      }
                      if (!class_exists("CategoriaController")) {
                        include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Categorias/Categoria.Controller.php';
                      }
                      if (!class_exists("FamiliasMSIController")) {
                        include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/FamiliasMSI/FamiliaMSI.Controller.php';
                      }
                      if (!class_exists('PedidoController')) {
                        include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Pedido/Pedido.Controller.php';
                      }

                      $DetalleControllerMSI = new DetalleController();
                      $ObjDetalleMSI = $DetalleControllerMSI->GetDetallePedido();
                      $ProductoControllerMSI = new ProductoController();
                      $CategoriaControllerMSI = new CategoriaController();
                      $FamiliasControllerMSI = new FamiliasMSIController();
                      $MontoControllerMSI = new FamiliasMSIController();
                      $SegmentoControllerMSI = new FamiliasMSIController();
                      $EsquemaControllerMSI = new FamiliasMSIController();

                      $MontoControllerMSI->filter = "";
                      $MontoControllerMSI->order = "";
                      $MontoMinimoMSI = $MontoControllerMSI->getMontoMinimo();
                      $dataMontoMinimo = 0;
                      if ($MontoMinimoMSI->count > 0) {
                        $dataMontoMinimo = $MontoMinimoMSI->records[0]->Monto;
                      }
                      $PedidoControllerMSI = new PedidoController;
                      $PedidoControllerMSI->filter = "WHERE id = " . $_SESSION["Ecommerce-PedidoKey"] . " ";
                      $PedidoControllerMSI->order = "";
                      $PedidoMSI = $PedidoControllerMSI->getBy();
                      $pedidoSubtotalMSI = $PedidoMSI->GetSubTotal();

                      $AutMSI = '';
                      $CountAuxMSI = 0;

                      if ($ObjDetalleMSI->count > 0) {
                        foreach ($ObjDetalleMSI->records as $key => $data) {
                          if ((!($data->ProductoCodigo == '') && $data->ProductoCodigoConfigurable == '') || (!($data->ProductoCodigo == '') && !($data->ProductoCodigoConfigurable == ''))) {
                            $ProductoControllerMSI->filter = "WHERE codigo = '" . trim($data->ProductoCodigo) . "'  ";
                            $ProductoControllerMSI->order = "";
                            $ObjProductoMSI = $ProductoControllerMSI->GetByProductosFijos();
                            $AutMSI = $ObjProductoMSI->ProductoSubcategoriaKey;
                          } else if (!($data->DetalleCodigoConfigurable == '')) {
                            $CategoriaControllerMSI->filter = "WHERE codigo = '" . trim($data->DetalleCodigoConfigurable) . "' ";
                            $CategoriaControllerMSI->order = "";
                            $ObjCategoriaMSI = $CategoriaControllerMSI->estructura();
                            $AutMSI = $ObjCategoriaMSI->SubcategoriaN1Key;
                          }

                          $FamiliasControllerMSI->filter = "WHERE familia = '" . trim($AutMSI) . "' AND (NOW() >= inicio AND NOW() <= fin) ";
                          $FamiliasControllerMSI->order = "";

                          $ObjFamiliasMSI = $FamiliasControllerMSI->get();

                          if ($ObjFamiliasMSI->count == 0) {
                            $CountAuxMSI++;
                          }
                        }
                      }

                      $CountSegMSI = 0;
                      $SegmentoControllerMSI->filter = "WHERE segmento = '" . $_SESSION['Ecommerce-ClienteSegmento'] . "' ";
                      $SegmentoControllerMSI->order = "";
                      $SegmentoMSI = $SegmentoControllerMSI->getSegmentos();

                      if ($SegmentoMSI->count > 0) {
                        $CountSegMSI++;
                      }

                      if ($CountAuxMSI == 0 && ($MontoMinimoMSI->count > 0 && $dataMontoMinimo > 0 && $pedidoSubtotalMSI >= $dataMontoMinimo) &&  $CountSegMSI > 0) {
                        $EsquemaControllerMSI->filter = "WHERE activo = 'si' ";
                        $EsquemaControllerMSI->order = "";
                        $EsquemaMSI = $EsquemaControllerMSI->getMeses();

                      ?>
                        <div class="form-group col-12 col-sm-6 text-center">
                          <select class="form-control" id="msi" name="msi">
                            <option value="" selected>Una sola exhibición</option>
                            <?php
                            if ($EsquemaMSI->count > 0) {
                              foreach ($EsquemaMSI->records as $rows) {
                            ?>
                                <option value="<?php echo $rows->Esquema ?>"><?php echo $rows->Esquema ?> meses sin intereses</option>
                            <?php }
                            } ?>
                          </select>
                        </div>
                      <?php } ?>
                    </form>
                  </div>
                </div>

                <!---Banner Tarjetas--->
                <div class="row mt-4">
                  <div class="col-8">
                    <h4 class="text-center">Tarjetas de débito</h4>
                    <div class="credit d-flex justify-content-center">
                      <img class="img-responsive" src="../../public/images/OpenPay/cards2.png">
                    </div>
                  </div>
                  <div class="col-4">
                    <h4>Tarjetas de crédito</h4>
                    <div class="debit">
                      <img class="img-responsive" src="../../public/images/OpenPay/cards1.png">
                    </div>
                  </div>
                </div>
              </div>

              <div class="card-footer bg-white">
                <div class="credit d-flex justify-content-between">
                  <span>Pago procesador por <img class="img-responsive" src="../../public/images/OpenPay/openpay.png" width="70"></span>
                  <span><img class="img-responsive" src="../../public/images/OpenPay/security.png" width="15"> Transacción segura</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row" style="font-size: 14px; display: none;" id="cardMetodoTransferencia">
          <div class="col-12">
            <div class="card shadow-sm border" style="border-radius: 1rem;">
              <div class="card-body p-4">
                <h6 class="font-weight-bold">Transferencia interbancaria mediante OpenPay</h6>
                <p>Documentos en MXN. Las instrucciones de pago se mostraran al continuar.</p>
                <p>Demostracion visual; sin datos bancarios reales.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between paddin-top-1x mt-4">
      <a class="btn btn-outline-secondary" number="2" onclick="addViewCheckout(this)">
        <i class="icon-arrow-left"></i><span class="hidden-xs-down">&nbsp;Referencias paquetería</span>
      </a>
      <a class="btn btn-primary" number="4" onclick="addViewCheckout(this)">
        <span class="hidden-xs-down">Resumen&nbsp;</span><i class="icon-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-datos-generar-codigo-verificacion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body" id="modal-body-generar-codigo-verificacion">
        <div class="col-12 col-md-3">
          <button type="button" class="btn btn-outline-info" onclick="Generar()">Generar codigo de verificación</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modal-datos-verificar-codigo-verificacion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body" id="modal-body-verificar-codigo-verificacion">
        <div class="col-12 mt-5 mb-3">
          <strong>
            <p>Por medida de seguridad se genero un token el cual ha sido enviado a su correo, por favor de ingresarlo.</p>
          </strong>
        </div>
        <div class="col-12">
          <label>Codigo de verificación</label>
          <input type="text" class="form-control" id="CodigoV" name="CodigoV">
        </div>
        <div class="col-12 mb-5">
          <button type="button" class="btn btn-warning btn-block" onclick="Verificar()">Validar codigo</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalScrollable" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalScrollableTitle">Cargando Espere</h5>
      </div>
      <div class="modal-body" id="exampleModalScrollablebody">
        <div class="row">
          <div class="col-md-8 offset-4">
            <div class="spinner-grow text-primary text-center" role="status"><span class="sr-only">Loading...</span> </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>