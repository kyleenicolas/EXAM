<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial", sans-serif;
      background: #fff; 
      color: #b91c1c;
    }

    nav.navbar {
      background: linear-gradient(135deg, #b91c1c, #fff);
      border-bottom: 2px solid #b91c1c;
    }

    .navbar-brand {
      font-weight: bold;
      color: #b91c1c !important;
    }

    .display-4 {
      margin: 40px 0;
      font-size: 2rem;
      font-weight: bold;
      color: #b91c1c;
    }

    .card {
      background: #fff;
      border: 1px solid #b91c1c;
      border-radius: 15px;
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(185, 28, 28, 0.25);
    }

    .card-body h1 {
      font-size: 1.5rem;
      font-weight: bold;
      color: #b91c1c;
    }

    .card-body small {
      color: #991b1b;
    }

    .card-body p {
      margin-top: 10px;
      color: #b91c1c;
    }

    img.img-fluid {
      border-radius: 10px;
      border: 1px solid #b91c1c;
      transition: 0.3s;
    }

    img.img-fluid:hover {
      transform: scale(1.02);
      box-shadow: 0 6px 15px rgba(185, 28, 28, 0.2);
    }

    .btn-primary {
      background: linear-gradient(135deg, #b91c1c, #fff);
      border: none;
      border-radius: 10px;
      color: #b91c1c;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #fff, #b91c1c);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(185, 28, 28, 0.4);
      color: #b91c1c;
    }

    .btn-secondary,
    .btn-requested {
      background: #991b1b;
      border: none;
      border-radius: 10px;
      color: #fff;
    }

    .btn-requested {
      cursor: not-allowed;
      opacity: 0.6;
    }

    .bg-primary {
      background: #b91c1c !important;
      border-radius: 5px;
      color: #fff !important;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark p-4">
  <a class="navbar-brand" href="#">School Newspaper Homepage</a>
</nav>

<div class="container-fluid">
  <div class="display-4 text-center">Hello there and welcome to the main homepage!</div>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <?php 
      $user_id = $_SESSION['user_id'];
      $articles = $articleObj->getActiveArticles(); 
      foreach ($articles as $article) { ?>
        <div class="card mt-4 shadow">
          <div class="card-body">
            <h1><?php echo $article['title']; ?></h1>
            <?php if ($article['is_admin'] == 1) { ?>
              <p><small class="bg-primary text-white p-1">Message From Admin</small></p>
            <?php } ?>
            <small><strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> </small>
            <p><?php echo $article['content']; ?> </p>

            <?php 
            $images = $articleObj->getArticleImages($article['article_id']); 
            if (!empty($images)) { 
                foreach ($images as $img) { ?>
                    <div class="mt-2">
                        <img src="writer/<?php echo $img['file_path']; ?>" class="img-fluid mb-2" alt="Article Image">
                    </div>
            <?php } } ?>

            <?php 
            if ($article['author_id'] != $user_id) {
                $hasRequested = $articleObj->hasRequestedEdit($article['article_id'], $user_id); 
            ?>
                <form method="POST" action="writer/core/handleForms.php" class="mt-2">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <?php if ($hasRequested) { ?>
                    <button type="button" class="btn btn-secondary btn-requested" disabled>Requested Already</button>
                  <?php } else { ?>
                    <button type="submit" name="requestEditBtn" class="btn btn-primary">Request Edit</button>
                  <?php } ?>
                </form>
            <?php } ?>
          </div>
        </div>
      <?php } ?>   
    </div>
  </div>
</div>
</body>
</html>
