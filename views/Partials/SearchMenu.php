<?php
if (!class_exists("Connection")) {
    include $_SERVER["DOCUMENT_ROOT"] . '/fibra-optica/models/Tools/Connection.php';
}

function url_amigable($texto)
{
    $texto = mb_strtolower((string)($texto ?? ''), 'UTF-8');
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-');
}

function resaltarCoincidencias($textoBusqueda, $textoOriginal)
{
    $palabras = preg_split('/\s+/u', trim($textoBusqueda));
    $palabras = array_filter($palabras, function ($palabra) {
        return $palabra !== '';
    });

    if (empty($palabras)) {
        return $textoOriginal;
    }

    $palabras = array_map(function ($palabra) {
        return preg_quote($palabra, '/');
    }, $palabras);
    $expresionRegular = '/(' . implode('|', $palabras) . ')/iu';

    return preg_replace(
        $expresionRegular,
        '<span style="background-color:yellow;">$1</span>',
        $textoOriginal
    );
}

function obtenerVariantes(string $palabra): array
{
    $palabra = mb_strtolower(trim($palabra), 'UTF-8');
    $variantes = [$palabra];

    if (preg_match('/ces$/u', $palabra)) {
        $variantes[] = preg_replace('/ces$/u', 'z', $palabra);
    } elseif (preg_match('/(ores|ones|ales|iles|eses|ajes|eres)$/u', $palabra)) {
        $variantes[] = mb_substr($palabra, 0, -2, 'UTF-8');
    } elseif (mb_strlen($palabra) > 3 && str_ends_with($palabra, 's')) {
        $variantes[] = mb_substr($palabra, 0, -1, 'UTF-8');
    }

    return array_unique($variantes);
}

$arraySubCategorias = [];
$arrayProductos = [];
$arrayConfigurables = [];
$arrayBlog = [];
$arrayCursos = [];
$arrayCategoriasMasVendidas = [];
$arrayProductosMasVendidos = [];

$connection = new Connection();
$mysqli = $connection->conexion();

$descripcionBusqueda = isset($_POST["Descripcion"]) ? mysqli_real_escape_string($mysqli, $_POST["Descripcion"]) : '';
$descripcionBusqueda = preg_replace(
    '/^[\s\-\+\*"\',().\/:]+|[\s\-\+\*"\',().\/:]+$/u',
    '',
    $descripcionBusqueda
);

