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
        <h1>Edit product</h1>
            <form action="{{ route('products.update',$product->id)}}" method="post">
                @csrf
                @method('PUT')
                <label>Name:</label>
                <input name="name" type="text" placeholder="Enter name" value=""><br><br>
                <label>Work:</label>
                <input name="work" type="text" placeholder="Enter the work" value=""><br><br>
        
                <button type="submit">Update</button>
        
            </form>
    </center>
</body>
</html>