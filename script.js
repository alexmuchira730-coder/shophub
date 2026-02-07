// Shopping Cart Management
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCart(productName, price) {
    const existingItem = cart.find(item => item.name === productName);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            name: productName,
            price: price,
            quantity: 1
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${productName} added to cart!`);
    updateCartUI();
}

function removeFromCart(productName) {
    cart = cart.filter(item => item.name !== productName);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
}

function updateQuantity(productName, quantity) {
    const item = cart.find(item => item.name === productName);
    if (item) {
        item.quantity = parseInt(quantity);
        if (item.quantity <= 0) {
            removeFromCart(productName);
        } else {
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartUI();
        }
    }
}

function updateCartUI() {
    const cartItemsDiv = document.getElementById('cart-items');
    const emptyCartDiv = document.getElementById('empty-cart');
    
    if (!cartItemsDiv) return;
    
    cartItemsDiv.innerHTML = '';
    
    if (cart.length === 0) {
        if (emptyCartDiv) emptyCartDiv.style.display = 'block';
        document.getElementById('cart-content').style.display = 'none';
    } else {
        if (emptyCartDiv) emptyCartDiv.style.display = 'none';
        document.getElementById('cart-content').style.display = 'block';
        
        let subtotal = 0;
        cart.forEach(item => {
            const total = item.price * item.quantity;
            subtotal += total;
            
            const row = `
                <tr>
                    <td>${item.name}</td>
                    <td>$${item.price.toFixed(2)}</td>
                    <td>
                        <input type="number" class="quantity-input" value="${item.quantity}" 
                               onchange="updateQuantity('${item.name}', this.value)" min="1">
                    </td>
                    <td>$${total.toFixed(2)}</td>
                    <td>
                        <button class="remove-btn" onclick="removeFromCart('${item.name}')">Remove</button>
                    </td>
                </tr>
            `;
            cartItemsDiv.innerHTML += row;
        });
        
        // Calculate totals
        const shipping = subtotal > 50 ? 0 : 10;
        const tax = subtotal * 0.1;
        const total = subtotal + shipping + tax;
        
        document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('shipping').textContent = `$${shipping.toFixed(2)}`;
        document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
        document.getElementById('total').textContent = `$${total.toFixed(2)}`;
    }
}

function applyCoupon() {
    const couponCode = document.getElementById('coupon-code').value.toUpperCase();
    let discount = 0;
    
    if (couponCode === 'FREESHIP') {
        discount = 10;
        alert('Coupon applied! Free shipping activated.');
    } else if (couponCode === 'SAVE20') {
        discount = 20;
        alert('Coupon applied! 20% off your order.');
    } else if (couponCode === 'WELCOME10') {
        discount = 10;
        alert('Coupon applied! 10% off your order.');
    } else {
        alert('Invalid coupon code');
        return;
    }
    
    document.getElementById('coupon-code').value = '';
    updateCartUI();
}

function checkout() {
    if (cart.length === 0) {
        alert('Your cart is empty. Add items before checking out.');
        return;
    }
    
    alert('Proceeding to checkout... (Demo mode)');
    // In a real application, this would redirect to a checkout page
}

// Initialize cart display on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartUI();
});

// Search functionality
function searchProducts(query) {
    // Simple search implementation
    const products = document.querySelectorAll('.product-card');
    const lowerQuery = query.toLowerCase();
    
    products.forEach(product => {
        const name = product.querySelector('h4').textContent.toLowerCase();
        if (name.includes(lowerQuery)) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });
}

// Search box event listener
const searchBox = document.querySelector('.search-box');
if (searchBox) {
    searchBox.addEventListener('keyup', function(e) {
        searchProducts(this.value);
    });
}

// Smooth scroll for navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });
});
