<nav class="navbar navbar-expand-lg navbar-light bg-dark">
  <div class="container">
    <a class="navbar-brand text-white" href="index.php">H O M E</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
      <ul class="navbar-nav d-flex align-items-center gap-2">

        <?php if (!isset($_SESSION['usuario_sesion'])): ?>
          <li class="nav-item">
            <a class="btn btn-nav text-white" href="login.php">Sesión</a>
          </li>

          <li class="nav-item">
            <a class="btn btn-nav text-white" href="registro.php">Registro</a>
          </li>
        <?php endif; ?>

        <?php 
        if(isset($_SESSION['usuario_sesion'])):
        ?>
          <!-- Nombre de usuario -->
          <li class="nav-item">           
            <a class="btn btn-nav text-white" href="#"><?=$_SESSION['usuario_sesion']['usuario']?></a>
          </li>

          <!-- estado -->
          <li class="nav-item">                 
            <a class="btn btn-nav text-white">Activo</a>
          </li>

          <!-- rol -->
          <?php 
          if ($_SESSION['usuario_sesion']['rol'] == 1): 
          ?>
            <li class="nav-item">
              <a class="btn btn-warning me-2">Normal</a>
            </li>

          <?php 
          elseif ($_SESSION['usuario_sesion']['rol'] == 2): 
          ?>
            <li class="nav-item">
              <a class="btn btn-warning me-2">Administrador</a>
            </li>

            <!-- aqui va el boton para usuario -->
            <li class="nav-item">
              <a class="btn btn-outline-warning" href="usuarios.php"> Ver Usuarios</a>
            </li>

            <li class="nav-item">
              <a class="btn btn-outline-warning" href="historial.php"> Ver Historial</a>
            </li>

          <?php 
          endif;
          ?>

          <!-- Cerrar Sesión  -->
          <li class="nav-item">
            <a id="cerrar" class="btn btn-outline-danger" href="./app/controller/cerrarSesionController.php">Cerrar sesión</a>
          </li>

        <?php 
        else:  
        ?>
          <!-- estado si no hay sesión -->
          <li class="nav-item">                 
            <a class="btn btn-nav text-white">Inactivo</a>
          </li>  
        <?php 
        endif;
        ?>

      </ul>
    </div>
  </div>
</nav>
