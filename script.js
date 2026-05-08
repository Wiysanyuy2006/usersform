
    
        // Sample product data (in real app, this would come from a database)
        const products = [
            {
                id: 1,
                name: "Premium African basket",
                price: 500,
                location: "Bamenda",
                description: "A basket of pepper, carrotes, and more. make your beautiful choices and dont forget to come back for more ",
                image: "images/images%20(1).jpeg",
            },
            {
                id: 2,
                name: "Apple, cuccumba, carrotes",
                price: 2000,
                location: "Douala",
                description: "Beautiful traditional jewelry made by local artisans",
                image: "images/images%20(2).jpeg",
            },
            {
                id: 3,
                name: "Organic Cocoa Powder",
                price: 1000,
                location: "Yaoundé",
                description: "Pure organic cocoa powder from sustainable farms",
                image: "images/images%20(3).jpeg",
            },
            {
                id: 4,
                name: "Traditional carrotes",
                price: 500,
                location: "Bafoussam",
                description: "Authentic African wax print fabric, 6 yards",
                image: "images/images%20(4).jpeg",
            },
            {
                id: 5,
                name: "Exotic Spice Mix",
                price: 1000,
                location: "Garoua",
                description: "Blend of traditional African spices for authentic flavors",
                image: "images/images%20(3).jpeg",
            },
            {
                id: 6,
                name: "Wooden Sculpture",
                price: 2200,
                location: "Kribi",
                description: "Hand-carved wooden sculpture representing African heritage",
                image: "images/images%20(1).jpeg",
            },
            {
                id: 7,
                name: "Natural Shea Butter",
                price: 2000,
                location: "Maroua",
                description: "100% pure shea butter for skincare and beauty",
                image: "images/images%20(2).jpeg",
            },
            {
                id: 8,
                name: "African Drums",
                price: 5000,
                location: "Bamenda",
                description: "Traditional djembe drums handcrafted by master craftsmen",
                image: "images/images%20(3).jpeg",
            }
        ];

        // Cart state management
        let cart = [];
        let deliveryFee = 0;
        let selectedPaymentMethod = '';

        // Delivery fee calculation based on location
        const deliveryRates = {
            'douala': 500,
            'yaoundé': 1000,
            'bafoussam': 2000,
            'bamenda': 2000,
            'garoua': 2000,
            'maroua': 2000,
            'kribi': 1000,
            'limbe': 1000,
            'buea': 1000,
            'default': 3000 // For locations not in the list
        };

        // ========================================
        // INITIALIZATION FUNCTIONS
        // ========================================
        
        // Initialize the application when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            updateCartUI();
            updateCartCount();
        });

        // Load and display products on the homepage
        function loadProducts() {
    const productGrid = document.getElementById('productGrid');
    productGrid.innerHTML = '';

    products.forEach((product, index) => {
        const productCard = document.createElement('div');
        productCard.className = 'product-card';
        productCard.style.animationDelay = `${index * 0.1}s`;

        // Use image if present, else emoji
        let imageSection = '';
        if (product.image) {
            imageSection = `<img src="${product.image}" alt="${product.name}" style="width:100%;height:250px;object-fit:cover;border-radius:15px;">`;
        } else if (product.emoji) {
            imageSection = `<span style="font-size: 4rem;">${product.emoji}</span>`;
        } else {
            imageSection = '';
        }

        productCard.innerHTML = `
            <div class="product-image">
                ${imageSection}
                <div class="product-location">${product.location}</div>
            </div>
            <div class="product-info">
                <h3 class="product-name">${product.name}</h3>
                <p class="product-description">${product.description}</p>
                <div class="product-price">${formatPrice(product.price)} FCFA</div>
                <button class="add-to-cart" onclick="addToCart(${product.id}, event)">Add to Cart</button>
            </div>
        `;
        productGrid.appendChild(productCard);
    });
}
        // ========================================
        // NAVIGATION FUNCTIONS
        // ========================================
        
        // Show specific section and hide others
        function showSection(sectionName) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show target section
            document.getElementById(sectionName).classList.add('active');
            
            // Update UI based on section
            if (sectionName === 'cart') {
                updateCartUI();
            } else if (sectionName === 'checkout') {
                updateCheckoutSummary();
            }
        }

        // ========================================
        // CART MANAGEMENT FUNCTIONS
        // ========================================
        
        // Add product to cart
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    location: product.location,
                    quantity: 1
                });
            }
            
            updateCartCount();
            
            // Show success feedback
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = 'Added!';
            button.style.background = '#28a745';
            
            setTimeout(() => {
                button.textContent = originalText;
                button.style.background = '';
            }, 1000);
        }
        // Calculate discount based on number of products in cart
