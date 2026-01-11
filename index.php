<?php
    $pantalla = ""; 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pantalla = isset($_POST['pantalla_actual']) ? $_POST['pantalla_actual'] : "";
        
        if (isset($_POST['btn'])) {
            $accion = $_POST['btn'];
            if ($accion == "C") {
                $pantalla = ""; 
            } elseif ($accion == "=") {
                if (preg_match('/^[\d\.\+\-\*\/]+$/', $pantalla)) {
                    try {
                        $resultado = eval("return $pantalla;"); 
                        $pantalla = $resultado;
                    } catch (Throwable $t) { $pantalla = "Error"; }
                } else { $pantalla = "Error"; }
            } else {
                $pantalla .= $accion; 
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Darwin Moyano</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="contenedor-principal">
        <header class="tarjeta-perfil">
            
            <img src="mifoto.jpg" alt="Foto de Darwin" class="foto-perfil">
            
            <h1>Darwin Dario Moyano Alvarez</h1>
            <h2>Desarrollador de Software - DTIC (Ejército Ecuatoriano)</h2>
            
            <div class="info-personal">
                <p><strong>Edad:</strong> 29 años (27 de Octubre de 1996)</p>
                <p><strong>Origen:</strong> Oriente Ecuatoriano (Residente en Quito)</p>
                <p><strong>Altura:</strong> 1.79 m</p>
                
                <div style="margin: 15px 0;">
                    <span class="hobbies-badge">⚽ Fútbol</span>
                    <span class="hobbies-badge">🎹 Piano</span>
                    <span class="hobbies-badge">🎬 Ciencia Ficción</span>
                </div>

                <hr style="border: 1px solid rgba(255,255,255,0.2); width: 50%; margin: 15px auto;">
                
                <p>
                    Soy Ingeniero en formación y apasionado por la tecnología. Actualmente trabajo desarrollando soluciones 
                    de software para el Ejército. Soy una persona muy familiar; vivo con mis padres y mis 3 hermanos. 
                    En casa compartimos espacio con mis 3 gatos y 2 perros.
                </p>
            </div>
        </header>

        <section class="calculadora">
            <form method="post">
                <input type="text" name="pantalla_actual" class="pantalla-calc" value="<?php echo $pantalla; ?>" readonly>

                <div class="botones-grid">
                    <button type="submit" name="btn" value="C" class="btn-calc btn-borrar">BORRAR</button>
                    <button type="submit" name="btn" value="/" class="btn-calc btn-operador">÷</button>
                    <button type="submit" name="btn" value="*" class="btn-calc btn-operador">×</button>

                    <button type="submit" name="btn" value="7" class="btn-calc">7</button>
                    <button type="submit" name="btn" value="8" class="btn-calc">8</button>
                    <button type="submit" name="btn" value="9" class="btn-calc">9</button>
                    <button type="submit" name="btn" value="-" class="btn-calc btn-operador">-</button>

                    <button type="submit" name="btn" value="4" class="btn-calc">4</button>
                    <button type="submit" name="btn" value="5" class="btn-calc">5</button>
                    <button type="submit" name="btn" value="6" class="btn-calc">6</button>
                    <button type="submit" name="btn" value="+" class="btn-calc btn-operador">+</button>

                    <button type="submit" name="btn" value="1" class="btn-calc">1</button>
                    <button type="submit" name="btn" value="2" class="btn-calc">2</button>
                    <button type="submit" name="btn" value="3" class="btn-calc">3</button>
                    <button type="submit" name="btn" value="=" class="btn-calc btn-igual">=</button>
                    
                    <button type="submit" name="btn" value="0" class="btn-calc">0</button>
                </div>
            </form>
        </section>
    </div>

</body>
</html>