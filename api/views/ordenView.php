<?php

$raiz = dirname(dirname(dirname(__file__)));
// die($raiz);
require_once($raiz.'/api/models/OrdenModel.php');  
require_once($raiz.'/api/models/VehiculoModel.php');  
require_once($raiz.'/api/models/ClienteModel.php');  
require_once($raiz.'/api/views/itemOrdenView.php');  

class ordenView
{
    protected $model;
    protected $vehiculo;
    protected $cliente;
    protected $itemView;

    public function __construct()
    {
        $this->model = new OrdenModel();
        $this->vehiculo = new VehiculoModel();
        $this->cliente = new ClienteModel();
        $this->itemView = new itemOrdenView();
    }


    public function pantallaMOdificarOrden($idOrden)
    {
        // echo 'pantallamodificar';
         $infoOrden =  $this->model->traerOrdenId($idOrden);
         $infoVehiculo =      $this->vehiculo->traerInfoPlaca($infoOrden['placa']);
         $infoCliente =    $this->cliente->traerInfoCLienteId($infoVehiculo['propietario']);
         
        //  echo 'llego hasta aca controlador';
        // echo '<pre>'; 
        // print_r($infoOrden);
        // echo '</pre>';
        // die();
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
           <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        </head>
        <body>
        <div class="container mt-3">
            <input type="hidden"  id="idOrdenOculto"  value="<?php   echo $_REQUEST['idorden'];?>">

            <div class="mt-3">
                        <!-- <div align="center">
                             <h3>

                                 <a href="../menu_principal.php">  Menu Principal  </a>  <br>
                                 <a href="../orden/muestre_orden.php">  Menu Ordenes  </a>  
                                </h3>
                        </div> -->
            <div>

            <div >
                <table border = "1">
                    <tr>
                        <td colspan="2" rowspan="4"></td>
                        <td colspan="2"><h3>ORDEN DE TRABAJO</h3></td>
                        <td >
                            <input onfocus="blur();"  name="orden" id = "orden" type="text" size="20" value = "<? echo $infoOrden['orden']  ?>"  >
                            <input name="orden_numero" id = "orden_numero"  type="hidden" size="20" value = "<? echo $_REQUEST['idorden']  ?>"  >
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><div align="center">NIT 8300507711-7 </div></td>
                        <td>CLAVE</td>
                    </tr>
                    <tr>
                        <td colspan="2"><div align="center">TELS 4056244/3114977845 </div></td>
                        <td><input name="clave" id = "clave" type="text" size="20" ></td>
                    </tr>
                    <tr>
                        <td colspan="2"><div align="center">CRA 53 # 5B-69 </div></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td width="85">FECHA</td>
                        <td colspan="2"><input onfocus="blur();" size=10 name=fecha id = "fecha"  value= <? echo $infoOrden['fecha']  ;?>></td>
                        <td width="123">MARCA</td>
                        <td width="141"><input onfocus="blur();" name="marca" id = "marca" type="text"  value = "<? echo $infoVehiculo['marca']  ?>"></td>
                    </tr>
                    <tr>
                        <td>NOMBRE</td>
                        <td colspan="2"><input onfocus="blur();" name="nombre"  id = "nombre" type="text"  value = "<?php echo $infoCliente['nombre']; ?> "></td>
                        <td>TIPO</td>
                        <td><input  onfocus="blur();" name="tipo" type="text"  value = "<? echo $infoVehiculo['tipo']  ?>"></td>
                    </tr>
                    <tr>
                        <td>CC/NIT</td>
                        <td colspan="2"><input  onfocus="blur();"  name="identificacion" type="text"  value = "<?php echo $infoCliente['identi']; ?> "></td>
                        <td>MODELO</td>
                        <td><input  onfocus="blur();" name="modelo" type="text"  value = "<? echo $infoVehiculo['modelo']  ?>"></td>
                    </tr>
                    <tr>
                        <td>DIRECCION</td>
                        <td colspan="2"><input  onfocus="blur();" name="direccion" type="text" size="50" value = "<? echo $infoCliente['direccion']  ?>"  ></td>
                        <td>PLACA</td>
                        <td><input  onfocus="blur();"  name="placa" id = "placa" type="text" size="10" value = "<? echo $infoVehiculo['placa']  ?>"  ></td>
                    </tr>
                    <tr>
                        <td>TELEFONO</td>
                        <td colspan="2"><input  onfocus="blur();"  name="telefono" type="text" size="40" value = "<? echo $infoCliente['telefono']  ?>"></td>
                        <td>COLOR</td>
                        <td><input   onfocus="blur();" name="color" type="text" size="20" value = "<? echo $infoVehiculo['color']  ?>" ></td>
                    </tr>
                    <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                    <td>KILOMETRAJE</td>
                    <td><input name="kilometraje"  id = "kilometraje"  type="text" size="20" value = "<? echo $infoOrden['kilometraje']  ?>" ></td></tr>
                    <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                    <td>OPERARIO</td>
                    <td><input name="mecanico"   id = "mecanico"  type="text" size="20" value = "<? echo $infoOrden['mecanico']  ?>" ></td></tr>
                    <tr>
                     <tr>
                    <td colspan="11"><div align="center">TRABAJO A REALIZAR </div></td>
                    </tr>
                    <tr>
                        <td height="80" colspan="11">
                        <textarea class="form-control"  name="descripcion"  id = "descripcion" cols="90" rows="4"> <?php  echo $infoOrden['observaciones']?></textarea>
                        </td>
                    </tr>
                    </table>

                </div>

                <div class="mt-3">
                        <?php   
                             $this->itemView->mostrarItemsNuevo($_REQUEST['idorden']); 
                        ?>
                </div>

                <div class="mt-3">
                        <?php   
                             $this->parteIventarioBasico($infoOrden); 
                        ?>

                </div>
                    <div class="mt-3">
                        <div align="center">
                            <!-- <href>Pantalla Ordenes</href> -->
                            <a href="../menu_principal.php"><h2>  Menu Principal  </h2></a>  
                            <a href="../orden/muestre_orden.php"><h2>  Menu Ordenes  </h2></a>  
                        </div>
                    <div>
                </div>
                </div>
                <script>
              
                     function actualizarOrdenNuevo(){
                            var idOrden =  document.getElementById("idOrdenOculto").value;
                            var kilometraje =  document.getElementById("kilometraje").value;
                            var mecanico =  document.getElementById("mecanico").value;
                            var observaciones =  document.getElementById("descripcion").value;
                            var radio =  document.getElementById("radio");
                            var antena =  document.getElementById("antena");
                            var repuesto =  document.getElementById("repuesto");
                            var herramienta =  document.getElementById("herramienta");
                            var otros =  document.getElementById("otros").value;

                            if(radio.checked){ radio=1}else{radio=0}
                            if(antena.checked){ antena=1}else{antena=0}
                            if(repuesto.checked){ repuesto=1}else{repuesto=0}
                            if(herramienta.checked){ herramienta=1}else{herramienta=0}

                            const http=new XMLHttpRequest();
                            const url = '../api/api.php';
                            http.onreadystatechange = function(){
                                if(this.readyState == 4 && this.status ==200){
                                    // var  resp = JSON.parse(this.responseText); 
                                    // document.getElementById("div_resultados_items_nuevo").innerHTML = this.responseText; 
                                    alert('orden Actualizada');
                                }
                            };
                            http.open("POST",url);
                            http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                            http.send("opcion=actualizarOrdenNuevo"
                            +"&idOrden="+idOrden  
                            +"&kilometraje="+kilometraje  
                            +"&mecanico="+mecanico  
                            +"&observaciones="+observaciones  
                            +"&radio="+radio  
                            +"&antena="+antena  
                            +"&repuesto="+repuesto  
                            +"&herramienta="+herramienta  
                            +"&otros="+otros  
                        );
                        limpiarCampos();
                }
                </script>
        </div>
        </body>
        </html>
        <?php
    }
    
