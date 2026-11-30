<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Order</title>
</head>
<body>
    <h1>Buat Order Baru</h1>

    <form id="order-form">
        <label for="product_id">Product ID:</label>
        <input type="number" id="product_id" name="product_id" value="2" min="1" required>

        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" value="1" min="1" required>

        <button type="submit">Kirim Order</button>
    </form>

    <pre id="result"></pre>

    <script>
        document.getElementById('order-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const productId = Number(document.getElementById('product_id').value);
            const quantity = Number(document.getElementById('quantity').value);
            const resultEl = document.getElementById('result');

            const res = await fetch('/api/orders', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    items: [{ product_id: productId, quantity: quantity }]
                })
            });

            const data = await res.json();
            resultEl.textContent = `HTTP ${res.status}\n` + JSON.stringify(data, null, 2);
        });
    </script>
</body>
</html>
