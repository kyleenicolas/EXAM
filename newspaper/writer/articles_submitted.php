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
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    /* ==== Base Layout ==== */
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #0f172a; /* dark navy-black */
      min-height: 100vh;
      color: #e5e7eb;
    }

    .container-fluid {
      padding-top: 20px;
      padding-bottom: 40px;
    }

    /* ==== Headline ==== */
    .display-4 {
      color: #f8fafc;
      font-weight: 700;
      font-size: 1.8rem;
      margin-top: 20px;
      margin-bottom: 20px;
      padding: 15px;
      text-align: center;
      background: linear-gradient(135deg, #1e293b, #0f172a);
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    }

    /* ==== Form Styling ==== */
    .form-control, textarea {
      background-color: #1e293b;
      border: 1px solid #334155;
      border-radius: 8px;
      color: #f8fafc;
    }

    .form-control:focus, textarea:focus {
      border-color: #2563eb;
      box-shadow: 0 0 6px rgba(37,99,235,0.6);
    }

    .btn-primary {
      background: #2563eb;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: #1d4ed8;
      transform: translateY(-2px);
    }

    .btn-danger {
      background: #dc2626;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-danger:hover {
      background: #b91c1c;
      transform: translateY(-2px);
    }

    /* ==== Cards ==== */
    .card {
      border-radius: 12px;
      border: 1px solid #1e293b;
      background: #111827;
      color: #e5e7eb;
      box-shadow: 0 4px 10px rgba(0,0,0,0.4);
      transition: 0.3s;
    }

    .card:hover {
      transform: scale(1.01);
      box-shadow: 0 6px 14px rgba(0,0,0,0.6);
    }

    .card h1 {
      font-size: 1.5rem;
      font-weight: 600;
      color: #93c5fd;
    }

    .card small {
      color: #9ca3af;
    }

    .text-success {
      color: #22c55e !important;
      font-weight: 600;
    }

    .text-danger {
      color: #ef4444 !important;
      font-weight: 600;
    }

    /* ==== Images ==== */
    .article-image {
      max-width: 100%;
      height: auto;
      margin-top: 10px;
      border-radius: 10px;
      border: 2px solid #334155;
      box-shadow: 0 3px 10px rgba(0,0,0,0.5);
    }

    /* ==== Update Form ==== */
    .updateArticleForm {
      background: #1e293b;
      padding: 15px;
      border-radius: 10px;
      margin-top: 15px;
      box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
    }

    .updateArticleForm h4 {
      color: #60a5fa;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <!-- Article submission form -->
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

            <?php if ($article['is_active'] == 0) { ?>
              <p class="text-danger">Status: PENDING</p>
            <?php } ?>
            <?php if ($article['is_active'] == 1) { ?>
              <p class="text-success">Status: ACTIVE</p>
            <?php } ?>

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

            <!-- Delete article form -->
            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="btn btn-danger float-right mb-4 deleteArticleBtn" value="Delete">
            </form>

            <!-- Update form (toggle on double-click) -->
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
