<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
       
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        header {
            background: green;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .site-logo {
            height: 60px;
            
        }
        
        h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        
        nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1500937386664-56d1dfef3854?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 20px;
        }
        
        .hero h1 {
            font-size: 2.8rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        
        #products {
            padding: 30px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 30px;
            color: green;
            font-size: 2rem;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-info h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .product-info p {
            color: #666;
            margin-bottom: 5px;
        }
        
        .product-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        
        button {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
        }
        
        .edit-btn {
            background: green;
            color: white;
        }
        
        .edit-btn:hover {
            background:rgb(24, 12, 202);
        }
        
        .delete-btn {
            background: #f44336;
            color: white;
        }
        
        .delete-btn:hover {
            background: #d32f2f;
        }
        
        .add-product-form {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin: 30px auto;
            max-width: 600px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        
        .submit-btn {
            background: #4CAF50;
            color: white;
            padding: 12px 20px;
        }
        
        .submit-btn:hover {
            background: #45a049;
        }
        
        .cancel-btn {
            background: #9e9e9e;
            color: white;
        }
        
        .cancel-btn:hover {
            background: #757575;
        }
        
        .image-upload {
            margin-top: 10px;
        }
        
        .upload-btn {
            background: #FF9800;
            color: white;
            padding: 10px 15px;
            display: inline-block;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 8px;
        }
        
        .upload-btn:hover {
            background: #e68a00;
        }
        
        .image-preview {
            width: 100%;
            height: 150px;
            border: 2px dashed #ccc;
            border-radius: 5px;
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        footer {
            background-color:black;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Simple modal styling */
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.6);
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background: white;
      padding: 20px;
      border-radius: 10px;
      width: 300px;
      text-align: center;
    }
    .modal-content input {
      width: 90%;
      margin: 5px 0;
      padding: 8px;
    }
    .modal-content button {
     margin: 5px;
      padding: 8px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .save-btn { background: #4CAF50; color: white; }
    .close-btn { background: #f44336; color: white; }
  
        
        .social-media {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 15px 0;
        }
        
        .social-media a {
            color: #64b5f6;
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .header-top {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    
        <header>
            <div class="header-top">
                <img src="logo.jpg" alt="" class="site-logo">
                <button id="addProductBtn">Add Product</button>
            </div>
            <h1>Farms Dashboard</h1>
                        <nav>
                                <a href="fff_074818_Version2.html">Market</a>
                                <a href="#about">About</a>
                                <span style="margin-left:20px; font-weight:bold; color:white;">
                                    🛒 Cart <span id="cartCount">0</span>
                                </span>
                        </nav>
        </header>

        <div class="hero">
            <h1>Fresh from the Farm to Your Table</h1>
        </div>

        <!-- Add Product Form -->
        <div class="add-product-form" id="addProductForm" style="display: none;">
            <h2>Add New Product</h2>
            <form id="productForm">
                <div class="form-group">
                    <label for="productName">Product Name</label>
                    <input type="text" id="productName" required>
                </div>
                <div class="form-group">
                    <label for="productPrice">Price (FCFA)</label>
                    <input type="number" id="productPrice" required>
                </div>
                <div class="form-group">
                    <label for="productLocation">Location</label>
                    <input type="text" id="productLocation" required>
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" id="imageUpload" accept="image/*" style="display: none;">
                    <div class="upload-btn" onclick="document.getElementById('imageUpload').click()">
                        Choose Image from Device
                    </div>
                    <div class="image-preview" id="imagePreview">
                        <span>No image selected</span>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="cancel-btn" id="cancelAddBtn">Cancel</button>
                    <button type="submit" class="submit-btn">Add Product</button>
                </div>
            </form>
        </div>

        <section id="products">
            <h2 class="section-title">My Products</h2>
            <div class="products-grid" id="productsContainer">
                <!-- Product cards will be dynamically added here -->
                <div class="product-card" data-id="1" onclick="navigateToIndex()">
                    <img src="images (3).jpeg" alt="Tomatoes">
                    <div class="product-info">
                        <h3>Tomatoes</h3>
                        <p>Price: 3000 FCFA</p>
                        <p>Location: Douala</p>
                        <div class="product-actions">
                            <button class="edit-btn">Edit</button>
                            <button class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="2" onclick="navigateToIndex()">
                    <img src="https://images.unsplash.com/photo-1445282768818-728615cc910a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Carrots">
                    <div class="product-info">
                        <h3>Carrots</h3>
                        <p>Price: 3000 FCFA</p>
                        <p>Location: Douala</p>
                        <div class="product-actions">
                            <button class="edit-btn">Edit</button>
                            <button class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="3" onclick="navigateToIndex()">
                    <img src="https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Apples">
                    <div class="product-info">
                        <h3>Apples</h3>
                        <p>Price: 3000 FCFA</p>
                        <p>Location: Douala</p>
                        <div class="product-actions">
                            <button class="edit-btn">Edit</button>
                            <button class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-card" data-id="4" onclick="navigateToIndex()">
                    <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Vegetables">
                    <div class="product-info">
                        <h3>Vegetables</h3>
                        <p>Price: 3000 FCFA</p>
                        <p>Location: Douala</p>
                        <div class="product-actions">
                            <button class="edit-btn">Edit</button>
                            <button class="delete-btn">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about">
            <h2 class="section-title">About Us</h2>
            <p style="text-align: center; padding: 0 20px 40px; line-height: 1.6;">
                At Farm to Market, we connect farmers directly with consumers, ensuring that you get the freshest products while supporting local agriculture. 
                Our mission is to create a sustainable food ecosystem that benefits both producers and consumers.
            </p>
        </section>

       
    </div>

    <script>
        // Global variables
        let products = JSON.parse(localStorage.getItem('farmProducts')) || [
            { id: 1, name: 'Tomatoes', price: '3000', location: 'Douala', image: 'https://images.unsplash.com/photo-1561136594-7f68413baa99?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80' },
            { id: 2, name: 'Carrots', price: '3000', location: 'Douala', image: 'https://images.unsplash.com/photo-1445282768818-728615cc910a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80' },
            { id: 3, name: 'Apples', price: '3000', location: 'Douala', image: 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80' },
            { id: 4, name: 'Vegetables', price: '3000', location: 'Douala', image: 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80' }
        ];
        
        let nextProductId = 5;
        let currentImageData = null;

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Load products from localStorage
            loadProducts();
            
            // Setup event listeners
            document.getElementById('addProductBtn').addEventListener('click', showAddForm);
            document.getElementById('cancelAddBtn').addEventListener('click', hideAddForm);
            document.getElementById('productForm').addEventListener('submit', addProduct);
            document.getElementById('imageUpload').addEventListener('change', handleImageUpload);
            
            // Add event delegation for dynamic elements
            document.getElementById('productsContainer').addEventListener('click', function(e) {
                if (e.target.classList.contains('delete-btn')) {
                    const productId = parseInt(e.target.closest('.product-card').dataset.id);
                    deleteProduct(productId);
                }
                
                if (e.target.classList.contains('edit-btn')) {
                    const productId = parseInt(e.target.closest('.product-card').dataset.id);
                    editProduct(productId);
                }
            });
        });

        // Function to load products
        function loadProducts() {
            const productsContainer = document.getElementById('productsContainer');
            productsContainer.innerHTML = '';
            
            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.dataset.id = product.id;
                productCard.onclick = function() {
                    navigateToIndex();
                };
                
                productCard.innerHTML = `
                    <img src="${product.image}" alt="${product.name}">
                    <div class="product-info">
                        <h3>${product.name}</h3>
                        <p>Price: ${product.price} FCFA</p>
                        <p>Location: ${product.location}</p>
                        <div class="product-actions">
                            <button class="edit-btn">Edit</button>
                            <button class="delete-btn">Delete</button>
                        </div>
                    </div>
                `;
                
                productsContainer.appendChild(productCard);
            });
            
            // Also update the market page
            updateMarketPage();
        }

        // Function to show add product form
        function showAddForm() {
            document.getElementById('addProductForm').style.display = 'block';
            document.getElementById('addProductBtn').style.display = 'none';
        }

        // Function to hide add product form
        function hideAddForm() {
            document.getElementById('addProductForm').style.display = 'none';
            document.getElementById('addProductBtn').style.display = 'block';
            document.getElementById('productForm').reset();
            document.getElementById('imagePreview').innerHTML = '<span>No image selected</span>';
            currentImageData = null;
        }

        // Function to handle image upload
        function handleImageUpload(e) {
            const file = e.target.files[0];
            if (file) {
                // Check if file is an image
                if (!file.type.match('image.*')) {
                    alert('Please select an image file (jpg, png, gif, etc.)');
                    return;
                }
                
                // Check file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Image size must be less than 5MB');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    currentImageData = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        // Function to add a new product
        function addProduct(e) {
            e.preventDefault();
            
            const name = document.getElementById('productName').value;
            const price = document.getElementById('productPrice').value;
            const location = document.getElementById('productLocation').value;
            
            // Use uploaded image or a placeholder
            const image = currentImageData || 'https://images.unsplash.com/photo-1574856344991-aaa31b6f4ce3?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';
            
            // Create new product
            const newProduct = {
                id: nextProductId++,
                name,
                price,
                location,
                image
            };
            
            // Add to products array
            products.push(newProduct);
            
            // Save to localStorage
              // Save to localStorage
            localStorage.setItem('farmProducts', JSON.stringify(products));
            
            // Reload products
            loadProducts();
            
            // Hide the form
            hideAddForm();
            
            alert('Product added successfully!');
        }

        // Function to delete a product
        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product?')) {
                products = products.filter(product => product.id !== productId);
                localStorage.setItem('farmProducts', JSON.stringify(products));
                loadProducts();
            }
        }

    // (Removed duplicate/incorrect modal edit logic. The correct modal logic is below.)
        // Function to update the market page
        function updateMarketPage() {

            console.log('Products updated in storage. Market page will reflect changes when loaded.');
        }

        // Function to navigate to index.html
        function navigateToIndex() {

            alert('Navigating to product details on index.html');
            // window.location.href = 'index.html'; // Uncomment in real implementation
        }

    
    </script>
    <!-- ...existing code... -->
<script>
    // Load products from localStorage
    function loadMarketProducts() {
        const products = JSON.parse(localStorage.getItem('farmProducts')) || [];
    const grid = document.getElementById('productGrid');
    if (!grid) return;
    grid.innerHTML = '';
        products.forEach(product => {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.innerHTML = `
                <img src="${product.image}" alt="${product.name}" style="width:100%;height:180px;object-fit:cover;">
                <div class="product-info">
                    <h3>${product.name}</h3>
                    <p>Price: ${product.price} FCFA</p>
                    <p>Location: ${product.location}</p>
                    <button class="add-cart-btn" data-id="${product.id}">Add to Cart</button>
                </div>
            `;
            grid.appendChild(card);
        });
    }

    // Cart logic
    let cart = JSON.parse(localStorage.getItem('marketCart')) || [];
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-cart-btn')) {
            const id = parseInt(e.target.dataset.id);
            const products = JSON.parse(localStorage.getItem('farmProducts')) || [];
            const product = products.find(p => p.id === id);
            if (product) {
                cart.push(product);
                localStorage.setItem('marketCart', JSON.stringify(cart));
                updateCartCount();
                alert('Added to cart!');
            }
        }
    });

    function updateCartCount() {
        document.getElementById('cartCount').textContent = cart.length;
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadMarketProducts();
        updateCartCount();
    });
</script>
<!-- ...existing code... -->
<!-- Add this modal just before the closing </body> tag -->
<div class="modal" id="editModal">
  <div class="modal-content">
    <h3>Edit Product</h3>
    <input type="text" id="editProductName" placeholder="Product Name" />
    <input type="number" id="editProductPrice" placeholder="Price (FCFA)" />
    <input type="text" id="editProductLocation" placeholder="Location" />
    <button class="save-btn" id="saveEditBtn">Save</button>
    <button class="close-btn" id="closeEditBtn">Cancel</button>
  </div>
</div>

<script>
    // ...existing code...

    let editProductId = null;

    // Edit product modal logic
    function editProduct(productId) {
        const product = products.find(p => p.id === productId);
        if (!product) return;

        editProductId = productId;
        document.getElementById('editProductName').value = product.name;
        document.getElementById('editProductPrice').value = product.price;
        document.getElementById('editProductLocation').value = product.location;
        document.getElementById('editModal').style.display = 'flex';
    }

    document.getElementById('saveEditBtn').onclick = function() {
        const name = document.getElementById('editProductName').value;
        const price = document.getElementById('editProductPrice').value;
        const location = document.getElementById('editProductLocation').value;

        const idx = products.findIndex(p => p.id === editProductId);
        if (idx !== -1) {
            products[idx].name = name;
            products[idx].price = price;
            products[idx].location = location;
            localStorage.setItem('farmProducts', JSON.stringify(products));
            loadProducts();
        }
        document.getElementById('editModal').style.display = 'none';
    };

    document.getElementById('closeEditBtn').onclick = function() {
        document.getElementById('editModal').style.display = 'none';
    };

    window.onclick = function(e) {
        if (e.target === document.getElementById('editModal')) {
            document.getElementById('editModal').style.display = 'none';
        }
    };

    // ...existing code...
</script>
<!-- ...existing code... -->
</body>
</html>