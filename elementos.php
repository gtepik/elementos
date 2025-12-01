<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ciclo Celestial - PHP</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .contenedor {
            width: 100%;
            max-width: 500px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            color: #667eea;
            font-size: 28px;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            border-radius: 12px;
            border: 2px solid #e0e0e0;
            background: #f8f9ff;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        input::placeholder {
            color: #999;
        }

        button {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .resultado {
            margin-top: 25px;
            padding: 20px;
            text-align: center;
            font-size: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .resultado strong {
            display: block;
            font-size: 28px;
            margin-top: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 16px;
        }

        .link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .boton-mostrar {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            margin-top: 15px;
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.4);
        }

        .boton-mostrar:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(245, 87, 108, 0.6);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        .modal.visible {
            display: flex;
        }

        .modal-contenido {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 400px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: popIn 0.4s ease;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-contenido h3 {
            color: #667eea;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .modal img {
            max-width: 250px;
            height: auto;
            margin: 20px 0;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .modal img:hover {
            transform: scale(1.05);
        }

        .boton-cerrar {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            margin-top: 20px;
            box-shadow: 0 8px 25px rgba(250, 112, 154, 0.4);
            font-weight: 600;
        }

        .boton-cerrar:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(250, 112, 154, 0.6);
        }

        .navbar {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: center;
            flex-wrap: wrap;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 15px;
        }

        .nav-link {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .nav-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
            text-align: center;
        }

        .footer-links {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: #764ba2;
            transform: scale(1.1);
        }

        .footer-text {
            color: #999;
            font-size: 12px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="contenedor">
  

    <h2> Calculadora del Ciclo </h2>

    <form method="POST">
        <input type="number" name="anio" placeholder="Ingresa un año (ej. 1990)">
        <button type="submit">Calcular elemento</button>
    </form>

    <?php

    function obtenerElemento($anio) {
        $residuo = ($anio - 4) % 10;

        if ($residuo < 0) {
            $residuo += 10;
        }

        if ($residuo <= 1) return "Madera";
        else if ($residuo <= 3) return "Fuego";
        else if ($residuo <= 5) return "Tierra";
        else if ($residuo <= 7) return "Metal";
        else return "Agua";
    }

    function obtenerImagen($elemento) {
        $imagenes = array(
            "Madera" => "https://i.pinimg.com/1200x/6f/fe/14/6ffe141feb3056f0a608a3c8fc28453b.jpg",
            "Fuego" => "https://i.pinimg.com/736x/6f/bd/1d/6fbd1da579cbfe5c25e9f8b744d68cc0.jpg",
            "Tierra" => "https://i.pinimg.com/736x/7e/54/38/7e5438c027c1f2d53d6cb03e2905369e.jpg",
            "Metal" => "https://i.pinimg.com/736x/6d/95/91/6d959182122b5cc8714f47c83ded1d69.jpg",
            "Agua" => "https://i.pinimg.com/736x/25/e7/a0/25e7a020fadd2704e1815e8aa0b60800.jpg"
        );
        return isset($imagenes[$elemento]) ? $imagenes[$elemento] : "https://via.placeholder.com/400";
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $anio = $_POST["anio"];

        if ($anio === "" || !is_numeric($anio)) {
            echo "<div class='resultado'>Ingresa un año válido</div>";
        } else {
            $elemento = obtenerElemento($anio);
            echo "<div class='resultado'>El elemento del año $anio es:<br><strong>$elemento</strong></div>";
            echo "<button class='boton-mostrar' onclick='mostrarImagen(\"" . obtenerImagen($elemento) . "\", \"" . $elemento . "\")'>Ver Imagen del Elemento</button>";
        }
    }
    ?>

    <div id="modalImagen" class="modal">
        <div class="modal-contenido">
            <h3 id="nombreElemento"></h3>
            <img id="imagenElemento" src="" alt="Elemento">
            <button class="boton-cerrar" onclick="cerrarModal()">Cerrar</button>
        </div>
    </div>

    <script>
        function mostrarImagen(rutaImagen, nombreElemento) {
            document.getElementById("imagenElemento").src = rutaImagen;
            document.getElementById("nombreElemento").textContent = "Elemento: " + nombreElemento;
            document.getElementById("modalImagen").classList.add("visible");
        }

        function cerrarModal() {
            document.getElementById("modalImagen").classList.remove("visible");
        }

        window.onclick = function(event) {
            var modal = document.getElementById("modalImagen");
            if (event.target == modal) {
                cerrarModal();
            }
        }
    </script>

   
    

</div>



</body>
</html>
