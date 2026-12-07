<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEC4 - Despliegue Laravel en Render</title>
    <style>
        body { font-family: system-ui, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f3f4f6; }
        .card { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #ef4444; margin-bottom: 0.5rem; }
        p { color: #374151; font-size: 1.1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Despliegue Laravel en Render</h1>
        <p><strong>Alumno:</strong> Antoni Orengo Roset</p>
        <p>2º DAW - Despliegue de Aplicaciones Web (PEC4)</p>
        <p>Versión de Laravel: {{ app()->version() }} | PHP: {{ phpversion() }}</p>
    </div>
</body>
</html>