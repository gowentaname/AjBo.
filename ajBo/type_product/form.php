<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <h1>Hello, world!</h1>
  </body>
</html>
<form action="index.php" method="get">
  <div class="row mb-3">
    <label for="inputEmail3" class="col-sm-2 col-form-label">Num1</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="inputEmail3" name="w">
    </div>
  </div>
  <div class="row mb-3">
    <label for="inputPassword3" class="col-sm-2 col-form-label">Num2</label>
    <div class="col-sm-10">
      <input type="text" name="t" class="form-control" id="inputPassword3">
    </div>
  </div>
  <fieldset class="row mb-3">
    <legend class="col-form-label col-sm-2 pt-0">Operator</legend>
    <div class="col-sm-10">
      <div class="form-check">
        <input class="form-check-input" type="radio" name="o" id="gridRadios1" value="+" checked>
        <label class="form-check-label" for="gridRadios1">
          +
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="o" id="gridRadios1" value="-" checked>
        <label class="form-check-label" for="gridRadios1">
          -
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="o" id="gridRadios1" value="*" checked>
        <label class="form-check-label" for="gridRadios1">
          *
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="o" id="gridRadios1" value="/" checked>
        <label class="form-check-label" for="gridRadios1">
          /
        </label>
      </div>
  <button type="submit" class="btn btn-primary">Calculate</button>
</form>