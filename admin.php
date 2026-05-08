<?php
require_once 'auth.php';

if (!hasRole('admin')) {
    header('Location: index.php');
    exit();
}

require_once 'db.php';

// Handle product updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ? WHERE id = ?");
    $stm->execute([$name, $category, $price, $stock, $id]);
}

// Handle user updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $id = $_POST['user_id'];
    $username = $_POST['username'];
    $Email = $_POST['Email'];
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare("UPDATE users SET Fullname = ?, Email = ?, role = ? WHERE id = ?");
    $stmt->execute([$username, $Email, $role, $id]);
}

// Get all products
$products = $pdo->query("SELECT * FROM products")->fetchAll();

// Get ll users
$users = $pdo->query("SELECT id, username, Email, role, Fullname as name FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page - Farm to Market</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header>
        <div class="header-top">
            <img src="logo.jpg" alt="Farm2Market Logo" class="site-logo">
            <div clas="admin-profile">
                <img src="images/carlos.jpg" alt="Admin Profile" class="profile-img">
                <div class="profile-details">
                    <span class="profile-name"><?php echo $_SESSION['Fullname']; ?></span><br>
                    <span class="profile-role"><?php echo $_SESSION['role']; ?></span>
                </div>
            </div>
        </div>
        <h1>Admin Dashboard</h1>
    </header>
    <main>
        <section class="admin-section">
            <h2>Product Management</h2>
            <table id="productTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productRows">
                    <?php foreach ($products as $product): ?>
                   <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td><?php echo $product['price']; ?> FCFA</td>
                        <td><?php echo $product['stock']; ?></td>
                        <td>
                            <button onclick="openProductModal(
                                '<?hp echo $product['id']; ?>',
                                '<?php echo addslashes($product['name']); ?>',
                                '<?php echo addslashes($product['category']); ?>',
                                '<?php echo $product['price']; ?>',
                                '<?php echo $product['stock']; ?>'
                            )">Edit</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section class="admin-section">
            <h2>User Management</h2>
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="userRows">
                    <?php foreach ($users as $user):?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['Email']); ?></td>
                        <td><?php echo $user['role']; ?></td>
                        <td>
                            <button onclick="openUserModal(
                                '<?php echo $user['id']; ?>',
                                '<?php echo addsashes($user['username']); ?>',
                                '<?php echo addslashes($user['Email']); ?>',
                                '<?php echo $user['role']; ?>'
                            )">Edit</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Farm to Market. All rights reserved.</p>
    </footer>

    <!-- Edit Product Modal -->
    <div class="modal" id="editProductModal" style="display:none;">
        <div class="modal-content">
            <h3>Edit Product</h3>
            <form id="editProductForm" method="POST">
                <input type="hidden" id="editProductId" name="product_id">
                <label>Name:</label><input type="text" id="editProductName" name="name"><br>
                <label>Category:</label><input type="text" id="editProductCategory" name="category"><br>
                <label>Price:</label><inputtype="number" id="editProductPrice" name="price" step="0.01"><br>
                <label>Stock:</label><input type="number" id="editProductStock" name="stock"><br>
                <button type="submit">Save</button>
                <button type="button" onclick="closeProductModal()">Cancel</button>
            </form>
        </div>
    </div>
    <! -- Edit User Modal -- >
    <div class="modal" id="editUserModal" style="display:none;">
        <div class="modal-content">
            <h3>Edit User</h3>
           <form id="editUserForm" method="POST">
                <input type="hidden" id="editUserId" name="user_id">
                <label>Name:</label><input type="text" id="editusername" name="name"><br>
                <label>Email:</label><input type="email" id="editUserEmail" name="email"><br>
                <label>Role:</label>
                <select id="editUserRole" name="role">
                    <option value="Admin">Admin</option>
                    <option value="Vendor">Vendor</option>                   
                </select><br>
                <button type="submit">Save</button>
                <button type="button" onclick="closeUserModal()">Cancel</button>
            </form>
        </div>
    </div>
    <script>
        // JS to open/close modals
        function openProductModal(id, name, category, price, stock) {
            document.getElementById('editProductId').value = id;
            document.getElementById('editProductName').value = name;
            document.getElementById('editProductCategory').value = category;
            document.getElementById('editProductPrice').value = price;
            document.getElementById('editProductStock').value = stock;
            document.getElementById('editProductModal').style.display = 'block';
        }
        function closeProductModal() {
            document.getElementById('editProductModal').style.display = 'none';
        }
        function openUserModal(id, name, email, role) {        
            document.getElementById('editUserId').value = id;
            document.getElementById('editUserName').value = name;
            document.getElementById('editUserEmail').value = email;
            document.getElementById('editUserRole').value = role;
            document.getElementById('editUserModal').style.display = 'block';
        }
        function closeUserModal() {
            document.getElementById('editUserModal').style.display = 'none';
        }
    </script>
</body>
</html>