function calculateDiscount(cartItems) {
    let totalCount = cartItems.reduce((sum, item) => sum + item.quantity, 0);
    let discountRate = 0;

    if (totalCount > 10 && totalCount <= 20) {
        discountRate = 0.05; // 5% discount
    } else if (totalCount > 20 && totalCount <= 30) {
        discountRate = 0.10; // 10% discount
    } else if (totalCount > 30 && totalCount <= 40) {
        discountRate = 0.15; // 15% discount
    } else if (totalCount > 40) {
        discountRate = 0.20; // 20% discount
    }
    return discountRate;
}

        // Remove item from cart
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCartUI();
            updateCartCount();
        }

        // Update item quantity in cart
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                } else {
                    updateCartUI();
                }
            }
        }

        // Update cart count in header
        function updateCartCount() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = totalItems;
        }

        // ========================================
        // CART UI UPDATE FUNCTIONS
        // ========================================
        // Add this function above updateCartUI
function calculateDiscount(cartItems) {
    let totalCount = cartItems.reduce((sum, item) => sum + item.quantity, 0);
    let discountRate = 0;

    if (totalCount > 10 && totalCount <= 20) {
        discountRate = 0.05; // 5%
    } else if (totalCount > 20 && totalCount <= 30) {
        discountRate = 0.10; // 10%
    } else if (totalCount > 30 && totalCount <= 40) {
        discountRate = 0.15; // 15%
    } else if (totalCount > 40) {
        discountRate = 0.20; // 20%
    }
    return discountRate;
}

