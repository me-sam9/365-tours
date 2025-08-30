<!DOCTYPE html>

<?php 
session_start();

if (isset($_SESSION['sesion'])) {
?>

<html lang = "es">
  <head>
    <title>365 TOURS</title>
    <link href = "styles.css" rel = "stylesheet">
    <meta charset = "utf-8">
  </head>

  <body>
    <!--HEADER-->
    <div class = "menu">
      <ul>
        <a href = "#"><img src = "../img/logo.png"></a>
          <li><a href = "CerrarSesion.php">CERRAR SESIÓN</a></li>
          <li><a href = "Paquetes.php">PAQUETES</a>
            <ul>
              <li><a href = "Historial.php">HISTORIAL DE COMPRAS</a></button></li>
            </ul>
          </li>
      </ul>
    </div>
    
    <?php
        $paquete_codigo = ($_POST['paquete_codigo']);
        $destino_codigo = ($_POST['destino_codigo']);
        $precio = ($_POST['precio']);
    ?>

    

    <script>function confirmar(personas) {
      var precio = JSON.parse('<?php echo $precio; ?>');
      personas = document.querySelector('#input-get').value;
      var total = precio * personas;
      var respuesta = confirm("¿Seguro que deseas comprar el paquete?, serían " + total + "$");
      if (respuesta == true) { 
        return true;
      }
      else {
        return false;
      }
    }</script>

    <!--INICIO DE SESIÓN / REGISTRO-->
    <div class = "inicio-sesion">
      <div class = "form">
        <center>
          <h2 id = "iniciar_sesion">COMPRAR VIAJE</h2>
        </center>
        <form action = "ComprarAL.php" method = "POST">
          <label>MÉTODO DE PAGO <input name = "metodo" type = "text" list = "metodop" placeholder = "INGRESE SU MÉTODO DE PAGO" required></label><br>
          <datalist id = "metodop">
            <option value = "Pay-Pal">
            <option value = "Zelle">
            <option value = "Banesco">
            <option value = "Banco nacional de crédito">
            <option value = "Banco de Venezuela">
          </datalist>
          <label>CANTIDAD DE PERSONAS <input name = "personas" id = "input-get" type = "number" placeholder = "INGRESE LA CANTIDAD DE PERSONAS" required></label><br>
          <?php $personas = 3;?>
          <center>
          <button class = "avgbutton" type = "submit" onclick = "return confirmar(JSON.parse('<?php echo $personas;?>'))">ENVIAR</button>
          </center>
          <?php echo '<input name = "paquete_codigo" type = "hidden" value = '.$paquete_codigo.'>';?>
          <?php echo '<input name = "destino_codigo" type = "hidden" value = '.$destino_codigo.'>';?>
        </form>
      </div>
    </div>

    <footer>
      <ul>
        <a href = "#"><img src = "../img/logo-2.png"></a>
        <li><img src = "../img/ubicacion.png"><a target = "_blank" href = "https://www.openstreetmap.org">Ubicación</a></li>
        <li><img src = "../img/email.png"><a target = "_blank" href = "https://365tours.com">365tours@365tours.com</a></li>
        <li><img src = "../img/celular.png"><a target = "_blank" href = "">+58 424-9734212</a></li>
      </ul>
      <br>
      <a href = "#">365 TOURS, TODOS LOS DERECHOS RESERVADOS</a>
    </footer>
    
  </body>
</html>

<?php } 
else { ?>
  <script>window.location.href = "Error.php"</script>
<?php } ?>
