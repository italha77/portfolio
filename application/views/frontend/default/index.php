<!DOCTYPE html>
<html lang="en">

<head>
  <?php
  include 'metas.php';
  include 'include_top.php'
  ?>
  <title><?php echo ucwords($page_title); ?></title>

<body class="">


  <div class="page-wrapper">

    <?php include 'header.php';  ?>
    <!-- main-area -->
    <main>
      <?php if ($page_name != 'home') {
        include 'breadcrumbs.php';
      }
      include $page_name . '.php';  ?>
    </main>
    <!-- main-area-end -->
    <?php include 'footer.php';
    include 'modal.php'; ?>

  </div>

  <?php
  include 'include_bottom.php'
  ?>

</body>

</html>