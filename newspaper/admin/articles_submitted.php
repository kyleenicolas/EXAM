<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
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
      font-family: "Arial", sans-serif;
      background: #0f172a; 
      color: #e2e8f0;
    }

    .container-fluid {
      margin-top: 30px;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #334155;
      background-color: #1e293b;
      color: #f8fafc;
    }

    .form-control:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 8px rgba(56, 189, 248, 0.6);
    }

    .btn-primary {
      background: linear-gradient(135deg, #1e3a8a, #3b82f6);
      border: none;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #3b82f6, #1e3a8a);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-danger {
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-danger:hover {
      background: #dc2626;
      box-shadow: 0 4px 10px rgba(220, 38, 38, 0.4);
    }

    .display-4 {
      color: #38bdf8;
      font-weight: bold;
      margin-top: 40px;
      margin-bottom: 20px;
      font-size: 2rem;
    }

    .card.articleCard {
      background: #1e293b;
      border: 1px solid #334155;
      border-radius: 15px;
      transition: 0.3s ease-in-out;
      cursor: pointer;
    }

    .card.articleCard:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(56, 189, 248, 0.2);
    }

    .card-body h1 {
      font-size: 1.5rem;
      font-weight: bold;
      color: #f8fafc;
    }

    .card-body small {
      color: #94a3b8;
    }

    .card-body p {
      margin-top: 10px;
      color: #cbd5e1;
    }

    .updateArticleForm {
      background: #0f172a;
      padding: 15px;
      border-radius: 10px;
      margin-top: 15px;
      border: 1px dashed #334155;
    }

    .article-image {
      max-width: 100%;
      height: auto;
      margin-top: 10px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form action="core/handleForms.php" method="POST">
          <div class="form-group">
            <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
          </div>
          <div class="form-group">
            <textarea name="description" class="form-control mt-4" placeholder="Submit an article!"></textarea>
          </div>
          <input type="submit" class="btn btn-primary form-control float-right mt-4 mb-4" name="insertArticleBtn">
        </form>

        <div class="display-4">Double click to edit article</div>
        <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
        <?php foreach ($articles as $article) { ?>
        <div class="card mt-4 shadow articleCard">
          <div class="card-body">
            <h1><?php echo htmlspecialchars($article['title']); ?></h1> 
            <small><?php echo htmlspecialchars($article['username']); ?> - <?php echo $article['created_at']; ?> </small>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <!-- Display images -->
            <?php 
            $images = $articleObj->getArticleImages($article['article_id']); 
            if ($images) {
              foreach ($images as $img) { ?>
                <img src="<?php echo htmlspecialchars($img['file_path']); ?>" class="article-image">
            <?php }
            }
            ?>

            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="btn btn-danger float-right mb-4 deleteArticleBtn" value="Delete">
            </form>
            <div class="updateArticleForm d-none">
              <h4>Edit the article</h4>
              <form action="core/handleForms.php" method="POST">
                <div class="form-group mt-4">
                  <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                </div>
                <div class="form-group">
                  <textarea name="description" class="form-control"><?php echo htmlspecialchars($article['content']); ?></textarea>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="submit" class="btn btn-primary float-right mt-4" name="editArticleBtn">
                </div>
              </form>
            </div>
          </div>
        </div>  
        <?php } ?> 
      </div>
    </div>
  </div>
  <script>
    $('.articleCard').on('dblclick', function (event) {
      var updateArticleForm = $(this).find('.updateArticleForm');
      updateArticleForm.toggleClass('d-none');
    });

    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      }
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data) {
              location.reload();
            }
            else{
              alert("Deletion failed");
            }
          }
        })
      }
    })
  </script>
</body>
</html>
