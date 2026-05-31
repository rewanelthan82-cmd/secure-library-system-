
let cart = [];

function addToCart(bookName, price) {
    console.log("Trying to add:", bookName, price);
    const normalizedBookName = bookName.trim().toLowerCase();

    
    const existingIndex = cart.findIndex(item => item.name.trim().toLowerCase() === normalizedBookName);

    if (existingIndex !== -1) {
        const existing = cart[existingIndex];
        console.log("Found existing book with quantity:", existing.quantity);
        if (existing.quantity < 5) {
            cart[existingIndex].quantity += 1;
            console.log("Increased quantity to", cart[existingIndex].quantity);
        } else {
            alert("You can't add more than 5 copies of this book.");
            return;
        }
    } else {
        cart.push({ name: bookName, price: price, quantity: 1 });
        console.log("Added new book to cart");
    }
    updateCart();
}

function updateCart() {
    const cartItems = document.getElementById('cart-items');
    if (!cartItems) {
        console.error("Element with id 'cart-items' not found.");
        return;
    }
    cartItems.innerHTML = '';
    let total = 0;
    cart.forEach((item, index) => {
        total += item.price * item.quantity;
        cartItems.innerHTML += ` 
            <tr>
                <td>${item.name}</td>
                <td>$${item.price.toFixed(2)}</td>
                <td>${item.quantity}</td>
                <td><button onclick="removeFromCart(${index})">Delete</button></td>
            </tr>
        `;
    });
    const totalPriceElem = document.getElementById('total-price');
    if (totalPriceElem) {
        totalPriceElem.textContent = total.toFixed(2);
    } else {
        console.error("Element with id 'total-price' not found.");
    }
}

function removeFromCart(index) {
    if (index >= 0 && index < cart.length) {
        cart.splice(index, 1);
        updateCart();
    }
}

const clearCartBtn = document.getElementById('clear-cart-btn');
if (clearCartBtn) {
    clearCartBtn.addEventListener('click', function() {
        cart = [];
        updateCart();
    });
} else {
    console.warn("Clear cart button with id 'clear-cart-btn' not found.");
}
