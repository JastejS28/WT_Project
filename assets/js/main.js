document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-add-to-cart]');
    if (!button) {
        return;
    }

    event.preventDefault();

    const productId = button.getAttribute('data-product-id');
    if (!productId) {
        return;
    }

    button.disabled = true;
    const originalText = button.textContent;
    button.textContent = 'Adding...';

    try {
        const response = await fetch('api/cart_add.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ product_id: Number(productId), quantity: 1 })
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to add item.');
        }

        button.textContent = 'Added';
        window.location.reload();
    } catch (error) {
        button.textContent = 'Try again';
        alert(error.message || 'Something went wrong.');
    } finally {
        setTimeout(() => {
            button.disabled = false;
            button.textContent = originalText;
        }, 600);
    }
});
