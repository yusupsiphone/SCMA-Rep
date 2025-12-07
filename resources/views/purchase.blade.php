<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Purchase Module</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    </head>
    <body>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    
        <nav class="navbar navbar-expand-lg" style="background-color: #85ccffff;" data-bs-theme="light">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">PURCHASE MODULE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="/purchase">Purchase</a>
                </li>
            </ul>
            </div>
        </div>
        </nav>

        <h4 class="mx-3 my-3">PURCHASE LIST</h4>
        @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            {{ session('success') }}
        </div>
        @endif
        <div class="mx-3 my-3">
        <form action="/purchase/card">
            <button type="submit" class="btn btn-sm btn-success" title="create new purchase">Create New</button>
        </form>
        </div>
        <div class="mx-3 my-3">
        <table class="table w-75">
        <thead>
            <tr>
            <th scope="col">Date</th>
            <th scope="col">No</th>
            <th scope="col">Vendor</th>
            <th scope="col">Item</th>
            <th scope="col">Quantity</th>
            <th scope="col">Price</th>
            <th scope="col">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchase as $purchasesingle)
            <tr>
                <!-- date('d-m-Y', strtotime($purchasesingle->date)); -->
            <th scope="row">{{ date('d-m-Y', strtotime($purchasesingle->date)) }}</th>
            <td>{{ $purchasesingle->no }}</td>
            <td>{{ $purchasesingle->vendor->name }}</td>
            <td>{{ $purchasesingle->item->name }}</td>
            <td>{{ number_format($purchasesingle->qty, 0, ',', '.') }}</td>
            <td>{{ number_format($purchasesingle->price, 0, ',', '.') }}</td>
            <td>{{ number_format($purchasesingle->total, 0, ',', '.') }}</td>
            <td>
            <!-- <button onclick="window.location='{{ url('/purchase/edit/'.$purchasesingle->id) }}'">edit</button> -->
            <form method="GET" action="/purchase/edit/{{ $purchasesingle->id }}" style="display: inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-warning" title="edit">edit</button>     
            </form> 
            <form method="POST" action="/purchase/card/{{ $purchasesingle->id }}" style="display: inline" onsubmit="return deletePurchase({{ $purchasesingle->no }})">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" title="delete">delete</button>     
            </form> 
            </td>
            </tr>
            @endforeach
        </tbody>
        </table>

        <script>
            function deletePurchase(no) {
                pesan = confirm(`Hapus Purchase No : ${no} ?`)
                if(pesan) return true;
                else return false;
            }
        </script>
        </div>
    </body>
</html>
