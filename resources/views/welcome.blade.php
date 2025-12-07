<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Purchase Module</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    
        <nav class="navbar navbar-expand-lg" style="background-color: #85ccffff;" data-bs-theme="light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">PURCHASE MODULE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link active" href="/">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="/purchase">Purchase</a>
                </li>
            </ul>
            </div>
        </div>
        </nav>
        <div class="mt-5 mx-3" >
        <p>Selamat datang di modul Purchase.</p>
        <p>Modul Purchase ini dibuat sesederhana mungkin,</p>
        <p>bertujuan untuk menunjukkan proses dasar dari transaksi Laravel.</p>
        <p>Semoga bermanfaat.</p>
        </div>         
    </body>
</html>