if (trim($descripcionBusqueda) != '') {

    $likeFijo = "";
    $likeConfigurable = "";
    $likeSubCategoria = "";
    $likeCurso = "";
    $likeBlog = "";
    $palabrasClave = preg_split('/\s+/u', trim($descripcionBusqueda));
    $primeraPalabra = true;
    $likeFijoPrimeraPalabra = '';
    $likeConfigurablePrimeraPalabra = '';
    $likeConfigurablePrimeraPalabra2 = '';
    $likeConfigurablePrimeraPalabra3 = '';
    foreach ($palabrasClave as $palabra) {
        if ($palabra != ""  && $palabra != "de" && $palabra != "DE" && $palabra != "O" && $palabra != "o" && $palabra != "para" && $palabra != "PARA" && $palabra != "con" && $palabra != "CON") {
            $palabra = preg_replace(
                '/^[\s\-\+\*"\',().\/:]+|[\s\-\+\*"\',().\/:]+$/u',
                '',
                $palabra
            );
            if ($palabra !== "" && !in_array(mb_strtolower($palabra), ['de', 'o', 'para', 'con'])) {
                $variantes = obtenerVariantes($palabra);

                if ($primeraPalabra) {
                    $likeFijoPrimeraPalabra = "CASE WHEN cp.desc_producto LIKE '" . $palabra . "%' THEN 130 ELSE 0 END +";
                    $likeConfigurablePrimeraPalabra = "CASE WHEN bc.descripcion LIKE '" . $palabra . "%' THEN 130 ELSE 0 END +";
                    $likeConfigurablePrimeraPalabra2 = "CASE WHEN msn1.desc_subcategoria LIKE '" . $palabra . "%' THEN 130 ELSE 0 END +";
                    $likeConfigurablePrimeraPalabra3 = "CASE WHEN t17.t17_f003 LIKE '" . $palabra . "%' THEN 130 ELSE 0 END +";
                    $primeraPalabra = false;
                }

                foreach ($variantes as $variante) {
                    $likeFijo .= $variante . "* ";
                    $likeConfigurable .= " OR desc_subcategoria LIKE '%" . $variante . "%'";
                    $likeSubCategoria .= " OR descripcion LIKE '%" . $variante . "%' ";
                    $likeCurso .= " OR mce.title1 LIKE '%" . $variante . "%'";
                    $likeBlog .= " OR titulo LIKE '%" . $variante . "%'";
                }
            }
        }
    }

    $subCategoria = $mysqli->query("SELECT * FROM menu_principal WHERE (id_categoria = '" . $descripcionBusqueda . "'" . $likeSubCategoria . ") AND nivel=2 AND activo='si' ");
    while ($fila = $subCategoria->fetch_assoc()) {
        $img = file_exists("../../public/images/img_spl/subcategorias/" . $fila['imagen'])
            ? "../../public/images/img_spl/subcategorias/" . $fila['imagen']
            : "../../public/images/img_spl/notfound.png";

        $arraySubCategorias[] = [
            'url' => "/fibra-optica/views/Productos/categorias.php?id_sbct=" . $fila['id'] . "&nom=" . url_amigable($fila['descripcion']),
            'img' => $img,
            'descripcion' => resaltarCoincidencias($descripcionBusqueda, $fila['descripcion']),
            'cardcode' => 'Mirar Categoria'
        ];
    }

    $productosConfigurables = $mysqli->query("SELECT
            bc.codigo_configurable AS codigo,
            '' AS categoria,
            bc.descripcion AS descripcion,
            msn.folder_name AS imagen,
            bc.parametros AS parametros,
            (
                CASE
                    WHEN bc.descripcion = '" . $descripcionBusqueda . "'
                        THEN 150
                        ELSE 0
                END

                +

                CASE
                    WHEN bc.descripcion LIKE '" . $descripcionBusqueda . "%'
                        THEN 140
                        ELSE 0
                END

                +

                    " . $likeConfigurablePrimeraPalabra . "

                CASE
                    WHEN bc.descripcion LIKE '% " . $descripcionBusqueda . "%'
                        THEN 120
                        ELSE 0
                END

                +

                CASE
                    WHEN bc.descripcion LIKE '%" . $descripcionBusqueda . "%'
                        THEN 100
                        ELSE 0
                END

                +

                CASE
                    WHEN bc.codigo_configurable LIKE '%" . $descripcionBusqueda . "%'
                        THEN 90
                        ELSE 0
                END

                +

                CASE
                    WHEN MATCH(bc.descripcion)
                        AGAINST('" . $likeFijo . "' IN BOOLEAN MODE) > 0
                        THEN 50 + MATCH(bc.descripcion)
                            AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                        ELSE 10
                END
            ) AS relevancia
        FROM busqueda_configurables bc
        INNER JOIN menu_subcategorias_n1 msn ON bc.codigo_configurable = msn.codigo AND msn.activo = 'si' AND msn.id_subcategoria IN ('S000014', 'S000019', 'S000020', 'S000029', 'S000034', 'S000035', 'S000036')
        WHERE (
                MATCH(bc.descripcion)
                AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                OR bc.descripcion LIKE '%" . $descripcionBusqueda . "%'
            )

        UNION ALL

        SELECT 
            msn1.codigo,
            '' AS categoria,
            msn1.desc_subcategoria AS descripcion, 
            msn1.folder_name AS imagen,
            '' AS parametros,
            (
                CASE
                    WHEN msn1.desc_subcategoria = '" . $descripcionBusqueda . "'
                        THEN 150
                        ELSE 0
                END

                +

                CASE
                    WHEN msn1.desc_subcategoria LIKE '" . $descripcionBusqueda . "%'
                        THEN 140
                        ELSE 0
                END

                +

                    " . $likeConfigurablePrimeraPalabra2 . "

                CASE
                    WHEN msn1.desc_subcategoria LIKE '% " . $descripcionBusqueda . "%'
                        THEN 120
                        ELSE 0
                END

                +

                CASE
                    WHEN msn1.desc_subcategoria LIKE '%" . $descripcionBusqueda . "%'
                        THEN 100
                        ELSE 0
                END

                +

                CASE
                    WHEN msn1.id_subcategoria LIKE '%" . $descripcionBusqueda . "%'
                        THEN 90
                        ELSE 0
                END

                +

                CASE
                    WHEN MATCH(msn1.desc_subcategoria)
                        AGAINST('" . $likeFijo . "' IN BOOLEAN MODE) > 0
                        THEN 50 + MATCH(msn1.desc_subcategoria)
                            AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                        ELSE 10
                END
            ) AS relevancia
        FROM menu_subcategorias_n1 msn1
            WHERE (
                MATCH(msn1.desc_subcategoria)
                AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                OR msn1.desc_subcategoria LIKE '%" . $descripcionBusqueda . "%'
            )
            AND msn1.activo='si'
            AND msn1.id_subcategoria IN ('S000014', 'S000019', 'S000020', 'S000029', 'S000034', 'S000035', 'S000036')

        UNION

        (
            SELECT * FROM (
                SELECT
                    msn2.codigo AS codigo,
                    msn2.desc_subcategoria AS categoria,
                    t17.t17_f003 AS descripcion,
                    msn2.folder_name AS imagen,
                    '' AS parametros,
                    (
                        CASE
                            WHEN t17.t17_f003 = '" . $descripcionBusqueda . "'
                                THEN 150
                                ELSE 0
                        END

                        +

                        CASE
                            WHEN t17.t17_f003 LIKE '" . $descripcionBusqueda . "%'
                                THEN 140
                                ELSE 0
                        END

                        +

                            " . $likeConfigurablePrimeraPalabra3 . "

                        CASE
                            WHEN t17.t17_f003 LIKE '% " . $descripcionBusqueda . "%'
                                THEN 120
                                ELSE 0
                        END

                        +

                        CASE
                            WHEN t17.t17_f003 LIKE '%" . $descripcionBusqueda . "%'
                                THEN 100
                                ELSE 0
                        END

                        +

                        CASE
                            WHEN msn2.id_subcategoria LIKE '%" . $descripcionBusqueda . "%'
                                THEN 90
                                ELSE 0
                        END

                        +

                        CASE
                            WHEN MATCH(t17.t17_f003)
                                AGAINST('" . $likeFijo . "' IN BOOLEAN MODE) > 0
                                THEN 50 + MATCH(t17.t17_f003)
                                    AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                                ELSE 10
                        END
                    ) AS relevancia
                FROM t17_nombres_productos_configurables t17
                    INNER JOIN menu_subcategorias_n1 msn2
                        ON t17.t17_f002 = msn2.codigo AND msn2.activo = 'si'
                        AND msn2.id_subcategoria NOT IN ('S000014', 'S000019', 'S000020', 'S000029', 'S000034', 'S000035', 'S000036')
                    WHERE (
                        MATCH(t17.t17_f003)
                        AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                        OR t17.t17_f003 LIKE '%" . $descripcionBusqueda . "%'
                    )
                ORDER BY relevancia DESC
            ) AS resultados
            GROUP BY codigo, relevancia
            ORDER BY relevancia DESC
        )

        ORDER BY relevancia DESC
        ");
    while ($fila = $productosConfigurables->fetch_assoc()) {
        $url = "/fibra-optica/views/Productos/configurables.php?codigo=" . $fila['codigo'] . $fila['parametros'];
        $img = file_exists("../../public/images/img_spl/subsubcategorias/" . $fila['imagen'] . ".jpg")
            ? "../../public/images/img_spl/subsubcategorias/" . $fila['imagen'] . ".jpg"
            : "../../public/images/img_spl/notfound.png";

        $descripcion = preg_replace('/\b(?:de\s+)?\d+\s+metro(?:s|\s*\(s\))?/i', '', $fila['descripcion']);

        $arrayConfigurables[] = [
            'url' => $url,
            'img' => $img,
            'descripcion' => resaltarCoincidencias($descripcionBusqueda, $descripcion),
            'cardcode' => '<span style="color: #c62828">Configuralo</span> ' . ($fila['categoria'] !== '' ? '(' . $fila['categoria'] . ')' : '')
        ];
    }

    $productosFijos = $mysqli->query("SELECT
            'fijo' AS tipo,
            cp.codigo AS codigo,
            cp.desc_producto AS descripcion,
            cp.img_principal AS imagen,
            (
                CASE
                    WHEN cp.desc_producto = '" . $descripcionBusqueda . "'
                        THEN 150
                        ELSE 0
                END

                +

                CASE
                    WHEN cp.desc_producto LIKE '" . $descripcionBusqueda . "%'
                        THEN 140
                    ELSE 0
                END

                +

                CASE
                    WHEN cp.desc_producto LIKE '%" . $descripcionBusqueda . "%'
                        THEN 100
                        ELSE 0
                END

                +

                CASE
                    WHEN cp.codigo LIKE '%" . $descripcionBusqueda . "%'
                        THEN 90
                        ELSE 0
                END

                +
                
                CASE
                    WHEN MATCH(cp.desc_producto)
                        AGAINST('" . $likeFijo . "' IN BOOLEAN MODE) > 0
                        THEN 50 + MATCH(cp.desc_producto)
                            AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                        ELSE 10
                END
            ) AS relevancia
        FROM catalogo_productos cp
        LEFT JOIN menu_subcategorias ms ON cp.subcategoria = ms.id_subcategoria AND ms.activo = 'si'
        WHERE (
                MATCH(cp.desc_producto)
                AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                OR cp.desc_producto LIKE '%" . $descripcionBusqueda . "%'
                OR cp.codigo LIKE '%" . $descripcionBusqueda . "%'
            )
            AND cp.activo='si' AND (cp.codigo_configurable='' OR cp.configurablefijo='si')
            AND ms.id_subcategoria IS NOT NULL

        UNION ALL

        SELECT
            'configurable' AS tipo,
            msn1.codigo,
            msn1.desc_subcategoria AS descripcion, 
            msn1.folder_name AS imagen,
            (
                CASE
                    WHEN msn1.desc_subcategoria = '" . $descripcionBusqueda . "'
                        THEN 150
                        ELSE 0
                END

                +

                CASE
                    WHEN msn1.desc_subcategoria LIKE '" . $descripcionBusqueda . "%'
                        THEN 140
                        ELSE 0
                END

                +

                    " . $likeConfigurablePrimeraPalabra2 . "

                CASE
                    WHEN msn1.desc_subcategoria LIKE '% " . $descripcionBusqueda . "%'
                        THEN 120
                        ELSE 0
                END

                +

                CASE
                    WHEN msn1.desc_subcategoria LIKE '%" . $descripcionBusqueda . "%'
                        THEN 100
                        ELSE 0
                END

                +

                CASE
                    WHEN msn1.id_subcategoria LIKE '%" . $descripcionBusqueda . "%'
                        THEN 90
                        ELSE 0
                END

                +

                CASE
                    WHEN MATCH(msn1.desc_subcategoria)
                        AGAINST('" . $likeFijo . "' IN BOOLEAN MODE) > 0
                        THEN 50 + MATCH(msn1.desc_subcategoria)
                            AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                    ELSE 10
                END
            ) AS relevancia
        FROM menu_subcategorias_n1 msn1
            WHERE (
                MATCH(msn1.desc_subcategoria)
                AGAINST('" . $likeFijo . "' IN BOOLEAN MODE)
                OR msn1.desc_subcategoria LIKE '%" . $descripcionBusqueda . "%'
            )
            AND msn1.activo='si'
            AND msn1.id_subcategoria NOT IN ('S000014', 'S000019', 'S000020', 'S000029', 'S000034', 'S000035', 'S000036')

        ORDER BY relevancia DESC
        ");

    while ($fila = $productosFijos->fetch_assoc()) {
        if ($fila['tipo'] == 'fijo') {
            $img = file_exists("../../public/images/img_spl/productos/" . $fila['codigo'] . "/thumbnail/" . $fila['imagen'])
                ? "../../public/images/img_spl/productos/" . $fila['codigo'] . "/thumbnail/" . $fila['imagen']
                : "../../public/images/img_spl/notfound.png";

            $arrayProductos[] = [
                'url' => '/fibra-optica/views/Productos/fijos.php?id_prd=' . urlencode($fila['codigo']) . '&nom=' . url_amigable($fila['descripcion']),
                'img' => $img,
                'descripcion' => resaltarCoincidencias($descripcionBusqueda, $fila['descripcion']),
                'cardcode' => resaltarCoincidencias($descripcionBusqueda, $fila['codigo'])
            ];
        } else {
            $url = "/fibra-optica/views/Productos/configurables.php?codigo=" . $fila['codigo'];
            $img = file_exists("../../public/images/img_spl/subsubcategorias/" . $fila['imagen'] . ".jpg")
                ? "../../public/images/img_spl/subsubcategorias/" . $fila['imagen'] . ".jpg"
                : "../../public/images/img_spl/notfound.png";

            $arrayProductos[] = [
                'url' => $url,
                'img' => $img,
                'descripcion' => resaltarCoincidencias($descripcionBusqueda, $fila['descripcion']),
                'cardcode' => 'Configuralo'
            ];
        }
    }

    $cursos = $mysqli->query("SELECT mce.id, mce.title, mce.title1, mce.link, mce.fecha, mc.img_general FROM menu_capacitaciones_eventos mce LEFT JOIN menu_cursos mc ON mce.id_curso = mc.id WHERE (title1 = '" . $descripcionBusqueda . "'" . $likeCurso . ") AND mce.activo = 'si' AND mce.start > CURDATE()");
    while ($fila = $cursos->fetch_assoc()) {
        $img = $fila['title'] == 'Develop' ? '../../public/images/img_spl/cursos/' . $fila['img_general'] : '../../public/images/img_spl/capacitaciones/Redlives_Banner1.jpg';
        $img = file_exists($img) ? $img : "../../public/images/img_spl/notfound.png";

        $arrayCursos[] = [
            'url' => $fila['link'],
            'img' => $img,
            'descripcion' => resaltarCoincidencias($descripcionBusqueda, $fila['title1']),
            'cardcode' => $fila['fecha']
        ];
    }

    $blogs = $mysqli->query("SELECT id,img,fecha,comillas,titulo  FROM menu_blog WHERE (titulo = '" . $descripcionBusqueda . "'" . $likeBlog . ") AND activo = 'si' AND (pagina='Fibremex' OR pagina='ambas') ORDER BY fecha DESC");
    while ($fila = $blogs->fetch_assoc()) {
        $img = file_exists("../../public/images/img_spl/blog/" . $fila['img'])
            ? "../../public/images/img_spl/blog/" . $fila['img']
            : "../../public/images/img_spl/notfound.png";

        $formatter = new IntlDateFormatter(
            'es_MX',
            IntlDateFormatter::LONG,
            IntlDateFormatter::NONE,
            'America/Mexico_City'
        );

        $arrayBlog[] = [
            'url' => "/fibra-optica/views/Blog/detalle.php?id=" . $fila['id'] . "&nom=" . $fila['comillas'],
            'img' => $img,
            'descripcion' => resaltarCoincidencias($descripcionBusqueda, $fila['titulo']),
            'cardcode' => $formatter->format(new DateTime($fila['fecha']))
        ];
    }
}

$ultimosProductosVendidos = $mysqli->query("SELECT
        CASE
            WHEN cp.codigo_configurable = ''
                OR cp.configurablefijo = 'si'
            THEN 'fijo'
            ELSE 'config'
        END AS tipo,
        CASE
            WHEN cp.codigo_configurable = ''
                OR cp.configurablefijo = 'si'
            THEN cp.codigo
            ELSE msn.codigo
        END AS codigo,
        CASE
            WHEN cp.codigo_configurable = ''
                OR cp.configurablefijo = 'si'
            THEN cp.desc_producto
            ELSE msn.desc_subcategoria
        END AS descripcion,
        CASE
            WHEN cp.codigo_configurable = ''
                OR cp.configurablefijo = 'si'
            THEN cp.img_principal
            ELSE msn.folder_name
        END AS imagen,
        CASE
            WHEN cp.codigo_configurable = ''
                OR cp.configurablefijo = 'si'
            THEN (SELECT id_menu FROM u_menu_subcategorias WHERE id_subcategoria = cp.subcategoria LIMIT 1)
            ELSE (SELECT id_menu FROM u_menu_subcategorias WHERE id_subcategoria = msn.id_subcategoria LIMIT 1)
        END AS categoria,
        COUNT(*) AS cantidad
    FROM cotizacion_encabezado ce
    INNER JOIN cotizacion_detalle cd
        ON ce.id = cd.id_cotizacion
        AND cd.activo = 'si'
    LEFT JOIN catalogo_productos cp
        ON cp.codigo = cd.codigo
    LEFT JOIN menu_subcategorias_n1 msn
        ON (msn.codigo = cp.codigo_configurable || msn.codigo = cd.code_configurable)
    WHERE
        ce.estatus = 'C'
        AND ce.fecha >= CURDATE() - INTERVAL 30 DAY
        AND ce.fecha < CURDATE() + INTERVAL 1 DAY
    GROUP BY
        codigo,
        descripcion
    ORDER BY cantidad DESC");

while ($fila = $ultimosProductosVendidos->fetch_assoc()) {
    if ($fila['tipo'] == 'fijo') {
        $img = file_exists("../../public/images/img_spl/productos/" . $fila['codigo'] . "/thumbnail/" . $fila['imagen'])
            ? "../../public/images/img_spl/productos/" . $fila['codigo'] . "/thumbnail/" . $fila['imagen']
            : "../../public/images/img_spl/notfound.png";

        $arrayProductosMasVendidos[] = [
            'url' => '/fibra-optica/views/Productos/fijos.php?id_prd=' . urlencode($fila['codigo']) . '&nom=' . url_amigable($fila['descripcion']),
            'img' => $img,
            'descripcion' => $fila['descripcion'],
            'cardcode' => $fila['codigo']
        ];
    } else {
        $url = "/fibra-optica/views/Productos/configurables.php?codigo=" . $fila['codigo'];
        $img = file_exists("../../public/images/img_spl/subsubcategorias/" . $fila['imagen'] . ".jpg")
            ? "../../public/images/img_spl/subsubcategorias/" . $fila['imagen'] . ".jpg"
            : "../../public/images/img_spl/notfound.png";

        $arrayCategoriasMasVendidas[] = [
            'url' => $url,
            'img' => $img,
            'descripcion' => $fila['descripcion'],
            'cardcode' => $fila['codigo']
        ];
    }
}

$connection->closeConnection();

$pestañaActiva = 'masVentas';

if (count($arrayProductos) > 0) {
    $pestañaActiva = 'productos';
} elseif (count($arrayConfigurables) > 0) {
    $pestañaActiva = 'configurables';
} elseif (count($arraySubCategorias) > 0) {
    $pestañaActiva = 'categorias';
}
?>

<div class="row">
    <div class="col-12">
        <!-- PANEL DE RESULTADOS -->
        <div id="panelResultados" class="live-search-panel" style="display:block;">
            <!-- PESTAÑAS -->
            <div class="live-search-tabs">
                <ul class="nav nav-tabs" id="tabsResultados" role="tablist">
                    <li class="nav-item <?php echo ($pestañaActiva == 'masVentas') ? 'active' : '' ?>">
                        <a class="nav-link <?php echo ($pestañaActiva == 'masVentas') ? 'active' : '' ?>" data-toggle="tab" href="#resProductosTop" role="tab">
                            <i class="fas fa-box"></i> Mas Vendidos <span><?php echo count($arrayCategoriasMasVendidas) + count($arrayProductosMasVendidos); ?></span>
                        </a>
                    </li>
                    <li class="nav-item <?php echo ($pestañaActiva == 'productos') ? 'active' : '' ?>">
                        <a class="nav-link <?php echo ($pestañaActiva == 'productos') ? 'active' : '' ?>" data-toggle="tab" href="#resProductos" role="tab">
                            <i class="fas fa-box"></i> Productos <span><?php echo count($arrayProductos); ?></span>
                        </a>
                    </li>
                    <li class="nav-item <?php echo ($pestañaActiva == 'configurables') ? 'active' : '' ?> <?php echo count($arrayConfigurables) > 0 ? 'BusquedaConfigurables' : ''; ?>">
                        <a class="nav-link <?php echo ($pestañaActiva == 'configurables') ? 'active' : '' ?>" data-toggle="tab" href="#resConfigurables" role="tab">
                            <i class="fas fa-box"></i> Configuralos <span><?php echo count($arrayConfigurables); ?></span>
                        </a>
                    </li>
                    <li class="nav-item <?php echo ($pestañaActiva == 'categorias') ? 'active' : '' ?>">
                        <a class="nav-link <?php echo ($pestañaActiva == 'categorias') ? 'active' : '' ?>" data-toggle="tab" href="#resSubCategorias" role="tab">
                            <i class="fas fa-box"></i> Categorias <span><?php echo count($arraySubCategorias); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#resCursos" role="tab">
                            <i class="fas fa-box"></i> Cursos <span><?php echo count($arrayCursos); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#resBlog" role="tab">
                            <i class="fas fa-box"></i> Blog <span><?php echo count($arrayBlog); ?></span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CONTENIDO -->
            <div class="tab-content live-search-content" style="padding: 10px 24px;">
                <div class="tab-pane <?php echo ($pestañaActiva == 'masVentas') ? 'show active' : '' ?>" id="resProductosTop" role="tabpanel">
                    <div class="top-products-header">
                        <h6>Explora por Categoría</h6>
                    </div>

                    <div class="top-products-grid">
                        <?php
                        foreach ($arrayCategoriasMasVendidas as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>"
                                class="top-product-card">
                                <div class="top-product-image">
                                    <img src="<?php echo $obj['img']; ?>" alt="<?php echo $obj['cardcode']; ?>">
                                </div>
                                <h6 class="top-product-name">
                                    <?php echo $obj['descripcion']; ?>
                                </h6>
                            </a>
                        <?php
                        }
                        ?>
                    </div>

                    <div class="top-products-header">
                        <h6>Favoritos de esta semana</h6>
                    </div>

                    <div class="top-products-grid">
                        <?php
                        foreach ($arrayProductosMasVendidos as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>"
                                class="top-product-card">
                                <div class="top-product-image">
                                    <img src="<?php echo $obj['img']; ?>" alt="<?php echo $obj['cardcode']; ?>">
                                </div>
                                <h6 class="top-product-name">
                                    <?php echo $obj['descripcion']; ?>
                                </h6>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- PRODUCTOS -->
                <div class="tab-pane <?php echo ($pestañaActiva == 'productos') ? 'show active' : '' ?>" id="resProductos" role="tabpanel">
                    <div class="result-list">
                        <?php
                        foreach ($arrayProductos as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>" style="text-decoration: none;">
                                <div class="result-item">
                                    <div class="result-image">
                                        <img src="<?php echo $obj['img']; ?>" alt="">
                                    </div>
                                    <div class="result-description">
                                        <h6><?php echo $obj['descripcion']; ?></h6>
                                        <p><?php echo $obj['cardcode']; ?></p>
                                    </div>
                                    <div class="result-arrow">&gt;</div>
                                </div>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- CONFIGURABLES -->
                <div class="tab-pane <?php echo ($pestañaActiva == 'configurables') ? 'show active' : '' ?>" id="resConfigurables" role="tabpanel">
                    <div class="result-list">
                        <?php
                        foreach ($arrayConfigurables as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>" style="text-decoration: none;">
                                <div class="result-item">
                                    <div class="result-image">
                                        <img src="<?php echo $obj['img']; ?>" alt="">
                                    </div>
                                    <div class="result-description">
                                        <h6><?php echo $obj['descripcion']; ?></h6>
                                        <p><?php echo $obj['cardcode']; ?></p>
                                    </div>
                                    <div class="result-arrow">&gt;</div>
                                </div>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- SUBCATEGORIAS -->
                <div class="tab-pane <?php echo ($pestañaActiva == 'categorias') ? 'show active' : '' ?>" id="resSubCategorias" role="tabpanel">
                    <div class="result-list">
                        <?php
                        foreach ($arraySubCategorias as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>" style="text-decoration: none;">
                                <div class="result-item">
                                    <div class="result-image">
                                        <img src="<?php echo $obj['img']; ?>" alt="">
                                    </div>
                                    <div class="result-description">
                                        <h6><?php echo $obj['descripcion']; ?></h6>
                                        <p><?php echo $obj['cardcode']; ?></p>
                                    </div>
                                    <div class="result-arrow">&gt;</div>
                                </div>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- CURSOS -->
                <div class="tab-pane" id="resCursos" role="tabpanel">
                    <div class="result-list">
                        <?php
                        foreach ($arrayCursos as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>" style="text-decoration: none;">
                                <div class="result-item">
                                    <div class="result-image">
                                        <img src="<?php echo $obj['img']; ?>" alt="">
                                    </div>
                                    <div class="result-description">
                                        <h6><?php echo $obj['descripcion']; ?></h6>
                                        <p><?php echo $obj['cardcode']; ?></p>
                                    </div>
                                    <div class="result-arrow">&gt;</div>
                                </div>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- BLOGS -->
                <div class="tab-pane" id="resBlog" role="tabpanel">
                    <div class="result-list">
                        <?php
                        foreach ($arrayBlog as $obj) {
                        ?>
                            <a href="<?php echo $obj['url']; ?>" style="text-decoration: none;">
                                <div class="result-item">
                                    <div class="result-image">
                                        <img src="<?php echo $obj['img']; ?>" alt="">
                                    </div>
                                    <div class="result-description">
                                        <h6><?php echo $obj['descripcion']; ?></h6>
                                        <p><?php echo $obj['cardcode']; ?></p>
                                    </div>
                                    <div class="result-arrow">&gt;</div>
                                </div>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- PIE -->
            <div class="live-search-footer">
                <span><?php echo count($arrayCategoriasMasVendidas) + count($arrayProductosMasVendidos) + count($arraySubCategorias) + count($arrayProductos) + count($arrayConfigurables) + count($arrayBlog) + count($arrayCursos); ?> resultados</span>
            </div>
        </div>
    </div>
</div>