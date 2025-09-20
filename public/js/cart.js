document.addEventListener('DOMContentLoaded', () => {
  const productSelect = document.getElementById('product-name');
  const qtyInput = document.getElementById('product-qty');
  const priceInput = document.getElementById('product-price');
  const addForm = document.getElementById('add-form');
  const cartItems = document.getElementById('cart-items');
  const totalDisplay = document.getElementById('total');

  let cart = [];

  productSelect.addEventListener('change', () => {
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || 0;
    priceInput.value = price;
  });

  addForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const product = productSelect.value;
    const qty = parseInt(qtyInput.value);
    const price = parseFloat(priceInput.value);

    if (!product || qty <= 0 || isNaN(price)) return;

    cart.push({ product, qty, price });
    renderCart();
    resetForm();
  });

  function renderCart() {
    cartItems.innerHTML = '';
    let total = 0;

    cart.forEach(item => {
      const subtotal = item.price * item.qty;
      total += subtotal;

      const itemDiv = document.createElement('div');
      itemDiv.className = 'mb-2';
      itemDiv.innerHTML = `<strong>${item.product}</strong> x ${item.qty} = LKR ${subtotal.toLocaleString()}`;
      cartItems.appendChild(itemDiv);
    });

    totalDisplay.textContent = `LKR ${total.toLocaleString()}`;
  }

  function resetForm() {
    productSelect.selectedIndex = 0;
    qtyInput.value = 1;
    priceInput.value = '';
  }
});
