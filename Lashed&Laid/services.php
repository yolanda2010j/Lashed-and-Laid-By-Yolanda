<?php
include "db.php"; // DB connection

// -------------------- HANDLE ADD SERVICE --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);

    if(isset($_FILES['media']) && $_FILES['media']['error'] == 0) {
        $uploadDir = 'uploads/';
        $filename = time() . "_" . basename($_FILES['media']['name']);
        $targetFile = $uploadDir . $filename;

        if(move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO services (name, description, price, image) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $name, $description, $price, $filename);
            $stmt->execute();
            $stmt->close();
            echo "<p style='color:green; text-align:center;'>✅ Service added successfully!</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>❌ Failed to upload file.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Please select a file.</p>";
    }
}

// -------------------- HANDLE DELETE SERVICE --------------------
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // Delete the file first
    $res = $conn->query("SELECT image FROM services WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $imagePath = 'uploads/' . $row['image'];
        if(file_exists($imagePath)) unlink($imagePath);
    }

    // Delete from database
    $conn->query("DELETE FROM services WHERE id=$id");

    // Redirect back to the same page
    header("Location: services.php");
    exit;
}


// -------------------- HANDLE EDIT SERVICE --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_service'])) {
    $id = intval($_POST['service_id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);

    if(isset($_FILES['media']) && $_FILES['media']['error'] == 0) {
        $uploadDir = 'uploads/';
        $filename = time() . "_" . basename($_FILES['media']['name']);
        $targetFile = $uploadDir . $filename;
        if(move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
            $res = $conn->query("SELECT image FROM services WHERE id=$id");
            if($res && $res->num_rows>0) {
                $row = $res->fetch_assoc();
                $oldImage = 'uploads/' . $row['image'];
                if(file_exists($oldImage)) unlink($oldImage);
            }
            $conn->query("UPDATE services SET name='$name', description='$description', price=$price, image='$filename' WHERE id=$id");
        }
    } else {
        $conn->query("UPDATE services SET name='$name', description='$description', price=$price WHERE id=$id");
    }
    header("Location: services.php");
    exit;
}
?>

<!-- HTML remains mostly the same -->
<!DOCTYPE html>
<html>
<head>
    <title>Manage Services</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Allura&display=swap">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f8e6ec; 
            margin: 0; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: flex-start;
            padding: 50px 20px;
        }

        h2 { 
            font-family: 'Allura', cursive; 
            color: #c9a24d; 
            margin-bottom: 20px; 
            text-align:center;
        }

        .form-container {
            display:flex;
            justify-content:center;
            align-items:center;
            width:100%;
            margin-bottom:50px;
        }

        form { 
            background:white; 
            padding:30px; 
            border-radius:12px; 
            max-width:500px; 
            width:100%; 
            box-shadow:0 4px 15px rgba(0,0,0,0.1); 
        }

        form label { display:block; margin:10px 0 5px; font-weight:bold; }
        form input[type="text"], form input[type="number"], form input[type="file"], form textarea { 
            width:100%; padding:10px; border-radius:5px; border:1px solid #ccc; margin-bottom:15px; font-size:16px; 
        }
        form button { background-color:#e00db3; color:wheat; border:none; padding:12px; border-radius:6px; cursor:pointer; font-size:16px; width:100%; }
        form button:hover { background-color:#c9a24d; }

        /* Services Table */
        table { 
            border-collapse: collapse; 
            width: 90%; 
            max-width: 1000px; 
            background-color: #fff; 
            border-radius: 10px; 
            overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align:center; vertical-align: middle; }
        th { background-color: #f3c6d3; color: #333; }

        td img, td video { border-radius: 8px; width: 120px; max-height: 100px; }

        .action-btn { padding: 6px 10px; margin:2px; border:none; border-radius:5px; cursor:pointer; font-size:14px; text-decoration:none; color:white; }
        .edit-btn { background-color:#0b72b9; }
        .edit-btn:hover { background-color:#095a8f; }
        .delete-btn { background-color:#e00db3; }
        .delete-btn:hover { background-color:#c9a24d; }

        /* Edit Modal */
        #editModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; }
        #editModal form { padding:20px; border-radius:12px; max-width:500px; width:90%; margin:auto; background:white; }
    </style>
</head>
<body>

<div class="form-container">
<form action="" method="post" enctype="multipart/form-data">
    <h2>Add New Service</h2>
    <label>Service Name</label>
    <input type="text" name="name" required>

    <label>Description</label>
    <textarea name="description" rows="3" required></textarea>

    <label>Price (R)</label>
    <input type="number" name="price" step="0.01" required>

    <label>Image/Video</label>
    <input type="file" name="media" accept="image/*,video/mp4,video/webm,video/ogg" required>

    <button type="submit" name="add_service">Add Service</button>
</form>
</div>

<h2>Existing Services</h2>
<table>
    <tr>
        <th>Media</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM services ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
        $ext = strtolower(pathinfo($row['image'], PATHINFO_EXTENSION));
    ?>
    <tr>
        <td>
            <?php if(in_array($ext, ['mp4','webm','ogg'])): ?>
                <video controls preload="metadata">
                    <source src="uploads/<?= htmlspecialchars($row['image']) ?>" type="video/<?= $ext ?>">
                    Your browser does not support the video tag.
                </video>
            <?php else: ?>
                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td>R<?= number_format($row['price'], 2) ?></td>
        <td>
            <button class="action-btn edit-btn" onclick="openEditForm(<?= $row['id'] ?>,'<?= htmlspecialchars(addslashes($row['name'])) ?>','<?= htmlspecialchars(addslashes($row['description'])) ?>','<?= $row['price'] ?>','<?= $row['image'] ?>')">Edit</button>
            <a href="?delete_id=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- Edit Modal -->
<div id="editModal">
    <form id="editForm" action="" method="post" enctype="multipart/form-data">
        <h2>Edit Service</h2>
        <input type="hidden" name="service_id" id="editServiceId">
        <label>Service Name</label>
        <input type="text" name="name" id="editName" required>
        <label>Description</label>
        <textarea name="description" id="editDescription" rows="3" required></textarea>
        <label>Price (R)</label>
        <input type="number" name="price" id="editPrice" step="0.01" required>
        <label>Image/Video (optional)</label>
        <input type="file" name="media" accept="image/*,video/mp4,video/webm,video/ogg">
        <div id="currentMedia" style="margin:10px 0;"></div>
        <button type="submit" name="edit_service">Save Changes</button>
        <button type="button" onclick="closeEditForm()" style="background:#c9a24d; margin-top:5px;">Cancel</button>
    </form>
</div>

<script>
function openEditForm(id, name, description, price, mediaFile){
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('editServiceId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editDescription').value = description;
    document.getElementById('editPrice').value = price;

    let ext = mediaFile.split('.').pop().toLowerCase();
    let mediaHTML = '';
    if(['mp4','webm','ogg'].includes(ext)){
        mediaHTML = `<video controls preload="metadata" style="width:200px; max-height:120px;">
                        <source src="uploads/${mediaFile}" type="video/${ext}">
                        Your browser does not support the video tag.
                     </video>`;
    } else {
        mediaHTML = `<img src="uploads/${mediaFile}" style="width:200px; max-height:120px;">`;
    }
    document.getElementById('currentMedia').innerHTML = mediaHTML;
}

</script>

</body>
</html>