<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
  <html lang="en">
  <head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #fff;
      min-height: 100vh;
      color: #b91c1c;
      }

      .container-fluid {
      padding-top: 20px;
      padding-bottom: 40px;
      }

      .display-4 {
      color: #b91c1c;
      font-weight: 700;
      padding: 20px;
      background: linear-gradient(135deg, #fff, #fee2e2);
      border-radius: 12px;
      margin: 20px auto;
      box-shadow: 0 4px 15px rgba(185,28,28,0.15);
      }

      .form-control, .form-control-file, textarea {
      background-color: #fff;
      border: 1px solid #fca5a5;
      border-radius: 8px;
      color: #b91c1c;
      }

      .form-control:focus, textarea:focus {
      border-color: #b91c1c;
      box-shadow: 0 0 6px rgba(185,28,28,0.3);
      background-color: #fff;
      color: #b91c1c;
      }

      label {
      font-weight: 600;
      color: #dc2626;
      }

      small.form-text {
      color: #ef4444;
      }

      .btn-primary {
      background: #b91c1c;
      border: none;
      font-weight: 600;
      border-radius: 8px;
      transition: 0.3s;
      color: #fff;
      }

      .btn-primary:hover {
      background: #991b1b;
      transform: translateY(-2px);
      }

      .btn-secondary {
      background-color: #fee2e2;
      color: #b91c1c;
      border: none;
      border-radius: 8px;
      }

      .btn-secondary:disabled {
      opacity: 0.6;
      }

      .card {
      border-radius: 12px;
      border: 1px solid #fee2e2;
      background: #fff;
      color: #b91c1c;
      box-shadow: 0 4px 12px rgba(185,28,28,0.08);
      }

      .card h1 {
      color: #dc2626;
      font-size: 1.6rem;
      }

      .card small strong {
      color: #b91c1c;
      }

      .card .bg-primary {
      background: #b91c1c !important;
      border-radius: 6px;
      }

      img.img-fluid {
      border-radius: 10px;
      border: 2px solid #fca5a5;
      box-shadow: 0 2px 8px rgba(185,28,28,0.12);
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Here are all the articles</div>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
            </div>
            <div class="form-group">
                <textarea name="description" class="form-control mt-4" placeholder="Submit an article!"></textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Select Category</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">-- Choose a Category --</option>
                    <?php
                    $categories = $articleObj->getCategories();
                    if (!empty($categories)) {
                        foreach ($categories as $cat) {
                            echo '<option value="' . $cat['category_id'] . '">' . htmlspecialchars($cat['name']) . '</option>';
                        }
                    } else {
                        echo '<option disabled>No categories found. Add categories in Admin panel.</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="article_image">Upload Images</label>
                <input type="file" name="article_image[]" id="article_image" class="form-control-file" multiple>
                <small class="form-text">You may select multiple images.</small>
            </div>
            <input type="submit" class="btn btn-primary form-control float-right mt-4 mb-4" name="insertArticleBtn">
          </form>

          <?php $articles = $articleObj->getActiveArticles(); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1><?php echo $article['title']; ?></h1> 
              <?php if ($article['is_admin'] == 1) { ?>
                <p><small class="bg-primary text-white p-1">  
                  Message From Admin
                </small></p>
              <?php } ?>
              <small><strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> </small>
              <p><?php echo $article['content']; ?> </p>

              <?php 
                  $images = $articleObj->getArticleImages($article['article_id']); 
                  if (!empty($images)) { 
                      foreach ($images as $img) { ?>
                          <div class="mt-2">
                              <img src="<?php echo $img['file_path']; ?>" class="img-fluid mb-2" alt="Article Image">
                          </div>
              <?php   } 
                  } 
              ?>

         
              <?php 
              $user_id = $_SESSION['user_id'];
              if ($article['author_id'] != $user_id) {
                  $hasRequested = $articleObj->hasRequestedEdit($article['article_id'], $user_id);
              ?>
                  <form method="POST" action="core/handleForms.php" class="mt-2">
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
