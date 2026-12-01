@extends('layouts.app')

@section('title', 'Buat Order Baru')
@section('page_title', 'Modul 4: Buat Order Baru')

@section('content')
    <div style="max-width: 520px; background: #fff; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0;">
        <form id="order-form">
            <div style="margin-bottom: 1rem;">
                <label for="product_id" style="display:block; font-weight:600;">Product ID</label>
                <input type="number" id="product_id" name="product_id" value="2" min="1" required style="width:100%; padding:.55rem; margin-top:.3rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="quantity" style="display:block; font-weight:600;">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" required style="width:100%; padding:.55rem; margin-top:.3rem;">
            </div>

            <button type="submit" style="padding:.6rem 1.2rem; background:#1d4ed8; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                Kirim Order
            </button>
        </form>

        <pre id="result" style="margin-top:1rem; background:#f1f5f9; padding:.75rem; border-radius:6px; overflow:auto;"></pre>
    </div>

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
@endsection
