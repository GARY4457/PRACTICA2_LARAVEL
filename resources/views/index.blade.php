<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Gestion RRHH</title>
<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    background:#f4f6fb;
    padding:40px;

}

.contenedor{

    width:95%;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0px 5px 20px rgba(0,0,0,0.1);

}

h1{

    text-align:center;
    background:linear-gradient(90deg,#2d2dff,#5f5fff);
    color:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:30px;
    font-size:40px;

}

form{

    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:30px;

}

form input{

    padding:12px;
    border:1px solid #ccc;
    border-radius:10px;
    width:200px;
    font-size:15px;

}

button{

    padding:12px 20px;
    border:none;
    border-radius:10px;
    color:white;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;

}

.btn-guardar{

    background:#2d2dff;

}

.btn-guardar:hover{

    background:#1f1fff;

}

.btn-editar{

    background:#10b981;

}

.btn-editar:hover{

    background:#059669;

}

.btn-eliminar{

    background:#ef4444;

}

.btn-eliminar:hover{

    background:#dc2626;

}

table{

    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    overflow:hidden;
    border-radius:15px;

}

th{

    background:linear-gradient(90deg,#2d2dff,#5f5fff);
    color:white;
    padding:15px;
    font-size:18px;

}

td{

    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;

}

tr:hover{

    background:#f8f8ff;

}

.tabla-input{

    width:140px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    text-align:center;

}

.acciones{

    display:flex;
    flex-direction:column;
    align-items:center;
    gap:8px;

}

@media(max-width:900px){

    table{

        font-size:12px;

    }

    .tabla-input{

        width:100px;

    }

}

</style>

</head>

<body>

<div class="contenedor">

    <h1>Gestion de Empleados</h1>

    <form action="/guardar" method="POST">

        @csrf

        <div class="fila">

            <input
            type="text"
            name="nombre"
            placeholder="Nombre"
            required>

            <input
            type="text"
            name="cargo"
            placeholder="Cargo"
            required>

            <input
            type="number"
            step="0.01"
            name="salario"
            placeholder="Salario"
            required>

            <input
            type="date"
            name="fecha_contratacion"
            required>

            <button
            type="submit"
            class="btn-guardar">

                Guardar

            </button>

        </div>

    </form>

    <table>

        <thead>

            <tr>

                <th>ID</th>
                <th>Nombre</th>
                <th>Cargo</th>
                <th>Salario</th>
                <th>Fecha Contratacion</th>
                <th>Acciones</th>

            </tr>

        </thead>

        <tbody>

        @foreach($empleados as $empleado)

            <tr>

                <form action="/actualizar/{{ $empleado->id }}"
                method="POST">

                    @csrf
                    @method('PUT')

                    <td>

                        {{ $empleado->id }}

                    </td>

                    <td>

                        <input
                        type="text"
                        name="nombre"
                        value="{{ $empleado->nombre }}"
                        class="tabla-input"
                        disabled>

                    </td>

                    <td>

                        <input
                        type="text"
                        name="cargo"
                        value="{{ $empleado->cargo }}"
                        class="tabla-input"
                        disabled>

                    </td>

                    <td>

                        <input
                        type="number"
                        step="0.01"
                        name="salario"
                        value="{{ $empleado->salario }}"
                        class="tabla-input"
                        disabled>

                    </td>

                    <td>

                        <input
                        type="date"
                        name="fecha_contratacion"
                        value="{{ $empleado->fecha_contratacion }}"
                        class="tabla-input"
                        disabled>

                    </td>

                    <td>

                        <div class="acciones">

                            <button
                            type="button"
                            class="btn-editar"
                            onclick="habilitarFila(this)">

                                Editar

                            </button>

                            <button
                            type="submit"
                            class="btn-guardar"
                            style="display:none;">

                                Guardar

                            </button>

                </form>

                            <form action="/eliminar/{{ $empleado->id }}"
                            method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                type="submit"
                                class="btn-eliminar">

                                    Eliminar

                                </button>

                            </form>

                        </div>

                    </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<script>

function habilitarFila(boton){

    let fila = boton.closest('tr');

    let inputs = fila.querySelectorAll('input');

    inputs.forEach(input => {

        input.disabled = false;

    });

    boton.style.display = 'none';

    fila.querySelector('.btn-guardar').style.display = 'inline-block';

}

</script>

</body>
</html>