<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mesa de Ayuda</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f2f2f2;
        }

        .contenedor{
            width:500px;
            margin:40px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }

        h2{
            text-align:center;
        }

        label{
            font-weight:bold;
        }

        input,select,textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
        }

        input[type=submit]{
            background:#007BFF;
            color:white;
            border:none;
            cursor:pointer;
            font-size:16px;
        }

        input[type=submit]:hover{
            background:#0056b3;
        }
    </style>

</head>
<body>

<div class="contenedor">

<h2>Sistema de Mesa de Ayuda</h2>

<form action="procesar.php" method="POST">

<label>Nombre del Empleado</label>

<input type="text" name="nombre" required>

<label>Departamento</label>

<select name="departamento">

<option>Desarrollo</option>

<option>Marketing</option>

<option>Recursos Humanos</option>

<option>Dirección</option>

</select>

<label>Categoría del Problema</label>

<select name="categoria">

<option>Hardware</option>

<option>Software</option>

<option>Redes</option>

</select>

<label>Descripción de la falla</label>

<textarea name="descripcion" rows="5"></textarea>

<input type="submit" value="Generar Ticket">

</form>

</div>

</body>
</html>