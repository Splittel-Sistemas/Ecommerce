<?php
if (!class_exists('DetalleController')) {
	include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Pedido/Detalle.Controller.php';
}
if (!class_exists("SubcategoriasN1Controller")) {
	include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Subcategorias/SubcategoriasN1.Controller.php';
}
if (!class_exists('PedidoController')) {
	include $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Pedido/Pedido.Controller.php';
}

$DetalleController = new DetalleController();
$Obj = $DetalleController->GetDetallePedido();

$total = 0;
if (isset($_SESSION["Ecommerce-PedidoKey"])) {
	$DetalleController->filter = "WHERE pedidokey = '" . $_SESSION["Ecommerce-PedidoKey"] . "' AND detalle_codigo = 'CTOENVIO' ";
	$DetalleController->order = "";
	$Obj_ = $DetalleController->GetByDetallePedido();
	if (isset($Obj_->DetalleSubtotal)) {
		$total = 1;
		$_SESSION['Ecommerce-CostoEnvio'] = 0;
	}
}

if (!function_exists('url_amigable')) {

	function url_amigable($url_tmp)
	{

		// Convertir a minúsculas y UTF-8
		$url_utf8 = mb_strtolower((string)($url_tmp ?? ''), 'UTF-8');

		// Reemplazar espacios y caracteres especiales
		$url_utf8 = str_replace(
			[' ', '&', "\r\n", "\n", '+'],
			'-',
			$url_utf8
		);

		// Convertir acentos y caracteres especiales a ASCII
		$url_utf8 = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $url_utf8);

		// Eliminar etiquetas HTML
		$url_utf8 = strip_tags($url_utf8);

		// Eliminar caracteres no permitidos
		$url = preg_replace('/[^a-z0-9-]/', '', $url_utf8);

		// Reemplazar guiones consecutivos
		$url = preg_replace('/-+/', '-', $url);

		// Eliminar guiones al inicio y final
		return trim($url, '-');
	}
}

?>

<a href="../Carrito/">
	<div id="item-custom-toolbar" class="<?php echo (isset($_SESSION['Ecommerce-ClienteKey']) && isset($movile)) ? 'item-custom-toolbar text-custom-toolbar' : '' ?>">
		<span class="cart-icon"><i class="icon-shopping-cart"></i><span class="count-label"> <?php echo $Obj->count - $total; ?> </span></span><span class="text-label">Carrito</span>
	</div>