    public function parteIventarioBasico($infoOrden)
    {
    ?>
        <table border = "1">
        <tr>
            <td colspan="7" align="center">INVENTARIO</td>
        </tr>
        <tr>
            <td width="85">RADIO</td>
            <td width="144">
            <?  if ($infoOrden['radio']=="1"){echo '<input name = "radio" id="radio"  type="checkbox" checked  value = "1" >';} 
                else {echo '<input  name = "radio" id="radio"  type="checkbox" unchecked   value = "1"  >';}  ?>		</td>
            <td width="199">HERRAMIENTA</td>
            <td colspan="4"><label>
        
            <?  if ($infoOrden['herramienta']=="1"){echo '<input name = "herramienta" id="herramienta"  type="checkbox" checked value = "1" >';} else {echo '<input  name = "herramienta" id="herramienta"  type="checkbox" unchecked value = "1" >';}  ?>
            </label></td>
        </tr>
        <tr>
            <td>ANTENA</td>
            <td><label><?  if ($infoOrden['antena']=="1"){echo '<input name = "antena" id="antena"  type="checkbox" checked value = "1"  >';} else {echo '<input  name = "antena" id="antena"  type="checkbox" unchecked value = "1" >';}  ?>
            </label></td>
            <td colspan="5" rowspan="2">OTROS
            <label>
                <textarea name="otros" id = "otros" cols="50" rows="2"> <?php  echo $infoOrden['otros']?></textarea>
            </label></td>
        </tr>
        <tr>
            <td>REPUESTO</td>
            <td><label><?  if ($infoOrden['repuesto']=="1"){echo '<input name = "repuesto" id="repuesto"  type="checkbox" checked value = "1" >';} else {echo '<input  name = "repuesto" id="repuesto"  type="checkbox" unchecked value = "1" >';}  ?>
            
            </label></td>
        </tr>
        <tr>
            <td>IVA</td>
            <td><input onfocus="blur();" name="iva" type="text" id = "iva"  value = "<?php echo $infoOrden['iva']; ?>"</td>
            <td>&nbsp;</td>
            <td width="123">&nbsp;</td>
            <td width="141">&nbsp;</td>
            <td width="48">&nbsp;</td>
            <td width="-1">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="7"></td>
        </tr>
        <tr>
            <td colspan="7"><button type ="button"  onclick= "actualizarOrdenNuevo();" ><h4>ACTUALIZAR_ORDEN</h4></button></td>
        </tr>
        </table>
    <?php
    }
    
    
}

?>