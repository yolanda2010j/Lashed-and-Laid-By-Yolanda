<?php
include "db.php";

/* ================= DELETE ================= */
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    $res = $conn->query("SELECT image FROM testimonials WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $file = "uploads/" . $row['image'];
        if (file_exists($file)) unlink($file);
    }

    $conn->query("DELETE FROM testimonials WHERE id=$id");
    header("Location: test.php");
    exit;
}

/* ================= ADD ================= */
if (isset($_POST['add'])) {
    if (!empty($_FILES['media']['name'])) {
        $filename = time() . "_" . basename($_FILES['media']['name']);
        move_uploaded_file($_FILES['media']['tmp_name'], "uploads/$filename");

        $stmt = $conn->prepare(
            "INSERT INTO testimonials (client_name, message, image) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $_POST['client_name'], $_POST['message'], $filename);
        $stmt->execute();
    }
}

/* ================= EDIT ================= */
if (isset($_POST['edit'])) {
    $id = intval($_POST['testimonial_id']);
    $name = $_POST['client_name'];
    $message = $_POST['message'];

    if (!empty($_FILES['media']['name'])) {
        $filename = time() . "_" . basename($_FILES['media']['name']);
        move_uploaded_file($_FILES['media']['tmp_name'], "uploads/$filename");

        $old = $conn->query("SELECT image FROM testimonials WHERE id=$id")->fetch_assoc();
        if (file_exists("uploads/" . $old['image'])) {
            unlink("uploads/" . $old['image']);
        }

        $conn->query("UPDATE testimonials 
                      SET client_name='$name', message='$message', image='$filename' 
                      WHERE id=$id");
    } else {
        $conn->query("UPDATE testimonials 
                      SET client_name='$name', message='$message' 
                      WHERE id=$id");
    }

    header("Location: test.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Testimonials</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f8e6ec;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 1000px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    font-family: 'Allura', cursive;
    color: #c70082;
}

/* FORM */
form {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 30px;
}

form input, form textarea, form button {
    width: 80%;
    padding: 10px;
    margin: 6px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

form button {
    background: #e60073;
    color: white;
    border: none;
    cursor: pointer;
}

form button:hover {
    background: #c70082;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #f3c6d3;
    padding: 14px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

td img, td video {
    width: 70px;
    height: 70px;
    border-radius: 10px;
    object-fit: cover;
}

/* BUTTONS */
.action-btn {
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    color: white;
    margin: 2px;
}

.edit-btn {
    background: #0b72b9;
}

.edit-btn:hover {
    background: #095a8f;
}

.delete-btn {
    background: #e60073;
}

.delete-btn:hover {
    background: #c70082;
}

/* MODAL */
#editModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: center;
}

#editModal form {
    background: white;
    padding: 20px;
    border-radius: 12px;
    max-width: 500px;
    width: 90%;
}
</style>
</head>

<body>
<div class="container">

<h2>Client Testimonials</h2>

<!-- ADD -->
<form method="post" enctype="multipart/form-data">
    <input type="text" name="client_name" placeholder="Client Name" required>
    <textarea name="message" placeholder="Message" required></textarea>
    <input type="file" name="media" accept="image/*,video/*" required>
    <button name="add">Add Testimonial</button>
</form>

<table>
<tr>
    <th>Media</th>
    <th>Name</th>
    <th>Message</th>
    <th>Actions</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
while ($row = $res->fetch_assoc()):
    $ext = strtolower(pathinfo($row['image'], PATHINFO_EXTENSION));
?>
<tr>
    <td>
        <?php if (in_array($ext, ['mp4','webm','ogg'])): ?>
            <video controls>
                <source src="uploads/<?= $row['image'] ?>">
            </video>
        <?php else: ?>
            <img src="uploads/<?= $row['image'] ?>">
        <?php endif; ?>
    </td>

    <td><?= htmlspecialchars($row['client_name']) ?></td>
    <td><?= htmlspecialchars($row['message']) ?></td>

    <td>
        <button class="action-btn edit-btn"
            onclick="openEdit(
                <?= $row['id'] ?>,
                '<?= addslashes($row['client_name']) ?>',
                '<?= addslashes($row['message']) ?>',
                '<?= $row['image'] ?>'
            )">Edit</button>

        <a class="action-btn delete-btn"
           href="?delete_id=<?= $row['id'] ?>"
           onclick="return confirm('Delete this testimonial?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</div>

<!-- EDIT MODAL -->
<div id="editModal">
<form method="post" enctype="multipart/form-data">
    <h2>Edit Testimonial</h2>
    <input type="hidden" name="testimonial_id" id="editId">
    <input type="text" name="client_name" id="editName" required>
    <textarea name="message" id="editMessage" required></textarea>
    <input type="file" name="media" accept="image/*,video/*">
    <div id="currentMedia"></div>
    <button name="edit">Save Changes</button>
    <button type="button" onclick="closeEdit()">Cancel</button>
</form>
</div>

<script>
function openEdit(id, name, message, file) {
    document.getElementById('editModal').style.display = 'flex';
    editId.value = id;
    editName.value = name;
    editMessage.value = message;

    let ext = file.split('.').pop().toLowerCase();
    currentMedia.innerHTML = ['mp4','webm','ogg'].includes(ext)
        ? `<video controls style="width:200px"><source src="uploads/${file}"></video>`
        : `<img src="uploads/${file}" style="width:200px">`;
}

function closeEdit() {
    document.getElementById('editModal').style.display = 'none';
}
</script>

</body>
</html>