</a>
<div class="toolbar-dropdown cart-dropdown widget-cart hidden-on-mobile tamano_carrito_resumen">
	<?php

	if ($Obj->count > 0) {
		foreach ($Obj->records as $key => $data) {
			$AlertStock = true;
			$StockClass = "h6 bg-default";
			if (!($data->ProductoCodigo == '') && $data->ProductoCodigoConfigurable == '') {
				# Producto Fijo		
				$ImgUrl = file_exists("../../public/images/img_spl/productos/" . $data->ProductoCodigo . "/thumbnail/" . $data->ProductoImgPrincipal . "")
					? "../../public/images/img_spl/productos/" . $data->ProductoCodigo . "/thumbnail/" . $data->ProductoImgPrincipal . ""
					: "../../public/images/img_spl/notfound.png"

	?>
				<!-- Entry-->
				<div class="entry">
					<div class="entry-thumb">
						<a href="../Productos/fijos.php?id_prd=<?php echo $data->ProductoCodigo; ?>&nom=<?php echo url_amigable($data->ProductoDescripcion); ?>">
							<img src="<?php echo $ImgUrl; ?>" alt="Product">
						</a>
					</div>
					<div class="entry-content">
						<h4 class="entry-title">
							<a href="../Productos/fijos.php?id_prd=<?php echo $data->ProductoCodigo; ?>&nom=<?php echo url_amigable($data->ProductoDescripcion); ?>"><?php echo $data->ProductoDescripcion; ?></a>
						</h4>
						<?php if (($_SESSION['CurrencySite'] == 'USD')) { ?>
							<span class="entry-meta"><?php echo $data->DetalleCantidad; ?> x $<?php echo $data->DetalleSubtotal; ?> USD</span>
						<?php } else { ?>
							<span class="entry-meta"><?php echo $data->DetalleCantidad; ?> x $<?php echo number_format(($data->DetalleSubtotal * $_SESSION['Ecommerce-WS-CurrencyRate']), 3); ?> MXN</span>
						<?php } ?>
					</div>
					<div class="entry-delete"><i class="icon-x" onclick="DeleteProducto(<?php echo $data->DetalleKey ?>, '<?php echo $data->DetalleCodigo ?>')"></i></div>
				</div>
			<?php
			} else if (!($data->ProductoCodigo == '') && !($data->ProductoCodigoConfigurable == '')) {
				# Producto Fijo-Configurable
				$SubcategoriasN1Controller = new SubcategoriasN1Controller();
				$SubcategoriasN1Controller->filter = "WHERE codigo = '" . $data->ProductoCodigoConfigurable . "' ";
				$SubcategoriaN1 = $SubcategoriasN1Controller->getBy();

				$ImgUrl = file_exists("../../public/images/img_spl/subsubcategorias/" . $SubcategoriaN1->GetDescripcion() . ".jpg")
					? "../../public/images/img_spl/subsubcategorias/" . $SubcategoriaN1->GetDescripcion() . ".jpg"
					: "../../public/images/img_spl/notfound.png"
			?>

				<!-- Entry-->
				<div class="entry">
					<div class="entry-thumb">
						<a href="../Productos/configurables.php?codigo=<?php echo $data->ProductoCodigoConfigurable; ?>">
							<img src="<?php echo $ImgUrl; ?>" alt="Product">
						</a>
					</div>
					<div class="entry-content">
						<h4 class="entry-title">
							<a href="../Productos/configurables.php?codigo=<?php echo $data->ProductoCodigoConfigurable; ?>"><?php echo $data->ProductoDescripcion; ?></a>
						</h4>
						<?php if (($_SESSION['CurrencySite'] == 'USD')) { ?>
							<span class="entry-meta"><?php echo $data->DetalleCantidad; ?> x $<?php echo $data->DetalleSubtotal; ?> USD</span>
						<?php } else { ?>
							<span class="entry-meta"><?php echo $data->DetalleCantidad; ?> x $<?php echo number_format(($data->DetalleSubtotal * $_SESSION['Ecommerce-WS-CurrencyRate']), 3); ?> MXN</span>
						<?php } ?>
					</div>
					<div class="entry-delete"><i class="icon-x" onclick="DeleteProducto(<?php echo $data->DetalleKey ?>, '<?php echo $data->DetalleCodigo ?>')"></i></div>
				</div>

			<?php
			} else if (!($data->DetalleCodigoConfigurable == '')) {
				# Producto Configurable
				$SubcategoriasN1Controller = new SubcategoriasN1Controller();
				$SubcategoriasN1Controller->filter = "WHERE codigo = '" . $data->DetalleCodigoConfigurable . "' ";
				$SubcategoriaN1 = $SubcategoriasN1Controller->getBy();

				$ImgUrl = file_exists("../../public/images/img_spl/subsubcategorias/" . $SubcategoriaN1->GetDescripcion() . ".jpg")
					? "../../public/images/img_spl/subsubcategorias/" . $SubcategoriaN1->GetDescripcion() . ".jpg"
					: "../../public/images/img_spl/notfound.png"
			?>
				<!-- Entry-->
				<div class="entry">
					<div class="entry-thumb">
						<a href="../Productos/configurables.php?codigo=<?php echo $data->DetalleCodigoConfigurable; ?>">
							<img src="<?php echo $ImgUrl; ?>" alt="Product">
						</a>
					</div>
					<div class="entry-content">
						<h4 class="entry-title">
							<a href="../Productos/configurables.php?codigo=<?php echo $data->DetalleCodigoConfigurable; ?>"><?php echo $data->ProductoConfigurableNombre; ?></a>
						</h4>
						<?php if (($_SESSION['CurrencySite'] == 'USD')) { ?>
							<span class="entry-meta"><?php echo $data->DetalleCantidad; ?> x $<?php echo $data->DetalleSubtotal; ?> USD</span>
						<?php } else { ?>
							<span class="entry-meta"><?php echo $data->DetalleCantidad; ?> x $<?php echo number_format(($data->DetalleSubtotal * $_SESSION['Ecommerce-WS-CurrencyRate']), 3); ?> MXN</span>
						<?php } ?>
					</div>
					<div class="entry-delete"><i class="icon-x" onclick="DeleteProducto(<?php echo $data->DetalleKey ?>, '<?php echo $data->DetalleCodigo ?>')"></i></div>
				</div>

	<?php
			}
		}
	}

	$pedidoSubtotal = 0;

	if (isset($_SESSION["Ecommerce-PedidoKey"])) {
		$PedidoController = new PedidoController;
		$PedidoController->filter = "WHERE id = " . $_SESSION["Ecommerce-PedidoKey"] . " ";
		$PedidoController->order = "";
		# obtención de subtotal iva y total del pedido actual
		$Pedido = $PedidoController->getBy();
		$pedidoSubtotal = $Pedido->GetSubTotal();
	}
	?>
	<div class="text-right">
		<?php if (($_SESSION['CurrencySite'] == 'USD')) { ?>
			<p class="text-gray-dark py-2 mb-0"><span class="text-muted">Subtotal:</span> &nbsp;<?php echo $pedidoSubtotal; ?> USD</p>
		<?php } else { ?>
			<p class="text-gray-dark py-2 mb-0"><span class="text-muted">Subtotal:</span> &nbsp;<?php echo number_format(($pedidoSubtotal * $_SESSION['Ecommerce-WS-CurrencyRate']), 3); ?> MXN</p>
		<?php } ?>
	</div>
	<div class="d-flex">
		<div class="pr-2 w-100"><a class="btn btn-primary btn-sm btn-block mb-0" href="../Carrito/">Ir al carrito</a></div>
		<?php if ($Obj->count > 0) { ?>
			<!-- <div class="pl-2 w-50"><a class="btn btn-primary btn-sm btn-block mb-0" href="../Checkout/">Pagar</a></div>  -->
		<?php } ?>
	</div>
</div>