/**
 * Frontend Utilities for Cafe POS
 * Mixed JavaScript coding styles from different developers
 * Some use ES6, others older styles
 */

// Traditional function declaration
function formatCurrency(amount, currency = 'Rp') {
    // Some developers use var
    var formatted = amount.toLocaleString('id-ID');

    // Others use let/const
    const symbol = currency + ' ';

    return symbol + formatted;
}

// Arrow function with different formatting
const calculateTotal = (items) => {
    // Mixed let and var usage
    let total = 0;

    // Traditional for loop
    for (var i = 0; i < items.length; i++) {
        total += items[i].price * items[i].quantity;
    }

    return total;
};

// Class with mixed styles
class CartManager {
    // Constructor with different formatting
    constructor() {
        this.items = [];
        this.discount = 0; // Some use semicolons, others don't
    }

    // Method with different brace style
    addItem(product, quantity) {
        // Some developers use const for everything
        const existingItem = this.items.find(item => item.id === product.id);

        if (existingItem) {
            // Update quantity
            existingItem.quantity += quantity;
        } else {
            // Add new item
            this.items.push({
                id: product.id,
                name: product.name,
                price: product.price,
                quantity: quantity
            });
        }

        // Log with different styles
        console.log(`Added ${quantity} x ${product.name}`);
    }

    // Method with different naming
    remove_item(itemId) {
        // Some use snake_case
        const index = this.items.findIndex(item => item.id === itemId);

        if (index > -1) {
            const removed = this.items.splice(index, 1)[0];
            console.log('Removed:', removed.name);
        }
    }

    // Getter with different style
    get totalPrice() {
        // Some developers use reduce
        return this.items.reduce((sum, item) => {
            return sum + (item.price * item.quantity);
        }, 0);
    }
}

// Function with unusual formatting
function   validateForm   (   formData   )   {
    // Some developers add extra spaces
    let   errors   =   []   ;

    // Check required fields
    if   (   !formData.name   )   {
        errors.push('Name is required');
    }

    if   (   !formData.email   )   {
        errors.push('Email is required');
    }

    // Return validation result
    return   {
        isValid: errors.length === 0,
        errors: errors
    }   ;
}

// Async function with different styles
async function fetchProducts() {
    try {
        // Some use fetch API
        const response = await fetch('/api/products');

        if (!response.ok) {
            throw new Error('Network response was not ok');
        }

        const products = await response.json();

        // Some developers use console.log everywhere
        console.log('Fetched products:', products.length);

        return products;

    } catch (error) {
        // Different error handling styles
        console.error('Error fetching products:', error);
        throw error;
    }
}

// jQuery style (some developers still use it)
function setupEventListeners() {
    // Traditional jQuery
    $('#add-to-cart-btn').on('click', function() {
        var productId = $(this).data('product-id');
        var quantity = $('#quantity').val();

        // Call add to cart function
        addToCart(productId, parseInt(quantity));
    });

    // Modern event listener
    document.getElementById('checkout-btn').addEventListener('click', () => {
        // Arrow function in event listener
        processCheckout();
    });
}

// Utility function with mixed styles
const utils = {
    // Method with different formatting
    debounce: function(func, wait) {
        // Some use function expressions
        var timeout;
        return function executedFunction() {
            var context = this;
            var args = arguments;

            var later = function() {
                clearTimeout(timeout);
                func.apply(context, args);
            };

            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    // Another method
    throttle: (func, limit) => {
        // Arrow function style
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;

            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
};

// Export for modules (different styles)
if (typeof module !== 'undefined' && module.exports) {
    // CommonJS style
    module.exports = {
        CartManager,
        formatCurrency,
        calculateTotal,
        validateForm,
        utils
    };
} else if (typeof define === 'function' && define.amd) {
    // AMD style
    define([], function() {
        return {
            CartManager: CartManager,
            formatCurrency: formatCurrency,
            calculateTotal: calculateTotal
        };
    });
} else {
    // Global scope
    window.CafeUtils = {
        CartManager,
        formatCurrency,
        calculateTotal,
        validateForm,
        utils
    };
}

// Some developers add random comments
// TODO: Refactor this file
// FIXME: Remove console.logs in production
// HACK: This is a temporary solution