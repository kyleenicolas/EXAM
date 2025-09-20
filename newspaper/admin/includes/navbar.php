<nav class="navbar navbar-expand-lg navbar-dark p-4 custom-navbar">
  <a class="navbar-brand font-weight-bold" href="index.php">Admin Side</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="articles_from_students.php">Pending Articles</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="articles_submitted.php">Articles Submitted</a>
      </li>
      <li class="nav-item">
        <a class="nav-link logout-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<style>

.custom-navbar {
  background: linear-gradient(135deg, #0f172a, #1e293b); 
  border-bottom: 2px solid #2563eb;
  box-shadow: 0 4px 12px rgba(0,0,0,0.6);
  border-radius: 0 0 12px 12px;
}

.custom-navbar .navbar-brand {
  font-size: 1.5rem;
  color: #93c5fd !important;
  transition: 0.3s;
}

.custom-navbar .navbar-brand:hover {
  color: #60a5fa !important;
}

.custom-navbar .nav-link {
  color: #e5e7eb !important;
  font-weight: 500;
  margin-left: 15px;
  transition: 0.3s;
  border-radius: 6px;
  padding: 8px 14px;
}

.custom-navbar .nav-link:hover {
  color: #f8fafc !important;
  background: rgba(37,99,235,0.2);
  box-shadow: 0 0 8px rgba(37,99,235,0.4);
}

.custom-navbar .logout-link {
  color: #f87171 !important; 
}

.custom-navbar .logout-link:hover {
  background: rgba(239,68,68,0.2);
  box-shadow: 0 0 8px rgba(239,68,68,0.4);
}
</style>
