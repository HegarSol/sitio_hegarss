<?php
/* @var $_GET type */
$op = isset($_GET["op"]) ? $_GET['op'] : "";
switch ($op) {
    case 'sistemas':
        $Operacion = "sistemas.php";
        $Titulo = " - Sistemas";
        break;
    case 'timbres':
        $Operacion = "timbres.php";
        $Titulo = " - Timbres Fiscales";
        break;
    case 'servicios':
        $Operacion = "servicios.php";
        $Titulo = " - Servicios";
        break;
    case 'acerca':
        $Operacion = 'acerca.php';
        $Titulo = ' - Acerca de';
        break;
    case 'contacto':
        $Operacion = 'contacto.php';
        $Titulo = ' - Contacto';
        break;
    default :
        $Operacion = 'home.php';
        $Titulo = '';
        break;
}
?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>HEGARSS<?php echo $Titulo; ?></title>
        <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css"/>
        <style>
        body {
          padding-top: 50px;
          padding-bottom: 20px;
        }
        /* Sticky footer styles
        -------------------------------------------------- */
        html {
          position: relative;
          min-height: 100%;
        }
        body {
          /* Margin bottom by footer height */
          margin-bottom: 60px;
        }
        .footer {
          position: absolute;
          bottom: 0;
          width: 100%;
          /* Set the fixed height of the footer here */
          height: 60px;
          background-color: #f5f5f5;
        }


        /* Custom page CSS
        -------------------------------------------------- */
        /* Not required for template or sticky footer method. */

        body > .container {
          padding: 60px 15px 0;
        }
        .container .text-muted {
          margin: 20px 0;
        }

        .footer > .container {
          padding-right: 15px;
          padding-left: 15px;
        }

        code {
          font-size: 80%;
        }

        </style>
        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>
        <div id="fb-root"></div>
        <script>(function(d, s, id) {
var js, fjs = d.getElementsByTagName(s)[0];
if (d.getElementById(id)) return;
js = d.createElement(s); js.id = id;
js.src = "//connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v2.5";
fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>
    </div>
        <div class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle Navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>                        
                    </button>
                    <a class="navbar-brand" href="index.php"><img src="LogoMinicorrecto1.png" alt="picture" class="rounded-circle" alt="Cinque Terre" width="30" height="30"> HEGARSS</a>
                </div>
                <div class="collapse navbar-collapse">
                    <ul class="nav navbar-nav">
                        <li <?php
                        if ($op == '') {
                            echo 'class="active"';
                        }
                        ?>><a href="index.php">Inicio</a></li>
                        <li <?php
                        if ($op == 'timbres') {
                            echo 'class="active"';
                        }
                        ?>><a href="?op=timbres">Timbres Fiscales</a></li>
                        <li <?php
                        if ($op == 'sistemas') {
                            echo 'class="active"';
                        }
                        ?>><a href="?op=sistemas">Sistemas</a></li>
                        <li <?php
                        if ($op == 'servicios') {
                            echo 'class="active"';
                        }
                        ?>><a href="?op=servicios">Soporte T&eacute;cnico</a></li>
                        <li <?php
                        if ($op == 'acerca') {
                            echo 'class="active"';
                        }
                        ?>><a href="?op=acerca">Acerca de</a></li>
                        <li <?php
                        if ($op == 'contacto') {
                            echo 'class="active"';
                        }
                        ?>><a href="?op=contacto">Contacto</a></li>
                    </ul>
                </div>
            </div>
        </div>	
        <?php include $Operacion; ?>
        <div class="container" align="center">
          <div class="fb-like" data-href="https://www.facebook.com/hegarss/" data-layout="standard" data-action="like" data-show-faces="true" data-share="false"></div>
        </div
        <div class="footer">
          <div class="container">
            <p align="center" class="text-muted">HEGAR Soluciones en Sistemas S. de R.L. &copy; Todos los Derechos Reservados 2017-<?php echo date('Y'); ?>. Tel: (867) 712-36-16</p>
              </div>
      </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
        <script async src="js/bootstrap.min.js"></script>
        <script async src="js/docs.min.js"></script>
    </body>
</html>
