
<?php
include('../head.php');
?>

<body class="sb-nav-fixed">


<?php
include('../header.php');
?>
  
 <div id="layoutSidenav_content">
   <div class="col-md-9 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="form-container col-md-8">
                    <h2 class="mb-4">Add New Product</h2>
                      <form action="/dashborad/includes/actions.php" method="POST" enctype="multipart/form-data">
                    
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Enter product title">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter product description"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" placeholder="Enter price">
                        </div>
                          <div class="mb-3">
        <label class="form-label">Image</label>
        <div class="image-upload-wrapper" onclick="document.getElementById('image').click()">
            <img id="imagePreview" src="https://via.placeholder.com/200x200?text=Click+to+Upload" alt="Click to upload">
        </div>
        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)" style="display:none;" required>
    </div>

              
                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </form>
                </div>
            </div>
        <?php

  include('../footer.php');
?>
 </div>
<?php


include('../script.php');
?>
</body>

