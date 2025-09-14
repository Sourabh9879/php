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
    <title>iforum - Coding forum</title>
</head>

<body>
    <?php include 'partials/header.php'; ?>
    <?php include 'partials/dbconnect.php'; ?>

    <?php 
     $sql = "SELECT * FROM `categories` WHERE category_id = $_GET[catId]"; 
     $result = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($result)){
       $catName =  $row['category_name'];
       $catDescription =  $row['category_description'];
    
        echo '
    <div class="container my-3">
        <div class="jumbotron">
            <h1 class="display-4">Welcome to ' . $catName . ' forum</h1>
            <p class="lead">' . $catDescription . '</p>
            <hr class="my-4">
            <p>this forum is for knowledge</p>
            <a class="btn btn-primary btn-lg" href="#" role="button">Learn more</a>
        </div>
    </div>
    ';
     }
    ?>
    <div class="container" id="ques">
        <div class="container">
            <h1 class="py-2">
                Ask a Question
            </h1>
        <form>
            <div class="form-group">
                <label for="exampleInputEmail1">Problem title</label>
                <input type="email" class="form-control" id="title" name="title" aria-describedby="emailHelp"
                    placeholder="">
            </div>
            <div class="form-group">
                <label for="exampleFormControlTextarea1">Problem Description</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        </div>
        <h1 class="py-2">Browse Questions</h1>
        <?php 

        $id = $_GET['catId'];
        $sql = "SELECT * FROM `threads` WHERE thread_cat_id = $id"; 
        $result = mysqli_query($conn, $sql);
        $noResult = true;
        while($row = mysqli_fetch_assoc($result)){
            $noResult = false;
          $id =  $row['thread_id'];
          $title =  $row['thread_title'];
          $desc =  $row['thread_desc'];
        echo '
          <div class="media my-3">
            <img src="https://tse2.mm.bing.net/th?id=OIP.sbRjMD2zaP12rWg1bR1PDAHaHa&pid=Api&P=0&h=50" class="mr-3"
            alt="...">
            <div class="media-body">
                <h5 class="mt-0"><a class="text-dark" href="thread.php?threadid= ' . $id . ' ">' . $title . '</a></h5>
               ' . $desc . '
            </div>
        </div>
        ';
        }
        if($noResult){
            echo '<div class="jumbotron jumbotron-fluid">
            <div class="container">
              <p class="display-4">No Results found</p>
              <p class="lead">Be the first person to ask a question</p>
            </div>
          </div>';
        }
                ?>
      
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