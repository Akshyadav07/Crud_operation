<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Index file</title>
</head>
<body>
    <center>
        <h1>HOME</h1>

        <a href="{{ route('products.create')}}">Create New</a>
            <br>
            <br>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Work</th>
                </tr>
            </thead>
            @if ($products->isNotEmpty())
                @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->work }}</td>
                    <td>
                        <button><a href="{{ route('products.edit',$product->id) }}">Edit</a> </button>
                        
                        <form action="{{ route('products.destroy', $product->id)}}" method="post">
                                @csrf
                                @method('delete')
                            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="2">No Product found</td>
                </tr>
            @endif
            
        </table>
    </center>
</body>
</html>