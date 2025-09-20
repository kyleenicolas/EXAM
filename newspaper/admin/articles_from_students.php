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
      color: #e2e8f0; /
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
    }

    .card.articleCard {
      background: #1e293b;
      border: 1px solid #334155;
      border-radius: 15px;
      transition: 0.3s ease-in-out;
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

    select.form-control {
      background: #0f172a;
      color: #e2e8f0;
      border-radius: 8px;
    }

    select.form-control option {
      background: #1e293b;
      color: #f8fafc;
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

        <div class="display-4">Pending Articles</div>
        <?php $articles = $articleObj->getArticles(); ?>
        <?php foreach ($articles as $article) { ?>
        <div class="card mt-4 shadow articleCard">
          <div class="card-body">
            <h1><?php echo $article['title']; ?></h1> 
            <small><?php echo $article['username'] ?> - <?php echo $article['created_at']; ?> </small>
            <?php if ($article['is_active'] == 0) { ?>
              <p class="text-danger">Status: PENDING</p>
            <?php } ?>
            <?php if ($article['is_active'] == 1) { ?>
              <p class="text-success">Status: ACTIVE</p>
            <?php } ?>
            <p><?php echo $article['content']; ?> </p>
            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="btn btn-danger float-right mb-4 deleteArticleBtn" value="Delete">
            </form>
            <form class="updateArticleStatus">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <select name="is_active" class="form-control is_active_select" article_id=<?php echo $article['article_id']; ?>>
                <option value="">Select an option</option>
                <option value="0">Pending</option>
                <option value="1">Active</option>
              </select>
            </form>
            <div class="updateArticleForm d-none">
              <h4>Edit the article</h4>
              <form action="core/handleForms.php" method="POST">
                <div class="form-group mt-4">
                  <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                </div>
                <div class="form-group">
                  <textarea name="description" id="" class="form-control"><?php echo $article['content']; ?></textarea>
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
</body>
</html>
