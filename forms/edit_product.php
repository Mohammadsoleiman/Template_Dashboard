<?php
include('../head.php');
include('../includes/actions.php'); // contains getProductById

$id = $_GET['id'] ?? null;
$title = $description = $price = $imagePath = "";
$mode = "Edit";
$buttonText = "Update";

if ($id) {
    $product = getProductById($conn, $id); // استدعاء الدالة الجديدة
    if ($product) {
        $title = $product['title'];
        $description = $product['description'];
        $price = $product['price'];
        $imagePath = $product['image'];
    } else {
        echo "Product not found.";
        exit;
    }
} else {
    echo "No product ID provided.";
    exit;
}

?>

<body class="sb-nav-fixed">
<?php include('../header.php'); ?>

<div id="layoutSidenav_content">
    <div class="col-md-9 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="form-container col-md-8">
            <h2 class="mb-4"><?= $mode ?> Product</h2>
           <form action="/dashborad/includes/actions.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= $title ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3" required><?= $description ?></textarea>
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Price</label>
        <input type="number" class="form-control" id="price" name="price" value="<?= $price ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Image</label>
        <div class="image-upload-wrapper" onclick="document.getElementById('image').click()">
            <img id="imagePreview" src="<?= $imagePath ? '/dashborad/uploads/'.$imagePath : 'https://via.placeholder.com/200x200?text=Click+to+Upload' ?>" style="max-width:200px;">
        </div>
        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)" style="display:none;">
    </div>

    <button type="submit" class="btn btn-primary w-100">Update</button>
</form>

        </div>
    </div>
<?php include('../footer.php'); include('../script.php'); ?>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('imagePreview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
