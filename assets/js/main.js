// ============= AUCTION COUNTDOWN =============
function initAuctionCountdown() {
    document.querySelectorAll('[data-end-time]').forEach(el => {
        updateCountdown(el);
        setInterval(() => updateCountdown(el), 1000);
    });
}

function updateCountdown(el) {
    const endTime = new Date(el.dataset.endTime).getTime();
    const now = new Date().getTime();
    const distance = endTime - now;

    if (distance < 0) {
        el.querySelector('.countdown').textContent = 'Auction Ended';
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    el.querySelector('.countdown').textContent = 
        `${days}d ${hours}h ${minutes}m ${seconds}s`;
}

// ============= FORM VALIDATION =============
function validateOrderForm(form) {
    const quantity = parseInt(form.querySelector('[name="quantity"]').value);
    
    if (quantity < 200) {
        alert('Minimum order quantity is 200 pieces.');
        return false;
    }
    
    return true;
}

function validateAuctionBid(form) {
    const bidAmount = parseFloat(form.querySelector('[name="bid_amount"]').value);
    const minBid = parseFloat(form.dataset.minBid);
    
    if (bidAmount <= minBid) {
        alert('Your bid must be higher than the current bid.');
        return false;
    }
    
    return true;
}

// ============= CART FUNCTIONALITY =============
function addToCart(productId, quantity = 1) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="product_id" value="${productId}">
        <input type="hidden" name="quantity" value="${quantity}">
    `;
    document.body.appendChild(form);
    form.submit();
}

// ============= INIT ON PAGE LOAD =============
document.addEventListener('DOMContentLoaded', () => {
    initAuctionCountdown();
});
