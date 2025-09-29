<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Generar Reporte PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0">Generar Reporte de Superhéroes</h3>
            </div>
            <div class="card-body">
                <form action="<?= site_url('reportes/superheropdf') ?>" method="post" class="row g-3">

                    <!-- Título -->
                    <div class="col-12">
                        <label for="titulo" class="form-label fw-bold">Título del reporte</label>
                        <input type="text" name="titulo" id="titulo" class="form-control"
                            placeholder="Ejemplo: Reporte de Superhéroes" required>
                    </div>

                    <!-- Géneros -->
                    <div class="col-12">
                        <label class="form-label fw-bold">Género</label>
                        <div class="form-check">
                            <input class="form-check-input genero-check" type="checkbox" name="generos[]" value="Male"
                                id="genMale">
                            <label class="form-check-label" for="genMale">Masculino</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input genero-check" type="checkbox" name="generos[]" value="Female"
                                id="genFemale">
                            <label class="form-check-label" for="genFemale">Femenino</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input genero-check" type="checkbox" name="generos[]" value="NA"
                                id="genNA">
                            <label class="form-check-label" for="genNA">N/A</label>
                        </div>
                    </div>

                    <!-- Límite -->
                    <div class="col-md-6">
                        <label for="limite" class="form-label fw-bold">Cantidad de registros</label>
                        <input type="number" name="limite" id="limite" class="form-control" min="10" max="200"
                            value="10">
                        <div class="form-text">Entre 10 y 200</div>
                    </div>

                    <!-- Botón -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-file-earmark-pdf"></i> Generar PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opcional para interacción) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <script>
        document.querySelectorAll('.genero-check').forEach(chk => {
            chk.addEventListener('change', function () {
                if (this.checked) {
                    document.querySelectorAll('.genero-check').forEach(other => {
                        if (other !== this) other.checked = false;
                    });
                }
            });
        });
    </script>
</body>

</html>