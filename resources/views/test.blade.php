<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <div>
       
      <form method="post" action="PostController">

        <label for=""> Name: </label>
         <input type="text" name="name">

         <input type="submit">

         {{csrf_field()}}
      </form>

    </div>
</body>
</html>