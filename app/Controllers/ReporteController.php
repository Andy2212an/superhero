<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Exception;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;
use CodeIgniter\Config;

class ReporteController extends BaseController{

  
  public function getReport1() { 
    $html = view( 'reportes/reporte1'); //Datos convertir en PDF

    $html2PDF = new Html2Pdf(); //Libreria
    $html2PDF->writeHTML($html);  //Contenido

    //Definir el tipo de archivo que debera renderizar la vista (navegador)
    $this->response->setHeader( 'Content-Type', 'application/pdf');

    $html2PDF->output();  //Generación
  }

  public function getReport2() {
    $data = [
      "area"      => "Sistemas",
      "autor"     => "Andy Uriol Aquije",
      "productos" => [
        ["id" => 1, "descripcion" => "Monitor", "precio"=> 750],
        ["id" => 2, "descripcion" => "Impresora", "precio"=> 500],
        ["id" => 3, "descripcion"=> "WebCam", "precio"=> 220],
      ],
      "estilos" => view('reportes/estilos')
    ];

    $html = view('reportes/reporte2', $data);

    try{
      $html2PDF = new Html2Pdf( 'P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
      $html2PDF->writeHTML($html);

      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-Finanzas.pdf');
      //exit(); //Opcinal
    }
    catch(Html2PdfException $e){
      $html2PDF->clean();
      $formatter = new ExceptionFormatter( $e);
      echo $formatter->getMessage();
    }
  }
  public function getReport3() {

    $cn = \Config\Database::connect(); //Accesp BD

    $query = "
    SELECT 
      SH.id,
      SH.superhero_name,
      SH.full_name,
      PB.publisher_name,
      AL.alignment
      FROM superhero SH
      LEFT JOIN publisher PB ON SH.publisher_id = PB.id
      LEFT JOIN alignment AL ON SH.alignment_id = AL.id
      ORDER BY 4
      LIMIT 100;
    ";
    $rows = $cn->Query($query); // Ejecutar consulta
    $data = [
    "rows" => $rows->getResultArray(),
    "estilos" => view('reportes/estilos')
    ];
 //Almacenar los datos en un arreglo

    $html = view('reportes/reporte3', $data);
    
    try{
      $html2PDF = new Html2Pdf( 'L', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
      $html2PDF->writeHTML($html);

      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-Finanzas.pdf');
      //exit(); //Opcinal
    }
    catch(Html2PdfException $e){
      $html2PDF->clean();
      $formatter = new ExceptionFormatter( $e);
      echo $formatter->getMessage();
    }
  }
  // Muestra el formulario con el listado de publishers
public function getfiltro() {
    $db = \Config\Database::connect();

    // Obtener lista de publishers
    $publishers = $db->query("SELECT id, publisher_name FROM publisher ORDER BY publisher_name")->getResultArray();

    // Pasar datos a la vista filtro.php
    return view('reportes/filtro', ['publishers' => $publishers]);
}

// Procesa el formulario POST y carga reporte4.php con los datos filtrados
public function postfiltroresultado() {
    $publisherId = $this->request->getPost('publisher_id');

    $db = \Config\Database::connect();

    $query = "
        SELECT 
            SH.id,
            SH.superhero_name,
            SH.full_name,
            PB.publisher_name,
            AL.alignment
        FROM superhero SH
        LEFT JOIN publisher PB ON SH.publisher_id = PB.id
        LEFT JOIN alignment AL ON SH.alignment_id = AL.id
        WHERE SH.publisher_id = ?
        ORDER BY SH.superhero_name
    ";

    $rows = $db->query($query, [$publisherId])->getResultArray();

    $data = ["rows" => $rows];

    // Renderiza el HTML desde la vista PDF
    $html = view('reportes/reporte4_pdf', $data);

    try {
        $html2pdf = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
        $html2pdf->writeHTML($html);
        
        // Opcional: cambiar el nombre del archivo generado
        $html2pdf->output('Reporte-Finanzas.pdf');  // Genera el PDF y lo envía al navegador
        exit;
    } catch (Html2PdfException $e) {
        $formatter = new ExceptionFormatter($e);
        echo $formatter->getHtmlMessage();
    }
}

// Formulario buscador
public function getBuscador() {
    return view('reportes/buscador');
}

// Procesa el buscador
public function postBuscador() {
    $nombre = $this->request->getPost('superhero');

    $db = \Config\Database::connect();

    $query = "
        SELECT 
            SH.id,
            SH.superhero_name,
            SH.full_name,
            PB.publisher_name,
            AL.alignment,
            GROUP_CONCAT(CONCAT(AT.attribute_name, ': ', HA.attribute_value) SEPARATOR ', ') AS powers
        FROM superhero SH
        LEFT JOIN publisher PB ON SH.publisher_id = PB.id
        LEFT JOIN alignment AL ON SH.alignment_id = AL.id
        LEFT JOIN hero_attribute HA ON SH.id = HA.hero_id
        LEFT JOIN attribute AT ON HA.attribute_id = AT.id
        WHERE SH.superhero_name LIKE ?
        GROUP BY SH.id
        LIMIT 1
    ";

    $row = $db->query($query, ["%$nombre%"])->getRowArray();

    if (!$row) {
        return view('reportes/buscador_result', ['error' => 'No se encontró el héroe']);
    }

    return view('reportes/buscador_result', ['hero' => $row]);
}

// Genera PDF del héroe
public function pdfHero($id) {
    $db = \Config\Database::connect();

    $query = "
        SELECT 
            SH.id,
            SH.superhero_name,
            SH.full_name,
            PB.publisher_name,
            AL.alignment,
            GROUP_CONCAT(CONCAT(AT.attribute_name, ': ', HA.attribute_value) SEPARATOR ', ') AS powers
        FROM superhero SH
        LEFT JOIN publisher PB ON SH.publisher_id = PB.id
        LEFT JOIN alignment AL ON SH.alignment_id = AL.id
        LEFT JOIN hero_attribute HA ON SH.id = HA.hero_id
        LEFT JOIN attribute AT ON HA.attribute_id = AT.id
        WHERE SH.id = ?
        GROUP BY SH.id
    ";

    $row = $db->query($query, [$id])->getRowArray();

    if (!$row) {
        echo "No se encontró el héroe.";
        return;
    }

    $html = view('reportes/hero_pdf', ['hero' => $row]);

    try {
        $html2pdf = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
        $html2pdf->writeHTML($html);
        
        // Nombre dinámico del archivo PDF
        $html2pdf->output('Heroe-'.$row['superhero_name'].'.pdf');
        exit;
    } catch (Html2PdfException $e) {
        $formatter = new ExceptionFormatter($e);
        echo $formatter->getHtmlMessage();
    }
}




}