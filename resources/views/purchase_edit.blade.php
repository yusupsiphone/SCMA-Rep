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
        
        <div class="mx-3 my-3">
            <h4>PURCHASE > EDIT PURCHASE</h4>
        </div>

       <form action="/purchase" class="mx-3 my-3">
            <button type="submit" class="btn btn-sm btn-success">Back to Purchase List</button>
        </form>
        <form method="POST" action="/purchase/edit/{{ $textid }}" class="mx-3 my-3">
        @csrf
        @method('PUT')
        <table>
        <tr>
        <td style="width:150px"><label for="date">Tanggal:</label><br></td>
        <td><input type="date" id="date" name="date" value="{{ $textdate }}" class="@error('date') is-invalid @enderror" placeholder="dd-mm-yyyy"><br></td>
        </tr>
        <tr>
        <td><label for="no">Nomor:</label><br></td>
        <td><input type="text" id="no" name="no" value="{{ $textno }}"  class="@error('no') is-invalid @enderror" readonly><br></td>
        </tr>
        <tr>
        <td><label for="vendor_id">Vendor:</label><br></td>
        <td>
        <select name="vendor_id" id="vendor_id" class="form-select">
            @foreach($vendor as $vendorid)
            <option value="{{ $vendorid->id }}" @if($vendorid->id==$textvendorid) selected @endif>{{ $vendorid->name }}</option>
            @endforeach
        </select>
        </td>
        </tr>
        <td><label for="item_id">Item:</label><br></td>
        <td>
            <select name="item_id" id="item_id" class="form-select">
            @foreach($item as $itemid)
                @if($textitemid == $itemid->id)
                <option value="{{ $itemid->id }}" selected>{{ $itemid->name }}</option>
                @else
                <option value="{{ $itemid->id }}">{{ $itemid->name }}</option>
                @endif
            @endforeach
        </td>
        </tr>
        <tr>
        <td><label for="qty">Quantity:</label><br></td>
        <td><input type="text" id="qty" name="qty" value="{{ $textqty }}" class="@error('qty') is-invalid @enderror" onchange="hitung()" ><br></td>
    </tr>
    <tr>
        <td><label for="price">Price:</label><br></td>
        <td><input type="text" id="price" name="price" value="{{ $textprice }}" class="@error('price') is-invalid @enderror" onchange="hitung()" ><br></td>
    </tr>
        <tr>
        <td><label for="total">Total:</label><br></td>
        <td><input type="text" id="total" name="total" value="{{ $texttotal }}" class="@error('total') is-invalid @enderror" readonly ><br><br></td>
        </tr>
        </table>
        <br><br>
            <button type="submit" class="btn btn-sm btn-primary">Save</button>
        </form>

        <script>
            function hitung() {
                let qty = document.getElementById('qty').value;
                let price = document.getElementById('price').value;
                if (price&&qty) {
                    let total = price * qty;
                    document.getElementById('total').value = total;
                } else {
                    document.getElementById('total').value = '';
                }
            }

            function formatThousands(input) {
                let value = input.value.replace(/,/g, ''); // Remove existing commas
                if (isNaN(value)) {
                    input.value = ''; // Clear if not a number
                    return;
                }
                // Format with thousands separator
                input.value = parseFloat(value).toLocaleString('en-US'); 
            }
        </script>

    </body>
</html>