// Extend your updateCartUI function like this:
function updateCartUI() {
    const cartItems = document.getElementById('cartItems');
    const cartSummary = document.getElementById('cartSummary');
    
    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some products to get started</p>
                <button class="btn btn-primary" onclick="showSection('home')">
                    Continue Shopping
                </button>
            </div>
        `;
        cartSummary.innerHTML = '';
        return;
    }

    // Calculate subtotal
    let subtotal = cart.reduce((sum, item) => {
        const product = products.find(p => p.id === item.id);
        return sum + (product.price * item.quantity);
    }, 0);

    // Calculate discount
    let discountRate = calculateDiscount(cart);
    let discountAmount = subtotal * discountRate;
    let totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);

    // Calculate total (assuming deliveryFee is global or calculated elsewhere)
    let total = subtotal + deliveryFee - discountAmount;

    // Build summary HTML
    let summaryHTML = `
        <div class="summary-row">
            <span>Subtotal:</span>
            <span>${formatPrice(subtotal)} FCFA</span>
        </div>
        <div class="summary-row">
            <span>Delivery Fee:</span>
            <span>${formatPrice(deliveryFee)} FCFA</span>
        </div>
    `;

    if (discountRate > 0) {
        summaryHTML += `
            <div class="summary-row">
                <span>Discount (${discountRate * 100}%):</span>
                <span style="color:green;">- ${formatPrice(discountAmount)} FCFA</span>
            </div>
            <div class="discount-info">
                 You saved ${formatPrice(discountAmount)} FCFA for buying ${totalCount} items
            </div>
        `;
    }

    summaryHTML += `
        <div class="summary-row total">
            <span>Total:</span>
            <span>${formatPrice(total)} FCFA</span>
        </div>
    `;

    cartSummary.innerHTML = summaryHTML;

    // ...the rest of your updateCartUI code to display cart items...
}
        // Update cart page UI
        function updateCartUI() {
            const cartItems = document.getElementById('cartItems');
            const cartSummary = document.getElementById('cartSummary');
            
            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">🛒</div>
                        <h3>Your cart is empty</h3>
                        <p>Add some products to get started</p>
                        <button class="btn btn-primary" onclick="showSection('home')">
                            Continue Shopping
                        </button>
                    </div>
                `;
                cartSummary.innerHTML = '';
                return;
            }
            

            // Display cart items
            cartItems.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div style="color: #666; font-size: 0.9rem;">📍 ${item.location}</div>
                        <div style="color: #667eea; font-weight: 600; margin-top: 0.5rem;">
                            ${formatPrice(item.price)} FCFA each
                        </div>
                    </div>
                    <div class="cart-item-controls">
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                            <span style="margin: 0 0.5rem; font-weight: 600;">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        </div>
                        <div style="font-weight: 600; color: #333; margin: 0 1rem;">
                            ${formatPrice(item.price * item.quantity)} FCFA
                        </div>
                        <button class="remove-item" onclick="removeFromCart(${item.id})">Remove</button>
                    </div>
                </div>
            `).join('');

            // Update cart summary
            updateCartSummary();
        }

        // Update cart summary section
        function updateCartSummary() {
            const subtotal = calculateSubtotal();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const discount = calculateDiscount(subtotal, totalItems);
            const total = subtotal - discount + deliveryFee;

            const cartSummary = document.getElementById('cartSummary');
            cartSummary.innerHTML = `
                <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal (${totalItems} items):</span>
                    <span>${formatPrice(subtotal)} FCFA</span>
                </div>
                ${discount > 0 ? `
                    <div class="summary-row" style="color: #28a745;">
                        <span>Bulk Discount (10+ items):</span>
                        <span>-${formatPrice(discount)} FCFA</span>
                    </div>
                ` : ''}
                <div class="summary-row">
                    <span>Delivery Fee:</span>
                    <span>${formatPrice(deliveryFee)} FCFA</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>${formatPrice(total)} FCFA</span>
                </div>
                ${totalItems >= 10 ? `
                    <div class="discount-info">
                        🎉 You saved ${formatPrice(discount)} FCFA with bulk discount!
                    </div>
                ` : totalItems >= 7 ? `
                    <div style="background: #fff3cd; color: #856404; padding: 1rem; border-radius: 8px; margin: 1rem 0; text-align: center;">
                        Add ${10 - totalItems} more items to get 10% discount!
                    </div>
                ` : ''}
                <div style="margin-top: 2rem;">
                    <button class="btn btn-primary" onclick="showSection('checkout')" style="width: 100%; margin-bottom: 1rem;">
                        Proceed to Checkout
                    </button>
                    <button class="btn btn-outline" onclick="showSection('home')" style="width: 100%;">
                        Continue Shopping
                    </button>
                </div>
            `;
        }

        // ========================================
        // CALCULATION FUNCTIONS
        // ========================================
        
        // Calculate subtotal of all items in cart
        function calculateSubtotal() {
            return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        }

        // Calculate bulk discount (10% for 10+ items)
        function calculateDiscount(subtotal, totalItems) {
            if (totalItems >= 10) {
                return Math.floor(subtotal * 0.1);
            }
            return 0;
        }

        // Format price with thousands separator
        function formatPrice(price) {
            return price.toLocaleString('fr-FR');
        }

        // ========================================
        // DELIVERY FUNCTIONS
        // ========================================
        
        // Calculate delivery fee based on location
        function calculateDeliveryFee() {
            const locationInput = document.getElementById('deliveryLocation');
            const location = locationInput.value.trim().toLowerCase();
            const resultDiv = document.getElementById('deliveryResult');
            
            if (!location) {
                resultDiv.innerHTML = `
                    <div style="color: #dc3545; padding: 0.5rem; background: #f8d7da; border-radius: 5px;">
                        Please enter your location
                    </div>
                `;
                return;
            }

            // Show loading
            resultDiv.innerHTML = `
                <div style="text-align: center; padding: 1rem;">
                    <div class="loading"></div>
                    <p style="margin-top: 0.5rem;">Calculating delivery fee...</p>
                </div>
            `;

            // Simulate API call delay
            setTimeout(() => {
                // Find matching delivery rate
                let fee = deliveryRates.default;
                for (const [city, rate] of Object.entries(deliveryRates)) {
                    if (city !== 'default' && location.includes(city)) {
                        fee = rate;
                        break;
                    }
                }

                deliveryFee = fee;
                
                resultDiv.innerHTML = `
                    <div style="color: #28a745; padding: 1rem; background: #d4edda; border-radius: 8px; text-align: center;">
                        <strong>📦 Delivery to ${locationInput.value}</strong><br>
                        <span style="font-size: 1.2rem; font-weight: bold;">${formatPrice(fee)} FCFA</span>
                        <div style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.8;">
                            Estimated delivery: 2-5 business days
                        </div>
                    </div>
                `;
                
                // Update cart summary with new delivery fee
                if (document.getElementById('cart').classList.contains('active')) {
                    updateCartSummary();
                }
                if (document.getElementById('checkout').classList.contains('active')) {
                    updateCheckoutSummary();
                }
            }, 1500);
        }

        // ========================================
        // CHECKOUT FUNCTIONS
        // ========================================
        
        // Update checkout summary
        function updateCheckoutSummary() {
            const subtotal = calculateSubtotal();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const discount = calculateDiscount(subtotal, totalItems);
            const total = subtotal - discount + deliveryFee;

            const checkoutSummary = document.getElementById('checkoutSummary');
            checkoutSummary.innerHTML = `
                <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                ${cart.map(item => `
                    <div class="summary-row" style="font-size: 0.9rem;">
                        <span>${item.name} (×${item.quantity})</span>
                        <span>${formatPrice(item.price * item.quantity)} FCFA</span>
                    </div>
                `).join('')}
                <hr style="margin: 1rem 0; border: none; border-top: 1px solid #eee;">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>${formatPrice(subtotal)} FCFA</span>
                </div>
                ${discount > 0 ? `
                    <div class="summary-row" style="color: #28a745;">
                        <span>Bulk Discount:</span>
                        <span>-${formatPrice(discount)} FCFA</span>
                    </div>
                ` : ''}
                <div class="summary-row">
                    <span>Delivery Fee:</span>
                    <span>${formatPrice(deliveryFee)} FCFA</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>${formatPrice(total)} FCFA</span>
                </div>
            `;
        }

        // Select payment method
        function selectPayment(method) {
            // Remove previous selection
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selection to clicked option
            event.currentTarget.classList.add('selected');
            
            // Update radio button
            const radio = event.currentTarget.querySelector('input[type="radio"]');
            radio.checked = true;
            
            selectedPaymentMethod = method;
        }

        // Validate checkout form
        function validateCheckoutForm() {
            const name = document.getElementById('customerName').value.trim();
            const phone = document.getElementById('customerPhone').value.trim();
            const address = document.getElementById('customerAddress').value.trim();
            
            if (!name || !phone || !address) {
                alert('Please fill in all required fields (Name, Phone, Address)');
                return false;
            }
            
            if (!selectedPaymentMethod) {
                alert('Please select a payment method');
                return false;
            }
            
            if (cart.length === 0) {
                alert('Your cart is empty');
                return false;
            }
            
            return true;
        }

        // Process order submission
        function processOrder() {
            if (!validateCheckoutForm()) {
                return;
            }

            const button = event.target;
            const originalText = button.textContent;
            
            // Show loading state
            button.innerHTML = '<div class="loading" style="margin-right: 0.5rem;"></div>Processing...';
            button.disabled = true;

            // Simulate order processing
            setTimeout(() => {
                // Generate order ID
                const orderId = 'AF' + Date.now().toString().slice(-8);
                document.getElementById('orderId').textContent = orderId;
                
                // Show success page
                showSection('success');
                
                // Reset form for next order
                button.textContent = originalText;
                button.disabled = false;
            }, 2000);
        }

        // Start a new order (clear cart and return to homepage)
        function startNewOrder() {
            cart = [];
            deliveryFee = 0;
            selectedPaymentMethod = '';
            
            // Reset form
            document.getElementById('checkoutForm').reset();
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            document.getElementById('deliveryLocation').value = '';
            document.getElementById('deliveryResult').innerHTML = '';
            
            updateCartCount();
            showSection('home');
        }

        // ========================================
        // UTILITY FUNCTIONS
        // ========================================
        
        // Smooth scroll to top when changing sections
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Add scroll to top when showing sections
        const originalShowSection = showSection;
        showSection = function(sectionName) {
            originalShowSection(sectionName);
            scrollToTop();
        };

        // ========================================
        // KEYBOARD SHORTCUTS AND ACCESSIBILITY
        // ========================================
        
        // Add keyboard navigation support
        document.addEventListener('keydown', function(e) {
            // Press 'c' to view cart
            if (e.key.toLowerCase() === 'c' && !e.ctrlKey && !e.altKey) {
                const activeElement = document.activeElement;
                if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
                    showSection('cart');
                }
            }
            
            // Press 'h' to go home
            if (e.key.toLowerCase() === 'h' && !e.ctrlKey && !e.altKey) {
                const activeElement = document.activeElement;
                if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
                    showSection('home');
                }
            }
            
            // Press Escape to go back to previous section
            if (e.key === 'Escape') {
                const currentSection = document.querySelector('.section.active').id;
                if (currentSection === 'checkout') {
                    showSection('cart');
                } else if (currentSection === 'cart') {
                    showSection('home');
                }
            }
        });

        // ========================================
        // LOCAL STORAGE SIMULATION
        // ========================================
        
        // Save cart to memory (simulating persistence)
        function saveCartState() {
            // In a real application, you would save to localStorage
            // localStorage.setItem('cart', JSON.stringify(cart));
            // For this demo, we just keep it in memory during the session
        }

        // Auto-save cart when it changes
        const originalAddToCart = addToCart;
        addToCart = function(productId) {
            originalAddToCart(productId);
            saveCartState();
        };

        const originalRemoveFromCart = removeFromCart;
        removeFromCart = function(productId) {
            originalRemoveFromCart(productId);
            saveCartState();
        };

        const originalUpdateQuantity = updateQuantity;
        updateQuantity = function(productId, change) {
            originalUpdateQuantity(productId, change);
            saveCartState();
        };

        // ========================================
        // PERFORMANCE OPTIMIZATIONS
        // ========================================
        
        // Debounce function for search/filtering (if needed later)
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Lazy loading for product images (placeholder for future enhancement)
        function observeProductImages() {
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Placeholder for actual image loading
                            observer.unobserve(entry.target);
                        }
                    });
                });

                document.querySelectorAll('.product-image').forEach(img => {
                    imageObserver.observe(img);
                });
            }
        }

        // ========================================
        // ERROR HANDLING
        // ========================================
        
        // Global error handler for graceful degradation
        window.addEventListener('error', function(e) {
            console.error('An error occurred:', e.error);
            // In production, you might want to send errors to a logging service
        });

        // Handle network errors for API calls (placeholder)
        function handleNetworkError(error) {
            console.error('Network error:', error);
            alert('Network error occurred. Please check your connection and try again.');
        }

        // ========================================
        // ANALYTICS AND TRACKING (PLACEHOLDER)
        // ========================================
        
        // Track user interactions for analytics
        function trackEvent(eventName, eventData) {
            // Placeholder for analytics tracking
            console.log('Analytics Event:', eventName, eventData);
        }

        // Track product views
        function trackProductView(productId) {
            trackEvent('product_view', { product_id: productId });
        }

        // Track add to cart events
        const originalAddToCartTracking = addToCart;
        addToCart = function(productId) {
            trackEvent('add_to_cart', { product_id: productId });
            originalAddToCartTracking(productId);
        };

        // Track checkout initiation
        const originalShowSectionTracking = showSection;
        showSection = function(sectionName) {
            if (sectionName === 'checkout') {
                trackEvent('checkout_initiated', { cart_value: calculateSubtotal() });
            }
            originalShowSectionTracking(sectionName);
        };

        // ========================================
        // INITIALIZATION COMPLETE
        // ========================================
        
        console.log('AfricaShop E-commerce Platform Initialized Successfully! 🚀');
        console.log('Features loaded: Product Display, Shopping Cart, Checkout, Payment Simulation, Delivery Calculator');
        console.log('Keyboard shortcuts: Press "h" for Home, "c" for Cart, "Escape" to go back');
    
