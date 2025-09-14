<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
        <style>
            ques{
                min-height: 433px;
            }
        </style>
    <title>iforum</title>
</head>

<body>
    <?php include 'partials/header.php'; ?>
    <?php include 'partials/dbconnect.php'; ?>

    <!-- category container -->
    <div class="container my-3" id="ques">
        <h2 class="text-center">iforum - Browse Categories</h2>
        <div class="row">
            <!-- fetch all the categories -->
            <?php 
    
    $sql = "SELECT * FROM `categories`"; 
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)){
      $catId = $row['category_id'];
      $catName =  $row['category_name'];
      $catDescription =  $row['category_description'];
      echo '
      <div class="col-md-4">
      <div class="card my-2" style="width: 18rem;">
      <img src="https://tse2.mm.bing.net/th?id=OIP.6bBa7Ru9c5snfuPG06XpTAHaGI&pid=Api&P=0&h=180"/>
    <div class="card-body">
      <h5 class="card-title"><a href="threadlist.php?catId=' . $catId . '">' . $catName . '</a></h5>
      <p class="card-text">' . substr($catDescription, 0,90) . '...</p>
      <a href="threadlist.php?catId=' . $catId . '" class="btn btn-primary">View</a>
  </div>
</div>
</div> ';
    }
    
    
    ?>
            <!-- using loop to iterate over categories -->

        </div>
    </div>


    <?php include 'partials/footer.php'; ?>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
</body>

</html>