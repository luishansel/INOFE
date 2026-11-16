<?php
	session_start();
	if (!isset($_SESSION["gnVerifica"]) or $_SESSION["gnVerifica"] != 1)
	{
		echo('<meta http-equiv="Refresh" content="0;url=index.php"/>');
		exit('');
	}
	
	include ("MasterWeb.php");
	require_once ("funciones/fxGeneral.php");
	require_once ("funciones/fxUsuarios.php");
	$Registro = fxVerificaUsuario();
	$m_cnx_MySQL = fxAbrirConexion();
	
	if ($Registro == 0)
	{
?>

<div class="container text-center">
	<div id="DivContenido">
	    <img src="imagenes/errordeacceso.png"/>
    </div>
 </div>
<?php }
	else
	{
		$Administrador = fxVerificaAdministrador();
		
		if ($Administrador == 0)
		{?>
        <div class="container text-center">
        	<div id="DivContenido">
				<img src="imagenes/errordeacceso.png"/>
            </div>
        </div>
		<?php }
		else
		{
			if (isset($_POST["Guardar"]))
			{
				$mnSerieA = $_POST["txnSerieA"];
				$mnSerieB = $_POST["txnSerieB"];
				
				$msConsulta = "update KDSA009A set SERIEA_009 = ?, SERIEB_009 = ?";
				$mDatos = $m_cnx_MySQL->prepare($msConsulta);
				$mDatos->execute([$mnSerieA, $mnSerieB]);

				?><meta http-equiv="Refresh" content="0;url=frmInicio.php"/><?php
			}
			else
			{
				$msConsulta = "select SERIEA_009, SERIEB_009 from KDSA009A";
				$mDatos = $m_cnx_MySQL->prepare($msConsulta);
				$mDatos->execute();
				$mrFila = $mDatos->fetch();
				$mnSerieA = $mrFila["SERIEA_009"];
				$mnSerieB = $mrFila["SERIEB_009"];
			}
	?>
    <div class="container text-left">
    	<div id="DivContenido">
			<div class = "row">
				<div class="col-xs-12 col-md-11">
					<div class="degradado"><strong>Consecutivos de los recibos</strong></div>
				</div>
			</div>

			<div class = "row">
                <div class="col-xs-12 col-xs-offset-none col-md-12 col-md-offset-3">
					<form id="hrrConsecutivos" name="hrrConsecutivos" action="hrrConsecutivos.php" onsubmit="return verificarFormulario()" method="post">
						<div class = "form-group row">
							<label for="txnSerieA" class="col-sm-12 col-md-1 col-form-label">Serie A</label>
							<div class="col-sm-12 col-md-2">
							<?php
								echo('<input type="text" class="form-control" id="txnSerieA" name="txnSerieA" value="' . $mnSerieA . '" />'); 
							?>
							</div>
						</div>

						<div class = "form-group row">
							<label for="txnSerieB" class="col-sm-12 col-md-1 col-form-label">Serie B</label>
							<div class="col-sm-12 col-md-2">
							<?php
								echo('<input type="text" class="form-control" id="txnSerieB" name="txnSerieB" value="' . $mnSerieB . '" />'); 
							?>
							</div>
						</div>

						<div class = "row">
							<div class="col-auto col-xs-offset-none col-md-12 col-md-offset-1">
								<input type="submit" id="Guardar" name="Guardar" value="Guardar" class="btn btn-warning" />
								<input type="button" id="Cancelar" name="Cancelar" value="Cancelar" class="btn btn-warning" onclick="location.href='frmInicio.php';"/>
							</div>
						</div>
					</form>
                </div>
			</div>
		</div>
	</div>
	<?php	}
	}
?>
			
		
	
</body>
</html>
<script type='text/javascript'>
	function verificarFormulario()
	{
		if(document.getElementById('txnSerieA').value=="" || document.getElementById('txnSerieA').value==0)
		{
			$.messager.alert('KDSA','Falta el consecutivo de la serie A.','warning');
			return false;
		}

		if(document.getElementById('txnSerieB').value=="" || document.getElementById('txnSerieB').value==0)
		{
			$.messager.alert('KDSA','Falta el consecutivo de la serie B.','warning');
			return false;
		}
		
		return true;
	}
</script>