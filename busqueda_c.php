<?php
//include_once("libreria/motor.php");
include_once("libreria/carteles.php");

$str_b =  $_POST['b'];
//echo $str_b;
$cart=Cartel::buscar($str_b);

?>
<div id="popup" style="display: none;">
    <div class="content-popup">
        <div class="close" onclick="cerrarPU();"><a href="#" id="close">cerrar</a></div>
        <div>
           <h2 id="titulo_PU"></h2>
           <h3 id="texto_PU"></h3>
        </div>
    </div>
</div>
<?php
if (isset($cart)){
?>

<div class="panel panel-default " >
 
  <div class="panel-heading " >Carteles Encontrados</div> 
	<div  style="overflow: scroll;height: 350px;"> 	  
	 <table class="tabla_edicion table table-hover">
	  <thead>
			  <tr>
			  <th id="proceso">Id</th>
              <th>Titulo</th>
			  <th>Fecha</th>
			  <th>Activo</th>
			 
			  
			  </tr>
		  </thead>
	   
	  <tbody>
<?php
foreach ($cart as $carteles) {

    $preview = "";

    // --- VISTA PREVIA PARA imagen ---
    if (!empty($carteles['imagen'])) {

        $archivo = $carteles['imagen'];
        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg','jpeg','png','gif'])) {
            $preview .= "<img src='uploads/$archivo' style='max-width:80px;border-radius:5px;'>";
        } 
        elseif ($ext == 'mp4') {
            $preview .= "
            <video width='120' controls>
                <source src='uploads/$archivo' type='video/mp4'>
            </video>";
        } 
        elseif ($ext == 'mp3') {
            $preview .= "
            <audio controls>
                <source src='uploads/$archivo' type='audio/mp3'>
            </audio>";
        }
    }

    // --- VISTA PREVIA PARA imagen1 ---
    if (!empty($carteles['imagen1'])) {

        $archivo1 = $carteles['imagen1'];
        $ext1 = strtolower(pathinfo($archivo1, PATHINFO_EXTENSION));

        if (in_array($ext1, ['jpg','jpeg','png','gif'])) {
            $preview .= "<img src='uploads/$archivo1' style='max-width:80px;margin-left:5px;border-radius:5px;'>";
        }
        elseif ($ext1 == 'mp4') {
            $preview .= "
            <video width='120' controls style='margin-left:5px;'>
                <source src='uploads/$archivo1' type='video/mp4'>
            </video>";
        }
        elseif ($ext1 == 'mp3') {
            $preview .= "
            <audio controls style='margin-left:5px;'>
                <source src='uploads/$archivo1' type='audio/mp3'>
            </audio>";
        }
    }

    echo "
    <tr>
        <td>{$carteles['id_cartel']}</td>
        <td>
            <div onclick='abrirPU(\"{$carteles['titulo']}\",\"{$carteles['texto']}\");'>
                {$carteles['titulo']}
            </div>
            <div style='margin-top:5px;'>$preview</div>
        </td>
        <td>{$carteles['v_desde']}</td>
        <td>{$carteles['activo']}</td>

        <td><button class='btn btn-primary btn-xs' onclick='editar({$carteles['id_cartel']})'>Editar</button></td>
        <td><button class='btn btn-danger btn-xs' onclick='borrar({$carteles['id_cartel']})'>Borrar</button></td>
    </tr>
    ";
}
?>
</tbody>

	  </table>
  
	  </div></div>
	  </div>
	 
	  
<?php
}
?>