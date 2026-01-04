<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>MK Testing</h1>
    <?php echo $data ?>
    @foreach ($data as $key=> $value){
    {{ $key . "= ". $value }}
}
@endforeach
</body>
</html>