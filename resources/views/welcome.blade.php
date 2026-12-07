<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEC4 - Laravel + PostgreSQL en Render</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f3f4f6;
            padding: 2rem;
            display: flex;
            justify-content: center;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 750px;
            width: 100%;
        }

        h1 {
            color: #ef4444;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        th,
        td {
            border: 1px solid #e5e7eb;
            padding: 0.75rem;
            text-align: left;
        }

        th {
            background: #f9fafb;
        }

        form {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        input {
            flex: 1;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }

        button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Despliegue Laravel + PostgreSQL en Render</h1>
        <p><strong>Alumno:</strong> Antoni Orengo Roset | <strong>Base de datos:</strong> {{ config('database.default') }}</p>

        <form action="/alumnos" method="POST">
            @csrf
            <input type="text" name="nombre" placeholder="Nombre del alumno..." required>
            <input type="text" name="modulo" placeholder="Módulo o práctica..." required>
            <button type="submit">Insertar en PostgreSQL</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Módulo</th>
                    <th>Fecha creación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($alumnos as $alumno)
                <tr>
                    <td>{{ $alumno->id }}</td>
                    <td>{{ $alumno->nombre }}</td>
                    <td>{{ $alumno->modulo }}</td>
                    <td>{{ $alumno->fecha_creacion }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>