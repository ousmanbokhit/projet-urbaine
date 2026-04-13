<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès refusé — AUO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="text-center">
        <div style="font-size:5rem;">🔒</div>
        <h1 class="fw-bold text-danger mt-3">403</h1>
        <h4 class="fw-semibold mb-2">Accès non autorisé</h4>
        <p class="text-muted mb-4">Vous n'avez pas les permissions nécessaires.</p>
        <a href="{{ url()->previous() }}" class="btn btn-outline-success me-2">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-success">
            <i class="bi bi-house me-1"></i>Tableau de bord
        </a>
    </div>
</body>
</html>