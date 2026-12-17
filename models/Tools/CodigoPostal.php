<?php

include_once $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Tools/Estados.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/fibra-optica/models/Tools/Municipios.php';

$estado = '';
$municipio = '';
$colonia = '';
$slug = '';
$coloniaBusqueda = isset($_POST['colonia']) ? $_POST['colonia'] : '';

if (isset($_POST['codigo_postal'])) {
    $codigoPostal = trim($_POST['codigo_postal']);

    $url = "https://postali.app/api/v1/mx/cp/" . $codigoPostal;
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => TRUE,
        CURLOPT_HTTPGET => TRUE,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => FALSE,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json'
        ]
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);

    curl_close($curl);

    if ($httpCode == 200) {
        $data = json_decode($response, true);
        $estado = $data['estado'];
        $municipio = $data['municipio'];
        $slug = $data['estado_slug'];
        foreach ($data['asentamientos'] as $asentamiento) {
            if ($asentamiento['nombre'] == $coloniaBusqueda) {
                $seleccion = 'selected';
            } else {
                $seleccion = '';
            }
            $colonia .= '<option value="' . $asentamiento['nombre'] . '" ' . $seleccion . '>' . $asentamiento['nombre'] . '</option>';
        }
    }
}

$res = [];

if ($estado != '' && $municipio != '' && $slug != '' && $colonia != '') {
    $estadosModelo = new Estados();
    $estados = $estadosModelo->CountryWithCitys['Mexico'];

    foreach ($estados as $indice => $estadoActual) {
        if ($estadoActual['slug'] == $slug) {
            $res = $estadoActual;
        }
    }

    if (!empty($res)) {
        $municipioModel = new Municipios();
        $listaMunicipios = $municipioModel->Municipios[$res['value']];
        $res['municipios'] = '';

        foreach ($listaMunicipios as $municipioActual) {
            if ($municipioActual == $municipio) {
                $seleccion = 'selected';
            } else {
                $seleccion = '';
            }
            $res['municipios'] .= '<option value="' . $municipioActual . '" ' . $seleccion . '>' . $municipioActual . '</option>';
        }

        $res['colonia'] = $colonia;
    }
}

echo json_encode($res);
